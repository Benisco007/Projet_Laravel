<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Gestion des Binômes
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Enregistrement officiel des binômes d'étudiants autorisés à soutenir ensemble
                </p>
            </div>
            <a href="{{ route('admin.binomes.create') }}"
               class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-[#1e3a8a] transition">
                <svg class="w-4 h-4 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Nouveau binôme
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="rounded-r-md border-l-4 border-green-500 bg-green-50 p-4 text-sm text-green-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="text-base font-semibold">Liste des binômes officiels</h3>
                <span class="text-xs text-[#f5c518] font-mono">{{ $binomes->total() }} binôme(s)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm divide-y divide-gray-200">
                    <thead class="bg-[#1e3a8a]/5 text-left text-xs font-semibold uppercase tracking-wider text-[#1e3a8a]">
                        <tr>
                            <th class="px-6 py-3.5">Étudiant 1</th>
                            <th class="px-6 py-3.5">Étudiant 2</th>
                            <th class="px-6 py-3.5">Année académique</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($binomes as $index => $binome)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#f4f6fa]' }} hover:bg-[#eff6ff] transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#1e3a8a]">{{ $binome->etudiant1->name }}</div>
                                    <div class="text-xs text-gray-500 font-mono">
                                        Matricule : {{ $binome->etudiant1->matricule ?? 'N/A' }} · {{ $binome->etudiant1->email }}
                                    </div>
                                    @if($binome->etudiant1->filiere)
                                        <span class="inline-block mt-0.5 text-[11px] text-[#2563eb] font-medium">
                                            {{ $binome->etudiant1->filiere->code }} - {{ $binome->etudiant1->filiere->nom }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#1e3a8a]">{{ $binome->etudiant2->name }}</div>
                                    <div class="text-xs text-gray-500 font-mono">
                                        Matricule : {{ $binome->etudiant2->matricule ?? 'N/A' }} · {{ $binome->etudiant2->email }}
                                    </div>
                                    @if($binome->etudiant2->filiere)
                                        <span class="inline-block mt-0.5 text-[11px] text-[#2563eb] font-medium">
                                            {{ $binome->etudiant2->filiere->code }} - {{ $binome->etudiant2->filiere->nom }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-700 font-mono text-xs">
                                    {{ $binome->annee_academique }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <form id="form-supp-binome-{{ $binome->id }}" method="POST"
                                          action="{{ route('admin.binomes.destroy', $binome) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button"
                                            onclick="Popup.confirmer(
                                                'Êtes-vous sûr de vouloir dissoudre ce binôme ? Cette action supprimera l\'association officielle.',
                                                () => document.getElementById('form-supp-binome-{{ $binome->id }}').submit(),
                                                'Dissoudre',
                                                'Annuler'
                                            )"
                                            class="inline-flex items-center gap-1 rounded px-2.5 py-1 text-xs font-semibold text-red-600 hover:bg-red-50 hover:text-red-800 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Dissoudre
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    <div class="mx-auto w-12 h-12 rounded-full bg-[#dbeafe] text-[#1e3a8a] flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <p class="font-semibold text-gray-700">Aucun binôme enregistré pour le moment</p>
                                    <p class="text-xs text-gray-400 mt-1">Cliquez sur « Nouveau binôme » pour associer deux étudiants.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($binomes->hasPages())
                <div class="p-4 border-t border-gray-100 bg-[#f4f6fa]/40">
                    {{ $binomes->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
