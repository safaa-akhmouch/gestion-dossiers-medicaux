@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Consultations</h1>
            <p class="text-slate-600 mt-1">Liste des consultations récentes.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('consultations.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Nouvelle consultation</a>
            <a href="{{ route('consultations.risk') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">Évaluer le risque</a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Patient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Médecin</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @foreach($consultations as $consultation)
                    <tr>
                        <td class="px-6 py-4 text-sm text-slate-900">{{ $consultation->patient->user->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $consultation->medecin->user->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $consultation->date_consultation->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium space-x-2">
                            <a href="{{ route('consultations.show', $consultation) }}" class="text-blue-600 hover:text-blue-800">Voir</a>
                            <a href="{{ route('consultations.edit', $consultation) }}" class="text-slate-600 hover:text-slate-900">Modifier</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        {{ $consultations->withQueryString()->links() }}
    </div>
</div>
@endsection
