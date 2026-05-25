<div x-show="formError" x-cloak class="rounded-xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800" x-text="formError"></div>

@if($errors->any())
    <div class="rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label class="text-sm font-semibold text-slate-700">Médecin</label>
    <select name="medecin_id" x-model="medecinId" @change="loadAvailableDates()" class="w-full mt-2 px-4 py-3 border border-slate-200 rounded-2xl" required>
        <option value="">— Choisir un médecin —</option>
        @foreach($medecins as $medecin)
            <option value="{{ $medecin->id }}" @selected(old('medecin_id') == $medecin->id)>
                Dr. {{ $medecin->user->name ?? 'Médecin' }} — {{ $medecin->specialite }}
            </option>
        @endforeach
    </select>
</div>

<div class="p-4 bg-slate-50 rounded-xl">
    <p class="text-sm text-slate-500">Connecté : <strong>{{ auth()->user()->name }}</strong></p>
</div>

<input type="hidden" name="nom" value="{{ explode(' ', auth()->user()->name)[0] ?? auth()->user()->name }}">
<input type="hidden" name="prenom" value="{{ explode(' ', auth()->user()->name, 2)[1] ?? '' }}">
<input type="hidden" name="telephone" value="{{ $currentPatient->telephone ?? '' }}">
<input type="hidden" name="adresse" value="{{ $currentPatient->adresse ?? '' }}">
<input type="hidden" name="cin" value="{{ $currentPatient->cin ?? '' }}">

@include('rendez-vous.partials.booking-calendar')

<div>
    <label class="text-sm font-semibold text-slate-700">Motif (optionnel)</label>
    <input type="text" name="service" value="{{ old('service') }}" placeholder="Ex. Consultation générale" class="w-full mt-2 px-4 py-3 border border-slate-200 rounded-2xl">
</div>

<div class="flex justify-between pt-4 border-t">
    <a href="{{ route('welcome') }}" class="px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-semibold">Retour</a>
    <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700">Confirmer le RDV</button>
</div>
