<x-guest-layout>
    <!-- En-tête compact de la carte -->
    <div class="text-center mb-5">
        <h2 class="text-xl font-extrabold text-[#1e3a8a] font-display">Connexion</h2>
        <p class="text-xs text-gray-500 mt-1">Accédez à votre espace institutionnel ENEAM</p>
    </div>

    <!-- Sélecteur de profil (Onglets modernes compacts) -->
    <div class="grid grid-cols-2 p-1 bg-gray-100 rounded-lg mb-5 text-xs font-semibold">
        <a href="{{ route('otp.send') }}"
           class="py-2 text-center text-gray-600 hover:text-[#1e3a8a] rounded-md transition flex items-center justify-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-[#2563eb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Étudiant (Matricule)
        </a>
        <span class="py-2 text-center bg-white text-[#1e3a8a] rounded-md shadow-sm font-bold flex items-center justify-center gap-1.5">
            Personnel / Externe
        </span>
    </div>

    <!-- Statut de session éventuel -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Adresse Email -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                Adresse Email
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="prenom.nom@eneam.bj"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#2563eb] focus:border-[#2563eb] text-gray-800 transition shadow-sm placeholder:text-gray-400">
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Mot de passe -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                    Mot de passe
                </label>
                @if (Route::has('password.request'))
                    <a class="text-xs text-[#2563eb] hover:text-[#1e3a8a] font-medium hover:underline" href="{{ route('password.request') }}">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm focus:ring-2 focus:ring-[#2563eb] focus:border-[#2563eb] text-gray-800 transition shadow-sm placeholder:text-gray-400">
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Se souvenir de moi -->
        <div class="flex items-center pt-0.5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input id="remember_me"
                       type="checkbox"
                       class="rounded border-gray-300 text-[#2563eb] shadow-sm focus:ring-[#f5c518]"
                       name="remember">
                <span class="ms-2 text-xs text-gray-600">Se souvenir de moi</span>
            </label>
        </div>

        <!-- Bouton Connexion -->
        <div class="pt-1">
            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-[#2563eb] hover:bg-[#1e3a8a] text-white font-bold text-xs uppercase tracking-wider shadow transition duration-150">
                Se connecter
            </button>
        </div>

        <!-- Inscription externe -->
        <div class="pt-3 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-500">
                Vous êtes lecteur externe ?
                <a href="{{ route('register') }}" class="font-bold text-[#2563eb] hover:text-[#1e3a8a] hover:underline">
                    Créer un compte
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
