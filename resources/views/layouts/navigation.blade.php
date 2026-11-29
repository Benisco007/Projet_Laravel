<nav x-data="{ open: false }" class="bg-[#1e3a8a] border-b-[3px] border-[#f5c518] text-white shadow-md">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-18">
            <div class="flex items-center">
                <!-- Logo & Platform Name -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group py-2">
                        <x-application-logo class="block h-10 w-10 transition transform group-hover:scale-105" />
                        <div class="flex flex-col">
                            <span class="font-bold text-lg leading-tight tracking-wide text-white">ENEAM</span>
                            <span class="text-xs text-[#f5c518] font-medium tracking-wider uppercase">Gestion des Mémoires</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Accueil') }}
                    </x-nav-link>

                    <x-nav-link :href="route('lecteur.catalogue')" :active="request()->routeIs('lecteur.catalogue') || request()->routeIs('lecteur.detail') || request()->routeIs('lecteur.lire')">
                        Catalogue
                    </x-nav-link>

                    @auth
                        @if (Auth::user()->role === 'etudiant')
                            <x-nav-link :href="route('etudiant.dashboard')" :active="request()->routeIs('etudiant.dashboard') || request()->routeIs('etudiant.show')">
                                Mes Mémoires
                            </x-nav-link>
                            <x-nav-link :href="route('etudiant.deposer')" :active="request()->routeIs('etudiant.deposer')">
                                Déposer un mémoire
                            </x-nav-link>
                        @endif

                        @if (Auth::user()->role === 'validateur')
                            <x-nav-link :href="route('validation.index')" :active="request()->routeIs('validation.*')">
                                Validation
                            </x-nav-link>
                        @endif

                        @if (Auth::user()->role === 'admin')
                            <x-nav-link :href="route('admin.filieres.index')" :active="request()->routeIs('admin.filieres.*')">
                                Filières
                            </x-nav-link>
                            <x-nav-link :href="route('admin.binomes.index')" :active="request()->routeIs('admin.binomes.*')">
                                Binômes
                            </x-nav-link>
                            @if (Route::has('admin.memoires.index'))
                                <x-nav-link :href="route('admin.memoires.index')" :active="request()->routeIs('admin.memoires.*')">
                                    Mémoires
                                </x-nav-link>
                            @endif
                            <x-nav-link :href="route('admin.demandes.index')" :active="request()->routeIs('admin.demandes.*')">
                                Demandes
                            </x-nav-link>
                            <x-nav-link :href="route('validation.index')" :active="request()->routeIs('validation.*')">
                                Validation
                            </x-nav-link>
                        @endif

                        @if (Auth::user()->role === 'lecteur' || Auth::user()->role === 'externe')
                            <x-nav-link :href="route('lecteur.favoris')" :active="request()->routeIs('lecteur.favoris')">
                                Mes favoris
                            </x-nav-link>
                            <x-nav-link :href="route('lecteur.historique')" :active="request()->routeIs('lecteur.historique')">
                                Historique
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right side items: Notifications + User dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 sm:gap-4">
                @auth
                    <!-- Notifications Cloche -->
                    <div class="flex items-center">
                        @include('validation.cloche')
                    </div>

                    <!-- Settings Dropdown -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-[#2563eb] text-sm leading-4 font-medium rounded-md text-white bg-[#2563eb]/80 hover:bg-[#2563eb] focus:outline-none focus:ring-2 focus:ring-[#f5c518] transition ease-in-out duration-150">
                                <div class="flex items-center gap-2">
                                    <span class="inline-block w-2 h-2 rounded-full bg-[#f5c518]"></span>
                                    <span>{{ Auth::user()->name }}</span>
                                    <span class="text-xs bg-[#1e3a8a] px-2 py-0.5 rounded text-[#f5c518] font-semibold uppercase">{{ Auth::user()->role }}</span>
                                </div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Mon profil') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600 hover:text-red-700">
                                    {{ __('Se déconnecter') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-white hover:text-[#f5c518] transition">Connexion</a>
                        <a href="{{ route('register') }}" class="bg-[#f5c518] text-[#1e3a8a] hover:bg-yellow-400 font-semibold px-3 py-1.5 rounded-md text-sm transition">S'inscrire</a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger for Mobile -->
            <div class="-me-2 flex items-center sm:hidden">
                @auth
                    <div class="mr-3">
                        @include('validation.cloche')
                    </div>
                @endauth
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white/80 hover:text-white hover:bg-[#2563eb] focus:outline-none focus:bg-[#2563eb] focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#16275a] border-t border-[#2563eb]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Accueil') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('lecteur.catalogue')" :active="request()->routeIs('lecteur.catalogue')">
                Catalogue
            </x-responsive-nav-link>

            @auth
                @if (Auth::user()->role === 'etudiant')
                    <x-responsive-nav-link :href="route('etudiant.dashboard')" :active="request()->routeIs('etudiant.dashboard')">
                        Mes Mémoires
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('etudiant.deposer')" :active="request()->routeIs('etudiant.deposer')">
                        Déposer un mémoire
                    </x-responsive-nav-link>
                @endif

                @if (Auth::user()->role === 'validateur')
                    <x-responsive-nav-link :href="route('validation.index')" :active="request()->routeIs('validation.*')">
                        Validation
                    </x-responsive-nav-link>
                @endif

                @if (Auth::user()->role === 'admin')
                    <x-responsive-nav-link :href="route('admin.filieres.index')" :active="request()->routeIs('admin.filieres.*')">
                        Filières
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.binomes.index')" :active="request()->routeIs('admin.binomes.*')">
                        Binômes
                    </x-responsive-nav-link>
                    @if (Route::has('admin.memoires.index'))
                        <x-responsive-nav-link :href="route('admin.memoires.index')" :active="request()->routeIs('admin.memoires.*')">
                            Mémoires
                        </x-responsive-nav-link>
                    @endif
                    <x-responsive-nav-link :href="route('admin.demandes.index')" :active="request()->routeIs('admin.demandes.*')">
                        Demandes
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('validation.index')" :active="request()->routeIs('validation.*')">
                        Validation
                    </x-responsive-nav-link>
                @endif

                @if (Auth::user()->role === 'lecteur' || Auth::user()->role === 'externe')
                    <x-responsive-nav-link :href="route('lecteur.favoris')" :active="request()->routeIs('lecteur.favoris')">
                        Mes favoris
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('lecteur.historique')" :active="request()->routeIs('lecteur.historique')">
                        Historique
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-[#2563eb]">
            @auth
                <div class="px-4">
                    <div class="font-semibold text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-[#f5c518]">{{ Auth::user()->email }} ({{ Auth::user()->role }})</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Mon profil') }}
                    </x-responsive-nav-link>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Se déconnecter') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 py-2 space-y-2">
                    <a href="{{ route('login') }}" class="block text-white font-medium hover:text-[#f5c518]">Connexion</a>
                    <a href="{{ route('register') }}" class="block text-[#f5c518] font-medium">Inscription</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
