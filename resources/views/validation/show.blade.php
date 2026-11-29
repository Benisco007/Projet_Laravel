<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('validation.index') }}" class="text-xs text-[#2563eb] hover:text-[#1e3a8a] font-semibold hover:underline flex items-center gap-1 mb-1">
                    &larr; Retour à la liste des mémoires
                </a>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    {{ $memoire->titre }}
                </h2>
            </div>

            <div class="flex items-center gap-2">
                @if ($memoire->statut === 'soumis')
                    <span class="rounded-full bg-[#dbeafe] px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#1e40af] inline-flex items-center gap-1 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-[#1e40af]"></span>
                        Soumis
                    </span>
                @elseif ($memoire->statut === 'en_verification')
                    <span class="rounded-full bg-[#fef9c3] px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#854d0e] inline-flex items-center gap-1 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-[#854d0e]"></span>
                        En vérification
                    </span>
                @elseif ($memoire->statut === 'valide')
                    <span class="rounded-full bg-[#dcfce7] px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#166534] inline-flex items-center gap-1 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-[#166534]"></span>
                        Validé
                    </span>
                @elseif ($memoire->statut === 'rejete')
                    <span class="rounded-full bg-[#fee2e2] px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#991b1b] inline-flex items-center gap-1 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-[#991b1b]"></span>
                        Rejeté
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        @include('admin.messages')

        @if ($errors->any())
            <div class="rounded-r-md border-l-4 border-red-500 bg-[#fee2e2] p-4 text-sm text-[#991b1b] shadow-sm mb-4">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Colonne Principale : Informations et Décision -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Fiche Métadonnées du Mémoire -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-[#1e3a8a] px-6 py-3.5 flex flex-wrap items-center justify-between gap-3 text-white">
                        <h3 class="text-base font-semibold">Informations du Mémoire</h3>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('validation.pdf', $memoire) }}" target="_blank"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition border border-white/20">
                                <svg class="w-4 h-4 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Ouvrir le fichier PDF
                            </a>
                            @if (Route::has('lecteur.lire'))
                                <a href="{{ route('lecteur.lire', $memoire) }}" target="_blank"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-[#2563eb] hover:bg-blue-700 text-xs font-semibold text-white transition shadow-sm">
                                    <svg class="w-4 h-4 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Lecteur intégré
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        @php
                            $auteurs = $memoire->getAuteurs();
                            $estBinome = $memoire->est_binome;
                        @endphp

                        <!-- Section Auteurs / Étudiants -->
                        @if ($estBinome)
                            <div class="rounded-lg border-2 border-purple-200 bg-purple-50/50 p-5 shadow-sm">
                                <div class="flex items-center justify-between mb-3 border-b border-purple-200/60 pb-2.5">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-purple-700 text-white shadow-sm">
                                            <svg class="w-3.5 h-3.5 text-[#f5c518]" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                                            Soutenance en Binôme (2 Étudiants)
                                        </span>
                                    </div>
                                    <span class="text-xs text-purple-800 font-semibold bg-purple-100 px-2.5 py-1 rounded-md">
                                        Binôme officiel ENEAM
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach ($auteurs as $index => $auteur)
                                        @php
                                            $estSoumetteur = isset($auteur->pivot) ? (bool)$auteur->pivot->est_soumetteur : ($auteur->id === $memoire->etudiant_id);
                                        @endphp
                                        <div class="bg-white rounded-lg border border-purple-100 p-4 shadow-sm flex flex-col justify-between">
                                            <div>
                                                <div class="flex items-center justify-between mb-2">
                                                    <span class="text-[11px] font-bold uppercase tracking-wider text-purple-900 bg-purple-50 px-2 py-0.5 rounded">
                                                        Étudiant {{ $index + 1 }}
                                                    </span>
                                                    @if ($estSoumetteur)
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-blue-100 text-[#1e3a8a] border border-blue-200 inline-flex items-center gap-1">
                                                            <svg class="w-3 h-3 text-[#2563eb]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                            Dépositaire
                                                        </span>
                                                    @else
                                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200 inline-flex items-center gap-1">
                                                            <svg class="w-3 h-3 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                                                            Co-auteur binôme
                                                        </span>
                                                    @endif
                                                </div>
                                                <h4 class="font-bold text-[#1e3a8a] text-base leading-snug">{{ $auteur->name }}</h4>
                                                <div class="mt-2 space-y-1 text-xs text-gray-600">
                                                    <p class="flex items-center gap-1.5">
                                                        <span class="text-gray-400 font-medium">Matricule :</span>
                                                        <span class="font-mono font-bold text-[#1e3a8a] bg-gray-100 px-1.5 py-0.5 rounded">{{ $auteur->matricule ?? 'Non renseigné' }}</span>
                                                    </p>
                                                    <p class="flex items-center gap-1.5">
                                                        <span class="text-gray-400 font-medium">Email :</span>
                                                        <span class="font-mono text-gray-700">{{ $auteur->email }}</span>
                                                    </p>
                                                    @if ($auteur->filiere)
                                                        <p class="flex items-center gap-1.5">
                                                            <span class="text-gray-400 font-medium">Filière :</span>
                                                            <span class="text-gray-800 font-medium">{{ $auteur->filiere->nom }} ({{ $auteur->filiere->code }})</span>
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="bg-gray-50 rounded-lg border border-gray-200 p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-700">
                                        Soutenance Solo (1 Étudiant)
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Auteur unique</dt>
                                        <dd class="font-bold text-[#1e3a8a] text-base mt-0.5">{{ $memoire->etudiant->name ?? '—' }}</dd>
                                        <dd class="text-xs text-gray-600 font-mono mt-0.5">Matricule : <span class="font-bold text-[#1e3a8a]">{{ $memoire->etudiant->matricule ?? 'Non renseigné' }}</span></dd>
                                        <dd class="text-xs text-gray-500 font-mono mt-0.5">{{ $memoire->etudiant->email ?? '' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Filière</dt>
                                        <dd class="font-medium text-[#1e3a8a] mt-0.5">{{ $memoire->filiere->nom ?? '—' }}</dd>
                                        <dd class="text-xs text-gray-500 font-mono">Code : {{ $memoire->filiere->code ?? '—' }}</dd>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Caractéristiques académiques -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm pt-2 border-t border-gray-100">
                            <div>
                                <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Filière d'inscription</dt>
                                <dd class="font-medium text-[#1e3a8a] mt-0.5">{{ $memoire->filiere->nom ?? '—' }}</dd>
                                <dd class="text-xs text-gray-500 font-mono">Code : {{ $memoire->filiere->code ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Année académique</dt>
                                <dd class="font-mono font-medium text-gray-800 mt-0.5">{{ $memoire->annee_academique ?? '—' }}</dd>
                                <dd class="text-xs text-gray-500">Date : {{ $memoire->created_at->format('d/m/Y à H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Encadreur / Tuteur</dt>
                                <dd class="font-medium text-[#1e3a8a] mt-0.5">{{ $memoire->encadreur?->name ?? 'Non assigné' }}</dd>
                                <dd class="text-xs text-gray-500 font-mono">{{ $memoire->encadreur?->email ?? '' }}</dd>
                            </div>
                        </div>

                        <div>
                            <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Résumé du travail</dt>
                            <dd class="mt-1 text-sm text-[#374151] whitespace-pre-line leading-relaxed bg-[#f4f6fa] p-4 rounded-md border border-gray-100">
                                {{ $memoire->resume }}
                            </dd>
                        </div>

                        @if ($memoire->statut === 'rejete' && $memoire->motif_rejet)
                            <div class="rounded-md border-l-4 border-red-500 bg-[#fee2e2] p-4 text-sm text-[#991b1b]">
                                <strong>Motif du rejet enregistré :</strong>
                                <p class="mt-1 whitespace-pre-line">{{ $memoire->motif_rejet }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- ZONE DE DÉCISION DU VALIDATEUR -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-[#1e3a8a] px-6 py-3.5 flex items-center justify-between text-white">
                        <h3 class="text-base font-semibold">Zone de Décision du Validateur</h3>
                        <span class="text-xs text-[#f5c518] font-semibold uppercase tracking-wider">Commission</span>
                    </div>

                    <div class="p-6 space-y-6">
                        @if (in_array('en_verification', $transitions, true))
                            <div class="p-4 rounded-lg bg-[#fef9c3] border border-yellow-200">
                                <h4 class="font-semibold text-[#854d0e] text-sm mb-1">Prendre en charge l'évaluation</h4>
                                <p class="text-xs text-yellow-800 mb-3">Faites passer ce mémoire de l'état « Soumis » à « En vérification » pour signifier que vous l'examinez.</p>
                                <form method="POST" action="{{ route('validation.statuer', $memoire) }}">
                                    @csrf
                                    <input type="hidden" name="statut" value="en_verification">
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-4 py-2 text-xs font-semibold uppercase tracking-wider text-white shadow-sm hover:bg-[#1e3a8a] transition">
                                        Prendre en charge ce mémoire
                                    </button>
                                </form>
                            </div>
                        @endif

                        @if (in_array('valide', $transitions, true))
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                                <!-- Option 1: Valider -->
                                <div class="rounded-lg border-2 border-green-200 bg-green-50/50 p-5 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-2 text-[#166534] font-bold text-sm uppercase tracking-wider mb-2">
                                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                            Validation Finale
                                        </div>
                                        <p class="text-xs text-gray-600 mb-4">Le mémoire sera approuvé et publié dans le catalogue académique de l'ENEAM.</p>
                                    </div>
                                    <form id="form-valider-validation" method="POST" action="{{ route('validation.statuer', $memoire) }}">
                                        @csrf
                                        <input type="hidden" name="statut" value="valide">
                                        <button type="button"
                                            onclick="Popup.confirmer(
                                                'Confirmez-vous la VALIDATION de ce mémoire ? Il sera immédiatement approuvé et accessible dans le catalogue.',
                                                () => document.getElementById('form-valider-validation').submit(),
                                                'Valider',
                                                'Annuler'
                                            )"
                                            class="w-full inline-flex items-center justify-center gap-2 rounded-md bg-[#16a34a] px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow hover:bg-green-700 transition">
                                            Valider le mémoire
                                        </button>
                                    </form>
                                </div>

                                <!-- Option 2: Rejeter -->
                                <div class="rounded-lg border-2 border-red-200 bg-red-50/50 p-5 flex flex-col justify-between">
                                    <form id="form-rejeter-validation" method="POST" action="{{ route('validation.statuer', $memoire) }}">
                                        @csrf
                                        <input type="hidden" name="statut" value="rejete">
                                        <div class="flex items-center gap-2 text-[#991b1b] font-bold text-sm uppercase tracking-wider mb-2">
                                            <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                                            Rejet du Mémoire
                                        </div>
                                        <p class="text-xs text-gray-600 mb-2">Indiquez obligatoirement le motif du rejet qui sera notifié à l'étudiant :</p>
                                        <textarea id="motif_rejet" name="motif_rejet" rows="3" required
                                            class="w-full rounded-md border-gray-300 text-xs shadow-sm focus:border-red-500 focus:ring-red-500 mb-3"
                                            placeholder="Ex: Plagiat supérieur au seuil toléré, méthodologie non conforme...">{{ old('motif_rejet') }}</textarea>
                                        <button type="button"
                                            onclick="const motif = document.getElementById('motif_rejet').value.trim(); if (!motif) { Popup.erreur('Veuillez indiquer le motif du rejet avant de continuer.'); return; } Popup.confirmer('Confirmez-vous le REJET de ce mémoire avec le motif indiqué ?', () => document.getElementById('form-rejeter-validation').submit(), 'Rejeter', 'Annuler');"
                                            class="w-full inline-flex items-center justify-center gap-2 rounded-md bg-[#dc2626] px-4 py-2.5 text-xs font-semibold uppercase tracking-wider text-white shadow hover:bg-red-700 transition">
                                            Rejeter le mémoire
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif

                        @if (empty($transitions))
                            <div class="p-4 rounded-lg bg-gray-50 border border-gray-200 text-center text-sm text-gray-500">
                                <p class="italic">Ce mémoire a déjà fait l'objet d'une décision finale (statut : <strong>{{ $memoire->statut }}</strong>). Aucune modification supplémentaire de statut n'est requise.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Colonne Latérale : Plagiat, Téléchargement et Historique -->
            <div class="space-y-6">
                <!-- SCAN ANTI-PLAGIAT -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-[#1e3a8a] px-5 py-3 flex items-center justify-between text-white">
                        <h3 class="text-sm font-semibold">Scan Anti-plagiat</h3>
                        <span class="text-xs text-[#f5c518] font-bold">Algorithme</span>
                    </div>
                    <div class="p-5">
                        @if (!is_null($memoire->score_similarite))
                            <div class="text-center py-2">
                                <span class="text-4xl font-extrabold {{ $memoire->score_similarite > 25 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $memoire->score_similarite }} %
                                </span>
                                <p class="text-xs uppercase font-semibold tracking-wider text-gray-500 mt-1">Similarité maximale</p>

                                <div class="w-full bg-gray-200 rounded-full h-2.5 mt-3 overflow-hidden">
                                    <div class="h-2.5 rounded-full {{ $memoire->score_similarite > 25 ? 'bg-red-500' : 'bg-green-500' }}"
                                         style="width: {{ min(100, $memoire->score_similarite) }}%"></div>
                                </div>

                                @if ($memoire->memoire_similaire_id)
                                    <div class="mt-4 p-3 bg-[#fef9c3] rounded-md text-xs text-[#854d0e] border border-yellow-200 text-left">
                                        Similarité textuelle majeure avec le mémoire n° <strong>{{ $memoire->memoire_similaire_id }}</strong>
                                        <div class="mt-1">
                                            <a class="text-[#2563eb] font-bold hover:underline" href="{{ route('validation.show', $memoire->memoire_similaire_id) }}">
                                                Consulter le mémoire source &rarr;
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <p class="text-xs text-gray-500 text-center py-4">Aucune analyse anti-plagiat disponible.</p>
                        @endif
                    </div>
                </div>

                <!-- AUTORISATION DE TÉLÉCHARGEMENT -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-[#1e3a8a] px-5 py-3 text-white">
                        <h3 class="text-sm font-semibold">Téléchargement public</h3>
                    </div>
                    <div class="p-5 text-sm">
                        <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">État actuel :</p>
                        <p class="mt-1 font-semibold {{ $memoire->telechargement_autorise ? 'text-green-600' : 'text-gray-700' }}">
                            {{ $memoire->telechargement_autorise ? 'Autorisé pour les lecteurs' : 'Désactivé (consultation en ligne uniquement)' }}
                        </p>

                        <form method="POST" action="{{ route('validation.telechargement', $memoire) }}" class="mt-4">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center rounded-md border border-[#2563eb] px-3.5 py-2 text-xs font-semibold text-[#2563eb] hover:bg-[#2563eb] hover:text-white transition">
                                {{ $memoire->telechargement_autorise ? 'Désactiver le téléchargement' : 'Activer le téléchargement' }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- HISTORIQUE DES DÉCISIONS -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-[#1e3a8a] px-5 py-3 text-white">
                        <h3 class="text-sm font-semibold">Historique des décisions</h3>
                    </div>
                    <div class="p-5">
                        <ul class="space-y-3">
                            @forelse ($memoire->validations->sortByDesc('created_at') as $validation)
                                <li class="text-xs border-l-2 border-[#f5c518] pl-3 py-1">
                                    <div class="text-gray-500 font-mono">{{ $validation->created_at->format('d/m/Y à H:i') }}</div>
                                    <div class="font-medium text-[#1e3a8a]">
                                        {{ $validation->validateur->name ?? 'Détection automatique' }}
                                    </div>
                                    <div class="text-gray-700 mt-0.5">
                                        <span class="font-semibold">{{ str_replace('_', ' ', $validation->statut_precedent) }}</span>
                                        &rarr;
                                        <span class="font-semibold text-[#2563eb]">{{ str_replace('_', ' ', $validation->statut_nouveau) }}</span>
                                    </div>
                                    @if ($validation->motif_rejet)
                                        <div class="text-red-600 mt-1 italic">« {{ $validation->motif_rejet }} »</div>
                                    @endif
                                </li>
                            @empty
                                <li class="text-xs text-gray-500 italic">Aucune action enregistrée pour le moment.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
