<div class="mb-6 flex flex-wrap gap-2 text-sm">
    @foreach (['lecteur.catalogue' => 'Catalogue Général', 'lecteur.favoris' => 'Mes Favoris', 'lecteur.historique' => 'Historique de lecture'] as $nomRoute => $libelle)
        @php
            $isActif = request()->routeIs($nomRoute);
        @endphp
        <a href="{{ route($nomRoute) }}"
            class="rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wider transition {{ $isActif ? 'bg-[#1a2f6e] text-[#f5c518] shadow' : 'bg-white text-gray-700 hover:bg-[#eff6ff] hover:text-[#1a2f6e] border border-gray-200' }}">
            {{ $libelle }}
        </a>
    @endforeach
</div>
