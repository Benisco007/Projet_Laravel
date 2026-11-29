<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1a2f6e] leading-tight">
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
                   class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wider transition {{ $isActif ? 'bg-[#1a2f6e] text-[#f5c518] shadow' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                    <span>{{ $libelle }}</span>
                    @if ($isActif)
                        <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs">{{ $memoires->total() }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        <!-- Tableau des mémoires -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1a2f6e] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="text-base font-semibold">Mémoires — {{ $statuts[$statut] ?? $statut }}</h3>
                <span class="text-xs text-[#f5c518] font-medium tracking-wider uppercase">{{ $memoires->total() }} document(s)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-[#1a2f6e]/5 text-left text-xs font-semibold uppercase tracking-wider text-[#1a2f6e]">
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
                                    <div class="font-semibold text-[#1a2f6e] max-w-md truncate" title="{{ $memoire->titre }}">
                                        {{ $memoire->titre }}
                                    </div>
                                    <div class="text-xs text-gray-500 mt-0.5 font-mono">Année : {{ $memoire->annee_academique }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f4f6fa] text-[#1a2f6e] border border-gray-200">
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
                                            <form method="POST" action="{{ route('admin.memoires.valider', $memoire) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center rounded bg-[#16a34a] px-2.5 py-1 text-xs font-semibold text-white shadow-sm hover:bg-green-700 transition">
                                                    Valider
                                                </button>
                                            </form>

                                            <!-- Rejeter -->
                                            <form method="POST" action="{{ route('admin.memoires.rejeter', $memoire) }}" onsubmit="return confirm('Confirmez-vous le rejet de ce mémoire ?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="inline-flex items-center rounded bg-[#dc2626] px-2.5 py-1 text-xs font-semibold text-white shadow-sm hover:bg-red-700 transition">
                                                    Rejeter
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('validation.show', $memoire) }}"
                                            class="inline-flex items-center rounded bg-[#2952a3] px-2.5 py-1 text-xs font-medium text-white hover:bg-[#1a2f6e] transition">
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
