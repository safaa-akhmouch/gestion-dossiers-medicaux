<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use App\Models\Medecin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Barryvdh\DomPDF\Facade\Pdf;

class ConsultationController extends Controller
{
    /**
     * Les patients ne peuvent pas créer ni modifier des consultations.
     */
    private function ensureStaffOnly(): void
    {
        if (auth()->user()?->role === User::ROLE_PATIENT) {
            abort(403, 'Accès réservé au personnel médical.');
        }
    }

    /**
     * Display a listing of consultations with medecin filter.
     */
    public function index(Request $request): View
    {
        $this->ensureStaffOnly();

        $query = Consultation::with('patient', 'medecin');

        if ($request->filled('medecin_id')) {
            $query->where('medecin_id', $request->medecin_id);
        }

        $consultations = $query->latest('date_consultation')->paginate(15);

        $medecins = Medecin::with('user')->get();

        return view('consultations.index', [
            'consultations' => $consultations,
            'medecins' => $medecins,
            'selectedMedecin' => $request->medecin_id,
        ]);
    }

    /**
     * Show the form for creating a new consultation.
     */
    public function create(): View
    {
        $this->ensureStaffOnly();

        $patients = Patient::with('user')->get();
        $medecins = Medecin::with('user')->get();

        return view('consultations.create', [
            'patients' => $patients,
            'medecins' => $medecins,
        ]);
    }

    /**
     * Store a newly created consultation in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->ensureStaffOnly();

        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'medecin_id' => ['required', 'exists:medecins,id'],
            'diagnostic' => ['nullable', 'string'],
            'date_consultation' => ['required', 'date'],
        ]);

        Consultation::create($validated);

        return redirect()->route('consultations.index')
            ->with('success', 'Consultation ajoutée avec succès.');
    }

    /**
     * Display the specified consultation.
     */
    public function show(int $id): View
    {
        $this->ensureStaffOnly();

        return $this->renderShow(Consultation::findOrFail($id));
    }

    /**
     * Détail d'une consultation — patient (lecture seule, ses consultations uniquement).
     */
    public function showMine(Consultation $consultation): View
    {
        $patient = Patient::where('user_id', auth()->id())->firstOrFail();

        if ($consultation->patient_id !== $patient->id) {
            abort(403, 'Vous ne pouvez consulter que vos propres consultations.');
        }

        return $this->renderShow($consultation);
    }

    private function renderShow(Consultation $consultation): View
    {
        $consultation->load(['patient.user', 'medecin.user']);

        $medicaments = $consultation->medicaments ? json_decode($consultation->medicaments, true) : [];

        return view('consultations.show', [
            'consultation' => $consultation,
            'medicaments' => is_array($medicaments) ? $medicaments : [],
            'readOnly' => auth()->user()->role === User::ROLE_PATIENT,
        ]);
    }

    /**
     * Show the form for editing the specified consultation.
     */
    public function edit(int $id): View
    {
        $this->ensureStaffOnly();

        $consultation = Consultation::findOrFail($id)
            ->load('patient', 'medecin');

        $patients = Patient::with('user')->get();
        $medecins = Medecin::with('user')->get();
        $medicaments = $consultation->medicaments ? json_decode($consultation->medicaments, true) : [];

        return view('consultations.edit', [
            'consultation' => $consultation,
            'patients' => $patients,
            'medecins' => $medecins,
            'medicaments' => $medicaments,
        ]);
    }

    /**
     * Update the specified consultation in storage.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $this->ensureStaffOnly();

        $consultation = Consultation::findOrFail($id);

        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'medecin_id' => ['required', 'exists:medecins,id'],
            'diagnostic' => ['nullable', 'string'],
            'date_consultation' => ['required', 'date'],
        ]);

        $consultation->update($validated);

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Consultation modifiée avec succès.');
    }

    /**
     * Remove the specified consultation from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->ensureStaffOnly();

        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        return redirect()->route('consultations.index')
            ->with('success', 'Consultation supprimée avec succès.');
    }

    /**
     * Add notes to a consultation.
     */
    public function ajouterNote(Request $request, int $id): RedirectResponse
    {
        $this->ensureStaffOnly();

        $consultation = Consultation::findOrFail($id);

        $validated = $request->validate([
            'notes' => ['required', 'string'],
        ]);

        $consultation->update($validated);

        return back()->with('success', 'Notes ajoutées avec succès.');
    }

    /**
     * Create an ordonnance (prescription) for a consultation.
     */
    public function creerOrdonnance(Request $request, int $id): RedirectResponse
    {
        $this->ensureStaffOnly();

        $consultation = Consultation::findOrFail($id);

        $validated = $request->validate([
            'medicaments' => ['required', 'array'],
            'medicaments.*.nom' => ['required', 'string'],
            'medicaments.*.dosage' => ['required', 'string'],
            'medicaments.*.duree' => ['required', 'string'],
        ]);

        $consultation->update([
            'medicaments' => json_encode($validated['medicaments']),
        ]);

        return back()->with('success', 'Ordonnance créée avec succès.');
    }

