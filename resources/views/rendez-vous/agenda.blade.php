@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Agenda des rendez-vous</h1>
            <p class="text-slate-600 mt-1">Visualisez les rendez-vous planifiés par date et par médecin.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:auto-cols-max">
            <div class="rounded-2xl bg-slate-100 p-4">
                <p class="text-sm text-slate-500">Total</p>
                <p class="text-2xl font-bold text-slate-900">{{ $appointments->count() }}</p>
            </div>
            <div class="rounded-2xl bg-slate-100 p-4">
                <p class="text-sm text-slate-500">Prochains jours</p>
                <p class="text-2xl font-bold text-slate-900">{{ $appointments->pluck('date')->unique()->count() }}</p>
            </div>
        </div>
    </div>

    @if($appointments->isEmpty())
        <div class="rounded-3xl bg-white shadow p-8 text-center">
            <p class="text-lg font-semibold text-slate-900">Aucun rendez-vous planifié pour le moment.</p>
            <p class="text-slate-500 mt-2">Créez un rendez-vous depuis la section Rendez-vous pour commencer à organiser votre agenda.</p>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-2">
            @foreach($appointments->groupBy('date') as $date => $dayAppointments)
                <div class="rounded-3xl bg-white shadow p-6 overflow-hidden">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l') }}</p>
                            <h2 class="text-xl font-bold text-slate-900">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('d F Y') }}</h2>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">{{ $dayAppointments->count() }} RDV</span>
                    </div>

                    <div class="space-y-4">
                        @foreach($dayAppointments as $appointment)
                            <div class="rounded-3xl border border-slate-200 p-4 bg-slate-50">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">{{ optional($appointment->patient->user)->name ?? 'Patient inconnu' }}</p>
                                        <p class="text-xs text-slate-500">Dr. {{ optional($appointment->medecin->user)->name ?? 'Médecin inconnu' }}</p>
                                    </div>
                                    <span class="text-sm font-bold text-slate-700">{{ optional($appointment->heure)->format('H:i') }}</span>
                                </div>
                                <p class="mt-3 text-sm text-slate-600">{{ $appointment->motif ?? 'Pas de motif précisé' }}</p>
                                <div class="mt-3 flex items-center justify-between text-xs uppercase tracking-[0.25em]">
                                    <span class="rounded-full px-2 py-1 font-semibold {{ $appointment->statut === 'confirme' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">{{ $appointment->statut }}</span>
                                    <span class="text-slate-400">ID #{{ $appointment->id }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
