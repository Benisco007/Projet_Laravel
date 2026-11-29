<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Espace de Validation
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Examen, contrôle anti-plagiat et validation des mémoires ENEAM
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Statut :</span>
                <span class="rounded-full bg-[#1e3a8a] text-[#f5c518] px-3 py-1 text-xs font-semibold uppercase tracking-wider">
                    Validateur
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        @include('admin.messages')

        <!-- Filtres par statut (Tabs / Pills) -->
        <div class="flex flex-wrap items-center gap-2 border-b border-gray-200 pb-4">
            <a href="{{ route('validation.index') }}"
               class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wider transition {{ empty($statutActif) ? 'bg-[#1e3a8a] text-[#f5c518] shadow' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                <span>Tous</span>
                <span class="rounded-full bg-white/20 px-2 py-0.5 text-xs">{{ $compteurs->sum() }}</span>
            </a>

            @foreach (config('memoire.statuts', ['soumis', 'en_verification', 'valide', 'rejete']) as $statut)
                @php
                    $isActif = $statutActif === $statut;
                    $badgeColors = [
                        'soumis' => 'bg-[#dbeafe] text-[#1e40af]',
                        'en_verification' => 'bg-[#fef9c3] text-[#854d0e]',
                        'valide' => 'bg-[#dcfce7] text-[#166534]',
                        'rejete' => 'bg-[#fee2e2] text-[#991b1b]',
                    ][$statut] ?? 'bg-gray-100 text-gray-700';
                @endphp
                <a href="{{ route('validation.index', ['statut' => $statut]) }}"
                   class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold uppercase tracking-wider transition {{ $isActif ? 'bg-[#2563eb] text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-200' }}">
                    <span>{{ ucfirst(str_replace('_', ' ', $statut)) }}</span>
                    <span class="rounded-full {{ $isActif ? 'bg-white/20 text-white' : $badgeColors }} px-2 py-0.5 text-xs font-bold">
                        {{ $compteurs[$statut] ?? 0 }}
                    </span>
                </a>
            @endforeach
        </div>

        <!-- Tableau des mémoires -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="text-base font-semibold">Liste des mémoires à traiter</h3>
                <span class="text-xs text-[#f5c518] font-medium tracking-wider uppercase">{{ $memoires->total() }} document(s)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-[#1e3a8a]/5 text-left text-xs font-semibold uppercase tracking-wider text-[#1e3a8a]">
                        <tr>
                            <th class="px-6 py-3.5">Titre</th>
                            <th class="px-6 py-3.5">Étudiant</th>
                            <th class="px-6 py-3.5">Filière</th>
                            <th class="px-6 py-3.5">Déposé le</th>
                            <th class="px-6 py-3.5">Plagiat</th>
                            <th class="px-6 py-3.5">Statut</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($memoires as $index => $memoire)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#f4f6fa]' }} hover:bg-[#eff6ff] transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#1e3a8a] max-w-sm truncate" title="{{ $memoire->titre }}">
                                        {{ $memoire->titre }}
                                    </div>
                                    <div class="text-xs text-gray-500 font-mono mt-0.5">Année : {{ $memoire->annee_academique }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $auteurs = $memoire->getAuteurs();
                                        $estBinome = $memoire->est_binome;
                                    @endphp
                                    @if ($estBinome)
                                        <div class="space-y-1">
                                            @foreach ($auteurs as $auteur)
                                                <div class="flex items-center gap-1.5 text-xs">
                                                    <span class="font-bold text-gray-900">{{ $auteur->name }}</span>
                                                    <span class="font-mono text-[11px] text-gray-500">({{ $auteur->matricule ?? '—' }})</span>
                                                </div>
                                            @endforeach
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-purple-100 text-purple-700">
                                                <svg class="w-3 h-3 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                                                Binôme
                                            </span>
                                        </div>
                                    @else
                                        <div class="font-medium text-gray-900">{{ $memoire->etudiant->name ?? '—' }}</div>
                                        <div class="text-xs text-gray-500 font-mono">{{ $memoire->etudiant->matricule ?? 'Sans matricule' }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f4f6fa] text-[#1e3a8a] border border-gray-200">
                                        {{ $memoire->filiere->code ?? $memoire->filiere->nom ?? '—' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600">
                                    {{ $memoire->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if (!is_null($memoire->score_similarite))
                                        <span class="text-xs font-bold px-2 py-0.5 rounded {{ $memoire->score_similarite > 25 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                            {{ $memoire->score_similarite }}%
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">Non scanné</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($memoire->statut === 'soumis')
                                        <span class="rounded-full bg-[#dbeafe] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#1e40af] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#1e40af]"></span>
                                            Soumis
                                        </span>
                                    @elseif ($memoire->statut === 'en_verification')
                                        <span class="rounded-full bg-[#fef9c3] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#854d0e] inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#854d0e]"></span>
                                            En vérification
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
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('validation.show', $memoire) }}"
                                        class="inline-flex items-center gap-1 rounded-md bg-[#2563eb] px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#1e3a8a] transition shadow-sm">
                                        Examiner &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <div class="mx-auto w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <p class="text-sm font-medium">Aucun mémoire ne correspond à ce filtre.</p>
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
