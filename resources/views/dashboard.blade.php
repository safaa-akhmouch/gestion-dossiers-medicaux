@extends('layouts.app')

@section('content')
<div class="space-y-10">
    @if(session('status'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-6 py-4 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Bonjour, <span class="text-blue-600 underline decoration-blue-200 underline-offset-8">{{ auth()->user()->name }}</span></h2>
            <p class="text-slate-400 font-medium mt-2">Voici le résumé de votre activité aujourd'hui.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-6 bg-white/80 backdrop-blur-md border border-white/50 shadow px-6 py-3 rounded-[25px] hover:shadow-lg transition-all">
            <div class="text-right">
                <p class="font-black text-slate-800">{{ auth()->user()->name }}</p>
                <p class="text-blue-500 text-[10px] font-bold uppercase tracking-widest leading-none">{{ ucfirst($role) }}</p>
                <p class="text-xs text-slate-500 mt-1">Mon profil</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center border-2 border-white shadow-md">
                <span class="text-blue-600 font-bold text-lg">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
        </a>
    </div>

    {{-- Hero Banner --}}
    <div class="relative h-[300px] rounded-[40px] overflow-hidden shadow-2xl group" style="background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 50%, #1e1b4b 100%);">
        <div class="relative z-10 h-full flex flex-col justify-center p-16 text-white">
            <span class="bg-white/20 backdrop-blur-md px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-[3px] mb-6 w-fit border border-white/20">Clinique JIJI</span>
            <h3 class="text-5xl font-black italic mb-4 leading-[0.9]">VOTRE CABINET <br><span class="text-blue-300">CONNECTÉ.</span></h3>
            <p class="text-blue-100 max-w-lg text-lg font-medium opacity-90 leading-relaxed">Une gestion fluide et une interface intuitive pour offrir à vos patients le meilleur soin possible.</p>
        </div>
    </div>

    {{-- Stats Cards (un partial par rôle) --}}
    @if($role === 'admin')
        @include('dashboard.partials.admin')
    @elseif($role === 'medecin')
        @include('dashboard.partials.medecin')
    @elseif($role === 'patient')
        @include('dashboard.partials.patient')
    @endif
</div>
@endsection