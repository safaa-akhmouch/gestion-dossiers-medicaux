<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class PatientController extends Controller
{
    /**
     * Display a listing of patients with search capability.
     */
    public function index(Request $request): View
    {
        $query = Patient::with('user');

        if ($request->filled('q')) {
            $query->search($request->q);
        }

        $patients = $query->paginate(15);

        return view('patients.index', [
            'patients' => $patients,
            'search' => $request->q,
        ]);
    }

    /**
     * Display the specified patient with all related data.
     */
    public function show(int $id): View
    {
        $patient = Patient::findOrFail($id)
            ->load([
                'user',
                'consultations' => fn($q) => $q->latest('date_consultation'),
              'rendezVous' => fn($q) => $q->latest('date'),
                'antecedents' => fn($q) => $q->latest('created_at'),
            ]);

        return view('patients.show', [
            'patient' => $patient,
        ]);
    }

    /**
     * Show the form for creating a new patient.
     */
    public function create(): View
    {
        return view('patients.create');
    }

    /**
     * Store a newly created patient in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'telephone' => ['required', 'string', 'max:20'],
            'adresse' => ['required', 'string', 'max:500'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', 'in:M,F'],
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt('password123'), // Temporary password
            'role' => 'patient',
        ]);

        Patient::create([
            'user_id' => $user->id,
            'telephone' => $validated['telephone'],
            'adresse' => $validated['adresse'],
            'date_naissance' => $validated['date_naissance'],
            'sexe' => $validated['sexe'],
        ]);

        return redirect()->route('patients.index')
            ->with('success', 'Patient ajouté avec succès.');
    }

    /**
     * Show the form for editing the specified patient.
     */
    public function edit(int $id): View
    {
        $patient = Patient::findOrFail($id)->load('user');

        return view('patients.edit', [
            'patient' => $patient,
        ]);
    }

    /**
     * Update the specified patient in storage.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $patient = Patient::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $patient->user_id],
            'telephone' => ['required', 'string', 'max:20'],
            'adresse' => ['required', 'string', 'max:500'],
            'date_naissance' => ['required', 'date', 'before:today'],
            'sexe' => ['required', 'in:M,F'],
        ]);

        $patient->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $patient->update([
            'telephone' => $validated['telephone'],
            'adresse' => $validated['adresse'],
            'date_naissance' => $validated['date_naissance'],
            'sexe' => $validated['sexe'],
        ]);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'Patient modifié avec succès.');
    }

    /**
     * Remove the specified patient from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $patient = Patient::findOrFail($id);

        // Delete associated user
        $patient->user->delete();
        $patient->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient supprimé avec succès.');
    }

    /**
     * Search API endpoint for live search.
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $patients = Patient::query()
            ->join('users', 'patients.user_id', '=', 'users.id')
            ->where('users.name', 'LIKE', "%{$query}%")
            ->orWhere('patients.num_dossier', 'LIKE', "%{$query}%")
            ->select('patients.id', 'patients.num_dossier', 'users.name', 'patients.date_naissance')
            ->limit(10)
            ->get()
            ->map(fn($patient) => [
                'id' => $patient->id,
                'name' => $patient->name,
                'num_dossier' => $patient->num_dossier,
                'date_naissance' => $patient->date_naissance->format('d/m/Y'),
                'label' => "{$patient->name} - {$patient->num_dossier}",
            ]);

        return response()->json($patients);
    }
}
