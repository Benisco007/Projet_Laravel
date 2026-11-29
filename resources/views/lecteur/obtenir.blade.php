<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Obtenir le mémoire complet
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Sélectionnez la formule d'accès qui correspond à votre besoin
                </p>
            </div>
            <a href="{{ route('lecteur.detail', $memoire) }}" class="text-sm font-medium text-[#2563eb] hover:text-[#1e3a8a] hover:underline flex items-center gap-1">
                &larr; Retour à la fiche
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @include('admin.messages')

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 text-white">
                <h3 class="text-base font-semibold">Modalités d'accès au document</h3>
            </div>

            <form method="GET" action="{{ route('lecteur.paiement', $memoire) }}" class="p-6">
                <div class="mb-5 pb-4 border-b border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">Document sélectionné :</span>
                    <h4 class="font-bold text-[#1e3a8a] text-base mt-1">{{ $memoire->titre }}</h4>
                    <p class="text-xs text-gray-600 mt-0.5">{{ $memoire->etudiant?->name }} · {{ $memoire->filiere?->nom }}</p>
                </div>

                <div class="space-y-4 mt-4">
                    <!-- Option 1 : Bibliothèque -->
                    <label class="flex items-start justify-between gap-4 rounded-lg border-2 border-gray-200 p-4 hover:border-[#2563eb] hover:bg-[#f4f6fa] cursor-pointer transition">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="mode" value="bibliotheque" required
                                class="text-[#2563eb] focus:ring-[#f5c518] h-5 w-5 mt-0.5">
                            <div>
                                <span class="font-bold text-[#1e3a8a] block text-base">Consulter sur place à la bibliothèque</span>
                                <p class="text-xs text-gray-600 mt-1">
                                    Accès physique dans les locaux de la bibliothèque universitaire de l'ENEAM.
                                </p>
                            </div>
                        </div>
                        <span class="font-bold text-xs uppercase tracking-wider text-green-700 bg-green-100 px-3 py-1.5 rounded-full shrink-0">
                            Gratuit
                        </span>
                    </label>

                    <!-- Option 2 : Version numérique immédiate -->
                    <label class="flex items-start justify-between gap-4 rounded-lg border-2 border-gray-200 p-4 hover:border-[#2563eb] hover:bg-[#f4f6fa] cursor-pointer transition">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="mode" value="en_ligne" required
                                class="text-[#2563eb] focus:ring-[#f5c518] h-5 w-5 mt-0.5">
                            <div>
                                <span class="font-bold text-[#1e3a8a] block text-base">Obtenir la version numérique (PDF)</span>
                                <p class="text-xs text-gray-600 mt-1">
                                    Déblocage immédiat de la lecture intégrale et téléchargement du document complet.
                                </p>
                            </div>
                        </div>
                        <span class="font-extrabold text-sm text-[#1e3a8a] bg-[#f5c518]/30 border border-[#f5c518] px-3.5 py-1.5 rounded-md shrink-0">
                            3 000 FCFA
                        </span>
                    </label>
                </div>

                <div class="mt-8 flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('lecteur.detail', $memoire) }}" class="text-sm font-medium text-gray-600 hover:text-[#1e3a8a] hover:underline">
                        Annuler
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-6 py-2.5 text-sm font-semibold uppercase tracking-wider text-white shadow hover:bg-[#1e3a8a] transition">
                        Continuer &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
