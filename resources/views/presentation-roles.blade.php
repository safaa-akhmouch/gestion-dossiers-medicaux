<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentation des rôles — Clinique JIJI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen p-8 font-sans">
    <div class="max-w-5xl mx-auto space-y-8">
        <header class="text-center">
            <h1 class="text-4xl font-black text-slate-900">Présentation par rôle</h1>
            <p class="text-slate-500 mt-2">Montrez chaque acteur au professeur, un après l'autre via <strong>Espace Pro</strong>.</p>
            <p class="text-slate-400 text-sm mt-2">Identifiants de démonstration : voir le fichier <code class="bg-slate-100 px-2 py-0.5 rounded">docs/PRESENTATION_ROLES.md</code> (non affichés à l'écran).</p>
            <a href="{{ route('login') }}" class="inline-block mt-6 text-blue-600 font-semibold hover:underline">→ Espace Pro (connexion)</a>
        </header>

        <div class="grid md:grid-cols-3 gap-4 max-w-3xl mx-auto">
            <div class="bg-white rounded-2xl border border-rose-200 p-5 text-center shadow-sm">
                <p class="text-xs font-bold uppercase text-rose-600">Étape 1</p>
                <p class="mt-2 font-black text-slate-900">Administration</p>
            </div>
            <div class="bg-white rounded-2xl border border-blue-200 p-5 text-center shadow-sm">
                <p class="text-xs font-bold uppercase text-blue-600">Étape 2</p>
                <p class="mt-2 font-black text-slate-900">Médecin</p>
            </div>
            <div class="bg-white rounded-2xl border border-emerald-200 p-5 text-center shadow-sm">
                <p class="text-xs font-bold uppercase text-emerald-600">Étape 3</p>
                <p class="mt-2 font-black text-slate-900">Patient</p>
            </div>
        </div>

        @foreach($roles as $index => $role)
            <section class="bg-white rounded-3xl shadow-lg border border-slate-200 overflow-hidden">
                <div class="px-8 py-6 {{ $role['color'] }} text-white">
                    <p class="text-sm font-bold uppercase tracking-widest opacity-80">Étape {{ $index + 1 }} / 3</p>
                    <h2 class="text-2xl font-black mt-1">{{ $role['title'] }}</h2>
                </div>
                <div class="p-8 space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Connexion</h3>
                            <p class="text-slate-700 text-sm">Utilisez <strong>Espace Pro</strong> avec le compte {{ strtolower($role['title']) }} (identifiants dans la documentation projet).</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">À montrer dans le code</h3>
                            <ul class="text-sm text-slate-700 space-y-1">
                                @foreach($role['files'] as $file)
                                    <li class="font-mono bg-slate-100 px-2 py-1 rounded">{{ $file }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-2">Routes protégées</h3>
                        <ul class="text-sm text-slate-600 list-disc list-inside">
                            @foreach($role['routes'] as $route)
                                <li>{{ $route }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="bg-slate-900 rounded-xl p-4 overflow-x-auto">
                        <p class="text-xs text-slate-400 mb-2">Extrait clé (DashboardController)</p>
                        <pre class="text-green-400 text-sm font-mono whitespace-pre">{{ $role['code'] }}</pre>
                    </div>
                </div>
            </section>
        @endforeach
    </div>
</body>
</html>
