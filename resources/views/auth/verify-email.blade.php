<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-xl font-bold text-[#1a2f6e]">Vérification de l'adresse email</h2>
    </div>

    <div class="mb-4 text-sm text-[#374151] leading-relaxed">
        {{ __('Merci de votre inscription ! Avant de commencer, pourriez-vous vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer ? Si vous ne l\'avez pas reçu, nous vous en enverrons volontiers un nouveau.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 bg-[#dcfce7] border-l-4 border-green-500 text-[#166534] p-3 rounded-r-md text-sm font-medium shadow-sm">
            {{ __('Un nouveau lien de vérification a été envoyé à l\'adresse email fournie lors de l\'inscription.') }}
        </div>
    @endif

    <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                {{ __('Renvoyer l\'email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2952a3]">
                {{ __('Se déconnecter') }}
            </button>
        </form>
    </div>
</x-guest-layout>
