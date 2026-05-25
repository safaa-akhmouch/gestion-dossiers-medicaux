@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-slate-900">Modifier la consultation</h1>
        <form action="{{ route('consultations.update', $consultation) }}" method="POST" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700">Patient</label>
                <select name="patient_id" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" @selected($patient->id === $consultation->patient_id)>{{ $patient->user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Médecin</label>
                <select name="medecin_id" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @foreach($medecins as $medecin)
                        <option value="{{ $medecin->id }}" @selected($medecin->id === $consultation->medecin_id)>{{ $medecin->user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Date de consultation</label>
                <input type="date" name="date_consultation" value="{{ $consultation->date_consultation->format('Y-m-d') }}" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Diagnostic</label>
                <textarea name="diagnostic" rows="4" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('diagnostic', $consultation->diagnostic) }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('consultations.show', $consultation) }}" class="px-4 py-2 bg-slate-200 rounded-lg text-slate-700 hover:bg-slate-300">Retour</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
