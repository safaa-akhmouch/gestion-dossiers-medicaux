@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10">
    <div class="w-full px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-10">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Mes rendez-vous</h1>
                <p class="text-slate-600 mt-2">Consultez et gérez vos rendez-vous planifiés. Vous pouvez modifier ou annuler les rendez-vous avant la veille.</p>
            </div>
            <a href="{{ route('welcome') }}" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition">
                Prendre un nouveau RDV
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-xl bg-green-50 border border-green-200 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if($appointments->isEmpty())
            <div class="rounded-3xl bg-white shadow-xl border border-gray-200 p-12 text-center">
                <p class="text-lg font-semibold text-slate-800">Vous n'avez pas de rendez-vous à venir.</p>
                <p class="text-slate-500 mt-2">Prenez un rendez-vous dès maintenant pour réserver votre consultation.</p>
            </div>
        @else
            @foreach($appointments as $rdv)
                <div class="border-l-4 {{ $rdv->statut === 'confirme' ? 'border-green-500' : 'border-blue-400' }} pl-4 py-5 mb-5 bg-white shadow-xl rounded-3xl">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <p class="text-sm font-bold text-slate-900">
                                {{ $rdv->date_heure->format('d/m H:i') }}
                            </p>
                            <p class="text-xs text-slate-700 font-semibold">
                                Avec Dr. {{ $rdv->medecin && $rdv->medecin->user ? $rdv->medecin->user->name : 'Médecin inconnu' }}
                            </p>
                            <p class="text-sm text-slate-600 mt-2">{{ $rdv->motif }}</p>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                            <span class="text-[10px] uppercase px-2 py-0.5 rounded-full font-bold {{ $rdv->statut === 'confirme' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $rdv->statut }}
                            </span>

                            @if($rdv->can_modify)
                                <a href="{{ route('rendez-vous.mine.edit', ['rendezVous' => $rdv->id]) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 transition">
                                    Modifier
                                </a>
                                <form action="{{ route('rendez-vous.mine.destroy', ['rendezVous' => $rdv->id]) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Voulez-vous vraiment annuler ce rendez-vous ?')" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-bold hover:bg-red-700 transition">
                                        Annuler
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] px-3 py-2 rounded-xl bg-yellow-100 text-yellow-800 font-semibold">
                                    Trop proche pour modifier ou annuler.
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
