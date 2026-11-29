<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold text-[#1e3a8a]">Vérification du Code</h2>
        <p class="text-sm text-gray-500 mt-1">
            Entrez le code à 6 chiffres reçu par mail
        </p>
    </div>

    @if(session('info'))
        <div class="mb-4 p-3 bg-blue-50 border-l-4 border-blue-500 text-blue-700 text-sm rounded-r-md">
            {{ session('info') }}
        </div>
    @endif

    <form method="POST" action="{{ route('otp.verify.post') }}">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user_id }}">

        <div class="mb-5">
            <x-input-label for="code" value="Code de vérification (6 chiffres)" class="text-center" />
            <input id="code" type="text" name="code" required maxlength="6" autofocus
                   placeholder="000000"
                   class="mt-2 w-full border border-gray-300 rounded-md px-3 py-2.5
                          text-center text-3xl font-extrabold tracking-[0.3em] font-mono text-[#1e3a8a] bg-[#f4f6fa]
                          focus:ring-2 focus:ring-[#2563eb] focus:border-transparent">
            <x-input-error :messages="$errors->get('code')" class="mt-1 text-center" />
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-md bg-[#2563eb] px-4 py-2.5 text-sm font-semibold uppercase tracking-wider text-white shadow-md hover:bg-[#1e3a8a] focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:ring-offset-2 transition duration-150">
            Se connecter
        </button>
    </form>

    <div class="mt-4 text-center text-sm">
        <a href="{{ route('otp.send') }}" class="text-[#2563eb] hover:text-[#1e3a8a] hover:underline font-medium">
            &larr; Ressaisir mon matricule
        </a>
    </div>
</x-guest-layout>
