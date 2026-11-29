<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Filières d'Enseignement
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Gestion des filières et départements académiques de l'ENEAM
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.demandes.index') }}"
                    class="inline-flex items-center rounded-md border border-[#2563eb] bg-white px-4 py-2 text-xs font-semibold uppercase tracking-wider text-[#2563eb] shadow-sm hover:bg-[#2563eb] hover:text-white transition">
                    Demandes d'accès
                </a>
                <a href="{{ route('admin.filieres.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-md bg-[#2563eb] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-[#1e3a8a] transition">
                    <svg class="w-4 h-4 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Nouvelle filière
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('admin.messages')

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="text-base font-semibold">Répertoire des filières</h3>
                <span class="text-xs text-[#f5c518] font-medium tracking-wider uppercase">{{ $filieres->count() }} filière(s)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-[#1e3a8a]/5 text-left text-xs font-semibold uppercase tracking-wider text-[#1e3a8a]">
                        <tr>
                            <th class="px-6 py-3.5">Code</th>
                            <th class="px-6 py-3.5">Intitulé de la filière</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($filieres as $index => $filiere)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#f4f6fa]' }} hover:bg-[#eff6ff] transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-[#1e3a8a] text-[#f5c518]">
                                        {{ $filiere->code }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#1e3a8a]">{{ $filiere->nom }}</div>
                                    @if ($filiere->description)
                                        <div class="text-xs text-gray-500 mt-0.5 line-clamp-1">{{ $filiere->description }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('admin.filieres.edit', $filiere) }}"
                                            class="inline-flex items-center gap-1 rounded bg-white px-2.5 py-1 text-xs font-medium text-[#2563eb] border border-[#2563eb] hover:bg-[#2563eb] hover:text-white transition">
                                            Modifier
                                        </a>
                                        <form id="form-supp-filiere-{{ $filiere->id }}" method="POST" action="{{ route('admin.filieres.destroy', $filiere) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button"
                                            onclick="Popup.confirmer(
                                                'Confirmez-vous la suppression de la filière {{ $filiere->nom }} ({{ $filiere->code }}) ? Cette action est irréversible.',
                                                () => document.getElementById('form-supp-filiere-{{ $filiere->id }}').submit(),
                                                'Supprimer',
                                                'Annuler'
                                            )"
                                            class="inline-flex items-center gap-1 rounded bg-white px-2.5 py-1 text-xs font-medium text-red-600 border border-red-300 hover:bg-red-600 hover:text-white transition">
                                            Supprimer
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-12 text-center text-gray-500">
                                    <div class="mx-auto w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    </div>
                                    <p class="text-sm font-medium">Aucune filière enregistrée pour le moment.</p>
                                    <a href="{{ route('admin.filieres.create') }}" class="mt-3 inline-block text-xs font-semibold text-[#2563eb] hover:underline">
                                        Ajouter la première filière &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
