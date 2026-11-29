<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Accueil
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Bienvenue sur la plateforme académique de l'ENEAM
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase font-semibold tracking-wider text-gray-500">Rôle :</span>
                <span class="rounded-full bg-[#1e3a8a] text-[#f5c518] px-3 py-1 text-xs font-semibold uppercase tracking-wider">
                    {{ Auth::user()->role ?? 'Utilisateur' }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('admin.messages')

        <!-- Hero Card -->
        <div class="bg-gradient-to-r from-[#1e3a8a] via-[#203f8a] to-[#2563eb] rounded-xl p-6 sm:p-8 text-white shadow-md relative overflow-hidden mb-8">
            <div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
                <x-application-logo class="w-64 h-64" />
            </div>
            <div class="relative z-10 max-w-2xl">
                <span class="inline-block bg-[#f5c518] text-[#1e3a8a] text-xs uppercase font-bold tracking-wider px-3 py-1 rounded-full mb-3">
                    Espace Numérique Sécurisé
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-white mb-2">
                    Bonjour, {{ Auth::user()->name }} !
                </h1>
                <p class="text-white/80 text-sm sm:text-base leading-relaxed">
                    Accédez à vos services académiques, effectuez vos dépôts de mémoires et explorez les travaux de recherche de l'École Nationale d'Économie Appliquée et de Management.
                </p>
            </div>
        </div>

        <!-- Role-Specific Action Grid -->
        <h3 class="text-lg font-bold text-[#1e3a8a] mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-[#f5c518]" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Accès rapide à vos services
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @if (Auth::user()->role === 'etudiant')
                <!-- Étudiant cards -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between group">
                    <div class="p-6">
                        <div class="w-12 h-12 rounded-lg bg-[#dbeafe] text-[#1e3a8a] flex items-center justify-center mb-4 group-hover:bg-[#1e3a8a] group-hover:text-[#f5c518] transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <h4 class="font-bold text-lg text-[#1e3a8a] mb-2">Mes Mémoires</h4>
                        <p class="text-sm text-gray-600 mb-4">Consultez l'historique de vos dépôts, les statuts de validation et les rapports anti-plagiat.</p>
                    </div>
                    <div class="px-6 py-3 bg-[#f4f6fa] border-t border-gray-100 flex justify-end">
                        <a href="{{ route('etudiant.dashboard') }}" class="text-sm font-semibold text-[#2563eb] hover:text-[#1e3a8a] flex items-center gap-1">
                            Accéder au suivi &rarr;
                        </a>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between group">
                    <div class="p-6">
                        <div class="w-12 h-12 rounded-lg bg-[#fef9c3] text-[#854d0e] flex items-center justify-center mb-4 group-hover:bg-[#1e3a8a] group-hover:text-[#f5c518] transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        </div>
                        <h4 class="font-bold text-lg text-[#1e3a8a] mb-2">Nouveau Dépôt</h4>
                        <p class="text-sm text-gray-600 mb-4">Déposez votre document de mémoire au format PDF pour lancer la vérification et l'analyse anti-plagiat.</p>
                    </div>
                    <div class="px-6 py-3 bg-[#f4f6fa] border-t border-gray-100 flex justify-end">
                        <a href="{{ route('etudiant.deposer') }}" class="text-sm font-semibold text-[#2563eb] hover:text-[#1e3a8a] flex items-center gap-1">
                            Déposer un mémoire &rarr;
                        </a>
                    </div>
                </div>
            @endif

            @if (Auth::user()->role === 'validateur' || Auth::user()->role === 'admin')
                <!-- Validateur cards -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between group">
                    <div class="p-6">
                        <div class="w-12 h-12 rounded-lg bg-[#dcfce7] text-[#166534] flex items-center justify-center mb-4 group-hover:bg-[#1e3a8a] group-hover:text-[#f5c518] transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h4 class="font-bold text-lg text-[#1e3a8a] mb-2">Espace Validation</h4>
                        <p class="text-sm text-gray-600 mb-4">Examinez les mémoires soumis, consultez les analyses de similarité et statuez (valider / rejeter).</p>
                    </div>
                    <div class="px-6 py-3 bg-[#f4f6fa] border-t border-gray-100 flex justify-end">
                        <a href="{{ route('validation.index') }}" class="text-sm font-semibold text-[#2563eb] hover:text-[#1e3a8a] flex items-center gap-1">
                            Gérer les validations &rarr;
                        </a>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between group">
                    <div class="p-6">
                        <div class="w-12 h-12 rounded-lg bg-[#fef9c3] text-[#854d0e] flex items-center justify-center mb-4 group-hover:bg-[#1e3a8a] group-hover:text-[#f5c518] transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        </div>
                        <h4 class="font-bold text-lg text-[#1e3a8a] mb-2">Notifications</h4>
                        <p class="text-sm text-gray-600 mb-4">Consultez l'historique complet de vos notifications système et alertes de validation.</p>
                    </div>
                    <div class="px-6 py-3 bg-[#f4f6fa] border-t border-gray-100 flex justify-end">
                        <a href="{{ route('validation.notifications.index') }}" class="text-sm font-semibold text-[#2563eb] hover:text-[#1e3a8a] flex items-center gap-1">
                            Voir mes notifications &rarr;
                        </a>
                    </div>
                </div>
            @endif

            @if (Auth::user()->role === 'admin')
                <!-- Admin specific cards -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between group">
                    <div class="p-6">
                        <div class="w-12 h-12 rounded-lg bg-[#dbeafe] text-[#1e3a8a] flex items-center justify-center mb-4 group-hover:bg-[#1e3a8a] group-hover:text-[#f5c518] transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <h4 class="font-bold text-lg text-[#1e3a8a] mb-2">Filières ENEAM</h4>
                        <p class="text-sm text-gray-600 mb-4">Gérez les départements, cycles et filières d'enseignement enregistrés dans le système.</p>
                    </div>
                    <div class="px-6 py-3 bg-[#f4f6fa] border-t border-gray-100 flex justify-end">
                        <a href="{{ route('admin.filieres.index') }}" class="text-sm font-semibold text-[#2563eb] hover:text-[#1e3a8a] flex items-center gap-1">
                            Administrer les filières &rarr;
                        </a>
                    </div>
                </div>

                @if (Route::has('admin.memoires.index'))
                    <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between group">
                        <div class="p-6">
                            <div class="w-12 h-12 rounded-lg bg-[#fef9c3] text-[#854d0e] flex items-center justify-center mb-4 group-hover:bg-[#1e3a8a] group-hover:text-[#f5c518] transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"></path></svg>
                            </div>
                            <h4 class="font-bold text-lg text-[#1e3a8a] mb-2">Tous les Mémoires</h4>
                            <p class="text-sm text-gray-600 mb-4">Vue d'ensemble de tous les mémoires avec filtrage multi-statuts et gestion globale.</p>
                        </div>
                        <div class="px-6 py-3 bg-[#f4f6fa] border-t border-gray-100 flex justify-end">
                            <a href="{{ route('admin.memoires.index') }}" class="text-sm font-semibold text-[#2563eb] hover:text-[#1e3a8a] flex items-center gap-1">
                                Superviser les mémoires &rarr;
                            </a>
                        </div>
                    </div>
                @endif

                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between group">
                    <div class="p-6">
                        <div class="w-12 h-12 rounded-lg bg-[#fee2e2] text-[#991b1b] flex items-center justify-center mb-4 group-hover:bg-[#1e3a8a] group-hover:text-[#f5c518] transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h4 class="font-bold text-lg text-[#1e3a8a] mb-2">Demandes d'accès</h4>
                        <p class="text-sm text-gray-600 mb-4">Gérez les demandes d'achat et consultations des lecteurs externes.</p>
                    </div>
                    <div class="px-6 py-3 bg-[#f4f6fa] border-t border-gray-100 flex justify-end">
                        <a href="{{ route('admin.demandes.index') }}" class="text-sm font-semibold text-[#2563eb] hover:text-[#1e3a8a] flex items-center gap-1">
                            Traiter les demandes &rarr;
                        </a>
                    </div>
                </div>
            @endif

            <!-- Common Catalogue Card for all -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between group">
                <div class="p-6">
                    <div class="w-12 h-12 rounded-lg bg-[#e0e7ff] text-[#1e3a8a] flex items-center justify-center mb-4 group-hover:bg-[#1e3a8a] group-hover:text-[#f5c518] transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h4 class="font-bold text-lg text-[#1e3a8a] mb-2">Catalogue des Mémoires</h4>
                    <p class="text-sm text-gray-600 mb-4">Recherchez et consultez les mémoires validés des différentes promotions et filières.</p>
                </div>
                <div class="px-6 py-3 bg-[#f4f6fa] border-t border-gray-100 flex justify-end">
                    <a href="{{ route('lecteur.catalogue') }}" class="text-sm font-semibold text-[#2563eb] hover:text-[#1e3a8a] flex items-center gap-1">
                        Explorer le catalogue &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
