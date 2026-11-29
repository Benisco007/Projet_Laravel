<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue des Mémoires — ENEAM | Université d'Abomey-Calavi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#f4f6fa] text-gray-800 antialiased selection:bg-[#f5c518] selection:text-[#1e3a8a]">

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
                <div class="w-10 h-10 bg-[#1e3a8a] rounded-full flex items-center justify-center font-bold text-[#f5c518] text-lg">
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
                   class="text-sm font-semibold text-[#2563eb] border-b-2 border-[#f5c518] pb-0.5">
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
                   class="bg-[#2563eb] hover:bg-[#1e3a8a] text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    Tableau de bord →
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-[#f5c518] hover:bg-yellow-400 text-[#1e3a8a] px-4 py-2 rounded-lg text-sm font-semibold transition">
                    Se connecter
                </a>
            @endauth
        </div>
    </nav>

    {{-- HERO PETIT --}}
    <div class="bg-[#1e3a8a] text-white py-12 px-4 shadow-inner">
        <div class="max-w-4xl mx-auto text-center">
            <span class="inline-block bg-[#f5c518] text-[#1e3a8a] text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-3">
                Fonds Documentaire ENEAM
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold font-playfair mb-3">
                Catalogue des Mémoires
            </h1>
            <p class="text-blue-200 text-sm sm:text-base mb-6 max-w-xl mx-auto">
                Recherchez et consultez les mémoires de fin d'études validés des étudiants de l'ENEAM.
            </p>

            {{-- Barre de recherche --}}
            <form method="GET" action="{{ route('catalogue') }}" class="flex flex-col sm:flex-row gap-2.5 max-w-2xl mx-auto">
                @if(request('filiere'))
                    <input type="hidden" name="filiere" value="{{ request('filiere') }}">
                @endif
                @if(request('annee'))
                    <input type="hidden" name="annee" value="{{ request('annee') }}">
                @endif

                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Rechercher par titre, thème, mot-clé, résumé..."
                       class="flex-1 px-4 py-3 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#f5c518] text-sm shadow">
                <button type="submit"
                        class="bg-[#f5c518] text-[#1e3a8a] px-6 py-3 rounded-lg font-bold text-sm hover:bg-yellow-400 transition shadow">
                    Rechercher
                </button>
            </form>
        </div>
    </div>

    {{-- FILTRES --}}
    <div class="max-w-7xl mx-auto px-4 py-6">
        <form method="GET" action="{{ route('catalogue') }}" class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-wrap gap-3 items-center">
            @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif

            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-gray-500 uppercase">Filtrer par :</span>
            </div>

            <select name="filiere" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2563eb] bg-white text-gray-700">
                <option value="">Toutes les filières</option>
                @foreach($filieres as $f)
                    <option value="{{ $f->id }}" {{ request('filiere') == $f->id ? 'selected' : '' }}>
                        {{ $f->code }} — {{ $f->nom }}
                    </option>
                @endforeach
            </select>

            <select name="annee" onchange="this.form.submit()"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#2563eb] bg-white text-gray-700">
                <option value="">Toutes les années académiques</option>
                @foreach($annees as $annee)
                    <option value="{{ $annee }}" {{ request('annee') == $annee ? 'selected' : '' }}>
                        {{ $annee }}
                    </option>
                @endforeach
            </select>

            @if(request('filiere') || request('annee') || request('search'))
                <a href="{{ route('catalogue') }}" class="text-sm text-red-600 hover:underline font-semibold ml-2">
                    ✕ Effacer les filtres
                </a>
            @endif

            <span class="text-xs font-medium text-gray-500 ml-auto">
                {{ $memoires->total() }} mémoire(s) trouvé(s)
            </span>
        </form>
    </div>

    {{-- CATALOGUE GRID --}}
    <div class="max-w-7xl mx-auto px-4 pb-16">
        @if($memoires->isEmpty())
            <div class="bg-white rounded-2xl p-16 text-center border border-gray-200 shadow-sm max-w-xl mx-auto">
                <p class="text-5xl mb-4">📚</p>
                <h3 class="text-lg font-bold text-[#1e3a8a]">Aucun mémoire trouvé</h3>
                <p class="text-sm text-gray-500 mt-1">Essayez d'autres critères de recherche ou réinitialisez les filtres.</p>
                <a href="{{ route('catalogue') }}" class="mt-4 inline-block px-5 py-2.5 rounded-lg bg-[#2563eb] text-white text-xs font-semibold hover:bg-[#1e3a8a] transition shadow">
                    Réinitialiser les filtres
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($memoires as $memoire)
                    <div onclick="ouvrirMemoire('{{ route('lecteur.detail', $memoire) }}')"
                         class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-lg hover:-translate-y-1 transition-all cursor-pointer group flex flex-col justify-between overflow-hidden">
                        
                        <div>
                            {{-- Header coloré --}}
                            <div class="bg-[#1e3a8a] text-white px-4 py-3 rounded-t-xl flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#f5c518] bg-white/10 px-2 py-0.5 rounded">
                                    {{ $memoire->filiere->code ?? 'N/A' }}
                                </span>
                                <span class="text-blue-200 text-xs font-mono">
                                    {{ $memoire->annee_academique }}
                                </span>
                            </div>

                            {{-- Corps --}}
                            <div class="p-5">
                                <h3 class="font-semibold text-gray-800 text-sm leading-snug group-hover:text-[#2563eb] transition line-clamp-2 mb-2">
                                    {{ $memoire->titre }}
                                </h3>

                                <div class="text-xs text-gray-600 mb-2 flex items-center gap-1.5 flex-wrap">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                                    @if($memoire->est_binome)
                                        <span class="font-bold text-purple-900">Binôme :</span>
                                        <span class="font-medium text-gray-800">{{ $memoire->noms_auteurs }}</span>
                                    @else
                                        <span class="font-medium text-gray-800">{{ $memoire->noms_auteurs }}</span>
                                    @endif
                                </div>

                                <p class="text-xs text-gray-500 line-clamp-3 mb-3 leading-relaxed">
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

                        <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 text-xs text-gray-400 flex justify-between items-center">
                            <span class="truncate max-w-[170px] text-gray-500">{{ $memoire->filiere->nom ?? '' }}</span>
                            <span class="text-[#2563eb] font-semibold group-hover:underline">
                                Lire le résumé →
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $memoires->links() }}
            </div>
        @endif
    </div>

    {{-- FOOTER --}}
    <footer class="bg-[#1e3a8a] text-white">
        <div class="border-t-4 border-[#f5c518]"></div>
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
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
                        École Nationale d'Économie Appliquée et de Management — Université d'Abomey-Calavi, Bénin.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold text-[#f5c518] uppercase text-xs tracking-widest mb-4">Navigation</h4>
                    <ul class="space-y-2 text-sm text-blue-200">
                        <li><a href="{{ route('accueil') }}" class="hover:text-white transition">Accueil</a></li>
                        <li><a href="{{ route('catalogue') }}" class="hover:text-white transition">Catalogue</a></li>
                        <li><a href="{{ route('otp.send') }}" class="hover:text-white transition">Espace Étudiant</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Connexion externe</a></li>
                    </ul>
                </div>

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
                © {{ date('Y') }} ENEAM — Université d'Abomey-Calavi. Tous droits réservés.
            </div>
        </div>
    </footer>

    {{-- Popup auth --}}
    <div id="popup-auth" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center px-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-8 text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-[#2563eb]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Connexion requise</h3>
            <p class="text-sm text-gray-500 mb-6">Connectez-vous pour consulter ce mémoire.</p>
            <div class="flex flex-col gap-3">
                <a href="{{ route('otp.send') }}" class="bg-[#1e3a8a] text-white py-3 rounded-xl font-semibold hover:bg-[#2563eb] transition text-sm">
                    🎓 Étudiant ENEAM (matricule)
                </a>
                <a href="{{ route('login') }}" class="border border-gray-200 text-gray-600 py-3 rounded-xl font-semibold hover:bg-gray-50 transition text-sm">
                    Connexion externe
                </a>
                <button onclick="fermerPopup()" class="text-gray-400 hover:text-gray-600 text-sm mt-1">
                    Annuler
                </button>
            </div>
        </div>
    </div>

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
