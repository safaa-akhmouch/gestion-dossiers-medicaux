<!DOCTYPE html>
<html lang="fr" class="h-full bg-[#f8fafc]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CLINIQUE JIJI | Digital Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.02em; }
        .sidebar-gradient { background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%); }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full antialiased text-slate-900">
    <div class="flex h-full overflow-hidden">
        {{-- Sidebar --}}
        <aside class="sidebar-gradient w-72 flex-shrink-0 flex flex-col shadow-2xl">
            <div class="p-8 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-500 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/40">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </div>
                    <span class="text-white text-xl font-bold tracking-tight">CLINIQUE JIJI<span class="text-indigo-400">.</span></span>
                </div>
            </div>
            
            <nav class="flex-1 px-6 space-y-2">
                {{-- Dashboard Link --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white border border-white/10 shadow-inner' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                    <span>Tableau de bord</span>
                </a>

                {{-- Patients Link --}}
                @if(!auth()->check() || auth()->user()->role !== 'patient')
                    <a href="{{ route('patients.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('patients.*') ? 'bg-white/10 text-white border border-white/10' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                        <span>Patients</span>
                    </a>
                @endif

                {{-- Admin & Medecin Links --}}
                @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'medecin']))
                    <a href="{{ route('rendez-vous.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('rendez-vous.index') ? 'bg-white/10 text-white border border-white/10' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                        <span>Planning RDV</span>
                    </a>

                    <a href="{{ route('consultations.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('consultations.*') ? 'bg-white/10 text-white border border-white/10' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                        <span>Consultations</span>
                    </a>
                @endif

                {{-- Patient Only Links --}}
                @if(auth()->check() && auth()->user()->role === 'patient')
                    <a href="{{ route('rendez-vous.mine') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('rendez-vous.mine') ? 'bg-white/10 text-white border border-white/10' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                        <span>Mes rendez-vous</span>
                    </a>
                    <a href="{{ route('consultations.mine') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('consultations.mine*') ? 'bg-white/10 text-white border border-white/10' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                        <span>Mes consultations</span>
                    </a>
                @endif

                {{-- Admin Section Links --}}
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <div class="pt-4 border-t border-white/10">
                        <p class="text-indigo-200/60 text-xs font-semibold uppercase tracking-wider px-4 mb-2">Administration</p>
                        <a href="{{ route('admin.utilisateurs') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('admin.utilisateurs.*') ? 'bg-white/10 text-white border border-white/10' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                            <span>Utilisateurs</span>
                        </a>
                        <a href="{{ route('admin.roles') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('admin.roles') ? 'bg-white/10 text-white border border-white/10' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                            <span>Rôles</span>
                        </a>
                        <a href="{{ route('admin.acces') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('admin.acces') ? 'bg-white/10 text-white border border-white/10' : 'text-indigo-100/60 hover:text-white hover:bg-white/5' }}">
                            <span>Accès</span>
                        </a>
                    </div>
                @endif
            </nav>

            @if(auth()->check())
                <div class="p-6 border-t border-white/5">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full flex items-center justify-center gap-2 bg-indigo-500/10 hover:bg-rose-500/20 text-indigo-200 hover:text-rose-200 py-3 rounded-2xl transition-all border border-white/5 font-medium">
                            Déconnexion
                        </button>
                    </form>
                </div>
            @endif
        </aside>

        <main class="flex-1 flex flex-col overflow-y-auto bg-[#f8fafc]">
            {{-- Top Header --}}
            <header x-data="{ openUser: false }" @click.away="openUser = false" class="h-20 flex items-center justify-between px-10 border-b border-slate-200 bg-white/50 sticky top-0 z-50 backdrop-blur-md">
                <h1 class="text-slate-800 font-semibold text-lg uppercase tracking-widest">Interface Clinique</h1>
                
                <div class="relative">
                    @if(auth()->check())
                        <button @click="openUser = !openUser" type="button" class="flex items-center gap-4 bg-white px-4 py-3 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                            <div class="text-right">
                                <p class="text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-slate-500">{{ ucfirst(auth()->user()->role) }}</p>
                            </div>
                            <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center border-2 border-white shadow-sm">
                                <span class="text-indigo-600 font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            </div>
                        </button>

                        <div x-show="openUser" x-transition x-cloak class="absolute right-0 mt-3 w-48 bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden z-50">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm text-slate-700 hover:bg-slate-100">Mon profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-slate-100">Déconnexion</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl text-sm font-medium shadow-md shadow-indigo-600/20 transition-all">
                            Espace Pro
                        </a>
                    @endif
                </div>
            </header>

            {{-- Main Content --}}
            <div class="p-10">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>