<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Supervision des Mémoires
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Vue administrative globale et décisions de validation
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.filieres.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-gray-700 shadow-sm hover:bg-gray-50 transition">
                    Filières
                </a>
                <a href="{{ route('admin.demandes.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-gray-700 shadow-sm hover:bg-gray-50 transition">
                    Demandes
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        @include('admin.messages')

        <!-- Tabs / Pills de filtrage par statut -->
        <div class="flex flex-wrap items-center gap-2 border-b border-gray-200 pb-4">
            @php
                $statuts = [
                    'en_attente' => 'En attente',
                    'valide' => 'Validés',
                    'rejete' => 'Rejetés',
                ];
            @endphp

            @foreach ($statuts as $cle => $libelle)
                @php
                    $isActif = $statut === $cle;
                @endphp
                <a href="{{ route('admin.memoires.index', ['statut' => $cle]) }}"
                   class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wider transition {{ $isActif ? 'bg-[#1e3a8a] text-[#f5c518] shadow' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                    <span>{{ $libelle }}</span>
                    @if ($isActif)
                        <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs">{{ $memoires->total() }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        <!-- Tableau des mémoires -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="text-base font-semibold">Mémoires — {{ $statuts[$statut] ?? $statut }}</h3>
                <span class="text-xs text-[#f5c518] font-medium tracking-wider uppercase">{{ $memoires->total() }} document(s)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-[#1e3a8a]/5 text-left text-xs font-semibold uppercase tracking-wider text-[#1e3a8a]">
                        <tr>
                            <th class="px-6 py-3.5">Titre du mémoire</th>
                            <th class="px-6 py-3.5">Filière</th>
                            <th class="px-6 py-3.5">Date de soumission</th>
                            <th class="px-6 py-3.5">Statut</th>
                            <th class="px-6 py-3.5 text-right">Actions rapides</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($memoires as $index => $memoire)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#f4f6fa]' }} hover:bg-[#eff6ff] transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#1e3a8a] max-w-md truncate" title="{{ $memoire->titre }}">
                                        {{ $memoire->titre }}
                                    </div>
                                    <div class="text-xs text-gray-600 mt-1 flex items-center gap-1.5 flex-wrap">
                                        @if ($memoire->est_binome)
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800">
                                                <svg class="w-3 h-3 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                                                Binôme :
                                            </span>
                                            <span class="font-medium text-purple-900">{{ $memoire->noms_auteurs }}</span>
                                        @else
                                            <span class="text-gray-400 font-medium">Étudiant :</span>
                                            <span class="font-medium text-gray-700">{{ $memoire->etudiant?->name ?? '—' }}</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-gray-400 mt-0.5 font-mono">Année académique : {{ $memoire->annee_academique }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f4f6fa] text-[#1e3a8a] border border-gray-200">
                                        {{ $memoire->filiere?->code ?? $memoire->filiere?->nom ?? 'Sans filière' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600">
                                    {{ $memoire->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($memoire->statut === 'en_attente' || $memoire->statut === 'soumis' || $memoire->statut === 'en_verification')
                                        <span class="rounded-full bg-[#fef9c3] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#854d0e] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#854d0e]"></span>
                                            En attente
                                        </span>
                                    @elseif ($memoire->statut === 'valide')
                                        <span class="rounded-full bg-[#dcfce7] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#166534] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#166534]"></span>
                                            Validé
                                        </span>
                                    @elseif ($memoire->statut === 'rejete')
                                        <span class="rounded-full bg-[#fee2e2] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#991b1b] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#991b1b]"></span>
                                            Rejeté
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if ($memoire->statut === 'en_attente')
                                            <!-- Valider -->
                                            <button type="button"
                                                onclick="Popup.confirmer(
                                                    'Valider le mémoire de {{ addslashes($memoire->noms_auteurs) }} ?',
                                                    () => document.getElementById('form-valider-{{ $memoire->id }}').submit(),
                                                    'Valider',
                                                    'Annuler'
                                                )"
                                                class="inline-flex items-center rounded bg-[#16a34a] px-2.5 py-1 text-xs font-semibold text-white shadow-sm hover:bg-green-700 transition">
                                                ✓ Valider
                                            </button>
                                            <form id="form-valider-{{ $memoire->id }}" method="POST"
                                                  action="{{ route('admin.memoires.valider', $memoire) }}" class="hidden">
                                                @csrf @method('PATCH')
                                            </form>

                                            <!-- Rejeter -->
                                            <button type="button"
                                                onclick="Popup.confirmer(
                                                    'Rejeter le mémoire de {{ addslashes($memoire->noms_auteurs) }} ?',
                                                    () => document.getElementById('form-rejeter-{{ $memoire->id }}').submit(),
                                                    'Rejeter',
                                                    'Annuler'
                                                )"
                                                class="inline-flex items-center rounded bg-[#dc2626] px-2.5 py-1 text-xs font-semibold text-white shadow-sm hover:bg-red-700 transition">
                                                ✕ Rejeter
                                            </button>
                                            <form id="form-rejeter-{{ $memoire->id }}" method="POST"
                                                  action="{{ route('admin.memoires.rejeter', $memoire) }}" class="hidden">
                                                @csrf @method('PATCH')
                                            </form>
                                        @endif

                                        <a href="{{ route('validation.show', $memoire) }}"
                                            class="inline-flex items-center rounded bg-[#2563eb] px-2.5 py-1 text-xs font-medium text-white hover:bg-[#1e3a8a] transition">
                                            Détail &rarr;
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    <p class="text-sm">Aucun mémoire dans cet état.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $memoires->links() }}
        </div>
    </div>
</x-app-layout>
