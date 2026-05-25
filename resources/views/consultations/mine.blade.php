@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Mes consultations</h1>
            <p class="text-slate-600 mt-1">Consultation en lecture seule — seul votre médecin enregistre les consultations.</p>
        </div>
        <div class="rounded-3xl bg-slate-50 p-5">
            <p class="text-sm text-slate-500">Patient</p>
            <p class="font-semibold text-slate-900">{{ $patient->user->name }}</p>
            <p class="text-sm text-slate-500">Dossier : {{ $patient->num_dossier }}</p>
        </div>
    </div>

    @if($consultations->isEmpty())
        <div class="rounded-3xl bg-white shadow p-8 text-center">
            <p class="text-lg font-semibold text-slate-900">Aucune consultation trouvée.</p>
            <p class="text-slate-500 mt-2">Votre historique de consultations sera affiché ici après votre première consultation.</p>
        </div>
    @else
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Médecin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Diagnostic</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @foreach($consultations as $consultation)
                        <tr>
                            <td class="px-6 py-4 text-sm text-slate-900">{{ $consultation->date_consultation->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ optional($consultation->medecin->user)->name ?? 'Médecin inconnu' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($consultation->diagnostic ?? 'Pas de diagnostic', 70) }}</td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <a href="{{ route('consultations.mine.show', ['consultation' => $consultation->id]) }}" class="text-blue-600 hover:text-blue-800">Voir le détail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>
            {{ $consultations->links() }}
        </div>
    @endif
</div>
@endsection
