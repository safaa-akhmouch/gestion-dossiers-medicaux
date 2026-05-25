@extends('layouts.app')

@section('content')
<div class="space-y-6">
    @if(!empty($readOnly))
        <a href="{{ route('consultations.mine') }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800">← Retour à mes consultations</a>
    @endif

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Consultation</h1>
            <p class="text-slate-600 mt-1">{{ $consultation->date_consultation->format('d/m/Y') }}</p>
            @if(!empty($readOnly))
                <p class="text-sm text-slate-500 mt-1">Lecture seule — consultation enregistrée par votre médecin.</p>
            @endif
        </div>
        @if(auth()->user()->role === 'medecin')
            <div class="flex gap-2">
                <a href="{{ route('consultations.edit', $consultation) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Modifier
                </a>
                <form action="{{ route('consultations.destroy', $consultation) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr ?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer
                    </button>
                </form>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Consultation Details -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Détails de la consultation</h2>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase">Date</p>
                            <p class="text-lg font-semibold text-slate-900 mt-1">{{ $consultation->date_consultation->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500 uppercase">Médecin</p>
                            <p class="text-lg font-semibold text-slate-900 mt-1">{{ $consultation->medecin->user->name }}</p>
                        </div>
                    </div>


                    @if($consultation->diagnostic)
                        <div class="pt-4 border-t">
                            <p class="text-xs font-medium text-slate-500 uppercase">Diagnostic</p>
                            <p class="text-slate-700 mt-2 font-mono text-sm bg-slate-50 p-3 rounded">{{ $consultation->diagnostic }}</p>
                        </div>
                    @endif

                    @if($consultation->notes)
                        <div class="pt-4 border-t">
                            <p class="text-xs font-medium text-slate-500 uppercase">Notes cliniques</p>
                            <p class="text-slate-700 mt-2 font-mono text-sm bg-slate-50 p-3 rounded">{{ $consultation->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Ordonnance (Prescription) -->
            @if($consultation->medicaments)
                <div class="bg-white rounded-lg shadow p-6" id="ordonnance-print">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-lg font-semibold text-slate-900">Ordonnance</h2>
                        <div class="flex gap-2">
                            @if(empty($readOnly))
                            <a href="{{ route('consultations.imprimer', $consultation) }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                                Imprimer PDF
                            </a>
                            @endif
                            <button @click="window.print()" class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4H9a2 2 0 00-2 2v2a2 2 0 002 2h10a2 2 0 002-2v-2a2 2 0 00-2-2h-2m-4-4V9m0 4v4"/>
                                </svg>
                                Imprimer
                            </button>
                        </div>
                    </div>

                    <!-- Ordonnance Content -->
                    <div class="print:block">
                        <table class="w-full">
                            <thead class="bg-slate-100 border-y-2 border-slate-300">
                                <tr>
                                    <th class="text-left px-4 py-2 text-sm font-semibold text-slate-900">Médicament</th>
                                    <th class="text-left px-4 py-2 text-sm font-semibold text-slate-900">Posologie</th>
                                    <th class="text-left px-4 py-2 text-sm font-semibold text-slate-900">Durée</th>
                                    <th class="text-left px-4 py-2 text-sm font-semibold text-slate-900">Instructions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @php
                                    $medicaments = json_decode($consultation->medicaments, true);
                                @endphp
                                @if(!empty($medicaments))
    @foreach($medicaments as $med)
        <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 text-sm font-medium text-slate-900">{{ $med['nom'] }}</td>
            <td class="px-4 py-3 text-sm text-slate-700">{{ $med['dosage'] }}</td>
            <td class="px-4 py-3 text-sm text-slate-700">{{ $med['duree'] }}</td>
            <td class="px-4 py-3 text-sm text-slate-700">{{ $med['instructions'] ?? '-' }}</td>
        </tr>
    @endforeach
@else
    <tr>
        <td colspan="4" class="px-4 py-3 text-sm text-center text-slate-500">Aucun médicament prescrit.</td>
    </tr>
@endif
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar: Patient Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-slate-900 mb-4">Patient</h3>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                        {{ strtoupper(substr($consultation->patient->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-medium text-slate-900">{{ $consultation->patient->user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $consultation->patient->num_dossier }}</p>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Email</p>
                        <p class="text-slate-700">{{ $consultation->patient->user->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Téléphone</p>
                        <p class="text-slate-700">{{ $consultation->patient->telephone }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Âge</p>
                        <p class="text-slate-700">{{ $consultation->patient->date_naissance->age }} ans</p>
                    </div>
                </div>

                @if(empty($readOnly) && in_array(auth()->user()->role, ['admin', 'medecin']))
                    <a href="{{ route('patients.show', $consultation->patient) }}" class="block w-full mt-4 px-4 py-2 bg-blue-100 text-blue-700 rounded text-center font-medium hover:bg-blue-200 transition">
                        Voir le dossier complet
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
