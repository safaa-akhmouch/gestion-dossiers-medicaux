<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('clinic.name'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('welcome') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#002147] rounded-xl flex items-center justify-center text-white font-black">J</div>
                <span class="font-bold text-[#002147]">{{ config('clinic.name') }}</span>
            </a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('welcome') }}" class="text-slate-600 hover:text-blue-600">Accueil</a>
                <a href="{{ route('rendez-vous.public.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-full font-semibold hover:bg-blue-700">Prendre RDV</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="text-[#002147] font-semibold">Mon espace</a>
                @else
                    <a href="{{ route('login') }}" class="text-[#002147] font-semibold">Espace Pro</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#002147] text-white py-10 mt-12">
        <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-8">
            <div>
                <p class="font-bold text-lg mb-2">{{ config('clinic.name') }}</p>
                <p class="text-blue-200 text-sm leading-relaxed">{{ config('clinic.address') }}</p>
                <p class="text-blue-200 text-sm mt-2">{{ config('clinic.phone') }}</p>
            </div>
            <div class="text-sm text-blue-200">
                <p>{{ config('clinic.hours') }}</p>
                <a href="{{ config('clinic.map_url') }}" target="_blank" rel="noopener" class="inline-block mt-3 underline hover:text-white">Voir sur Google Maps</a>
            </div>
        </div>
    </footer>
</body>
</html>
