<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Mes Mémoires Favoris
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Retrouvez rapidement les travaux de recherche que vous avez enregistrés
                </p>
            </div>
            <span class="rounded-full bg-[#1e3a8a] text-[#f5c518] px-3 py-1 text-xs font-bold">
                {{ $memoires->total() }} favori(s)
            </span>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('admin.messages')
        @include('lecteur.onglets')

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($memoires as $memoire)
                @include('lecteur.carte', ['memoire' => $memoire])
            @empty
                <div class="col-span-full rounded-xl bg-white p-12 text-center border border-gray-200 shadow-sm">
                    <div class="mx-auto w-12 h-12 rounded-full bg-[#fef9c3] text-[#854d0e] flex items-center justify-center mb-3">
                        <span class="text-xl">★</span>
                    </div>
                    <h3 class="text-base font-bold text-[#1e3a8a]">Aucun mémoire dans vos favoris</h3>
                    <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">Parcourez le catalogue et cliquez sur « Ajouter aux favoris » sur la fiche d'un document pour le retrouver ici.</p>
                    <a href="{{ route('lecteur.catalogue') }}"
                        class="mt-4 inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#1e3a8a] transition shadow-sm">
                        Explorer le catalogue
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $memoires->links() }}
        </div>
    </div>
</x-app-layout>
