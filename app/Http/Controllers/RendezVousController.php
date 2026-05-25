<?php

namespace App\Http\Controllers;

use App\Models\Medecin;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ManageRdvMail;

class RendezVousController extends Controller
{
    public function index()
    {
        $appointments = RendezVous::with(['patient.user', 'medecin.user'])
            ->whereDate('date', '>=', today())
            ->whereIn('statut', ['planifie', 'confirme'])
            ->orderBy('date', 'asc')
            ->orderBy('heure', 'asc')
            ->get();

        return view('rendez-vous.index', compact('appointments'));
    }

    public function occupiedDates(Request $request)
    {
        $request->validate([
            'medecin_id' => ['required', 'exists:medecins,id'],
        ]);

        return response()->json([
            'available' => $this->collectAvailableDates((int) $request->medecin_id),
        ]);
    }

    /**
     * Dates avec au moins un créneau libre (60 prochains jours).
     */
    public function availableDates(Request $request)
    {
        $request->validate([
            'medecin_id' => ['required', 'exists:medecins,id'],
        ]);

        return response()->json([
            'available' => $this->collectAvailableDates((int) $request->medecin_id),
        ]);
    }

    /**
     * Créneaux horaires libres pour un médecin et une date.
     */
    public function availableTimes(Request $request)
    {
        $request->validate([
            'medecin_id' => ['required', 'exists:medecins,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        return response()->json([
            'times' => $this->availableSlotsFor((int) $request->medecin_id, $request->date),
        ]);
    }

    /**
     * @return list<string> H:i
     */
    protected function availableSlotsFor(int $medecinId, string $date): array
    {
        $start = new \DateTimeImmutable($date.' 09:00');
        $end = new \DateTimeImmutable($date.' 17:00');
        $intervalMinutes = 30;

        $slots = [];
        $current = $start;
        while ($current < $end) {
            $slots[] = $current->format('H:i');
            $current = $current->modify("+{$intervalMinutes} minutes");
        }

        $booked = RendezVous::where('medecin_id', $medecinId)
            ->whereDate('date', $date)
            ->whereIn('statut', ['planifie', 'confirme'])
            ->pluck('heure')
            ->map(fn ($t) => is_string($t) ? substr($t, 0, 5) : $t->format('H:i'))
            ->toArray();

        return array_values(array_filter($slots, fn ($s) => ! in_array($s, $booked, true)));
    }

    /**
     * @return list<string> Y-m-d
     */
    protected function collectAvailableDates(int $medecinId): array
    {
        $available = [];

        for ($i = 0; $i < 60; $i++) {
            $date = today()->addDays($i)->toDateString();
            if (count($this->availableSlotsFor($medecinId, $date)) > 0) {
                $available[] = $date;
            }
        }

        return $available;
    }

    public function mesRendezVous()
    {
        $user = auth()->user();

        if ($user->role !== User::ROLE_PATIENT) {
            abort(403);
        }

        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $appointments = $patient->rendezVous()
            ->with(['patient.user', 'medecin.user'])
            ->whereDate('date', '>=', today())
            ->whereIn('statut', ['planifie', 'confirme'])
            ->orderBy('date', 'asc')
            ->orderBy('heure', 'asc')
            ->get();

        return view('rendez-vous.mine', compact('appointments'));
    }

    public function create()
    {
        $medecins = Medecin::with('user')->get();
        $patients = Patient::with('user')->get();

        return view('rendez-vous.create', compact('medecins', 'patients'));
    }

    // Public simplified create page
    public function createPublic()
    {
        $medecins = Medecin::with('user')->get();
        $currentPatient = null;
        if (auth()->check() && auth()->user()->role === User::ROLE_PATIENT) {
            $currentPatient = Patient::where('user_id', auth()->id())->first();
        }

        return view('rendez-vous.create_public', compact('medecins', 'currentPatient'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'medecin_id' => ['required', 'exists:medecins,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'heure' => ['required', 'date_format:H:i'],
            'motif' => ['nullable', 'string', 'max:500'],
        ]);

        if (RendezVous::where('medecin_id', $request->medecin_id)
            ->where('date', $request->date)
            ->where('heure', $request->heure)
            ->exists()) {
            return back()
                ->withInput()
                ->withErrors(['date' => 'Ce jour est déjà réservé pour ce médecin. Choisissez une autre date.']);
        }

        RendezVous::create([
            'patient_id' => $request->patient_id,
            'medecin_id' => $request->medecin_id,
            'date' => $request->date,
            'heure' => $request->heure,
            'motif' => $request->motif,
            'statut' => 'planifie',
        ]);

        return Redirect::route('rendez-vous.index')
            ->with('success', 'Le rendez-vous a bien été enregistré.');
    }

    public function edit(RendezVous $rendezVous)
    {
        $this->authorizePatientRdv($rendezVous);

        $medecins = Medecin::with('user')->get();
        $patients = Patient::with('user')->get();

        if (auth()->user()->role === User::ROLE_PATIENT && ! $this->canModify($rendezVous)) {
            return Redirect::route($this->redirectAfterAction())
                ->with('error', 'Ce rendez-vous ne peut plus être modifié car il est trop proche.');
        }

        return view('rendez-vous.edit', compact('rendezVous', 'medecins', 'patients'));
    }

    public function update(Request $request, RendezVous $rendezVous)
    {
        $this->authorizePatientRdv($rendezVous);

        if (auth()->user()->role === User::ROLE_PATIENT && ! $this->canModify($rendezVous)) {
            return Redirect::route($this->redirectAfterAction())
                ->with('error', 'Ce rendez-vous ne peut plus être modifié car il est trop proche.');
        }

        $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'medecin_id' => ['required', 'exists:medecins,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'heure' => ['required', 'date_format:H:i'],
            'motif' => ['nullable', 'string', 'max:500'],
        ]);

        if (RendezVous::where('medecin_id', $request->medecin_id)
            ->where('date', $request->date)
            ->where('heure', $request->heure)
            ->where('id', '!=', $rendezVous->id)
            ->exists()) {
            return back()
                ->withInput()
                ->withErrors(['date' => 'Ce jour est déjà réservé pour ce médecin. Choisissez une autre date.']);
        }

        $rendezVous->update([
            'patient_id' => $request->patient_id,
            'medecin_id' => $request->medecin_id,
            'date' => $request->date,
            'heure' => $request->heure,
            'motif' => $request->motif,
        ]);

        return Redirect::route($this->redirectAfterAction())
            ->with('success', 'Le rendez-vous a été mis à jour.');
    }

    public function destroy(RendezVous $rendezVous)
    {
        $this->authorizePatientRdv($rendezVous);

        if (auth()->user()->role === User::ROLE_PATIENT && ! $this->canModify($rendezVous)) {
            return Redirect::route($this->redirectAfterAction())
                ->with('error', 'Ce rendez-vous ne peut plus être supprimé car il est trop proche.');
        }

        $rendezVous->delete();

        return Redirect::route($this->redirectAfterAction())
            ->with('success', 'Le rendez-vous a été supprimé.');
    }

    protected function redirectAfterAction(): string
    {
        return auth()->user()->role === User::ROLE_PATIENT
            ? 'rendez-vous.mine'
            : 'rendez-vous.index';
    }

    protected function authorizePatientRdv(RendezVous $rendezVous): void
    {
        $user = auth()->user();

        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_MEDECIN])) {
            return;
        }

        if ($user->role !== User::ROLE_PATIENT) {
            abort(403);
        }

        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        if ($rendezVous->patient_id !== $patient->id) {
            abort(403);
        }
    }

    protected function canModify(RendezVous $rendezVous): bool
    {
        return $rendezVous->date && today()->lt($rendezVous->date->copy()->subDay());
    }

    /**
     * Change the status of an appointment (AJAX)
     */
    public function changerStatut(Request $request, RendezVous $rendezVous)
    {
        $request->validate([
            'statut' => ['required', 'in:planifie,confirme,annule,termine'],
        ]);

        $rendezVous->statut = $request->statut;
        $rendezVous->save();

        return response()->json(['message' => 'Statut mis à jour', 'statut' => $rendezVous->statut]);
    }

    /**
     * Show agenda view if available, else redirect to index.
     */
    public function agenda()
    {
        $appointments = RendezVous::with(['patient.user', 'medecin.user'])
            ->whereDate('date', '>=', today())
            ->orderBy('date', 'asc')
            ->orderBy('heure', 'asc')
            ->get();

        return view('rendez-vous.agenda', compact('appointments'));
    }

    public function storePublic(Request $request)
    {
        $isLoggedPatient = auth()->check() && auth()->user()->role === User::ROLE_PATIENT;

        $rules = [
            'medecin_id' => ['required', 'exists:medecins,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'heure' => ['required', 'date_format:H:i'],
            'service' => ['nullable', 'string', 'max:255'],
        ];

        if (! $isLoggedPatient) {
            $rules = array_merge($rules, [
                'nom' => ['required', 'string', 'max:255'],
                'prenom' => ['required', 'string', 'max:255'],
                'telephone' => ['required', 'string', 'max:20'],
                'adresse' => ['required', 'string', 'max:255'],
                'cin' => ['required', 'string', 'max:50'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);
        }

        $data = $request->validate($rules);

        if (! $isLoggedPatient) {
            $existingPatient = Patient::where('cin', $data['cin'])->with('user')->first();
            if ($existingPatient?->user) {
                return redirect()
                    ->route('rendez-vous.public.create', ['tab' => 'login'])
                    ->withInput()
                    ->withErrors([
                        'email' => 'Un compte existe déjà avec ce CIN. Connectez-vous avec votre e-mail.',
                    ]);
            }
        }

        $medecin = Medecin::findOrFail($data['medecin_id']);

        $slots = $this->availableSlotsFor($medecin->id, $data['date']);
        if (! in_array($data['heure'], $slots, true)) {
            return back()
                ->withInput()
                ->withErrors(['heure' => 'Ce créneau n\'est plus disponible. Choisissez une autre heure.']);
        }

        $accountCreated = false;

        try {
            [$patient, $user] = DB::transaction(function () use ($request, $data, $isLoggedPatient, &$accountCreated) {
                if ($isLoggedPatient) {
                    $user = $request->user();
                    $patient = Patient::where('user_id', $user->id)->firstOrFail();

                    return [$patient, $user];
                }

                $patient = Patient::where('cin', $data['cin'])->first();
                $user = null;

                if (! $patient) {
                    $user = User::create([
                        'name' => trim($data['nom'].' '.$data['prenom']),
                        'email' => $data['email'],
                        'password' => Hash::make($data['password']),
                        'role' => User::ROLE_PATIENT,
                    ]);

                    $patient = Patient::create([
                        'user_id' => $user->id,
                        'telephone' => $data['telephone'],
                        'adresse' => $data['adresse'],
                        'cin' => $data['cin'],
                    ]);

                    $accountCreated = true;
                } else {
                    $patient->update([
                        'telephone' => $data['telephone'],
                        'adresse' => $data['adresse'],
                    ]);

                    if ($patient->user) {
                        $user = $patient->user;
                    } else {
                        $user = User::create([
                            'name' => trim($data['nom'].' '.$data['prenom']),
                            'email' => $data['email'],
                            'password' => Hash::make($data['password']),
                            'role' => User::ROLE_PATIENT,
                        ]);

                        $patient->user_id = $user->id;
                        $patient->save();
                        $accountCreated = true;
                    }
                }

                return [$patient, $user];
            });
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors(['form' => 'Impossible de créer le compte ou le rendez-vous. Vérifiez vos informations et réessayez.']);
        }

        $token = (string) Str::uuid();

        $rdv = RendezVous::create([
            'patient_id' => $patient->id,
            'medecin_id' => $medecin->id,
            'date' => $data['date'],
            'heure' => $data['heure'],
            'motif' => $data['service'] ? 'Consultation — '.$data['service'] : 'Rendez-vous en ligne',
            'statut' => 'planifie',
            'manage_token' => $token,
        ]);

        if (! auth()->check()) {
            Auth::login($user);
            $request->session()->regenerate();
        }

        try {
            if (! empty($user->email)) {
                Mail::to($user->email)->send(new ManageRdvMail($rdv, route('rendez-vous.public.edit', $token)));
            }
        } catch (\Exception $e) {
            logger()->error('Failed to send manage RDV email: '.$e->getMessage());
        }

        $message = $accountCreated
            ? 'Votre compte patient a été créé et vous êtes connecté. Votre rendez-vous est confirmé.'
            : 'Votre rendez-vous a bien été enregistré.';

        return redirect()
            ->route('rendez-vous.mine')
            ->with('success', $message);
    }

    // Public token-based management
    public function publicEdit($token)
    {
        if (! auth()->check() || auth()->user()->role !== User::ROLE_PATIENT) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter avec votre compte patient pour gérer votre rendez-vous.');
        }

        $patient = Patient::where('user_id', auth()->id())->firstOrFail();
        $rdv = RendezVous::where('manage_token', $token)->firstOrFail();

        if ($rdv->patient_id !== $patient->id) {
            abort(403);
        }

        return view('rendez-vous.public_edit', compact('rdv'));
    }

    public function publicUpdate(Request $request, $token)
    {
        if (! auth()->check() || auth()->user()->role !== User::ROLE_PATIENT) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter avec votre compte patient pour modifier ce rendez-vous.');
        }

        $patient = Patient::where('user_id', auth()->id())->firstOrFail();
        $rdv = RendezVous::where('manage_token', $token)->firstOrFail();

        if ($rdv->patient_id !== $patient->id) {
            abort(403);
        }

        if (! $this->canModify($rdv)) {
            return redirect()->route('welcome')->with('error', 'Ce rendez-vous ne peut plus être modifié car il est trop proche.');
        }

        $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'heure' => ['required', 'date_format:H:i'],
            'motif' => ['nullable', 'string', 'max:500'],
        ]);

        if (RendezVous::where('medecin_id', $rdv->medecin_id)
            ->where('date', $request->date)
            ->where('heure', $request->heure)
            ->where('id', '!=', $rdv->id)
            ->exists()) {
            return back()->withInput()->withErrors(['date' => 'Ce jour est déjà réservé pour ce médecin. Choisissez une autre date.']);
        }

        $rdv->update([
            'date' => $request->date,
            'heure' => $request->heure,
            'motif' => $request->motif,
        ]);

        return redirect()->route('rendez-vous.public.edit', $token)->with('success', 'Le rendez-vous a été mis à jour.');
    }

    public function publicDestroy($token)
    {
        if (! auth()->check() || auth()->user()->role !== User::ROLE_PATIENT) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter avec votre compte patient pour annuler ce rendez-vous.');
        }

        $patient = Patient::where('user_id', auth()->id())->firstOrFail();
        $rdv = RendezVous::where('manage_token', $token)->firstOrFail();

        if ($rdv->patient_id !== $patient->id) {
            abort(403);
        }

        if (! $this->canModify($rdv)) {
            return redirect()->route('welcome')->with('error', 'Ce rendez-vous ne peut plus être supprimé car il est trop proche.');
        }

        $rdv->delete();

        return redirect()->route('welcome')->with('success', 'Le rendez-vous a été supprimé.');
    }
}
