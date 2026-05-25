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

<div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100">
    <p class="font-bold text-[#002147]">Créer votre compte patient</p>
    <p class="text-sm text-slate-600 mt-1">Mot de passe minimum 8 caractères, puis choisissez votre créneau.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <input type="text" name="nom" value="{{ old('nom') }}" placeholder="Nom" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl" required>
    <input type="text" name="prenom" value="{{ old('prenom') }}" placeholder="Prénom" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl" required>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <input type="tel" name="telephone" value="{{ old('telephone') }}" placeholder="Téléphone" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl" required>
    <input type="text" name="cin" value="{{ old('cin') }}" placeholder="CIN" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl" required>
</div>
<input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Adresse" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl" required>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl" required>
    <input type="password" name="password" placeholder="Mot de passe" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl" required>
</div>
<input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl" required>

@include('rendez-vous.partials.booking-calendar')

<div>
    <label class="text-sm font-semibold text-slate-700">Motif (optionnel)</label>
    <input type="text" name="service" value="{{ old('service') }}" placeholder="Ex. Consultation générale" class="w-full mt-2 px-4 py-3 border border-slate-200 rounded-2xl">
</div>

<div class="flex justify-between pt-4 border-t">
    <a href="{{ route('welcome') }}" class="px-6 py-3 bg-slate-100 text-slate-700 rounded-xl font-semibold">Retour</a>
    <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700">Confirmer le RDV</button>
</div>
