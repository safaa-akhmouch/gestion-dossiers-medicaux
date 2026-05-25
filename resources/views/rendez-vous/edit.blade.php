@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>

<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">
        <div class="bg-blue-600 p-8 text-white">
            <h2 class="text-3xl font-bold uppercase tracking-wide">Modifier le rendez-vous</h2>
            <p class="text-blue-100 mt-2">Mettez à jour les informations du rendez-vous</p>
        </div>

        @php
            $formAction = auth()->user()->role === 'patient'
                ? route('rendez-vous.mine.update', ['rendezVous' => $rendezVous->id])
                : route('rendez-vous.update', ['rendezVous' => $rendezVous->id]);
        @endphp
        <form action="{{ $formAction }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Médecin</label>
                    <select name="medecin_id" required class="p-4 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        @foreach($medecins as $medecin)
                            <option value="{{ $medecin->id }}" {{ old('medecin_id', $rendezVous->medecin_id) == $medecin->id ? 'selected' : '' }}>
                                Dr. {{ $medecin->user ? $medecin->user->name : 'Médecin #' . $medecin->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Patient</label>
                    <select name="patient_id" required class="p-4 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}" {{ old('patient_id', $rendezVous->patient_id) == $patient->id ? 'selected' : '' }}>
                                {{ $patient->user ? $patient->user->name : 'Patient #' . $patient->id }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-4">
                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Date</label>
                    <input type="date" name="date" value="{{ old('date', $rendezVous->date->format('Y-m-d')) }}" required class="p-4 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="flex flex-col">
                    <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Heure</label>
                    <input type="time" name="heure" value="{{ old('heure', is_object($rendezVous->heure) ? $rendezVous->heure->format('H:i') : $rendezVous->heure) }}" required class="p-4 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <div class="flex flex-col mt-4">
                <label class="text-sm font-bold text-gray-700 mb-2 uppercase">Motif</label>
                <textarea name="motif" rows="4" class="p-4 bg-gray-50 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">{{ old('motif', $rendezVous->motif) }}</textarea>
            </div>

            @php
                $backLink = auth()->user()->role === 'patient' 
                    ? route('rendez-vous.mine') 
                    : route('rendez-vous.index');
            @endphp
            <div class="pt-8 flex items-center justify-between border-t border-gray-100 mt-6">
                <a href="{{ $backLink }}" class="px-8 py-3 bg-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-300 transition">
                    Retour
                </a>
                <button type="submit" class="px-12 py-4 bg-blue-600 text-white font-black rounded-xl hover:bg-blue-700 shadow-lg transform active:scale-95 transition-all uppercase tracking-widest">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
