@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-6">
            <h1 class="text-2xl font-bold">Ajouter une consultation</h1>
            <p class="mt-1 text-blue-100">Enregistrer une nouvelle consultation et créer une ordonnance si nécessaire</p>
        </div>

        <!-- Form -->
        <form action="{{ route('consultations.store') }}" method="POST" x-data="consultationFormLocal()" class="p-6 space-y-8">
            @csrf

            <!-- Patient Selection -->
            <div class="space-y-4">
                <h2 class="text-lg font-semibold text-slate-900 border-b pb-2">Sélectionner le patient</h2>
                <div x-data="patientSearch()" class="relative">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Patient</label>
                    <input 
                        type="text" 
                        placeholder="Rechercher un patient (nom, email, num dossier)..." 
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        x-model="query"
                        @input="search()"
                        @focus="showResults = true"
                    >
                    <svg class="absolute right-3 top-9 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>

                    <!-- Search Results Dropdown -->
                    <div x-show="showResults && results.length > 0" class="absolute top-full left-0 right-0 mt-1 bg-white border border-slate-200 rounded-lg shadow-lg max-h-60 overflow-y-auto z-50">
                        <template x-for="patient in results" :key="patient.id">
                            <button 
                                type="button"
                                @click="selectPatient(patient); showResults = false"
                                class="w-full text-left px-4 py-3 hover:bg-slate-50 border-b last:border-b-0 transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                        <span x-text="patient.name.charAt(0).toUpperCase()"></span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-900" x-text="patient.name"></p>
                                        <p class="text-xs text-slate-500" x-text="patient.num_dossier"></p>
                                    </div>
                                </div>
                            </button>
                        </template>
                    </div>

                    <input type="hidden" name="patient_id" x-model="selectedPatientId">
                </div>

                <!-- Selected Patient Display -->
                <div x-show="selectedPatient" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm font-medium text-blue-900">
                        Patient sélectionné: <span x-text="selectedPatient?.name"></span>
                    </p>
                    <p class="text-xs text-blue-700 mt-1" x-text="selectedPatient?.num_dossier"></p>
                </div>

                @error('patient_id')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Consultation Details -->
            <div class="space-y-4">
                <h2 class="text-lg font-semibold text-slate-900 border-b pb-2">Détails de la consultation</h2>

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Date de consultation</label>
                    <input type="datetime-local" name="date_consultation" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    @error('date_consultation')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Motif -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Motif de la consultation</label>
                    <textarea name="motif" rows="3" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Raison de la visite..."></textarea>
                </div>

                <!-- Diagnostic -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Diagnostic</label>
                    <textarea name="diagnostic" rows="4" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono text-sm" placeholder="Résultats d'examen, diagnostic établi..."></textarea>
                    @error('diagnostic')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Clinical Notes -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Notes cliniques</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono text-sm" placeholder="Observations, recommandations..."></textarea>
                </div>
            </div>

            <!-- Medications (Ordonnance) -->
            <div class="space-y-4">
                <div class="flex justify-between items-center border-b pb-2">
                    <h2 class="text-lg font-semibold text-slate-900">Ordonnance - Médicaments</h2>
                    <button 
                        type="button"
                        @click="addMedication()"
                        class="px-3 py-1 bg-green-600 text-white rounded text-sm hover:bg-green-700 transition flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Ajouter médicament
                    </button>
                </div>

                <!-- Medications List -->
                <div class="space-y-3">
                    <template x-for="(med, index) in medications" :key="index">
                        <div class="grid grid-cols-12 gap-2 items-end bg-slate-50 p-3 rounded-lg">
                            <!-- Medication Name -->
                            <div class="col-span-4">
                                <label class="block text-xs font-medium text-slate-700 mb-1">Nom du médicament</label>
                                <input 
                                    type="text" 
                                    x-model="med.nom" 
                                    class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Ex: Amoxicilline">
                            </div>

                            <!-- Dosage -->
                            <div class="col-span-3">
                                <label class="block text-xs font-medium text-slate-700 mb-1">Dosage</label>
                                <input 
                                    type="text" 
                                    x-model="med.dosage" 
                                    class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Ex: 500mg">
                            </div>

                            <!-- Duration -->
                            <div class="col-span-3">
                                <label class="block text-xs font-medium text-slate-700 mb-1">Durée</label>
                                <input 
                                    type="text" 
                                    x-model="med.duree" 
                                    class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Ex: 7 jours">
                            </div>

                            <!-- Instructions -->
                            <div class="col-span-12">
                                <label class="block text-xs font-medium text-slate-700 mb-1">Instructions</label>
                                <input 
                                    type="text" 
                                    x-model="med.instructions" 
                                    class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="Ex: 1 comprimé 3 fois par jour avec les repas">
                            </div>

                            <!-- Remove Button -->
                            <div class="col-span-12 flex justify-end">
                                <button 
                                    type="button"
                                    @click="removeMedication(index)"
                                    class="px-3 py-1 bg-red-100 text-red-700 rounded text-sm hover:bg-red-200 transition">
                                    Supprimer
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- Hidden input for medications JSON -->
                    <input type="hidden" name="medicaments" x-model="medicamentsJSON">
                </div>

                @if($errors->has('medicaments'))
                    <p class="text-sm text-red-600">{{ $errors->first('medicaments') }}</p>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end gap-3 pt-6 border-t border-slate-200">
                <a href="{{ route('consultations.index') }}" class="px-6 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition font-medium">
                    Annuler
                </a>
                <button 
                    type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                    Enregistrer la consultation
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function patientSearch() {
        return {
            query: '',
            results: [],
            showResults: false,
            selectedPatient: null,
            selectedPatientId: '',

            async search() {
                if (this.query.length < 2) {
                    this.results = [];
                    this.showResults = false;
                    return;
                }

                try {
                    const response = await fetch(`/patients/search?q=${encodeURIComponent(this.query)}`);
                    this.results = await response.json();
                    this.showResults = this.results.length > 0;
                } catch (error) {
                    console.error('Search error:', error);
                    this.results = [];
                }
            },

            selectPatient(patient) {
                this.selectedPatient = patient;
                this.selectedPatientId = patient.id;
                this.query = patient.name;
            }
        }
    }

    function consultationFormLocal() {
        return {
            medications: [],
            medicamentsJSON: '[]',

            addMedication() {
                this.medications.push({
                    nom: '',
                    dosage: '',
                    duree: '',
                    instructions: ''
                });
                this.updateJSON();
            },

            removeMedication(index) {
                this.medications.splice(index, 1);
                this.updateJSON();
            },

            updateJSON() {
                this.medicamentsJSON = JSON.stringify(this.medications);
            }
        }
    }
</script>
@endsection
