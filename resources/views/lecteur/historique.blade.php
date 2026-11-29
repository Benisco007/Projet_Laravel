<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Historique de Lecture
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Historique chronologique des mémoires que vous avez consultés
                </p>
            </div>
            <span class="rounded-full bg-[#1e3a8a] text-[#f5c518] px-3 py-1 text-xs font-bold">
                {{ $lectures->total() }} consultation(s)
            </span>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('lecteur.onglets')

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="text-base font-semibold">Dernières lectures</h3>
                <span class="text-xs text-[#f5c518] font-medium tracking-wider uppercase">Journal d'accès</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-[#1e3a8a]/5 text-left text-xs font-semibold uppercase tracking-wider text-[#1e3a8a]">
                        <tr>
                            <th class="px-6 py-3.5">Date de consultation</th>
                            <th class="px-6 py-3.5">Titre du mémoire</th>
                            <th class="px-6 py-3.5">Filière</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($lectures as $index => $lecture)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#f4f6fa]' }} hover:bg-[#eff6ff] transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-mono">
                                    {{ $lecture->date_lecture->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('lecteur.detail', $lecture->memoire) }}"
                                        class="font-semibold text-[#1e3a8a] hover:text-[#2563eb] hover:underline line-clamp-1">
                                        {{ $lecture->memoire->titre }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f4f6fa] text-[#1e3a8a] border border-gray-200">
                                        {{ $lecture->memoire->filiere?->code ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('lecteur.detail', $lecture->memoire) }}"
                                        class="text-xs font-semibold text-[#2563eb] hover:text-[#1e3a8a] hover:underline">
                                        Relire &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    <p class="text-sm">Vous n'avez encore consulté aucun mémoire.</p>
                                    <a href="{{ route('lecteur.catalogue') }}" class="mt-2 inline-block text-xs font-semibold text-[#2563eb] hover:underline">
                                        Consulter le catalogue maintenant &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $lectures->links() }}
        </div>
    </div>
</x-app-layout>
