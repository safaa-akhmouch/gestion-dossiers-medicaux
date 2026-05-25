@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Accès et permissions</h1>
        <p class="text-slate-600 mt-1">Visualisez les utilisateurs et leurs permissions enregistrées.</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-xl font-semibold text-slate-900 mb-4">Utilisateurs</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Utilisateur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Rôle</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Permissions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @foreach($users as $user)
                        <tr>
                            <td class="px-6 py-4 text-sm text-slate-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ ucfirst($user->role) }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                @foreach($permissions as $permission)
                                    <span class="inline-flex items-center px-2 py-1 mr-2 mb-2 rounded-full bg-slate-100 text-slate-700 text-xs">{{ $permission }}</span>
                                @endforeach
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
