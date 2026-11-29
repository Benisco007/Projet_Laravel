<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENEAM — Bibliothèque Numérique des Mémoires | Université d'Abomey-Calavi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased selection:bg-[#f5c518] selection:text-[#1e3a8a]">

    {{-- TOPBAR --}}
    <div class="bg-[#1e3a8a] text-white text-xs py-1.5 px-4 flex justify-between items-center">
        <span>Université d'Abomey-Calavi — ENEAM</span>
        <span class="flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-[#f5c518]" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
            </svg>
            contact@eneam.uac.bj
        </span>
    </div>

    {{-- NAVBAR PRINCIPALE --}}
    <nav class="bg-white shadow-sm sticky top-0 z-50 border-b-4 border-[#f5c518]">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('accueil') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#1e3a8a] rounded-full flex items-center justify-center font-bold text-[#f5c518] text-lg shadow-sm">
                    E
                </div>
                <div class="leading-tight">
                    <p class="font-bold text-[#1e3a8a] text-sm">ENEAM</p>
                    <p class="text-xs text-gray-400">Bibliothèque des Mémoires</p>
                </div>
            </a>

            {{-- Liens --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('accueil') }}"
                   class="text-sm font-medium text-gray-700 hover:text-[#2563eb] transition border-b-2 border-transparent hover:border-[#f5c518] pb-0.5">
                    Accueil
                </a>
                <a href="{{ route('catalogue') }}"
                   class="text-sm font-medium text-gray-700 hover:text-[#2563eb] transition border-b-2 border-transparent hover:border-[#f5c518] pb-0.5">
                    Catalogue
                </a>
                @auth
                    <a href="{{ auth()->user()->role === 'etudiant' ? route('etudiant.dashboard') : (auth()->user()->role === 'admin' ? route('admin.memoires.index') : route('validation.index')) }}"
                       class="text-sm font-medium text-gray-700 hover:text-[#2563eb] transition border-b-2 border-transparent hover:border-[#f5c518] pb-0.5">
                        Mon Espace
                    </a>
                @else
                    <a href="{{ route('otp.send') }}"
                       class="text-sm font-medium text-gray-700 hover:text-[#2563eb] transition border-b-2 border-transparent hover:border-[#f5c518] pb-0.5">
                        Mon Espace Étudiant
                    </a>
                @endauth
            </div>

            {{-- CTA --}}
            @auth
                <a href="{{ auth()->user()->role === 'etudiant' ? route('etudiant.dashboard') : (auth()->user()->role === 'admin' ? route('admin.memoires.index') : route('validation.index')) }}"
                   class="bg-[#2563eb] hover:bg-[#1e3a8a] text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm">
                    Tableau de bord →
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-[#f5c518] hover:bg-yellow-400 text-[#1e3a8a] px-4 py-2 rounded-lg text-sm font-semibold transition shadow-sm">
                    Se connecter
                </a>
            @endauth
        </div>
    </nav>

    {{-- SECTION HERO --}}
    <section class="relative min-h-[85vh] flex items-center justify-center overflow-hidden">
        {{-- Background image avec overlay --}}
        <div class="absolute inset-0">
            <img src="/images/hero-bg.jpg"
                 alt="Campus ENEAM"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#1e3a8a]/90 to-[#1e3a8a]/70"></div>
        </div>

        {{-- Contenu centré --}}
        <div class="relative z-10 max-w-4xl mx-auto px-4 text-center text-white py-12">
            {{-- Badge --}}
            <span class="inline-block bg-[#f5c518] text-[#1e3a8a] text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-6 shadow">
                Université d'Abomey-Calavi
            </span>

            <h1 class="font-playfair text-4xl md:text-6xl font-bold leading-tight mb-6 drop-shadow-md">
                Bibliothèque Numérique<br>
                <span class="text-[#f5c518]">des Mémoires ENEAM</span>
            </h1>

            <p class="text-blue-100 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                Accédez aux travaux de recherche des étudiants de l'École Nationale d'Économie Appliquée et de Management.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('catalogue') }}"
                   class="bg-[#f5c518] hover:bg-yellow-400 text-[#1e3a8a] px-8 py-4 rounded-lg font-bold text-base transition transform hover:-translate-y-0.5 shadow-lg">
                    📚 Consulter le catalogue
                </a>
                <a href="{{ route('otp.send') }}"
                   class="border-2 border-white text-white hover:bg-white hover:text-[#1e3a8a] px-8 py-4 rounded-lg font-semibold text-base transition shadow">
                    Espace Étudiant ENEAM
                </a>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 animate-bounce">
            <a href="#chiffres" aria-label="Défiler vers le bas">
                <svg class="w-6 h-6 text-white/60 hover:text-white transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </a>
        </div>
    </section>

    {{-- SECTION CHIFFRES CLÉS --}}
    @php
        $totalMemoires  = \App\Models\Memoire::where('statut','valide')->count();
        $totalFilieres  = \App\Models\Filiere::count();
        $totalEtudiants = \App\Models\User::where('role','etudiant')->count();
        $anneesCount    = \App\Models\Memoire::where('statut','valide')
                            ->distinct()->count('annee_academique');
    @endphp

    <section id="chiffres" class="bg-[#1e3a8a] py-12">
        <div class="max-w-5xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center text-white">
                <div class="border-r border-white/20 last:border-0">
                    <p class="text-4xl font-bold text-[#f5c518]">{{ $totalMemoires }}+</p>
                    <p class="text-blue-200 text-sm mt-1">Mémoires disponibles</p>
                </div>
                <div class="border-r border-white/20 last:border-0">
                    <p class="text-4xl font-bold text-[#f5c518]">{{ $totalFilieres }}</p>
                    <p class="text-blue-200 text-sm mt-1">Filières représentées</p>
                </div>
                <div class="border-r border-white/20 last:border-0">
                    <p class="text-4xl font-bold text-[#f5c518]">{{ $totalEtudiants }}+</p>
                    <p class="text-blue-200 text-sm mt-1">Étudiants inscrits</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-[#f5c518]">{{ $anneesCount }}</p>
                    <p class="text-blue-200 text-sm mt-1">Années académiques</p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION À PROPOS --}}
    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-[#f5c518] text-sm font-bold uppercase tracking-widest">
                        Notre mission
                    </span>
                    <h2 class="text-3xl font-bold text-[#1e3a8a] mt-2 mb-4 leading-snug">
                        Valoriser la recherche<br>académique béninoise
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        La bibliothèque numérique de l'ENEAM centralise les mémoires de fin d'études pour les rendre accessibles aux étudiants, chercheurs et professionnels.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Chaque mémoire est vérifié par notre équipe avant publication, garantissant la qualité et l'originalité des travaux proposés.
                    </p>
                    <a href="{{ route('catalogue') }}"
                       class="inline-flex items-center gap-2 bg-[#2563eb] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#1e3a8a] transition shadow">
                        Explorer le catalogue
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
                <div class="relative">
                    <img src="/images/etudiant1.jpg"
                         alt="Étudiants ENEAM"
                         class="rounded-2xl shadow-xl w-full object-cover h-80">
                    <div class="absolute -bottom-4 -left-4 bg-[#f5c518] text-[#1e3a8a] rounded-xl px-5 py-3 shadow-lg">
                        <p class="text-2xl font-bold">+20</p>
                        <p class="text-xs font-semibold">filières de formation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION DERNIERS MÉMOIRES (aperçu) --}}
    @php
        $derniersMemoires = \App\Models\Memoire::with(['filiere', 'etudiant', 'etudiants'])
            ->where('statut','valide')
            ->latest()->limit(6)->get();
    @endphp

    <section class="py-20 bg-[#f4f6fa]">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-[#f5c518] text-sm font-bold uppercase tracking-widest">
                    Catalogue
                </span>
                <h2 class="text-3xl font-bold text-[#1e3a8a] mt-2">
                    Derniers mémoires ajoutés
                </h2>
            </div>

            @if($derniersMemoires->isEmpty())
                <p class="text-center text-gray-400 py-8">
                    Aucun mémoire disponible pour l'instant.
                </p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($derniersMemoires as $memoire)
                        <div onclick="ouvrirMemoire('{{ route('lecteur.detail', $memoire) }}')"
                             class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-lg hover:-translate-y-1 transition-all cursor-pointer group overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="bg-[#1e3a8a] px-4 py-3">
                                    <div class="flex justify-between items-center">
                                        <span class="bg-[#f5c518] text-[#1e3a8a] text-xs font-bold px-2 py-0.5 rounded-full">
                                            {{ $memoire->filiere->code ?? 'N/A' }}
                                        </span>
                                        <span class="text-blue-200 text-xs font-mono">
                                            {{ $memoire->annee_academique }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-800 text-sm leading-snug group-hover:text-[#2563eb] transition line-clamp-2 mb-2">
                                        {{ $memoire->titre }}
                                    </h3>
                                    <p class="text-xs text-gray-500 line-clamp-2 mb-3">
                                        {{ $memoire->resume ?? $memoire->description }}
                                    </p>
                                    <span class="text-xs text-[#2563eb] font-semibold group-hover:underline">
                                        Lire le résumé →
                                    </span>
                                </div>
                            </div>
                            <div class="px-4 py-2.5 bg-gray-50 border-t border-gray-100 text-xs text-gray-400 flex justify-between">
                                <span>{{ $memoire->filiere->nom ?? '' }}</span>
                                <span class="text-gray-600 font-medium">{{ $memoire->noms_auteurs }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-10">
                    <a href="{{ route('catalogue') }}"
                       class="inline-block border-2 border-[#2563eb] text-[#2563eb] hover:bg-[#2563eb] hover:text-white px-8 py-3 rounded-lg font-semibold transition shadow-sm">
                        Voir tous les mémoires
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- SECTION COMMENT ÇA MARCHE --}}
    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-[#f5c518] text-sm font-bold uppercase tracking-widest">
                    Mode d'emploi
                </span>
                <h2 class="text-3xl font-bold text-[#1e3a8a] mt-2">
                    Comment ça marche ?
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach([
                    ['num'=>'01','titre'=>'Parcourez le catalogue',
                     'desc'=>'Consultez librement la liste de tous les mémoires validés par filière ou par année.'],
                    ['num'=>'02','titre'=>'Connectez-vous',
                     'desc'=>'Étudiants ENEAM : connectez-vous avec votre matricule UAC. Visiteurs : créez un compte externe.'],
                    ['num'=>'03','titre'=>'Accédez au contenu',
                     'desc'=>'Lisez et téléchargez les mémoires selon vos droits d\'accès. Les externes peuvent acheter l\'accès complet.'],
                ] as $etape)
                    <div class="text-center group">
                        <div class="w-16 h-16 bg-[#1e3a8a] text-[#f5c518] rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl font-bold group-hover:bg-[#2563eb] transition shadow">
                            {{ $etape['num'] }}
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">{{ $etape['titre'] }}</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">{{ $etape['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-[#1e3a8a] text-white">
        <div class="border-t-4 border-[#f5c518]"></div>
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">

                {{-- Colonne 1 : À propos --}}
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-[#f5c518] rounded-full flex items-center justify-center font-bold text-[#1e3a8a] text-lg">
                            E
                        </div>
                        <div>
                            <p class="font-bold text-sm">ENEAM</p>
                            <p class="text-blue-200 text-xs">Bibliothèque des Mémoires</p>
                        </div>
                    </div>
                    <p class="text-blue-200 text-sm leading-relaxed">
                        École Nationale d'Économie Appliquée et de Management —
                        Université d'Abomey-Calavi, Bénin.
                    </p>
                </div>

                {{-- Colonne 2 : Navigation --}}
                <div>
                    <h4 class="font-bold text-[#f5c518] uppercase text-xs tracking-widest mb-4">Navigation</h4>
                    <ul class="space-y-2 text-sm text-blue-200">
                        <li><a href="{{ route('accueil') }}" class="hover:text-white transition">Accueil</a></li>
                        <li><a href="{{ route('catalogue') }}" class="hover:text-white transition">Catalogue</a></li>
                        <li><a href="{{ route('otp.send') }}" class="hover:text-white transition">Espace Étudiant</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Connexion externe</a></li>
                    </ul>
                </div>

                {{-- Colonne 3 : Contact --}}
                <div>
                    <h4 class="font-bold text-[#f5c518] uppercase text-xs tracking-widest mb-4">Contact</h4>
                    <ul class="space-y-2 text-sm text-blue-200">
                        <li>📍 Cotonou, Bénin</li>
                        <li>✉️ contact@eneam.uac.bj</li>
                        <li>🌐 eneam.uac.bj</li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/20 pt-6 text-center text-blue-200 text-xs">
                © {{ date('Y') }} ENEAM — Université d'Abomey-Calavi.
                Tous droits réservés.
            </div>
        </div>
    </footer>

    {{-- Popup auth --}}
    <div id="popup-auth" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center px-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-8 text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-[#2563eb]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2
                             0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Connexion requise</h3>
            <p class="text-sm text-gray-500 mb-6">
                Connectez-vous pour consulter ce mémoire.
            </p>
            <div class="flex flex-col gap-3">
                <a href="{{ route('otp.send') }}"
                   class="bg-[#1e3a8a] text-white py-3 rounded-xl font-semibold hover:bg-[#2563eb] transition text-sm">
                    🎓 Étudiant ENEAM (matricule)
                </a>
                <a href="{{ route('login') }}"
                   class="border border-gray-200 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition text-sm">
                    Connexion externe
                </a>
                <button onclick="fermerPopup()"
                        class="text-gray-400 hover:text-gray-600 text-sm mt-1">
                    Annuler
                </button>
            </div>
        </div>
    </div>

    {{-- Script popup auth --}}
    <script>
    function ouvrirMemoire(url) {
        @auth
            window.location.href = url;
        @else
            document.getElementById('popup-auth').classList.remove('hidden');
            document.getElementById('popup-auth').classList.add('flex');
        @endauth
    }
    function fermerPopup() {
        document.getElementById('popup-auth').classList.add('hidden');
        document.getElementById('popup-auth').classList.remove('flex');
    }
    document.getElementById('popup-auth').addEventListener('click', function(e) {
        if (e.target === this) fermerPopup();
    });
    </script>

</body>
</html>
