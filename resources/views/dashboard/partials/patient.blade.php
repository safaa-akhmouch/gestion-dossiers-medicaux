{{-- RÔLE 3/3 : PATIENT — Vue dashboard --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <a href="{{ route('consultations.mine') }}" class="block bg-white border border-slate-100 p-8 rounded-[30px] hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center border border-blue-100 mb-6">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        </div>
        <p class="text-slate-400 text-xs font-black uppercase tracking-[3px] mb-2">Mes consultations</p>
        <p class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['consultations_total'] }}</p>
        <p class="text-xs text-blue-600 font-semibold mt-3">Voir l'historique →</p>
    </a>

    <div class="bg-gradient-to-br from-sky-500 to-blue-600 text-white p-8 rounded-[30px] shadow-xl shadow-blue-500/20">
        <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/20 mb-6">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </div>
        <p class="text-white/70 text-xs font-black uppercase tracking-[3px] mb-2">Rendez-vous</p>
        <p class="text-4xl font-black tracking-tighter">{{ $stats['rendez_vous_total'] }}</p>
    </div>

    <div class="bg-white border border-slate-100 p-8 rounded-[30px] hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center border border-emerald-100 mb-6">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
        </div>
        <p class="text-slate-400 text-xs font-black uppercase tracking-[3px] mb-2">Ordonnances</p>
        <p class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['ordonnances_actives'] }}</p>
    </div>
</div>

@if(isset($stats['prochain_rdv']) && $stats['prochain_rdv'])
    <div class="bg-white border border-blue-100 p-6 rounded-[20px] flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Prochain rendez-vous</p>
                <p class="text-xl font-black text-slate-800">{{ $stats['prochain_rdv']->date_heure->format('d/m/Y à H:i') }}</p>
                <p class="text-sm text-slate-500">{{ $stats['prochain_rdv']->motif ?? 'Consultation' }}</p>
            </div>
        </div>
        <a href="{{ route('rendez-vous.mine') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition">
            Voir mes rendez-vous
        </a>
    </div>
@endif
