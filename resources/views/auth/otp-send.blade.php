<x-guest-layout>
    <!-- En-tête compact de la carte -->
    <div class="text-center mb-5">
        <h2 class="text-xl font-extrabold text-[#1e3a8a] font-display">Espace Étudiant</h2>
        <p class="text-xs text-gray-500 mt-1">Connexion par Matricule officiel ENEAM</p>
    </div>

    <!-- Sélecteur de profil (Onglets modernes compacts) -->
    <div class="grid grid-cols-2 p-1 bg-gray-100 rounded-lg mb-5 text-xs font-semibold">
        <span class="py-2 text-center bg-white text-[#1e3a8a] rounded-md shadow-sm font-bold flex items-center justify-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-[#2563eb]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Étudiant (Matricule)
        </span>
        <a href="{{ route('login') }}"
           class="py-2 text-center text-gray-600 hover:text-[#1e3a8a] rounded-md transition flex items-center justify-center gap-1.5">
            Personnel / Externe
        </a>
    </div>

    @if(session('info'))
        <div class="mb-4 p-3 bg-blue-50 border-l-4 border-blue-500 text-blue-700 text-xs rounded-r-md">
            {{ session('info') }}
        </div>
    @endif

    <form method="POST" action="{{ route('otp.send.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="matricule" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">
                Matricule Étudiant *
            </label>
            <input id="matricule"
                   type="text"
                   name="matricule"
                   value="{{ old('matricule') }}"
                   required
                   autofocus
                   placeholder="ex: 10204422"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm font-mono uppercase tracking-wider focus:ring-2 focus:ring-[#2563eb] focus:border-[#2563eb] text-gray-800 transition shadow-sm placeholder:text-gray-400">
            <p class="text-[11px] text-gray-500 mt-1">Un code de validation OTP à 6 chiffres sera envoyé à votre email institutionnel.</p>
            <x-input-error :messages="$errors->get('matricule')" class="mt-1" />
        </div>

        <div class="pt-1">
            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-lg bg-[#2563eb] hover:bg-[#1e3a8a] text-white font-bold text-xs uppercase tracking-wider shadow transition duration-150">
                Recevoir mon code OTP &rarr;
            </button>
        </div>

        <div class="pt-3 border-t border-gray-100 text-center">
            <p class="text-xs text-gray-500">
                Vous n'avez pas de matricule ENEAM ?
                <a href="{{ route('login') }}" class="font-bold text-[#2563eb] hover:text-[#1e3a8a] hover:underline">
                    Connexion par email
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>
