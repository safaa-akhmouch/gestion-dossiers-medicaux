@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Rôles</h1>
        <p class="text-slate-600 mt-1">Informations sur les rôles et permissions du système</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        @foreach($roles as $role)
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold text-slate-900">{{ $role['label'] }}</h2>
                <p class="text-slate-500 mb-4">Nom de rôle : <strong>{{ $role['name'] }}</strong></p>
                <div class="space-y-2">
                    @foreach($role['permissions'] as $permission)
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-sm">{{ $permission }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
