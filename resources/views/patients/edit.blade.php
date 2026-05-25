@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-slate-900">Modifier le patient</h1>
        <form action="{{ route('patients.update', $patient) }}" method="POST" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" name="name" value="{{ old('name', $patient->user->name) }}" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email', $patient->user->email) }}" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone', $patient->telephone) }}" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Adresse</label>
                <textarea name="adresse" rows="3" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>{{ old('adresse', $patient->adresse) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Date de naissance</label>
                    <input type="date" name="date_naissance" value="{{ old('date_naissance', $patient->date_naissance->format('Y-m-d')) }}" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Sexe</label>
                    <select name="sexe" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        <option value="M" @selected(old('sexe', $patient->sexe) === 'M')>Homme</option>
                        <option value="F" @selected(old('sexe', $patient->sexe) === 'F')>Femme</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('patients.show', $patient) }}" class="px-4 py-2 bg-slate-200 rounded-lg text-slate-700 hover:bg-slate-300">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
