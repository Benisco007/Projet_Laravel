<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENEAM — École Nationale d'Économie Appliquée et de Management | Bibliothèque des Mémoires</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-gray-800 antialiased selection:bg-[#f5c518] selection:text-[#1e3a8a]">

    {{-- 1. TOPBAR INSTITUTIONNELLE OFFICIELLE --}}
    

    {{-- 2. HEADER PRINCIPAL BLANC ET PROPRE (Style Université / eneam.uac.bj) --}}
    <header class="bg-white border-b-2 border-gray-200 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
            <!-- Logo officiel ENEAM -->
            <a href="{{ route('accueil') }}" class="flex items-center gap-3.5 group">
                <x-application-logo class="w-12 h-12 shrink-0 group-hover:scale-105 transition-transform" />
                <div class="border-l-2 border-gray-200 pl-3.5">
                    <p class="text-[10px] uppercase font-bold tracking-widest text-[#2563eb] leading-tight">
                        Université d'Abomey-Calavi
                    </p>
                    <h1 class="text-lg sm:text-xl font-extrabold text-[#1e3a8a] font-display tracking-tight leading-none mt-0.5">
                        ENEAM
                    </h1>
                    <p class="text-[11px] text-gray-500 font-medium leading-tight">
                        École Nationale d'Économie Appliquée et de Management
                    </p>
                </div>
            </a>

            <!-- Menu de navigation institutionnel -->
            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-gray-700">
                <a href="#accueil" class="text-[#2563eb] hover:text-[#1e3a8a] transition">Accueil</a>
                <a href="#presentation" class="hover:text-[#2563eb] transition">L'ENEAM</a>
                <a href="#services" class="hover:text-[#2563eb] transition">Services Numériques</a>
                <a href="#departements" class="hover:text-[#2563eb] transition">Départements</a>
                <a href="#catalogue" class="hover:text-[#2563eb] transition font-bold text-[#1e3a8a]">
                    Catalogue Mémoires
                </a>
            </nav>

            <!-- Boutons d'accès Espace Étudiant & Connexion -->
            <div class="flex items-center gap-2.5">
                @auth
                    @php
                        $role = auth()->user()->role;
                        $dashboardRoute = match($role) {
                            'etudiant' => route('etudiant.dashboard'),
                            'admin' => route('admin.memoires.index'),
                            'validateur' => route('validation.index'),
                            default => route('dashboard'),
                        };
                    @endphp
                    <a href="{{ $dashboardRoute }}"
                       class="inline-flex items-center gap-2 bg-[#1e3a8a] text-white px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider shadow-sm hover:bg-[#2563eb] transition">
                        <svg class="w-4 h-4 text-[#f5c518]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                        Espace {{ ucfirst($role) }}
                    </a>
                @else
                    <a href="{{ route('otp.send') }}"
                       class="inline-flex items-center gap-1.5 bg-[#2563eb] hover:bg-[#1e3a8a] text-white px-3.5 py-2 rounded-lg text-xs font-bold uppercase tracking-wider transition shadow-sm">
                        <svg class="w-3.5 h-3.5 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>Espace Étudiant</span>
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-1.5 bg-[#f5c518] hover:bg-yellow-400 text-[#1e3a8a] px-3.5 py-2 rounded-lg text-xs font-extrabold uppercase tracking-wider transition shadow-sm">
                        Connexion
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- 3. HERO BANNER UNIVERSITAIRE (Style portail eneam.uac.bj) --}}
    <section id="accueil" class="relative bg-gradient-to-r from-[#111c44] via-[#1e3a8a] to-[#1e3a8a] text-white py-16 lg:py-20 overflow-hidden">
        <!-- Motifs décoratifs d'arrière-plan -->
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="dot-pattern" width="30" height="30" patternUnits="userSpaceOnUse">
                        <circle cx="3" cy="3" r="1.5" fill="white" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#dot-pattern)" />
            </svg>
        </div>
        <div class="absolute right-0 top-0 w-96 h-96 bg-[#2563eb]/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded bg-[#f5c518] text-[#1e3a8a] text-xs font-bold uppercase tracking-wider shadow">
                    <span>Devise ENEAM : Rigueur — Compétence — Excellence</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold font-display tracking-tight leading-tight text-white">
                    Portail Numérique de Conservation et de Consultation des Mémoires
                </h2>

                <p class="text-base sm:text-lg text-blue-100 font-normal leading-relaxed">
                    Bienvenue sur la plateforme officielle de l'École Nationale d'Économie Appliquée et de Management. Consultez les travaux de recherche soutenus par nos diplômés en Licence et Master, certifiés et audités contre le plagiat.
                </p>

                <div class="flex flex-wrap gap-3.5 pt-3">
                    <a href="#catalogue"
                       class="inline-flex items-center gap-2 bg-[#f5c518] text-[#1e3a8a] px-5 py-3 rounded-lg font-bold text-xs uppercase tracking-wider hover:bg-yellow-400 transition shadow-lg transform hover:-translate-y-0.5">
                        <svg class="w-4 h-4 text-[#1e3a8a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Accéder au catalogue des mémoires
                    </a>
                    <a href="{{ route('otp.send') }}"
                       class="inline-flex items-center gap-2 bg-white text-[#1e3a8a] px-5 py-3 rounded-lg font-bold text-xs uppercase tracking-wider hover:bg-gray-100 transition shadow">
                        <svg class="w-4 h-4 text-[#2563eb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        Dépôt de mémoire (Étudiant)
                    </a>
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white px-4 py-3 rounded-lg font-semibold text-xs uppercase tracking-wider backdrop-blur-sm transition">
                        Espace Enseignant / Jury
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. BANDEAU DE RACCOURCIS / SERVICES EN LIGNE (Typique eneam.uac.bj) --}}
    <section id="services" class="relative -mt-8 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Service 1 -->
            <a href="{{ route('otp.send') }}" class="bg-white rounded-xl p-5 shadow-md border-t-4 border-[#2563eb] hover:shadow-xl hover:-translate-y-1 transition-all group">
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-[#2563eb] flex items-center justify-center font-bold text-lg mb-3 group-hover:bg-[#2563eb] group-hover:text-white transition">
                    📄
                </div>
                <h3 class="font-bold text-[#1e3a8a] text-sm group-hover:text-[#2563eb] transition">Dépôt de Mémoire en Ligne</h3>
                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Soumission numérique pour étudiants en solo ou en binôme avec contrôle de filière.</p>
                <span class="text-xs font-bold text-[#2563eb] mt-3 inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform">Déposer &rarr;</span>
            </a>

            <!-- Service 2 -->
            <a href="#catalogue" class="bg-white rounded-xl p-5 shadow-md border-t-4 border-[#f5c518] hover:shadow-xl hover:-translate-y-1 transition-all group">
                <div class="w-10 h-10 rounded-lg bg-yellow-50 text-[#b45309] flex items-center justify-center font-bold text-lg mb-3 group-hover:bg-[#f5c518] group-hover:text-[#1e3a8a] transition">
                    🔍
                </div>
                <h3 class="font-bold text-[#1e3a8a] text-sm group-hover:text-[#2563eb] transition">Consultation & Recherche</h3>
                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Fonds documentaire de l'ENEAM avec recherche thématique par mots-clés et filières.</p>
                <span class="text-xs font-bold text-[#2563eb] mt-3 inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform">Explorer &rarr;</span>
            </a>

            <!-- Service 3 -->
            <div class="bg-white rounded-xl p-5 shadow-md border-t-4 border-[#16a34a] hover:shadow-xl transition-all">
                <div class="w-10 h-10 rounded-lg bg-green-50 text-[#16a34a] flex items-center justify-center font-bold text-lg mb-3">
                    🛡
                </div>
                <h3 class="font-bold text-[#1e3a8a] text-sm">Contrôle Anti-Plagiat</h3>
                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Analyse textuelle algorithmique certifiant l'originalité et la conformité académique.</p>
                <span class="text-xs font-bold text-[#16a34a] mt-3 inline-block">100% Automatisé</span>
            </div>

            <!-- Service 4 -->
            <a href="{{ route('login') }}" class="bg-white rounded-xl p-5 shadow-md border-t-4 border-[#9333ea] hover:shadow-xl hover:-translate-y-1 transition-all group">
                <div class="w-10 h-10 rounded-lg bg-purple-50 text-[#9333ea] flex items-center justify-center font-bold text-lg mb-3 group-hover:bg-[#9333ea] group-hover:text-white transition">
                    ⚖
                </div>
                <h3 class="font-bold text-[#1e3a8a] text-sm group-hover:text-[#9333ea] transition">Validation & Jury</h3>
                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Espace de délibération réservé aux membres de la commission et examinateurs.</p>
                <span class="text-xs font-bold text-[#9333ea] mt-3 inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform">Accéder &rarr;</span>
            </a>
        </div>
    </section>

    {{-- 5. SECTION MOT DE BIENVENUE / PRÉSENTATION INSTITUTIONNELLE --}}
    <section id="presentation" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl border border-gray-200 p-8 sm:p-10 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="h-0.5 w-8 bg-[#f5c518]"></span>
                    <span class="text-xs uppercase font-extrabold tracking-widest text-[#2563eb]">L'Institution</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1e3a8a] font-display">
                    L'École Nationale d'Économie Appliquée et de Management
                </h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Créée en 1980 sous le nom d'Institut National d'Économie (INE) puis devenue ENEAM en 2002, notre grande école constitue le pôle d'excellence universitaire de référence de l'Université d'Abomey-Calavi pour la formation des cadres et experts en sciences économiques, de gestion et des technologies d'information.
                </p>
                <p class="text-xs text-gray-500 leading-relaxed">
                    La numérisation et la préservation des mémoires d'étudiants s'inscrivent dans notre volonté d'assurer le rayonnement de la production scientifique, de valoriser l'effort de nos apprenants et de garantir la transparence académique grâce à un contrôle strict de l'authenticité des travaux.
                </p>
                <div class="pt-2 flex flex-wrap gap-4 text-xs font-bold text-[#1e3a8a]">
                    <span class="bg-[#f8fafc] px-3 py-1.5 rounded border border-gray-200">✓ Formations LMD</span>
                    <span class="bg-[#f8fafc] px-3 py-1.5 rounded border border-gray-200">✓ Diplômes d'État Homologués</span>
                    <span class="bg-[#f8fafc] px-3 py-1.5 rounded border border-gray-200">✓ Partenariats Internationaux</span>
                </div>
            </div>

            <!-- Chiffres rapides de l'école -->
            <div class="lg:col-span-4 bg-[#111c44] text-white rounded-xl p-6 space-y-4 text-center">
                <p class="text-xs uppercase font-bold text-[#f5c518] tracking-widest">Indicateurs Clés</p>
                <div class="space-y-3 divide-y divide-white/10 text-xs">
                    <div class="pt-2">
                        <span class="text-2xl font-black text-white font-display">{{ $stats['total_filieres'] ?? 9 }}</span>
                        <p class="text-blue-200">Filières de spécialité</p>
                    </div>
                    <div class="pt-3">
                        <span class="text-2xl font-black text-[#f5c518] font-display">{{ $stats['total_valides'] ?? 0 }}</span>
                        <p class="text-blue-200">Mémoires validés au catalogue</p>
                    </div>
                    <div class="pt-3">
                        <span class="text-2xl font-black text-white font-display">1980</span>
                        <p class="text-blue-200">Année de création de l'institut</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. SECTION LES DÉPARTEMENTS ET FILIÈRES --}}
    <section id="departements" class="py-14 bg-gray-100/70 border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-xs font-bold uppercase tracking-wider text-[#2563eb]">Départements d'Enseignement</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#1e3a8a] mt-1 font-display">
                    Filières & Spécialités Académiques
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-2">
                    Sélectionnez une filière pour filtrer directement les mémoires correspondants dans le catalogue ci-dessous.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($filieres as $f)
                    <a href="{{ route('accueil', ['filiere' => $f->id]) }}#catalogue"
                       class="bg-white rounded-xl p-4 border border-gray-200 hover:border-[#2563eb] shadow-sm hover:shadow-md transition-all group flex items-start justify-between">
                        <div>
                            <span class="inline-block bg-[#1e3a8a] text-[#f5c518] text-[10px] font-extrabold px-2 py-0.5 rounded tracking-wider uppercase mb-1">
                                {{ $f->code }}
                            </span>
                            <h3 class="font-bold text-[#1e3a8a] text-sm group-hover:text-[#2563eb] transition leading-snug">
                                {{ $f->nom }}
                            </h3>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $f->memoires_count ?? 0 }} mémoire(s) archivé(s)
                            </p>
                        </div>
                        <span class="text-gray-400 group-hover:text-[#2563eb] text-sm mt-1">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. SECTION CATALOGUE DES MÉMOIRES (En bas de page, accessible et clair) --}}
    <section id="catalogue" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="border-b border-gray-200 pb-5 mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#2563eb] bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                    Fonds Documentaire Numérique
                </span>
                <h2 class="text-3xl font-extrabold text-[#1e3a8a] mt-2 font-display">
                    Catalogue des Mémoires Validés
                </h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Recherchez parmi l'ensemble des mémoires soutenus et validés par les commissions académiques.
                </p>
            </div>
            <div class="text-xs text-gray-500 font-medium">
                Total trouvé : <strong class="text-[#1e3a8a] font-bold">{{ $memoires->total() }}</strong> document(s)
            </div>
        </div>

        <!-- MOTEUR DE RECHERCHE ET FILTRES DU CATALOGUE -->
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200 mb-8">
            <form method="GET" action="{{ route('accueil') }}#catalogue" class="space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    <!-- Recherche texte -->
                    <div class="md:col-span-5 relative">
                        <input type="text" name="search"
                               value="{{ request('search') }}"
                               placeholder="Rechercher par titre, auteur, mots-clés..."
                               class="w-full pl-9 pr-3 py-2 text-xs sm:text-sm rounded-lg border-gray-300 focus:ring-[#2563eb] focus:border-[#2563eb]">
                        <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <!-- Filtre Filière -->
                    <div class="md:col-span-4">
                        <select name="filiere" onchange="this.form.submit()"
                                class="w-full border-gray-300 rounded-lg text-xs sm:text-sm py-2 focus:ring-[#2563eb] bg-white text-gray-700">
                            <option value="">Toutes les filières</option>
                            @foreach($filieres as $f)
                                <option value="{{ $f->id }}" {{ request('filiere') == $f->id ? 'selected' : '' }}>
                                    {{ $f->code }} — {{ $f->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtre Année -->
                    <div class="md:col-span-2">
                        <select name="annee" onchange="this.form.submit()"
                                class="w-full border-gray-300 rounded-lg text-xs sm:text-sm py-2 focus:ring-[#2563eb] bg-white text-gray-700">
                            <option value="">Toutes les années</option>
                            @foreach($annees as $annee)
                                <option value="{{ $annee }}" {{ request('annee') == $annee ? 'selected' : '' }}>
                                    {{ $annee }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Bouton Filtrer -->
                    <div class="md:col-span-1">
                        <button type="submit"
                                class="w-full bg-[#1e3a8a] text-white py-2 rounded-lg font-bold text-xs uppercase hover:bg-[#2563eb] transition shadow">
                            OK
                        </button>
                    </div>
                </div>

                @if(request('filiere') || request('annee') || request('search'))
                    <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-500">Filtres actifs appliqués</span>
                        <a href="{{ route('accueil') }}#catalogue" class="text-red-600 hover:underline font-bold">
                            ✕ Réinitialiser tous les filtres
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- GRILLE DES MÉMOIRES DU CATALOGUE -->
        @if($memoires->isEmpty())
            <div class="bg-white rounded-xl p-12 text-center border border-gray-200 shadow-sm max-w-lg mx-auto">
                <p class="text-4xl mb-3">📚</p>
                <h3 class="text-base font-bold text-[#1e3a8a]">Aucun mémoire trouvé</h3>
                <p class="text-xs text-gray-500 mt-1">Aucun travail validé ne correspond aux critères sélectionnés.</p>
                <a href="{{ route('accueil') }}#catalogue" class="mt-4 inline-block text-xs font-bold text-[#2563eb] hover:underline">
                    Effacer les critères de recherche
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($memoires as $memoire)
                    <div onclick="ouvrirMemoire('{{ route('lecteur.detail', $memoire) }}')"
                         class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-lg hover:-translate-y-1 transition-all cursor-pointer group flex flex-col justify-between overflow-hidden">
                        
                        <div>
                            <!-- Header de la fiche -->
                            <div class="bg-[#1e3a8a] text-white px-4 py-3 flex items-center justify-between text-xs">
                                <span class="font-extrabold uppercase tracking-wide text-[#f5c518] bg-white/10 px-2 py-0.5 rounded">
                                    {{ $memoire->filiere->code ?? 'N/A' }}
                                </span>
                                <span class="text-blue-200 font-mono text-[11px]">
                                    {{ $memoire->annee_academique }}
                                </span>
                            </div>

                            <!-- Contenu -->
                            <div class="p-5">
                                <h3 class="font-bold text-[#1e3a8a] text-sm leading-snug group-hover:text-[#2563eb] transition line-clamp-2 mb-2">
                                    {{ $memoire->titre }}
                                </h3>

                                <!-- Auteur(s) -->
                                <p class="text-xs text-gray-600 mb-3 flex items-center gap-1.5 flex-wrap">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                                    @if($memoire->est_binome)
                                        <span class="font-bold text-purple-900">Binôme :</span>
                                        <span class="font-semibold text-gray-800">{{ $memoire->noms_auteurs }}</span>
                                    @else
                                        <span class="font-medium text-gray-800">{{ $memoire->noms_auteurs }}</span>
                                    @endif
                                </p>

                                <p class="text-xs text-gray-500 line-clamp-3 leading-relaxed mb-3">
                                    {{ $memoire->resume ?? $memoire->description }}
                                </p>

                                @if($memoire->mots_cles)
                                    <div class="flex flex-wrap gap-1">
                                        @foreach(array_slice(explode(',', $memoire->mots_cles), 0, 3) as $tag)
                                            <span class="bg-blue-50 text-blue-700 text-[10px] font-medium px-2 py-0.5 rounded">
                                                {{ trim($tag) }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Footer de la fiche -->
                        <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 text-xs flex items-center justify-between text-gray-500">
                            <span class="truncate max-w-[170px]">{{ $memoire->filiere->nom ?? '' }}</span>
                            <span class="text-[#2563eb] font-bold group-hover:translate-x-1 transition-transform">
                                Consulter &rarr;
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $memoires->fragment('catalogue')->links() }}
            </div>
        @endif
    </section>

    {{-- 8. FOOTER OFFICIEL ENEAM (Conforme au site eneam.uac.bj) --}}
    <footer class="bg-[#111c44] text-white/80 text-xs py-12 border-t-4 border-[#f5c518]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Colonne 1 : Identité ENEAM -->
            <div class="md:col-span-2 space-y-3">
                <div class="flex items-center gap-3">
                    <x-application-logo class="w-10 h-10 shrink-0" />
                    <div>
                        <h4 class="text-white font-extrabold text-sm uppercase tracking-wide">ENEAM — UAC</h4>
                        <p class="text-[11px] text-blue-200">École Nationale d'Économie Appliquée et de Management</p>
                    </div>
                </div>
                <p class="text-xs text-white/60 leading-relaxed max-w-md">
                    Établissement d'enseignement supérieur et de recherche scientifique de l'Université d'Abomey-Calavi (Bénin). Leader de la formation des cadres en économie, gestion, finance et informatique.
                </p>
                <div class="text-[11px] text-white/50 pt-2 space-y-1">
                    <p>📍 03 BP 1079 Gbégamey, Cotonou — République du Bénin</p>
                    <p>📞 +229 21 30 41 68 | ✉ contact@eneam.uac.bj</p>
                </div>
            </div>

            <!-- Colonne 2 : Liens rapides du portail -->
            <div>
                <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-3 border-b border-white/10 pb-2">
                    Accès Rapides
                </h4>
                <ul class="space-y-2 text-white/70 text-xs">
                    <li><a href="#catalogue" class="hover:text-[#f5c518] transition">Catalogue des mémoires</a></li>
                    <li><a href="{{ route('otp.send') }}" class="hover:text-[#f5c518] transition">Espace Étudiant (OTP)</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-[#f5c518] transition">Connexion Institutionnelle</a></li>
                    <li><a href="#departements" class="hover:text-[#f5c518] transition">Filières et Départements</a></li>
                </ul>
            </div>

            <!-- Colonne 3 : Relations Universitaires -->
            <div>
                <h4 class="text-white font-bold text-xs uppercase tracking-wider mb-3 border-b border-white/10 pb-2">
                    Université d'Abomey-Calavi
                </h4>
                <ul class="space-y-2 text-white/70 text-xs">
                    <li><a href="https://uac.bj" target="_blank" class="hover:text-[#f5c518] transition">Portail officiel UAC &rarr;</a></li>
                    <li><span class="text-white/50">Centre CREAM ENEAM</span></li>
                    <li><span class="text-white/50">Scolarité centrale UAC</span></li>
                    <li><span class="text-white/50">Bibliothèque Centrale UAC</span></li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between text-[11px] text-white/50 gap-2">
            <p>© {{ date('Y') }} ENEAM — Université d'Abomey-Calavi (UAC). Tous droits réservés.</p>
            <p>Plateforme officielle certifiée de conservation et de consultation des mémoires.</p>
        </div>
    </footer>

    {{-- MODAL D'AUTHENTIFICATION --}}
    <div id="popup-auth" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 hidden items-center justify-center px-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center transform transition-all border border-gray-100">
            <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-[#2563eb]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2
                             0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-[#1e3a8a] mb-1.5 font-display">Consultation du Mémoire</h3>
            <p class="text-xs text-gray-500 mb-6 leading-relaxed">
                Connectez-vous pour accéder à l'intégralité du document PDF et au lecteur académique.
            </p>
            <div class="flex flex-col gap-2.5">
                <a href="{{ route('otp.send') }}"
                   class="bg-[#2563eb] text-white py-2.5 rounded-xl font-bold hover:bg-[#1e3a8a] transition text-xs uppercase tracking-wider shadow">
                    Étudiant ENEAM (Matricule)
                </a>
                <a href="{{ route('login') }}"
                   class="border border-gray-300 text-gray-700 py-2.5 rounded-xl font-semibold hover:bg-gray-50 transition text-xs">
                    Connexion Enseignant / Administration
                </a>
                <button onclick="fermerPopup()"
                        class="text-gray-400 hover:text-gray-600 text-xs mt-2 transition">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <script>
        let urlMemoire = '';

        function ouvrirMemoire(url) {
            @auth
                window.location.href = url;
            @else
                urlMemoire = url;
                const el = document.getElementById('popup-auth');
                el.classList.remove('hidden');
                el.classList.add('flex');
            @endauth
        }

        function fermerPopup() {
            const el = document.getElementById('popup-auth');
            el.classList.add('hidden');
            el.classList.remove('flex');
        }

        document.getElementById('popup-auth').addEventListener('click', function(e) {
            if (e.target === this) fermerPopup();
        });
    </script>

</body>
</html>
