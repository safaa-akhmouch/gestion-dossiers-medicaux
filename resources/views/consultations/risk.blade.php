@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Score de risque médical</h1>
            <p class="text-slate-600 mt-1">Calculez un score de risque simple à partir de l’âge, des symptômes et de la tension artérielle.</p>
        </div>
        <a href="{{ route('consultations.index') }}" class="px-4 py-2 bg-slate-100 text-slate-900 rounded-xl hover:bg-slate-200 transition">Retour aux consultations</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <div class="rounded-3xl bg-white shadow p-8">
            <form action="{{ route('consultations.risk.evaluate') }}" method="POST" class="space-y-6">
                @csrf

                @if(auth()->user()->role !== \App\Models\User::ROLE_PATIENT)
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700">Sélectionner un patient</label>
                        <select name="patient_id" class="w-full rounded-3xl border border-slate-200 bg-slate-50 p-4 outline-none focus:border-blue-500">
                            <option value="">Sélectionner un patient...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->user->name }} — {{ $patient->cin }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm text-slate-500">Patient connecté</p>
                        <p class="font-semibold text-slate-900">{{ $patient->user->name }}</p>
                        <p class="text-sm text-slate-600">{{ $patient->date_naissance?->format('d/m/Y') ?? 'Date de naissance non renseignée' }}</p>
                    </div>
                @endif

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700">Tension systolique</label>
                        <input type="number" name="tension_systolique" value="{{ old('tension_systolique') }}" min="40" max="250" required class="w-full rounded-3xl border border-slate-200 bg-slate-50 p-4 outline-none focus:border-blue-500" placeholder="Ex. 130">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-semibold text-slate-700">Tension diastolique</label>
                        <input type="number" name="tension_diastolique" value="{{ old('tension_diastolique') }}" min="30" max="150" required class="w-full rounded-3xl border border-slate-200 bg-slate-50 p-4 outline-none focus:border-blue-500" placeholder="Ex. 85">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-700">Symptômes</label>
                    <textarea name="symptoms" rows="5" class="w-full rounded-3xl border border-slate-200 bg-slate-50 p-4 outline-none focus:border-blue-500" placeholder="Entrez plusieurs symptômes séparés par des virgules" required>{{ old('symptoms') }}</textarea>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full rounded-3xl bg-blue-600 px-5 py-4 text-white font-bold shadow-lg hover:bg-blue-700 transition">Calculer le score de risque</button>
                </div>
            </form>
        </div>

        <div class="rounded-3xl bg-white shadow p-8">
            <h2 class="text-xl font-semibold text-slate-900">Résultat</h2>
            <div class="mt-5 space-y-4">
                @if(isset($risk))
                    <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm text-slate-500">Score calculé</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ $risk['score'] }}</p>
                        <p class="mt-2 text-lg font-semibold {{ $risk['level'] === 'Élevé' ? 'text-red-600' : ($risk['level'] === 'Moyen' ? 'text-amber-600' : 'text-emerald-600') }}">{{ $risk['level'] }}</p>
                        <p class="mt-3 text-slate-600">{{ $risk['message'] }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 p-5">
                        <p class="text-sm font-semibold text-slate-700">Détails</p>
                        <ul class="mt-3 space-y-2 text-sm text-slate-600 list-disc list-inside">
                            <li>Âge : {{ $risk['age'] }} ans</li>
                            <li>Symptômes signalés : {{ count($risk['symptoms']) }}</li>
                            <li>Tension : {{ $risk['tension_systolique'] }}/{{ $risk['tension_diastolique'] }} mmHg</li>
                        </ul>
                    </div>
                @else
                    <p class="text-slate-600">Soumettez le formulaire pour voir une estimation du risque.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
