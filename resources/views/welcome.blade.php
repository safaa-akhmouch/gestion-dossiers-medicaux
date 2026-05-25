<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinique JIJI | Excellence Médicale au Maroc</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Montserrat', sans-serif; scroll-behavior: smooth; }
        .hero-section {
            background: linear-gradient(to right, rgba(0, 33, 71, 0.92), rgba(0, 33, 71, 0.55)),
                        url('{{ asset(config('clinic.image')) }}');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50">

    <nav class="bg-white sticky top-0 z-50 shadow-md relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-[#002147] rounded-full flex items-center justify-center text-white font-bold text-2xl shadow-lg italic">J</div>
                    <span class="text-2xl font-black text-[#002147] tracking-tighter uppercase">Clinique JIJI</span>
                </div>

                <div class="flex items-center gap-3 md:gap-6">
                    <div class="hidden lg:flex space-x-6 items-center">
                        <a href="#groupe" class="text-gray-700 hover:text-blue-600 font-semibold transition">Notre Groupe</a>
                        <a href="#etablissements" class="text-gray-700 hover:text-blue-600 font-semibold transition">Nos Établissements</a>
                        <a href="#services" class="text-gray-700 hover:text-blue-600 font-semibold transition">Nos Pôles</a>
                    </div>
                    <a href="{{ route('rendez-vous.public.create') }}" class="bg-blue-600 text-white px-4 md:px-6 py-2.5 md:py-3 rounded-full font-bold hover:bg-blue-700 transition shadow-lg text-sm md:text-base">Prendre RDV</a>
                    <a href="{{ route('login') }}" class="text-[#002147] font-bold border-2 border-[#002147] px-4 md:px-5 py-2 rounded-full hover:bg-[#002147] hover:text-white transition text-sm md:text-base">
                        Espace Pro
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-section min-h-[72vh] flex items-center text-white px-6 md:px-12 py-16">
        <div class="max-w-7xl mx-auto grid gap-10 lg:grid-cols-[1.1fr_0.9fr] items-center w-full">
            <div class="space-y-6">
                <p class="text-sm uppercase tracking-[0.35em] text-blue-200">Prise de rendez-vous en ligne</p>
                <h1 class="text-5xl md:text-7xl font-black leading-[1.05] tracking-tight">
                    Clinique<br><span class="text-blue-300">JIJI</span>
                </h1>
                <p class="text-xl md:text-2xl font-semibold text-white/95 max-w-xl leading-snug">
                    Réservez votre consultation en quelques clics.
                </p>
                <p class="text-base text-slate-300 max-w-xl leading-relaxed">
                    Choisissez votre spécialité, une date sur le calendrier et confirmez votre rendez-vous immédiatement.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 pt-2">
                    <a href="{{ route('rendez-vous.public.create') }}" class="bg-blue-600 px-8 py-4 rounded-full font-bold text-white hover:bg-blue-700 transition shadow-lg inline-flex items-center justify-center">Prendre un RDV</a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 rounded-full border-2 border-white font-bold text-white hover:bg-white hover:text-[#002147] transition">Espace Pro</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4">
                    <div class="bg-white/10 p-5 rounded-2xl border border-white/10">
                        <p class="text-xs uppercase text-blue-100 tracking-wider">Spécialités</p>
                        <p class="mt-2 text-white text-sm font-medium">ORL, Chirurgie, Médecine esthétique, Généraliste</p>
                    </div>
                    <div class="bg-white/10 p-5 rounded-2xl border border-white/10">
                        <p class="text-xs uppercase text-blue-100 tracking-wider">Calendrier en ligne</p>
                        <p class="mt-2 text-white text-sm font-medium">Dates et créneaux disponibles en temps réel</p>
                    </div>
                </div>
            </div>

            <div class="hidden lg:block">
                <div class="relative rounded-[32px] overflow-hidden shadow-2xl border-4 border-white/20">
                    <img src="{{ asset(config('clinic.image')) }}" alt="Façade {{ config('clinic.name') }}" class="w-full h-[440px] object-cover">
                    <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-[#002147]/90 to-transparent p-6">
                        <p class="text-white font-black text-2xl tracking-tight">{{ config('clinic.name') }}</p>
                        <p class="text-blue-200 text-sm mt-1">Excellence médicale au Maroc</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Adresse : sous le hero, pour ne pas masquer le titre --}}
    <section class="bg-[#002147] text-white border-t border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-blue-300 font-bold">Nous trouver</p>
                    <p class="mt-1 text-lg font-semibold leading-relaxed">{{ config('clinic.address') }}</p>
                    <p class="mt-2 text-blue-200 text-sm">{{ config('clinic.phone') }} · {{ config('clinic.hours') }}</p>
                </div>
            </div>
            <a href="{{ config('clinic.map_url') }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-blue-600 hover:bg-blue-500 font-semibold text-sm transition shrink-0">
                Itinéraire Google Maps
            </a>
        </div>
    </section>

    <section id="groupe" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-4xl font-bold text-[#002147] mb-6">Notre Groupe</h2>
            <p class="text-slate-600 max-w-3xl leading-8">Clinique JIJI réunit une équipe médicale experte et des installations modernes dédiées à l'excellence des soins. Nous offrons des services complets, du diagnostic au suivi personnalisé.</p>
        </div>
    </section>

    <section id="etablissements" class="py-20 bg-slate-50">
        <div class="max-w-6xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-4xl font-bold text-[#002147] mb-6">Nos Établissements</h2>
                <p class="text-slate-600 leading-8 mb-6">Nos établissements couvrent plusieurs spécialités médicales et offrent un accueil chaleureux pour chaque patient.</p>
                <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm">
                    <p class="text-sm font-bold text-[#002147] uppercase tracking-wider mb-2">Coordonnées</p>
                    <p class="text-slate-700 font-medium">{{ config('clinic.address') }}</p>
                    <p class="text-slate-500 mt-2">{{ config('clinic.phone') }}</p>
                    <p class="text-slate-500">{{ config('clinic.email') }}</p>
                </div>
            </div>
            <img src="{{ asset(config('clinic.image')) }}" alt="Clinique JIJI" class="rounded-[30px] shadow-xl w-full h-80 object-cover">
        </div>
    </section>

    <section id="actualites" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-4xl font-bold text-[#002147] mb-6">Actualités</h2>
            <p class="text-slate-600 max-w-3xl leading-8">Restez informé des dernières nouveautés de la clinique, des campagnes de prévention et des événements santé organisés par notre équipe médicale.</p>
        </div>
    </section>

    <section id="stats" class="py-16 bg-[#002147] text-white">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-2 md:grid-cols-4 gap-10 text-center">
            <div><div class="text-4xl font-bold mb-2">24/7</div><div class="text-blue-300 text-sm font-semibold uppercase italic">Urgences</div></div>
            <div><div class="text-4xl font-bold mb-2">15+</div><div class="text-blue-300 text-sm font-semibold uppercase italic">Spécialités</div></div>
            <div><div class="text-4xl font-bold mb-2">300+</div><div class="text-blue-300 text-sm font-semibold uppercase italic">Médecins</div></div>
            <div><div class="text-4xl font-bold mb-2">100%</div><div class="text-blue-300 text-sm font-semibold uppercase italic">Digitalisé</div></div>
        </div>
    </section>

    <section id="services" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-[#002147] mb-4">Nos pôles d'excellence</h2>
                <p class="text-slate-600 max-w-3xl mx-auto leading-8">Des spécialités médicales reconnues, un accompagnement personnalisé et des consultations complètes pour chaque besoin de santé.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                <div class="p-8 rounded-[30px] border border-slate-200 shadow-sm hover:shadow-lg transition">
                    <h3 class="text-2xl font-bold text-[#002147] mb-3">Cardiologie</h3>
                    <p class="text-slate-600 leading-7">Suivi cardiovasculaire pointu, imagerie cardiaque et prise en charge des pathologies chroniques.</p>
                </div>
                <div class="p-8 rounded-[30px] border border-slate-200 shadow-sm hover:shadow-lg transition">
                    <h3 class="text-2xl font-bold text-[#002147] mb-3">Oncologie</h3>
                    <p class="text-slate-600 leading-7">Diagnostic précoce, traitements innovants et prise en charge humaine des patients atteints de cancer.</p>
                </div>
                <div class="p-8 rounded-[30px] border border-slate-200 shadow-sm hover:shadow-lg transition">
                    <h3 class="text-2xl font-bold text-[#002147] mb-3">Maternité</h3>
                    <p class="text-slate-600 leading-7">Accompagnement grossesse complet, suivi prénatal et maternité moderne avec confort optimal.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6 grid gap-10 lg:grid-cols-2 items-center">
            <div>
                <h2 class="text-4xl font-bold text-[#002147] mb-6">Pourquoi choisir Clinique JIJI?</h2>
                <ul class="space-y-5 text-slate-600 leading-8">
                    <li><span class="font-semibold text-[#002147]">Expertise reconnue :</span> des équipes spécialisées et certifiées pour chaque discipline médicale.</li>
                    <li><span class="font-semibold text-[#002147]">Accompagnement humain :</span> une prise en charge attentive du premier contact au suivi post-consultation.</li>
                    <li><span class="font-semibold text-[#002147]">Technologie avancée :</span> équipements modernes pour des diagnostics rapides et des traitements efficaces.</li>
                </ul>
            </div>
            <div class="grid gap-6">
                <div class="rounded-[30px] overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1580281657521-532e605d2d69?q=80&w=1200" alt="Consultation médicale" class="w-full h-64 object-cover">
                </div>
                <div class="rounded-[30px] overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?q=80&w=1200" alt="Salle d'hôpital moderne" class="w-full h-64 object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-[#002147] mb-4">Nos engagements qualité</h2>
                <p class="text-slate-600 max-w-3xl mx-auto leading-8">Des standards élevés à chaque étape pour garantir sécurité, confort et satisfaction à tous les patients.</p>
            </div>
            <div class="grid gap-6 md:grid-cols-3">
                <div class="p-8 rounded-[30px] border border-slate-200 shadow-sm hover:shadow-lg transition">
                    <h3 class="text-2xl font-bold text-[#002147] mb-3">Sécurité patient</h3>
                    <p class="text-slate-600 leading-7">Protocoles rigoureux et respect des meilleures pratiques en matière d'hygiène et de soins.</p>
                </div>
                <div class="p-8 rounded-[30px] border border-slate-200 shadow-sm hover:shadow-lg transition">
                    <h3 class="text-2xl font-bold text-[#002147] mb-3">Confort et accueil</h3>
                    <p class="text-slate-600 leading-7">Espaces modernes, environnement apaisant et personnel à l'écoute pour une expérience rassurante.</p>
                </div>
                <div class="p-8 rounded-[30px] border border-slate-200 shadow-sm hover:shadow-lg transition">
                    <h3 class="text-2xl font-bold text-[#002147] mb-3">Digitalisation</h3>
                    <p class="text-slate-600 leading-7">Gestion en ligne des rendez-vous, dossiers patients sécurisés et échanges fluides entre professionnels.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-100 py-12 px-12 border-t border-gray-200">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#002147] rounded-full flex items-center justify-center text-white font-bold italic">J</div>
                <span class="text-xl font-black text-[#002147]">Clinique JIJI</span>
            </div>
            <p class="text-gray-500 text-sm">{{ config('clinic.address') }}</p>
            <p class="text-gray-400 text-xs italic">© 2026 {{ config('clinic.name') }}</p>
        </div>
    </footer>

</body>
</html>