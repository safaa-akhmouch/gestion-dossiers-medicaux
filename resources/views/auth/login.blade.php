<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Pro — {{ config('clinic.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#f0f7ff] min-h-screen flex flex-col items-center justify-center p-4">

    <a href="{{ route('welcome') }}" class="mb-6 text-sm text-slate-500 hover:text-blue-600 font-semibold">← Retour à l'accueil</a>

    <div class="flex flex-col items-center mb-8 text-center">
        <div class="w-14 h-14 bg-[#002147] rounded-2xl flex items-center justify-center text-white font-black text-2xl mb-4">J</div>
        <h1 class="text-3xl font-black text-[#002147]">{{ config('clinic.name') }}</h1>
        <p class="text-slate-500 mt-2 font-medium">Espace Pro — Administration, Médecin ou Patient</p>
        <p class="text-slate-400 text-sm mt-1">Après connexion, vous accédez automatiquement à <strong>votre espace</strong> selon votre rôle.</p>
    </div>

    <div class="bg-white p-8 md:p-10 rounded-[30px] shadow-xl w-full max-w-md border border-slate-100">
        @if(session('status'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            {{-- Espace Pro : redirection vers le tableau de bord (rôle détecté côté serveur) --}}
            <input type="hidden" name="redirect_to" value="{{ request('redirect_to', url('/dashboard')) }}">

            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Adresse e-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="votre@email.com"
                    class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                    required
                    autofocus
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Mot de passe</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                    required
                >
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-blue-600">
                    Se souvenir de moi
                </label>
            </div>

            <button type="submit" class="w-full bg-[#002147] text-white py-4 rounded-xl font-bold text-lg hover:bg-blue-900 transition shadow-lg">
                Accéder à l'Espace Pro
            </button>
        </form>

        <div class="mt-8 text-center text-sm">
            <p class="text-slate-500">Vous êtes un nouveau patient ?</p>
            <a href="{{ route('rendez-vous.public.create') }}" class="mt-2 inline-block text-blue-600 font-bold hover:underline">
                Prendre RDV sans Espace Pro →
            </a>
        </div>
    </div>

    <footer class="mt-8 text-slate-400 text-sm">
        © {{ date('Y') }} {{ config('clinic.name') }}
    </footer>

</body>
</html>
