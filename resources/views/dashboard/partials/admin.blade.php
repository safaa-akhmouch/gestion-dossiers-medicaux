{{-- RÔLE 1/3 : ADMIN — Vue dashboard --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
    <div class="bg-white border border-slate-100 p-8 rounded-[30px] hover:shadow-xl hover:-translate-y-2 transition-all duration-300 hover:border-blue-300">
        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center border border-blue-100 mb-6">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </div>
        <p class="text-slate-400 text-xs font-black uppercase tracking-[3px] mb-2">Patients</p>
        <p class="text-4xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['total_patients']) }}</p>
    </div>

    <div class="bg-gradient-to-br from-sky-500 to-blue-600 text-white p-8 rounded-[30px] shadow-xl shadow-blue-500/20">
        <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/20 mb-6">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </div>
        <p class="text-white/70 text-xs font-black uppercase tracking-[3px] mb-2">RDV Aujourd'hui</p>
        <p class="text-4xl font-black tracking-tighter">{{ $stats['rendez_vous_aujourd_hui'] }}</p>
    </div>

    <div class="bg-white border border-slate-100 p-8 rounded-[30px] hover:shadow-xl hover:-translate-y-2 transition-all duration-300 hover:border-purple-300">
        <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center border border-purple-100 mb-6">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        </div>
        <p class="text-slate-400 text-xs font-black uppercase tracking-[3px] mb-2">Consultations / Mois</p>
        <p class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['consultations_ce_mois'] }}</p>
    </div>

    <div class="bg-white border border-slate-100 p-8 rounded-[30px] hover:shadow-xl hover:-translate-y-2 transition-all duration-300 hover:border-emerald-300">
        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center border border-emerald-100 mb-6">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
        </div>
        <p class="text-slate-400 text-xs font-black uppercase tracking-[3px] mb-2">Ordonnances</p>
        <p class="text-4xl font-black text-slate-800 tracking-tighter">{{ $stats['ordonnances_actives'] }}</p>
    </div>
</div>
