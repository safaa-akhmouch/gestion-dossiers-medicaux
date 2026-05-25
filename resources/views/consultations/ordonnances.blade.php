@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Ordonnances</h1>
        <p class="text-slate-600 mt-1">Liste des ordonnances émises pour le patient {{ $patient->user->name }}.</p>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Médecin</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Médicaments</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach($consultations as $consultation)
                    <tr>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ $consultation->date_consultation->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $consultation->medecin->user->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ count(json_decode($consultation->medicaments ?? '[]', true)) }} médicaments</td>
                        <td class="px-6 py-4 text-right text-sm font-medium">
                            <a href="{{ route('consultations.show', $consultation) }}" class="text-blue-600 hover:text-blue-800">Voir</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
