<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Gestion des Mémoires — ENEAM</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f4f6fa] text-[#374151] flex flex-col min-h-screen">
        <!-- Barre de navigation publique -->
        <header class="bg-[#1a2f6e] border-b-[3px] border-[#f5c518] shadow-md sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <a href="/" class="flex items-center gap-3 group">
                        <x-application-logo class="w-12 h-12 transition transform group-hover:scale-105" />
                        <div>
                            <span class="block font-extrabold text-xl leading-tight text-white tracking-wide">ENEAM</span>
                            <span class="block text-xs text-[#f5c518] font-semibold tracking-wider uppercase">Gestion des Mémoires</span>
                        </div>
                    </a>

                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center gap-2 rounded-md bg-[#f5c518] px-4 py-2 text-xs font-bold uppercase tracking-wider text-[#1a2f6e] hover:bg-yellow-400 shadow transition">
                                Mon Espace &rarr;
                            </a>
                        @else
                            <a href="{{ route('lecteur.catalogue') }}"
                                class="hidden sm:inline-flex items-center rounded-md px-3 py-2 text-xs font-medium text-white/90 hover:text-white hover:bg-[#2952a3] transition">
                                Catalogue
                            </a>
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center rounded-md border border-[#f5c518] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#2952a3] transition">
                                Connexion
                            </a>
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center rounded-md bg-[#2952a3] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-blue-800 shadow transition">
                                Inscription
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <!-- Hero Section ENEAM -->
        <section class="bg-gradient-to-br from-[#1a2f6e] via-[#203f8a] to-[#2952a3] text-white py-16 sm:py-24 relative overflow-hidden">
            <div class="absolute -right-16 -bottom-16 opacity-10 pointer-events-none">
                <x-application-logo class="w-96 h-96" />
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center sm:text-left">
                <div class="max-w-3xl">
                    <span class="inline-block bg-[#f5c518] text-[#1a2f6e] text-xs font-bold uppercase tracking-widest px-3 py-1.5 rounded-full mb-4 shadow-sm">
                        École Nationale d'Économie Appliquée et de Management
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight text-white mb-6">
                        Plateforme Académique de Dépôt et Consultation des Mémoires
                    </h1>
                    <p class="text-base sm:text-lg text-white/80 leading-relaxed mb-8">
                        L'ENEAM met à votre disposition son portail numérique centralisé pour le dépôt certifié, l'évaluation académique, le contrôle anti-plagiat et la valorisation des travaux de recherche des étudiants.
                    </p>

                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4">
                        <a href="{{ route('lecteur.catalogue') }}"
                            class="inline-flex items-center gap-2 rounded-md bg-[#f5c518] px-6 py-3 text-sm font-bold uppercase tracking-wider text-[#1a2f6e] hover:bg-yellow-400 shadow-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            Consulter le catalogue
                        </a>

                        @guest
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center gap-2 rounded-md border-2 border-white/80 bg-white/10 backdrop-blur px-6 py-3 text-sm font-semibold uppercase tracking-wider text-white hover:bg-white hover:text-[#1a2f6e] shadow transition">
                                S'inscrire pour accéder
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        <!-- Système d'accès et Fonctionnalités -->
        <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-2xl sm:text-3xl font-bold text-[#1a2f6e]">Comment fonctionne la plateforme ?</h2>
                <p class="text-sm text-gray-600 mt-2">Un écosystème conçu pour les étudiants, enseignants et chercheurs</p>
                <div class="h-1 bg-[#f5c518] w-20 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Carte 1 : Étudiants -->
                <div class="bg-white rounded-xl border border-gray-200 p-8 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-[#dbeafe] text-[#1a2f6e] flex items-center justify-center font-bold text-lg mb-6">
                        01
                    </div>
                    <h3 class="text-lg font-bold text-[#1a2f6e] mb-2">Dépôt Étudiant Sécurisé</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">
                        Les étudiants de l'ENEAM déposent leur mémoire au format PDF avec leur matricule officiel. Le dépôt lance l'analyse automatisée de similarité.
                    </p>
                    <span class="text-xs font-semibold text-[#2952a3] uppercase tracking-wider">Compte avec matricule</span>
                </div>

                <!-- Carte 2 : Validation & Anti-plagiat -->
                <div class="bg-white rounded-xl border border-gray-200 p-8 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-[#fef9c3] text-[#854d0e] flex items-center justify-center font-bold text-lg mb-6">
                        02
                    </div>
                    <h3 class="text-lg font-bold text-[#1a2f6e] mb-2">Contrôle & Validation</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">
                        La commission pédagogique vérifie l'intégrité, le rapport anti-plagiat et statue (validation avec publication au catalogue ou demande de révision).
                    </p>
                    <span class="text-xs font-semibold text-[#854d0e] uppercase tracking-wider">Comité académique</span>
                </div>

                <!-- Carte 3 : Consultation & Lecteurs externes -->
                <div class="bg-white rounded-xl border border-gray-200 p-8 shadow-sm hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-[#dcfce7] text-[#166534] flex items-center justify-center font-bold text-lg mb-6">
                        03
                    </div>
                    <h3 class="text-lg font-bold text-[#1a2f6e] mb-2">Catalogue & Accès Public</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">
                        Les résumés et les 4 premières pages sont librement consultables. Les lecteurs externes peuvent demander un accès complet ou une copie physique.
                    </p>
                    <span class="text-xs font-semibold text-[#166534] uppercase tracking-wider">Diffusion du savoir</span>
                </div>
            </div>

            <!-- CTA Callout ENEAM -->
            <div class="mt-12 rounded-2xl bg-[#1a2f6e] p-8 sm:p-10 text-white flex flex-col md:flex-row items-center justify-between gap-6 border-b-[4px] border-[#f5c518]">
                <div>
                    <h3 class="text-xl sm:text-2xl font-bold">Vous êtes étudiant ou chercheur à l'ENEAM ?</h3>
                    <p class="text-white/80 text-sm mt-1">Connectez-vous avec vos identifiants pour accéder à vos services dédiés.</p>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('login') }}" class="rounded-md bg-[#f5c518] text-[#1a2f6e] font-bold text-xs uppercase tracking-wider px-5 py-2.5 hover:bg-yellow-400 transition shadow">
                        Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="rounded-md border border-white text-white font-semibold text-xs uppercase tracking-wider px-5 py-2.5 hover:bg-white hover:text-[#1a2f6e] transition">
                        Créer un compte
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer ENEAM -->
        <footer class="bg-[#1a2f6e] border-t-[3px] border-[#f5c518] text-white/80 py-8 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <x-application-logo class="w-8 h-8" />
                    <div>
                        <p class="text-sm font-semibold text-white">École Nationale d'Économie Appliquée et de Management (ENEAM)</p>
                        <p class="text-xs text-white/70">Université d'Abomey-Calavi (UAC) — Cotonou, République du Bénin</p>
                    </div>
                </div>
                <div class="text-center sm:text-right text-xs">
                    <p>© 2024 ENEAM — Université d'Abomey-Calavi</p>
                    <p class="text-white/60">Gestion et Consultation des Mémoires de Fin d'Études</p>
                </div>
            </div>
        </footer>
    </body>
</html>
