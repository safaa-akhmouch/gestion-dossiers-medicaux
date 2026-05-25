<div class="border border-slate-200 rounded-2xl p-4" :class="{ 'opacity-50 pointer-events-none': !medecinId }">
    <div class="flex items-center justify-between mb-4">
        <label class="text-sm font-semibold text-slate-700">Calendrier — dates disponibles</label>
        <div class="flex gap-2">
            <button type="button" @click="prevMonth()" class="px-3 py-1 rounded-lg bg-slate-100 text-sm font-bold hover:bg-slate-200">‹</button>
            <span class="text-sm font-bold text-slate-800 min-w-[140px] text-center" x-text="monthLabel"></span>
            <button type="button" @click="nextMonth()" class="px-3 py-1 rounded-lg bg-slate-100 text-sm font-bold hover:bg-slate-200">›</button>
        </div>
    </div>

    <p x-show="!medecinId" class="text-sm text-slate-500 mb-3">Sélectionnez d'abord un médecin.</p>
    <p x-show="medecinId && loadingDates" class="text-sm text-blue-600 mb-3">Chargement des disponibilités…</p>

    <div class="grid grid-cols-7 gap-1 text-center text-xs font-bold text-slate-400 mb-2">
        <span>Lun</span><span>Mar</span><span>Mer</span><span>Jeu</span><span>Ven</span><span>Sam</span><span>Dim</span>
    </div>

    <div class="grid grid-cols-7 gap-1">
        <template x-for="cell in calendarCells" :key="cell.key">
            <button
                type="button"
                x-show="cell.day"
                @click="selectDate(cell.date)"
                :disabled="!cell.available"
                :class="{
                    'bg-blue-600 text-white ring-2 ring-blue-300': selectedDate === cell.date,
                    'bg-emerald-50 text-emerald-800 hover:bg-emerald-100 border border-emerald-200': cell.available && selectedDate !== cell.date,
                    'bg-slate-100 text-slate-400 cursor-not-allowed': cell.day && !cell.available,
                }"
                class="h-10 rounded-lg text-sm font-semibold transition"
                x-text="cell.day"
            ></button>
            <span x-show="!cell.day" class="h-10"></span>
        </template>
    </div>

    <div class="flex gap-4 mt-4 text-xs text-slate-500">
        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-emerald-100 border border-emerald-300"></span> Disponible</span>
        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-slate-100"></span> Indisponible</span>
    </div>

    <input type="hidden" name="date" :value="selectedDate">
    <p x-show="selectedDate" class="mt-3 text-sm font-medium text-slate-700">
        Date choisie : <span x-text="formatDateFr(selectedDate)" class="text-blue-600"></span>
    </p>
</div>

<div>
    <label class="text-sm font-semibold text-slate-700">Heure disponible</label>
    <p x-show="selectedDate && !loadingTimes && times.length === 0" class="text-sm text-amber-600 mt-2">Aucun créneau libre ce jour. Choisissez une autre date.</p>
    <div class="grid grid-cols-3 sm:grid-cols-4 gap-2 mt-3" x-show="times.length > 0">
        <template x-for="slot in times" :key="slot">
            <button
                type="button"
                @click="selectedHeure = slot"
                :class="selectedHeure === slot ? 'bg-blue-600 text-white' : 'bg-slate-50 text-slate-700 hover:bg-blue-50 border border-slate-200'"
                class="py-2 px-3 rounded-xl text-sm font-semibold transition"
                x-text="slot"
            ></button>
        </template>
    </div>
    <input type="hidden" name="heure" :value="selectedHeure">
</div>
