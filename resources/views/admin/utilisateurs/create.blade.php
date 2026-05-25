@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-slate-900">Créer un utilisateur</h1>
        <form action="{{ route('admin.utilisateurs.store') }}" method="POST" class="mt-6 space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" name="name" value="{{ old('name') }}" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Rôle</label>
                <select name="role" class="mt-2 block w-full rounded-lg border-slate-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @foreach($roles as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.utilisateurs') }}" class="px-4 py-2 bg-slate-200 rounded-lg text-slate-700 hover:bg-slate-300">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Créer</button>
            </div>
        </form>
    </div>
</div>
@endsection
