@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50/50 py-4">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Gestion du Planning</h1>
                <p class="text-slate-500 mt-2 text-sm">Gérez les rendez-vous de la clinique, confirmez les créneaux et suivez l'état des consultations en temps réel.</p>
            </div>
            <a href="{{ route('rendez-vous.create') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-600/20 hover:shadow-indigo-600/30 transform hover:-translate-y-0.5 active:translate-y-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Nouveau Rendez-vous
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-800 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-4 text-rose-800 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium text-sm">{{ session('error') }}</span>
            </div>
        @endif

        @if($appointments->isEmpty())
            <div class="rounded-3xl bg-white shadow-sm border border-slate-200 p-16 text-center max-w-xl mx-auto mt-10">
                <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-xl font-bold text-slate-800">Aucun rendez-vous planifié</p>
                <p class="text-slate-500 mt-2 text-sm leading-relaxed">Il n'y a pas de consultations à venir aujourd'hui ou dans les prochains jours.</p>
                <a href="{{ route('rendez-vous.create') }}" class="inline-flex items-center gap-2 mt-6 px-5 py-2.5 rounded-xl bg-slate-900 text-white font-bold hover:bg-slate-800 transition">
                    Créer un rendez-vous
                </a>
            </div>
        @else
            <!-- Appointment Grid/List -->
            <div class="space-y-4">
                @foreach($appointments as $rdv)
                    <div x-data="{ 
                        statut: '{{ $rdv->statut }}',
                        loading: false,
                        cardFaded: false,
                        updateStatut(newStatut) {
                            this.loading = true;
                            fetch('{{ route('rendez-vous.changerStatut', ['rendezVous' => $rdv->id]) }}', {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ statut: newStatut })
                            })
                            .then(res => {
                                if (!res.ok) throw new Error('Network error');
                                return res.json();
                            })
                            .then(data => {
                                this.statut = data.statut;
                                this.loading = false;
                                // If status changed to termine or annule, fade out the card since index only shows active ones
                                if(newStatut === 'termine' || newStatut === 'annule') {
                                    this.cardFaded = true;
                                }
                            })
                            .catch(err => {
                                console.error(err);
                                alert('Erreur lors du changement de statut');
                                this.loading = false;
                            });
                        }
                    }" 
                    x-show="!cardFaded"
                    x-transition:leave="transition ease-in duration-300"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="group relative bg-white border border-slate-200/80 rounded-3xl p-6 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col lg:flex-row lg:items-center justify-between gap-6"
                    :class="{'opacity-75': loading}">
                        
                        <!-- Main Left Body (Date + Patient + Doctor) -->
                        <div class="flex items-start sm:items-center gap-5 flex-1">
                            <!-- Beautiful Calendar Block -->
                            <div class="flex-shrink-0 w-20 h-20 bg-indigo-50 border border-indigo-100 rounded-2xl flex flex-col items-center justify-center p-2 text-center group-hover:bg-indigo-600 transition-colors duration-300">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-indigo-500 group-hover:text-indigo-200 transition-colors duration-300">
                                    {{ $rdv->date_heure->translatedFormat('M') }}
                                </span>
                                <span class="text-2xl font-black text-indigo-900 group-hover:text-white transition-colors duration-300">
                                    {{ $rdv->date_heure->format('d') }}
                                </span>
                                <span class="text-xs font-bold text-indigo-600 group-hover:text-indigo-100 transition-colors duration-300">
                                    {{ $rdv->date_heure->format('H:i') }}
                                </span>
                            </div>

                            <!-- Info Wrapper -->
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-bold text-slate-800 group-hover:text-indigo-950 transition-colors">
                                        {{ $rdv->patient && $rdv->patient->user ? $rdv->patient->user->name : 'Patient Public' }}
                                    </h3>
                                    @if($rdv->patient)
                                        <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">
                                            {{ $rdv->patient->cin }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 flex items-center gap-1.5 font-medium">
                                    <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Avec Dr. {{ $rdv->medecin && $rdv->medecin->user ? $rdv->medecin->user->name : 'Médecin non assigné' }}
                                </p>
                                @if($rdv->motif)
                                    <p class="text-sm text-slate-600 line-clamp-1 italic font-light pt-1">
                                        « {{ $rdv->motif }} »
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Right Control Panel (Status + Edit / Delete Actions) -->
                        <div class="flex flex-wrap items-center gap-4 border-t lg:border-t-0 pt-4 lg:pt-0 border-slate-100 justify-between lg:justify-end">
                            
                            <!-- Dynamic Status Dropdown -->
                            <div class="relative flex items-center gap-2">
                                <span class="text-xs text-slate-400 font-semibold hidden sm:inline">Statut :</span>
                                <div class="relative">
                                    <select 
                                        @change="updateStatut($event.target.value)" 
                                        :disabled="loading"
                                        class="appearance-none pl-3 pr-8 py-2 rounded-xl text-xs font-bold border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 bg-white transition cursor-pointer text-slate-800"
                                        :class="{
                                            'bg-sky-50 text-sky-700 border-sky-200': statut === 'planifie',
                                            'bg-emerald-50 text-emerald-700 border-emerald-200': statut === 'confirme',
                                            'bg-slate-100 text-slate-700 border-slate-300': statut === 'termine',
                                            'bg-rose-50 text-rose-700 border-rose-200': statut === 'annule'
                                        }">
                                        <option value="planifie" :selected="statut === 'planifie'">Planifié 📅</option>
                                        <option value="confirme" :selected="statut === 'confirme'">Confirmé ✅</option>
                                        <option value="termine" :selected="statut === 'termine'">Terminé 🏁</option>
                                        <option value="annule" :selected="statut === 'annule'">Annulé ❌</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-slate-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                                    </div>
                                </div>

                                <!-- Loading Indicator -->
                                <span x-show="loading" class="animate-spin rounded-full h-4 w-4 border-2 border-indigo-500 border-t-transparent absolute -right-6"></span>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2">
                                <a href="{{ route('rendez-vous.edit', ['rendezVous' => $rdv->id]) }}" class="inline-flex items-center justify-center p-2.5 rounded-xl bg-slate-50 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200 transition" title="Modifier le rendez-vous">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>

                                <form action="{{ route('rendez-vous.destroy', ['rendezVous' => $rdv->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Voulez-vous vraiment supprimer définitivement ce rendez-vous ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center p-2.5 rounded-xl bg-slate-50 text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 transition" title="Supprimer le rendez-vous">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
