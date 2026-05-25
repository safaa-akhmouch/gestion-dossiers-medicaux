<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MediCare+') }} - Authentication</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            * { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="bg-gradient-to-br from-blue-50 to-slate-50 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-8">
                <div class="flex items-center gap-2 justify-center">
                    <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m-8-8h16"/>
                    </svg>
                    <div class="text-center">
                        <h1 class="text-2xl font-bold">
                            <span class="text-slate-900">MediCare</span><span class="text-blue-600">+</span>
                        </h1>
                        <p class="text-xs text-slate-500 mt-1">Système de Gestion Médicale</p>
                    </div>
                </div>
            </div>

            <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl rounded-2xl border border-slate-200 overflow-hidden">
                {{ $slot }}
            </div>

            <p class="mt-8 text-xs text-slate-500 text-center">
                &copy; 2026 MediCare+. Tous droits réservés.
            </p>
        </div>
    </body>
</html>
