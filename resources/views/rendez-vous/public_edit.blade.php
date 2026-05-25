@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="bg-blue-600 p-8 text-white">
            <h2 class="text-3xl font-bold uppercase tracking-wide">Gérer mon rendez-vous</h2>
            <p class="text-blue-100 mt-2">Modifiez ou annulez votre rendez-vous pris en ligne</p>
        </div>

        <div class="p-8">
            @if(session('success'))
                <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-4 text-green-800">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-800">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-800">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                <div>
                    <p class="text-sm text-slate-500">Patient</p>
                    <p class="font-semibold text-lg">{{ $rdv->patient && $rdv->patient->user ? $rdv->patient->user->name : 'Patient' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Médecin</p>
                    <p class="font-semibold text-lg">{{ $rdv->medecin && $rdv->medecin->user ? $rdv->medecin->user->name : 'Médecin' }}</p>
                </div>
            </div>

            <form action="{{ route('rendez-vous.public.update', $rdv->manage_token) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col">
                        <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Date</label>
                        <input type="date" name="date" value="{{ old('date', $rdv->date->toDateString()) }}" min="{{ today()->toDateString() }}" class="p-4 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                    <div class="flex flex-col">
                        <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Heure</label>
                        <input type="time" name="heure" value="{{ old('heure', $rdv->heure instanceof \Carbon\Carbon ? $rdv->heure->format('H:i') : $rdv->heure) }}" class="p-4 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                </div>

                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Motif</label>
                    <textarea name="motif" rows="4" class="p-4 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">{{ old('motif', $rdv->motif) }}</textarea>
                </div>

                <div class="pt-6 flex items-center justify-between border-t border-gray-100 mt-6">
                    <a href="{{ route('welcome') }}" class="px-8 py-3 bg-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-300 transition">Retour</a>
                    <div class="flex items-center gap-3">
                        <button type="submit" class="px-8 py-3 bg-blue-600 text-white font-black rounded-xl hover:bg-blue-700 uppercase">Enregistrer</button>
                        <form action="{{ route('rendez-vous.public.destroy', $rdv->manage_token) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment annuler ce rendez-vous ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-6 py-3 bg-red-600 text-white rounded-xl">Annuler le RDV</button>
                        </form>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
