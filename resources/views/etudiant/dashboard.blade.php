<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Espace Étudiant
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Gestion et suivi de vos mémoires de fin d'études
                </p>
            </div>
            <a href="{{ route('etudiant.deposer') }}"
                class="inline-flex items-center justify-center gap-2 rounded-md bg-[#2563eb] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#1e3a8a] transition duration-150">
                <svg class="w-5 h-5 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Déposer un mémoire
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @include('admin.messages')

        <!-- Greeting & Quick Stats -->
        <div class="mb-8">
            <h1 class="text-xl font-bold text-[#1e3a8a] mb-4">
                Bonjour {{ auth()->user()->name }}
                @if (auth()->user()->matricule)
                    <span class="text-sm font-normal text-gray-500">(Matricule : <span class="font-mono font-medium text-[#1e3a8a]">{{ auth()->user()->matricule }}</span>)</span>
                @endif
            </h1>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Stat Total -->
                <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                    <div class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Total déposés</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-3xl font-bold text-[#1e3a8a]">{{ $memoires->count() }}</span>
                        <span class="text-xs bg-[#f4f6fa] text-[#1e3a8a] px-2 py-0.5 rounded font-medium">Mémoires</span>
                    </div>
                </div>

                <!-- Stat En cours -->
                <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                    <div class="text-xs uppercase font-semibold text-[#854d0e] tracking-wider">En cours d'examen</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-3xl font-bold text-[#854d0e]">{{ $memoires->whereIn('statut', ['soumis', 'en_verification'])->count() }}</span>
                        <span class="text-xs bg-[#fef9c3] text-[#854d0e] px-2 py-0.5 rounded font-medium">En attente</span>
                    </div>
                </div>

                <!-- Stat Validés -->
                <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                    <div class="text-xs uppercase font-semibold text-[#166534] tracking-wider">Validés</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-3xl font-bold text-[#166534]">{{ $memoires->where('statut', 'valide')->count() }}</span>
                        <span class="text-xs bg-[#dcfce7] text-[#166534] px-2 py-0.5 rounded font-medium">Acceptés</span>
                    </div>
                </div>

                <!-- Stat Rejetés -->
                <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                    <div class="text-xs uppercase font-semibold text-[#991b1b] tracking-wider">Rejetés</div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-3xl font-bold text-[#991b1b]">{{ $memoires->where('statut', 'rejete')->count() }}</span>
                        <span class="text-xs bg-[#fee2e2] text-[#991b1b] px-2 py-0.5 rounded font-medium">À réviser</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des mémoires -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between">
                <h3 class="text-base font-semibold text-white">Mes dépôts de mémoires</h3>
                <span class="text-xs text-[#f5c518] font-medium uppercase tracking-wider">{{ $memoires->count() }} document(s)</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-[#1e3a8a]/5 text-left text-xs font-semibold uppercase tracking-wider text-[#1e3a8a]">
                        <tr>
                            <th class="px-6 py-3.5">Titre du mémoire</th>
                            <th class="px-6 py-3.5">Filière</th>
                            <th class="px-6 py-3.5">Année académique</th>
                            <th class="px-6 py-3.5">Date de dépôt</th>
                            <th class="px-6 py-3.5">Statut</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse ($memoires as $index => $memoire)
                            <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-[#f4f6fa]' }} hover:bg-[#eff6ff] transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#1e3a8a] max-w-md truncate">{{ $memoire->titre }}</div>
                                    @if($memoire->type_soutenance === 'binome')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-purple-100 text-purple-700 mt-1">
                                            <svg class="w-3 h-3 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                                            Binôme
                                        </span>
                                    @endif
                                    @if(isset($memoire->pivot) && !$memoire->pivot->est_soumetteur)
                                        @php $soumetteur = $memoire->etudiants->where('pivot.est_soumetteur', true)->first(); @endphp
                                        <p class="text-xs text-gray-500 mt-1">
                                            Soumis par <strong class="text-[#1e3a8a]">{{ $soumetteur?->name }}</strong>
                                        </p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f4f6fa] text-[#1e3a8a] border border-gray-200">
                                        {{ $memoire->filiere?->code ?? $memoire->filiere?->nom ?? 'Non définie' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600 font-mono text-xs">
                                    {{ $memoire->annee_academique }}
                                </td>
                                <td class="px-6 py-4 text-gray-500 text-xs">
                                    {{ $memoire->created_at->format('d/m/Y à H:i') }}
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
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-gray-700">
                                            {{ $memoire->statut }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('etudiant.show', $memoire) }}"
                                        class="inline-flex items-center gap-1 rounded-md bg-[#2563eb] px-3 py-1.5 text-xs font-medium text-white hover:bg-[#1e3a8a] transition shadow-sm">
                                        Consulter
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="mx-auto w-12 h-12 rounded-full bg-[#dbeafe] text-[#1e3a8a] flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <h4 class="text-base font-semibold text-[#1e3a8a]">Aucun mémoire déposé pour le moment</h4>
                                    <p class="text-sm text-gray-500 max-w-sm mx-auto mt-1 mb-4">Vous pouvez dès à présent soumettre votre document final pour vérification académique et anti-plagiat.</p>
                                    <a href="{{ route('etudiant.deposer') }}"
                                        class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white hover:bg-[#1e3a8a] transition">
                                        Déposer mon premier mémoire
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
