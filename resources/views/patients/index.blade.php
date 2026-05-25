@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Patients</h1>
            <p class="text-slate-600 mt-1">Gestion de la base de patients</p>
        </div>
        <a href="{{ route('patients.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau patient
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow p-4 space-y-4">
        <div x-data="searchPatients()" class="space-y-4">
            <!-- Search Bar -->
            <div class="relative">
                <input 
                    type="text" 
                    placeholder="Rechercher par nom, numéro de dossier..." 
                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    x-model="searchQuery"
                    @input="search()"
                >
                <svg class="absolute right-3 top-2.5 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <!-- Filter Buttons -->
            <div class="flex gap-2">
                <button @click="filter = 'tous'" :class="filter === 'tous' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg transition">
                    Tous
                </button>
                <button @click="filter = 'actifs'" :class="filter === 'actifs' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg transition">
                    Actifs
                </button>
                <button @click="filter = 'archives'" :class="filter === 'archives' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-700'" class="px-4 py-2 rounded-lg transition">
                    Archivés
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase">Patient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase">N° Dossier</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase">Date Naissance</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase">Médecin Traitant</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase">Dernière Consultation</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-700 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($patients as $patient)
                    <tr class="hover:bg-slate-50 transition">
                        <!-- Patient Avatar & Name -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                    {{ strtoupper(substr($patient->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-medium text-slate-900">{{ $patient->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $patient->user->email }}</p>
                                </div>
                            </div>
                        </td>

                        <!-- Dossier Number -->
                        <td class="px-6 py-4 text-sm text-slate-900 font-mono">
                            {{ $patient->num_dossier }}
                        </td>

                        <!-- Date Naissance -->
                        <td class="px-6 py-4 text-sm text-slate-700">
                            {{ optional($patient->date_naissance)->format('d/m/Y') ?? 'N/A' }}
                            <span class="text-xs text-slate-500 block">{{ optional($patient->date_naissance)->age ? optional($patient->date_naissance)->age . ' ans' : '-' }}</span>
                        </td>

                        <!-- Médecin Traitant -->
                        <td class="px-6 py-4 text-sm text-slate-700">
                            @php
                                $medecin = $patient->consultations()->latest()->first()?->medecin;
                            @endphp
                            @if($medecin)
                                {{ $medecin->user->name }}
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>

                        <!-- Dernière Consultation -->
                        <td class="px-6 py-4 text-sm text-slate-700">
                            @php
                                $lastConsultation = $patient->consultations()->latest('date_consultation')->first();
                            @endphp
                            @if($lastConsultation)
                                {{ $lastConsultation->date_consultation->format('d/m/Y') }}
                            @else
                                <span class="text-slate-400">Aucune</span>
                            @endif
                        </td>

                        <!-- Statut -->
                        <td class="px-6 py-4">
                            <span class="inline-block px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                Actif
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('patients.show', $patient) }}" class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition" title="Voir dossier">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                            <a href="{{ route('patients.edit', $patient) }}" class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200 transition" title="Modifier">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce patient ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded hover:bg-red-200 transition" title="Supprimer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                            <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            Aucun patient trouvé
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($patients->hasPages())
        <div class="bg-white rounded-lg shadow p-4">
            {{ $patients->links() }}
        </div>
    @endif
</div>

<script>
    function searchPatients() {
        return {
            searchQuery: '{{ request()->get("q", "") }}',
            filter: 'tous',

            search() {
                const params = new URLSearchParams({
                    q: this.searchQuery,
                    filter: this.filter
                });
                window.location.href = `/patients?${params.toString()}`;
            }
        }
    }
</script>
@endsection
