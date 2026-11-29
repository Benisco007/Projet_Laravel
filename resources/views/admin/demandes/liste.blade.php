<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1a2f6e] leading-tight">
                    Demandes d'accès et d'achat
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Gestion des consultations payantes et requêtes de documents complets
                </p>
            </div>
            <a href="{{ route('admin.filieres.index') }}" class="text-sm font-medium text-[#2952a3] hover:text-[#1a2f6e] hover:underline flex items-center gap-1">
                &larr; Gestion des filières
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('admin.messages')

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1a2f6e] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="text-base font-semibold">Registre des commandes & demandes</h3>
                <span class="text-xs text-[#f5c518] font-medium tracking-wider uppercase">{{ $demandes->total() }} demande(s)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-[#1a2f6e]/5 text-left text-xs font-semibold uppercase tracking-wider text-[#1a2f6e]">
                        <tr>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5">Demandeur</th>
                            <th class="px-6 py-3.5">Mémoire sollicité</th>
                            <th class="px-6 py-3.5">Option demandée</th>
                            <th class="px-6 py-3.5">Montant & Réf.</th>
                            <th class="px-6 py-3.5">Statut</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($demandes as $index => $demande)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#f4f6fa]' }} hover:bg-[#eff6ff] transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 font-mono">
                                    {{ $demande->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-[#1a2f6e]">{{ $demande->user->name ?? 'Utilisateur inconnu' }}</div>
                                    <div class="text-xs text-gray-500">{{ $demande->user->email ?? '—' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900 max-w-xs truncate" title="{{ $demande->memoire->titre ?? '—' }}">
                                        {{ $demande->memoire->titre ?? 'Mémoire indisponible' }}
                                    </div>
                                    <div class="text-xs text-gray-500 font-mono">Filière : {{ $demande->memoire?->filiere?->code ?? '—' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f4f6fa] text-[#1a2f6e] border border-gray-200">
                                        {{ $demande->libelleMode() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-bold text-[#1a2f6e]">{{ \App\Models\DemandeAchat::prixLibelle($demande->montant) }}</div>
                                    @if ($demande->reference)
                                        <div class="font-mono text-[11px] text-gray-500">{{ $demande->reference }}</div>
                                    @endif
                                    @if ($demande->paye_le)
                                        <span class="inline-block mt-0.5 text-[11px] font-semibold text-green-700 bg-green-50 px-1.5 py-0.5 rounded">
                                            Payé (simulation)
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($demande->statut === 'nouvelle' || $demande->statut === 'en_attente')
                                        <span class="rounded-full bg-[#fef9c3] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#854d0e] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#854d0e]"></span>
                                            En attente
                                        </span>
                                    @else
                                        <span class="rounded-full bg-[#dcfce7] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#166534] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#166534]"></span>
                                            Traitée
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @if ($demande->statut === 'nouvelle' || $demande->statut === 'en_attente')
                                        <form method="POST" action="{{ route('admin.demandes.traiter', $demande) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex items-center gap-1 rounded bg-[#16a34a] px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700 transition shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                Marquer comme traitée
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 font-medium">Clôturée</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <div class="mx-auto w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <p class="text-sm font-medium">Aucune demande d'accès enregistrée.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $demandes->links() }}
        </div>
    </div>
</x-app-layout>
