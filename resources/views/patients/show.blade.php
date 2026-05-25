@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Patient Header Card -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-600">
        <div class="flex items-start justify-between">
            <div class="flex items-start gap-6">
                <div class="w-20 h-20 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold text-2xl">
                    {{ strtoupper(substr($patient->user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $patient->user->name }}</h1>
                    <p class="text-slate-600">{{ $patient->user->email }}</p>
                    <div class="mt-3 space-y-1 text-sm">
                        <p><span class="font-medium text-slate-700">N° Dossier:</span> <code class="bg-slate-100 px-2 py-1 rounded">{{ $patient->num_dossier }}</code></p>
                        <p><span class="font-medium text-slate-700">Âge:</span> {{ $patient->date_naissance->age }} ans ({{ $patient->date_naissance->format('d/m/Y') }})</p>
                        <p><span class="font-medium text-slate-700">Téléphone:</span> {{ $patient->telephone }}</p>
                        <p><span class="font-medium text-slate-700">Adresse:</span> {{ $patient->adresse }}</p>
                    </div>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('patients.edit', $patient) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Modifier
                </a>
                <button class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition">
                    Imprimer
                </button>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div x-data="{ 
        activeTab: 'informations',
        // IA Option State
        systolic: 120,
        diastolic: 80,
        pain: false,
        dyspnea: false,
        dizziness: false,
        palpitations: false,
        fatigue: false,
        diabetes: false,
        smoking: false,
        obesity: false,
        sedentary: false,
        age: {{ $patient->date_naissance ? $patient->date_naissance->age : 0 }},
        clinicalNotes: '',
        
        get score() {
            let sc = 0;
            // Pression artérielle
            if (this.systolic > 140 || this.diastolic > 90) sc += 2;
            
            // Symptômes
            if (this.pain && this.dyspnea) sc += 3;
            else if (this.pain || this.dyspnea) sc += 1.5;
            
            // Age sensibilité
            if (this.age > 60 || this.age < 5) sc += 1;
            
            // Comorbidités / Facteurs
            if (this.diabetes && this.smoking) sc += 2;
            else if (this.diabetes || this.smoking) sc += 1;
            
            if (this.dizziness) sc += 0.5;
            if (this.palpitations) sc += 0.5;
            if (this.fatigue) sc += 0.5;
            if (this.obesity) sc += 1;
            if (this.sedentary) sc += 0.5;
            
            return parseFloat(Math.min(10, Math.max(0, sc)).toFixed(1));
        },
        
        get level() {
            let sc = this.score;
            if (sc < 3) return { name: 'Faible', color: 'text-emerald-600 bg-emerald-50 border-emerald-200', barColor: '#10b981', desc: 'Risque cardiovasculaire ou général faible. Recommander de maintenir des habitudes saines.' };
            if (sc < 6) return { name: 'Modéré', color: 'text-amber-600 bg-amber-50 border-amber-200', barColor: '#f59e0b', desc: 'Risque cardiovasculaire ou général modéré. Une surveillance accrue et un bilan biologique complet sont indiqués.' };
            return { name: 'Élevé', color: 'text-rose-600 bg-rose-50 border-rose-200', barColor: '#f43f5e', desc: 'Risque très prononcé. Une consultation cardiologique urgente ou des examens d\'imagerie active sont fortement recommandés.' };
        },
        
        get recommendations() {
            let sc = this.score;
            if (sc < 3) {
                return [
                    'Poursuivre une alimentation équilibrée pauvre en graisses saturées.',
                    'Pratique régulière d\'une activité physique modérée (min. 150 minutes par semaine).',
                    'Contrôle tensionnel de routine lors des consultations de suivi.'
                ];
            } else if (sc < 6) {
                return [
                    'Prescription d\'un bilan lipidique complet et glycémie à jeun.',
                    'Automesure tensionnelle régulière (matin et soir pendant 3 jours).',
                    'Optimisation de l\'hygiène de vie (réduction du sel, sevrage tabagique éventuel).',
                    'Consultation cardiologique de routine recommandée dans le mois.'
                ];
            } else {
                return [
                    'URGENT : Demander un avis cardiologique spécialisé.',
                    'Réaliser immédiatement un électrocardiogramme (ECG) de contrôle.',
                    'Instaurer ou ajuster le traitement antihypertenseur / cardioprotecteur.',
                    'Sevrage tabagique médicalement assisté et bilan métabolique complet.',
                    'Régime alimentaire restrictif et autosurveillance tensionnelle quotidienne.'
                ];
            }
        }
    }" class="space-y-4">
        
        <!-- CSS styles for print evaluating -->
        <style>
            @media print {
                body {
                    background: white !important;
                    color: black !important;
                }
                /* Hide sidebar, layout header, and other tabs when printing the report */
                aside, header, .border-b.border-slate-200, .flex.gap-2, .bg-blue-600, .bg-slate-200, form, .no-print {
                    display: none !important;
                }
                .p-10, .p-6, .space-y-6 {
                    padding: 0 !important;
                    margin: 0 !important;
                }
                #print-report-card {
                    display: block !important;
                    position: absolute !important;
                    left: 0 !important;
                    top: 0 !important;
                    width: 100% !important;
                    border: none !important;
                    box-shadow: none !important;
                    background: white !important;
                }
                .print-grid {
                    grid-template-columns: 1fr !important;
                    display: flex !important;
                    flex-direction: column !important;
                }
                .print-full {
                    width: 100% !important;
                }
            }
        </style>

        <!-- Tab Buttons -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="border-b border-slate-200 flex flex-wrap bg-slate-50/50">
                <button @click="activeTab = 'informations'" :class="activeTab === 'informations' ? 'border-b-2 border-indigo-600 text-indigo-600 bg-white font-bold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100/50'" class="px-6 py-4 font-medium transition duration-200 text-sm">
                    Informations
                </button>
                <button @click="activeTab = 'consultations'" :class="activeTab === 'consultations' ? 'border-b-2 border-indigo-600 text-indigo-600 bg-white font-bold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100/50'" class="px-6 py-4 font-medium transition duration-200 text-sm">
                    Consultations ({{ $patient->consultations->count() }})
                </button>
                <button @click="activeTab = 'rendez-vous'" :class="activeTab === 'rendez-vous' ? 'border-b-2 border-indigo-600 text-indigo-600 bg-white font-bold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100/50'" class="px-6 py-4 font-medium transition duration-200 text-sm">
                    Rendez-vous ({{ $patient->rendezVous->count() }})
                </button>
                <button @click="activeTab = 'antecedents'" :class="activeTab === 'antecedents' ? 'border-b-2 border-indigo-600 text-indigo-600 bg-white font-bold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100/50'" class="px-6 py-4 font-medium transition duration-200 text-sm">
                    Antécédents
                </button>
                <button @click="activeTab = 'ordonnances'" :class="activeTab === 'ordonnances' ? 'border-b-2 border-indigo-600 text-indigo-600 bg-white font-bold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100/50'" class="px-6 py-4 font-medium transition duration-200 text-sm">
                    Ordonnances
                </button>
                <button @click="activeTab = 'risque_ia'" :class="activeTab === 'risque_ia' ? 'border-b-2 border-indigo-600 text-indigo-600 bg-white font-bold' : 'text-slate-500 hover:text-slate-900 hover:bg-slate-100/50'" class="px-6 py-4 font-semibold transition duration-200 text-sm flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                    </span>
                    Évaluation Risque IA ⚡
                </button>
            </div>

            <!-- Tab Contents -->
            <div class="p-8">
                <!-- Informations Tab -->
                <div x-show="activeTab === 'informations'" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-slate-50/50 border border-slate-100 p-5 rounded-2xl">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Sexe</p>
                            <p class="text-base font-bold text-slate-800 mt-1.5">{{ $patient->sexe === 'M' ? 'Masculin 👨' : 'Féminin 👩' }}</p>
                        </div>
                        <div class="bg-slate-50/50 border border-slate-100 p-5 rounded-2xl">
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Groupe Sanguin</p>
                            <p class="text-base font-bold text-slate-800 mt-1.5">{{ $patient->groupe_sanguin ?? 'Non renseigné 🩸' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Consultations Tab -->
                <div x-show="activeTab === 'consultations'" class="space-y-4">
                    @forelse($patient->consultations as $consultation)
                        <div class="border-l-4 border-indigo-500 pl-5 py-3 hover:bg-slate-50/50 rounded-r-2xl transition">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-sm font-bold text-slate-800">
                                        {{ $consultation->date_consultation->format('d/m/Y') }} — 
                                        <span class="text-indigo-600">Dr. {{ $consultation->medecin->user->name }}</span>
                                    </p>
                                    <p class="text-sm text-slate-600 mt-2">
                                        <strong class="font-bold text-slate-700">Diagnostic :</strong> {{ $consultation->diagnostic ?? 'Non renseigné' }}
                                    </p>
                                    @if($consultation->notes)
                                        <p class="text-xs text-slate-500 mt-1">
                                            <strong class="font-medium text-slate-600">Notes :</strong> {{ Str::limit($consultation->notes, 120) }}
                                        </p>
                                    @endif
                                </div>
                                <a href="{{ route('consultations.show', $consultation) }}" class="text-xs font-bold px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-100 rounded-xl hover:bg-indigo-100 hover:text-indigo-800 transition">
                                    Voir détail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-slate-400">
                            <svg class="w-12 h-12 mx-auto stroke-current mb-3 opacity-60" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-slate-500">Aucune consultation enregistrée</p>
                        </div>
                    @endforelse
                </div>

                <!-- Rendez-vous Tab -->
                <div x-show="activeTab === 'rendez-vous'" class="space-y-4">
                    @forelse($patient->rendezVous->sortByDesc('date') as $rdv)
                        <div class="border border-slate-100 rounded-2xl p-4 flex items-center justify-between hover:bg-slate-50/50 transition">
                            <div>
                                <p class="font-bold text-slate-800">
                                    {{ $rdv->date->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($rdv->heure)->format('H:i') }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    Avec Dr. {{ $rdv->medecin->user->name }}
                                </p>
                                @if($rdv->motif)
                                    <p class="text-xs text-slate-600 mt-0.5 italic">
                                        Motif : {{ $rdv->motif }}
                                    </p>
                                @endif
                            </div>
                            <span class="px-3 py-1 text-[10px] font-bold uppercase rounded-full tracking-wider
                                @if($rdv->statut === 'confirme') bg-emerald-50 text-emerald-700 border border-emerald-200
                                @elseif($rdv->statut === 'annule') bg-rose-50 text-rose-700 border border-rose-200
                                @elseif($rdv->statut === 'termine') bg-slate-100 text-slate-700 border border-slate-200
                                @else bg-indigo-50 text-indigo-700 border border-indigo-200 @endif">
                                {{ $rdv->statut }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-12 text-slate-400">
                            <svg class="w-12 h-12 mx-auto stroke-current mb-3 opacity-60" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-slate-500">Aucun rendez-vous</p>
                        </div>
                    @endforelse
                </div>

                <!-- Antécédents Tab -->
                <div x-show="activeTab === 'antecedents'" class="space-y-4">
                    <p class="text-slate-500 text-center py-12">Antécédents non disponibles pour le moment.</p>
                </div>

                <!-- Ordonnances Tab -->
                <div x-show="activeTab === 'ordonnances'" class="space-y-4">
                    @php
                        $ordonnances = $patient->consultations->filter(fn($c) => $c->medicaments);
                    @endphp
                    @forelse($ordonnances as $consultation)
                        <div class="border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="font-bold text-slate-800">
                                        Ordonnance du {{ $consultation->date_consultation->format('d/m/Y') }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Médecin traitant : Dr. {{ $consultation->medecin->user->name }}
                                    </p>
                                </div>
                                <a href="{{ route('consultations.imprimer', $consultation) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 rounded-xl text-xs font-bold transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    Imprimer PDF
                                </a>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @php
                                    $medicaments = json_decode($consultation->medicaments, true);
                                @endphp
                                @foreach($medicaments as $med)
                                    <div class="text-sm bg-slate-50 border border-slate-100 p-3 rounded-xl flex flex-col justify-between">
                                        <p class="font-bold text-slate-800">{{ $med['nom'] }}</p>
                                        <p class="text-xs text-slate-500 mt-1 font-medium">{{ $med['dosage'] }} — Pendant {{ $med['duree'] }}</p>
                                        @if(!empty($med['instructions']))
                                            <p class="text-xs text-slate-400 mt-1 italic">« {{ $med['instructions'] }} »</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-slate-400">
                            <svg class="w-12 h-12 mx-auto stroke-current mb-3 opacity-60" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 4a2 2 0 00-2-2m2 2a2 2 0 002 2m0 0a2 2 0 01-2 2m2-2h-2m-4-3H9m0 4h3m-3 4h7"/></svg>
                            <p class="text-slate-500">Aucune ordonnance émise</p>
                        </div>
                    @endforelse
                </div>

                <!-- Risque IA evaluation Tab -->
                <div x-show="activeTab === 'risque_ia'" class="space-y-6">
                    <div id="print-report-card" class="bg-gradient-to-br from-indigo-50/20 via-purple-50/10 to-white border border-slate-200/80 rounded-3xl p-6 sm:p-8 shadow-sm">
                        <!-- Heading of evaluation -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-slate-100 pb-6 mb-6 gap-4">
                            <div>
                                <span class="text-xs font-extrabold uppercase tracking-widest text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Assistant IA Clinique ⚡</span>
                                <h2 class="text-2xl font-black text-slate-800 mt-2">Évaluation des Risques Cardiovasculaires</h2>
                                <p class="text-xs text-slate-500 mt-1">Calculateur de score clinique préventif basé sur la pression artérielle et l'évaluation symptomatologique.</p>
                            </div>
                            <button @click="window.print()" class="no-print inline-flex items-center gap-1.5 px-4 py-2.5 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition shadow-md shadow-indigo-600/10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                Imprimer le Rapport
                            </button>
                        </div>

                        <!-- Print header metadata only visible on print -->
                        <div class="hidden print:block mb-6 border border-slate-300 rounded-2xl p-4">
                            <p class="text-lg font-black text-slate-900">Rapport d'Évaluation Clinique IA</p>
                            <div class="grid grid-cols-2 gap-2 mt-2 text-xs">
                                <p><strong>Patient :</strong> {{ $patient->user->name }} (CIN : {{ $patient->cin }})</p>
                                <p><strong>N° Dossier :</strong> {{ $patient->num_dossier }}</p>
                                <p><strong>Âge :</strong> {{ $patient->date_naissance->age }} ans</p>
                                <p><strong>Date d'évaluation :</strong> {{ now()->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        <!-- The Grid containing Inputs on Left & Gauge on Right -->
                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 print-grid">
                            
                            <!-- Left inputs card (Col span 2) -->
                            <div class="xl:col-span-2 space-y-6 no-print print-full">
                                <!-- Pression Artérielle Inputs -->
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide mb-3">1. Pression Artérielle</h3>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="bg-slate-50 border border-slate-200/60 p-4 rounded-2xl">
                                            <label class="block text-xs font-semibold text-slate-500 mb-1.5">Systolique (mmHg)</label>
                                            <div class="flex items-center gap-3">
                                                <input type="number" x-model.number="systolic" class="w-20 px-3 py-1.5 text-sm font-bold border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/20 text-slate-800" min="60" max="250" />
                                                <input type="range" x-model.number="systolic" min="80" max="200" class="flex-1 accent-indigo-600" />
                                            </div>
                                        </div>

                                        <div class="bg-slate-50 border border-slate-200/60 p-4 rounded-2xl">
                                            <label class="block text-xs font-semibold text-slate-500 mb-1.5">Diastolique (mmHg)</label>
                                            <div class="flex items-center gap-3">
                                                <input type="number" x-model.number="diastolic" class="w-20 px-3 py-1.5 text-sm font-bold border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500/20 text-slate-800" min="40" max="150" />
                                                <input type="range" x-model.number="diastolic" min="50" max="130" class="flex-1 accent-indigo-600" />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Checklist Symptoms -->
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide mb-3">2. Symptômes Cliniques Observés</h3>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <button @click="pain = !pain" :class="pain ? 'bg-indigo-50 border-indigo-300 ring-2 ring-indigo-500/20 text-indigo-900' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Douleurs Thoraciques</span>
                                            <span x-show="pain" class="text-indigo-600 text-base">✓</span>
                                        </button>
                                        
                                        <button @click="dyspnea = !dyspnea" :class="dyspnea ? 'bg-indigo-50 border-indigo-300 ring-2 ring-indigo-500/20 text-indigo-900' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Dyspnée (Essoufflement)</span>
                                            <span x-show="dyspnea" class="text-indigo-600 text-base">✓</span>
                                        </button>

                                        <button @click="dizziness = !dizziness" :class="dizziness ? 'bg-indigo-50 border-indigo-300 ring-2 ring-indigo-500/20 text-indigo-900' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Vertiges ou Malaises</span>
                                            <span x-show="dizziness" class="text-indigo-600 text-base">✓</span>
                                        </button>

                                        <button @click="palpitations = !palpitations" :class="palpitations ? 'bg-indigo-50 border-indigo-300 ring-2 ring-indigo-500/20 text-indigo-900' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Palpitations</span>
                                            <span x-show="palpitations" class="text-indigo-600 text-base">✓</span>
                                        </button>

                                        <button @click="fatigue = !fatigue" :class="fatigue ? 'bg-indigo-50 border-indigo-300 ring-2 ring-indigo-500/20 text-indigo-900' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Fatigue Extrême inexplicable</span>
                                            <span x-show="fatigue" class="text-indigo-600 text-base">✓</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Risk Factors -->
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide mb-3">3. Antécédents et Facteurs de Risque</h3>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <button @click="diabetes = !diabetes" :class="diabetes ? 'bg-amber-50 border-amber-300 ring-2 ring-amber-500/20 text-amber-950' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Diabète Clinique</span>
                                            <span x-show="diabetes" class="text-amber-600 text-base">✓</span>
                                        </button>

                                        <button @click="smoking = !smoking" :class="smoking ? 'bg-amber-50 border-amber-300 ring-2 ring-amber-500/20 text-amber-950' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Consommation de Tabac</span>
                                            <span x-show="smoking" class="text-amber-600 text-base">✓</span>
                                        </button>

                                        <button @click="obesity = !obesity" :class="obesity ? 'bg-amber-50 border-amber-300 ring-2 ring-amber-500/20 text-amber-950' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Obésité / Surcharge pondérale</span>
                                            <span x-show="obesity" class="text-amber-600 text-base">✓</span>
                                        </button>

                                        <button @click="sedentary = !sedentary" :class="sedentary ? 'bg-amber-50 border-amber-300 ring-2 ring-amber-500/20 text-amber-950' : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600'" class="flex items-center justify-between px-4 py-3 rounded-2xl border text-left text-xs font-bold transition-all">
                                            <span>Sédentarité</span>
                                            <span x-show="sedentary" class="text-amber-600 text-base">✓</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Right visual panel: The dynamic circular gauge & results -->
                            <div class="bg-slate-50/80 border border-slate-100 rounded-3xl p-6 flex flex-col items-center justify-center text-center relative print-full">
                                <h4 class="text-xs font-extrabold uppercase tracking-widest text-slate-400 mb-6">Score Global Calculé</h4>

                                <!-- SVG Circular progress ring -->
                                <div class="relative w-44 h-44 flex items-center justify-center">
                                    <svg class="w-full h-full transform -rotate-90">
                                        <!-- Background circle track -->
                                        <circle cx="88" cy="88" r="74" stroke="#f1f5f9" stroke-width="12" fill="transparent" />
                                        <!-- Animated path with stroke dash offset -->
                                        <circle cx="88" cy="88" r="74" 
                                                :stroke="level.barColor" 
                                                stroke-width="12" 
                                                fill="transparent"
                                                stroke-linecap="round"
                                                :stroke-dasharray="2 * Math.PI * 74"
                                                :stroke-dashoffset="(2 * Math.PI * 74) - (score / 10) * (2 * Math.PI * 74)"
                                                class="transition-all duration-700 ease-out" />
                                    </svg>
                                    <!-- Inner score text inside the circle -->
                                    <div class="absolute flex flex-col items-center">
                                        <span x-text="score.toFixed(1)" class="text-4xl font-black text-slate-800 tracking-tighter">0.0</span>
                                        <span class="text-[10px] text-slate-400 uppercase tracking-widest font-bold">Sur 10</span>
                                    </div>
                                </div>

                                <!-- Dynamic Level Indicator Badge -->
                                <div class="mt-6">
                                    <span x-text="'Risque ' + level.name" 
                                          class="px-4 py-1.5 rounded-full text-xs font-extrabold tracking-wider border uppercase transition-all duration-300"
                                          :class="level.color">
                                    </span>
                                </div>

                                <!-- Description of computed level -->
                                <p x-text="level.desc" class="text-xs text-slate-500 mt-4 leading-relaxed px-2 font-medium"></p>
                            </div>
                        </div>

                        <!-- Recommendations segment showing live -->
                        <div class="mt-8 border-t border-slate-100 pt-6">
                            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wide mb-4">Recommandations Cliniques Proposées</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="bg-indigo-50/20 border border-indigo-100/50 p-5 rounded-2xl flex flex-col justify-between">
                                    <ul class="space-y-3">
                                        <template x-for="(rec, index) in recommendations" :key="index">
                                            <li class="text-xs font-semibold text-slate-700 flex items-start gap-2">
                                                <span class="text-indigo-600 font-bold mt-0.5">•</span>
                                                <span x-text="rec"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>

                                <!-- Physician notes for customization -->
                                <div class="no-print bg-slate-50 border border-slate-200/60 p-5 rounded-2xl">
                                    <label class="block text-xs font-bold text-slate-600 mb-2">Observations médicales complémentaires :</label>
                                    <textarea x-model="clinicalNotes" class="w-full h-24 p-3 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 text-slate-700 leading-relaxed" placeholder="Saisir des notes spécifiques, des contre-indications, ou des directives d'examens supplémentaires..."></textarea>
                                </div>
                                
                                <!-- Printable notes display (only shows when printing) -->
                                <div class="hidden print:block bg-white border border-slate-300 p-4 rounded-xl mt-4">
                                    <p class="text-xs font-bold text-slate-900">Observations Médicales :</p>
                                    <p x-text="clinicalNotes || 'Aucune note additionnelle rédigée par le clinicien.'" class="text-xs text-slate-700 mt-2 leading-relaxed whitespace-pre-wrap italic"></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
