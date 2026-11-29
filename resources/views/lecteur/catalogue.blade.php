<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Catalogue des Mémoires
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Fonds documentaire académique de l'École Nationale d'Économie Appliquée et de Management
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Documents validés :</span>
                <span class="rounded-full bg-[#1e3a8a] text-[#f5c518] px-3 py-1 text-xs font-bold">
                    {{ $memoires->total() }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('admin.messages')
        @include('lecteur.onglets')

        <!-- Barre de recherche ENEAM -->
        <form method="GET" action="{{ route('lecteur.catalogue') }}"
            class="mb-8 rounded-xl bg-white p-5 border border-gray-200 shadow-sm flex flex-col md:flex-row gap-3 items-stretch md:items-center">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" name="recherche" value="{{ $recherche }}"
                    placeholder="Rechercher par titre, auteur, mots-clés ou résumé..."
                    class="w-full rounded-md border-gray-300 pl-10 text-sm shadow-sm focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] focus:ring-opacity-40">
            </div>

            <div class="w-full md:w-64">
                <select name="filiere" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] focus:ring-opacity-40">
                    <option value="">Toutes les filières</option>
                    @foreach ($filieres as $filiere)
                        <option value="{{ $filiere->id }}" @selected($filiereId === $filiere->id)>
                            {{ $filiere->code }} — {{ $filiere->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                    class="w-full md:w-auto inline-flex items-center justify-center gap-2 rounded-md bg-[#2563eb] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#1e3a8a] transition">
                    <svg class="w-4 h-4 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Rechercher
                </button>

                @if ($recherche !== '' || $filiereId)
                    <a href="{{ route('lecteur.catalogue') }}"
                        class="rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 transition" title="Effacer les filtres">
                        ✕
                    </a>
                @endif
            </div>
        </form>

        <!-- Grille des Mémoires -->
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($memoires as $memoire)
                @include('lecteur.carte', ['memoire' => $memoire])
            @empty
                <div class="col-span-full rounded-xl bg-white p-12 text-center border border-gray-200 shadow-sm">
                    <div class="mx-auto w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-base font-bold text-[#1e3a8a]">Aucun mémoire trouvé</h3>
                    <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">Aucun document validé ne correspond à vos critères de recherche. Essayez d'autres mots-clés ou réinitialisez les filtres.</p>
                    @if ($recherche !== '' || $filiereId)
                        <a href="{{ route('lecteur.catalogue') }}" class="mt-4 inline-block text-xs font-semibold text-[#2563eb] hover:underline">
                            Réinitialiser la recherche
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $memoires->links() }}
        </div>
    </div>
</x-app-layout>
