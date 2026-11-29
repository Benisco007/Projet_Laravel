<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-xl font-bold text-[#1a2f6e]">Mot de passe oublié</h2>
    </div>

    <div class="mb-4 text-sm text-[#374151] leading-relaxed">
        {{ __('Vous avez oublié votre mot de passe ? Indiquez votre adresse email institutionnelle ou personnelle et nous vous ferons parvenir un lien pour en choisir un nouveau.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Adresse Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="prenom.nom@uac.bj" />
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-2.5 text-sm">
                {{ __('Envoyer le lien de réinitialisation') }}
            </x-primary-button>
        </div>

        <div class="pt-4 border-t border-gray-200 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#2952a3] hover:text-[#1a2f6e] hover:underline">
                &larr; Retour à la page de connexion
            </a>
        </div>
    </form>
</x-guest-layout>
