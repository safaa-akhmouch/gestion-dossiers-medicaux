@extends('layouts.public')

@section('title', 'Prendre un rendez-vous — ' . config('clinic.name'))

@php
    $defaultTab = ($errors->has('email') || $errors->has('password')) ? 'login' : request('tab', old('_tab', 'register'));
@endphp

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10" x-data="rdvBooking()" x-init="tab = @json($defaultTab)">
    <div class="bg-white shadow-xl rounded-3xl overflow-hidden border border-slate-200">
        <div class="grid md:grid-cols-5">
            <div class="md:col-span-2 bg-[#002147] text-white p-8">
                <h1 class="text-2xl font-black">Prendre un rendez-vous</h1>
                <p class="text-blue-200 text-sm mt-2">Choisissez une date disponible sur le calendrier, puis un créneau horaire.</p>
                <div class="mt-8 space-y-4 text-sm">
                    <div class="flex gap-3">
                        <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center shrink-0">📍</span>
                        <p class="text-blue-100 leading-relaxed">{{ config('clinic.address') }}</p>
                    </div>
                    <p class="text-blue-200">{{ config('clinic.phone') }}</p>
                    <img src="{{ asset(config('clinic.image')) }}" alt="{{ config('clinic.name') }}" class="rounded-2xl w-full h-40 object-cover border border-white/20 mt-4">
                </div>
            </div>

            <div class="md:col-span-3 p-8">
                @if(session('status'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">{{ session('status') }}</div>
                @endif

                @if(auth()->check() && auth()->user()->role === \App\Models\User::ROLE_PATIENT && ! $currentPatient)
                    <div class="rounded-xl bg-amber-50 border border-amber-200 p-6 text-sm text-amber-900">
                        <p class="font-bold">Profil patient incomplet</p>
                        <p class="mt-2">Votre compte est connecté mais le dossier patient est manquant. Contactez la clinique ou utilisez un autre compte.</p>
                        <form action="{{ route('logout') }}" method="POST" class="mt-4">
                            @csrf
                            <button type="submit" class="text-blue-600 font-semibold hover:underline">Se déconnecter</button>
                        </form>
                    </div>
                @elseif(auth()->check() && auth()->user()->role === \App\Models\User::ROLE_PATIENT && $currentPatient)
                    <form action="{{ route('rendez-vous.public.store') }}" method="POST" class="space-y-6" @submit="beforeSubmit">
                        @csrf
                        @include('rendez-vous.partials.create-public-patient-logged-in')
                    </form>
                @else
                    <div class="flex flex-col sm:flex-row gap-3 p-1 bg-slate-100 rounded-2xl mb-6">
                        <button type="button" @click="tab = 'login'"
                            :class="tab === 'login' ? 'bg-white text-blue-700 shadow font-bold' : 'text-slate-600'"
                            class="flex-1 py-3 px-4 rounded-xl text-sm transition">
                            J'ai déjà un compte — Se connecter
                        </button>
                        <button type="button" @click="tab = 'register'"
                            :class="tab === 'register' ? 'bg-white text-blue-700 shadow font-bold' : 'text-slate-600'"
                            class="flex-1 py-3 px-4 rounded-xl text-sm transition">
                            Nouveau patient — S'inscrire
                        </button>
                    </div>

                    <div x-show="tab === 'login'" x-cloak class="p-6 rounded-2xl border-2 border-blue-200 bg-blue-50/50 space-y-4">
                        <h3 class="font-bold text-[#002147] text-lg">Connexion patient</h3>
                        <p class="text-sm text-slate-600">Connectez-vous avec votre e-mail et mot de passe pour prendre un rendez-vous.</p>

                        @if($errors->has('email') || $errors->has('password'))
                            <div class="rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700 space-y-1">
                                @foreach($errors->get('email', []) as $msg)<p>{{ $msg }}</p>@endforeach
                                @foreach($errors->get('password', []) as $msg)<p>{{ $msg }}</p>@endforeach
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="redirect_to" value="{{ url('/prendre-rdv') }}">
                            <div>
                                <label class="text-sm font-semibold text-slate-700">E-mail</label>
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                    class="w-full mt-1 px-4 py-3 bg-white border border-slate-200 rounded-xl" placeholder="votre@email.com">
                            </div>
                            <div>
                                <label class="text-sm font-semibold text-slate-700">Mot de passe</label>
                                <input type="password" name="password" required
                                    class="w-full mt-1 px-4 py-3 bg-white border border-slate-200 rounded-xl" placeholder="Mot de passe">
                            </div>
                            <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700">
                                Se connecter
                            </button>
                        </form>
                        <p class="text-center text-sm">
                            <a href="{{ route('login', ['redirect_to' => url('/prendre-rdv')]) }}" class="text-blue-600 font-semibold hover:underline">Espace Pro (retour ici après login)</a>
                        </p>
                    </div>

                    <form x-show="tab === 'register'" x-cloak action="{{ route('rendez-vous.public.store') }}" method="POST" class="space-y-6" @submit="beforeSubmit">
                        @csrf
                        <div x-show="formError" class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800" x-text="formError"></div>

                        @if($errors->any() && ! $errors->has('email') && ! $errors->has('password'))
                            <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                                <p class="font-bold mb-2">Veuillez corriger les erreurs suivantes :</p>
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">{{ session('error') }}</div>
                        @endif

                        @include('rendez-vous.partials.create-public-register')
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function rdvBooking() {
    return {
        tab: @json($defaultTab),
        medecinId: '{{ old('medecin_id') }}',
        selectedDate: '{{ old('date') }}',
        selectedHeure: '{{ old('heure') }}',
        availableDates: [],
        times: [],
        loadingDates: false,
        loadingTimes: false,
        formError: '',
        viewYear: new Date().getFullYear(),
        viewMonth: new Date().getMonth(),

        beforeSubmit(event) {
            this.formError = '';
            if (!this.medecinId) {
                event.preventDefault();
                this.formError = 'Veuillez choisir un médecin.';
                return;
            }
            if (!this.selectedDate) {
                event.preventDefault();
                this.formError = 'Veuillez choisir une date disponible dans le calendrier.';
                return;
            }
            if (!this.selectedHeure) {
                event.preventDefault();
                this.formError = 'Veuillez choisir une heure disponible.';
                return;
            }
        },

        get monthLabel() {
            return new Date(this.viewYear, this.viewMonth).toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });
        },

        get calendarCells() {
            const first = new Date(this.viewYear, this.viewMonth, 1);
            const startPad = (first.getDay() + 6) % 7;
            const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
            const cells = [];
            const todayStr = new Date().toISOString().slice(0, 10);

            for (let i = 0; i < startPad; i++) {
                cells.push({ key: 'pad-' + i, day: null, date: null, available: false });
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const date = `${this.viewYear}-${String(this.viewMonth + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                const isPast = date < todayStr;
                const isAvailable = !isPast && this.availableDates.includes(date);
                cells.push({ key: date, day: d, date, available: isAvailable });
            }

            return cells;
        },

        init() {
            if (this.medecinId) {
                this.loadAvailableDates();
            }
            if (this.selectedDate && this.medecinId) {
                this.loadTimes();
            }
        },

        async loadAvailableDates() {
            this.availableDates = [];
            this.selectedDate = '';
            this.selectedHeure = '';
            this.times = [];
            if (!this.medecinId) return;

            this.loadingDates = true;
            try {
                const res = await fetch(`{{ route('rendez-vous.available-dates') }}?medecin_id=${this.medecinId}`);
                const data = await res.json();
                this.availableDates = data.available || [];
            } finally {
                this.loadingDates = false;
            }
        },

        async selectDate(date) {
            if (!this.availableDates.includes(date)) return;
            this.selectedDate = date;
            this.selectedHeure = '';
            await this.loadTimes();
        },

        async loadTimes() {
            this.times = [];
            if (!this.medecinId || !this.selectedDate) return;

            this.loadingTimes = true;
            try {
                const res = await fetch(`{{ route('rendez-vous.public.available-times') }}?medecin_id=${this.medecinId}&date=${this.selectedDate}`);
                const data = await res.json();
                this.times = data.times || [];
            } finally {
                this.loadingTimes = false;
            }
        },

        prevMonth() {
            if (this.viewMonth === 0) {
                this.viewMonth = 11;
                this.viewYear--;
            } else {
                this.viewMonth--;
            }
        },

        nextMonth() {
            if (this.viewMonth === 11) {
                this.viewMonth = 0;
                this.viewYear++;
            } else {
                this.viewMonth++;
            }
        },

        formatDateFr(iso) {
            if (!iso) return '';
            const [y, m, d] = iso.split('-');
            return `${d}/${m}/${y}`;
        },
    };
}
</script>
@endsection