    /**
     * Generate PDF for consultation (imprimer).
     */
    public function imprimer(int $id): \Illuminate\Http\Response
    {
        $this->ensureStaffOnly();

        $consultation = Consultation::findOrFail($id)
            ->load('patient.user', 'medecin.user');

        $medicaments = $consultation->medicaments ? json_decode($consultation->medicaments, true) : [];

        $pdf = Pdf::loadView('consultations.pdf', [
            'consultation' => $consultation,
            'medicaments' => $medicaments,
        ]);

        return $pdf->download("consultation-{$consultation->id}.pdf");
    }

    public function riskForm(): View
    {
        $this->ensureStaffOnly();

        return view('consultations.risk', [
            'patients' => Patient::with('user')->get(),
            'patient' => null,
        ]);
    }

    public function riskEvaluate(Request $request): View
    {
        $this->ensureStaffOnly();

        $rules = [
            'symptoms' => ['required', 'string'],
            'tension_systolique' => ['required', 'integer', 'min:40', 'max:250'],
            'tension_diastolique' => ['required', 'integer', 'min:30', 'max:150'],
            'patient_id' => ['required', 'exists:patients,id'],
        ];

        $data = $request->validate($rules);

        $patient = Patient::findOrFail($data['patient_id']);

        $risk = $this->calculateRiskScore(
            $patient->date_naissance?->age ?? 0,
            $data['symptoms'],
            (int) $data['tension_systolique'],
            (int) $data['tension_diastolique']
        );

        return view('consultations.risk', [
            'patients' => Patient::with('user')->get(),
            'patient' => $patient,
            'risk' => array_merge($risk, [
                'tension_systolique' => $data['tension_systolique'],
                'tension_diastolique' => $data['tension_diastolique'],
            ]),
        ]);
    }

    public function mesConsultations(): View
    {
        $patient = Patient::where('user_id', auth()->id())->firstOrFail();

        $consultations = Consultation::where('patient_id', $patient->id)
            ->with('medecin.user')
            ->latest('date_consultation')
            ->paginate(15);

        return view('consultations.mine', [
            'patient' => $patient,
            'consultations' => $consultations,
        ]);
    }

    protected function calculateRiskScore(int $age, string $symptoms, int $systolic, int $diastolic): array
    {
        $symptomItems = array_filter(array_map('trim', explode(',', $symptoms)));
        $points = 0;

        if ($age >= 65) {
            $points += 2;
        } elseif ($age >= 45) {
            $points += 1;
        }

        if ($systolic >= 160 || $diastolic >= 100) {
            $points += 2;
        } elseif ($systolic >= 140 || $diastolic >= 90) {
            $points += 1;
        }

        $symptomCount = count($symptomItems);
        if ($symptomCount >= 3) {
            $points += 2;
        } elseif ($symptomCount >= 1) {
            $points += 1;
        }

        $level = 'Faible';
        $message = 'Le risque est estimé bas avec les informations fournies. Surveillez l’évolution et consultez un médecin si nécessaire.';

        if ($points >= 5) {
            $level = 'Élevé';
            $message = 'Risque élevé détecté. Il est recommandé de consulter rapidement un professionnel de santé.';
        } elseif ($points >= 3) {
            $level = 'Moyen';
            $message = 'Risque modéré. Suivez les symptômes et prévoyez une consultation si l’état se dégrade.';
        }

        return [
            'score' => $points,
            'level' => $level,
            'message' => $message,
            'age' => $age,
            'symptoms' => $symptomItems,
        ];
    }

    /**
     * Get consultation history for a patient.
     */
    public function historique(int $patient_id): View
    {
        $this->ensureStaffOnly();

        $patient = Patient::findOrFail($patient_id)->load('user');

        $consultations = Consultation::where('patient_id', $patient_id)
            ->with('medecin.user')
            ->latest('date_consultation')
            ->paginate(15);

        return view('consultations.historique', [
            'patient' => $patient,
            'consultations' => $consultations,
        ]);
    }

    /**
     * Get prescriptions (ordonnances) for a patient.
     */
    public function ordonnances(int $patient_id): View
    {
        $this->ensureStaffOnly();

        $patient = Patient::findOrFail($patient_id)->load('user');

        $consultations = Consultation::where('patient_id', $patient_id)
            ->whereNotNull('medicaments')
            ->with('medecin.user')
            ->latest('date_consultation')
            ->paginate(15);

        return view('consultations.ordonnances', [
            'patient' => $patient,
            'consultations' => $consultations,
        ]);
    }

    /**
     * API endpoint to get prescriptions for a patient (JSON).
     */
    public function ordonnancesApi(int $patient_id): JsonResponse
    {
        $this->ensureStaffOnly();

        $consultations = Consultation::where('patient_id', $patient_id)
            ->whereNotNull('medicaments')
            ->with('medecin.user')
            ->latest('date_consultation')
            ->get()
            ->map(fn($consultation) => [
                'id' => $consultation->id,
                'date' => $consultation->date_consultation->format('d/m/Y'),
                'medecin' => $consultation->medecin->user->name,
                'medicaments' => json_decode($consultation->medicaments, true),
            ]);

        return response()->json($consultations);
    }
}
