<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold text-[#1e3a8a]">Inscription</h2>
        <p class="text-sm text-gray-500 mt-1">Créez votre compte sur la plateforme ENEAM</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nom complet (Prénom et Nom)')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Ex: Jean KODJO" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Adresse Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="votre.email@domaine.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <!-- Matricule Étudiant (Mis en valeur) -->
        <div class="rounded-lg border-2 border-dashed border-[#2563eb]/30 bg-[#f4f6fa] p-3.5 transition hover:border-[#2563eb]/60">
            <div class="flex items-center justify-between">
                <x-input-label for="matricule" class="text-[#1e3a8a] font-semibold">
                    {{ __('Numéro Matricule ENEAM') }}
                </x-input-label>
                <span class="text-xs bg-[#fef9c3] text-[#854d0e] font-semibold px-2 py-0.5 rounded-full uppercase">
                    Étudiant
                </span>
            </div>
            <x-text-input id="matricule" class="block mt-1.5 w-full bg-white font-mono" type="text" name="matricule" :value="old('matricule')" placeholder="Ex: 12345678" />
            <p class="mt-2 text-xs text-[#374151] flex items-start gap-1.5">
                <svg class="w-4 h-4 text-[#2563eb] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                <span><strong>Règle d'accès :</strong> Renseignez votre matricule pour ouvrir un <em>compte étudiant</em> (dépôt et suivi de mémoires). Laissez vide pour un compte <em>lecteur externe</em>.</span>
            </p>
            <x-input-error :messages="$errors->get('matricule')" class="mt-1" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password"
                            placeholder="Minimum 8 caractères" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password"
                            placeholder="Retapez votre mot de passe" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-2.5 text-sm">
                {{ __('Créer mon compte') }}
            </x-primary-button>
        </div>

        <div class="pt-4 border-t border-gray-200 text-center">
            <p class="text-xs text-gray-600">
                Vous avez déjà un compte ?
                <a href="{{ route('login') }}" class="font-semibold text-[#2563eb] hover:text-[#1e3a8a] hover:underline">
                    Se connecter
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
