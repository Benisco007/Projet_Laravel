<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('lecteur.catalogue') }}" class="text-xs text-[#2563eb] hover:text-[#1e3a8a] font-semibold hover:underline flex items-center gap-1 mb-1">
                    &larr; Retour au catalogue
                </a>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    {{ $memoire->titre }}
                </h2>
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-[#1e3a8a] text-[#f5c518] px-3.5 py-1 text-xs font-bold uppercase tracking-wider">
                    {{ $memoire->filiere?->code ?? 'Mémoire' }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        @include('admin.messages')

        <!-- Fiche Principale du Mémoire -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="text-base font-semibold">Fiche Détaillée</h3>
                <span class="text-xs text-[#f5c518] font-mono">Année académique : {{ $memoire->annee_academique }}</span>
            </div>

            <div class="p-6 space-y-6">
                <!-- Grille d'informations académiques -->
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-[#f4f6fa] p-4 rounded-lg border border-gray-100">
                    <div>
                        <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">
                            {{ $memoire->est_binome ? 'Auteurs (Binôme)' : 'Auteur' }}
                        </dt>
                        <dd class="font-bold text-[#1e3a8a] text-base mt-0.5">{{ $memoire->noms_auteurs }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Filière</dt>
                        <dd class="font-medium text-[#1e3a8a] mt-0.5">{{ $memoire->filiere?->nom ?? 'Non renseignée' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Année académique</dt>
                        <dd class="font-mono text-gray-700 mt-0.5">{{ $memoire->annee_academique }}</dd>
                    </div>
                </dl>

                @if ($memoire->mots_cles)
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 block mb-2">Mots-clés associés :</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach (explode(',', $memoire->mots_cles) as $mot)
                                <span class="rounded bg-[#f4f6fa] border border-gray-200 px-3 py-1 text-xs font-medium text-[#1e3a8a]">
                                    {{ trim($mot) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Résumé -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-2">Résumé du document</h4>
                    <p class="whitespace-pre-line text-sm text-[#374151] leading-relaxed bg-white border border-gray-100 p-4 rounded-md shadow-inner">
                        {{ $memoire->resume }}
                    </p>
                </div>

                <!-- Alertes de niveau d'accès -->
                @if ($limitePages)
                    <div class="rounded-md bg-[#fef9c3] border-l-4 border-yellow-500 p-4 text-xs text-[#854d0e] flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" /></svg>
                        <div>
                            <strong class="font-semibold block text-sm">Mode Visiteur Externe (Aperçu)</strong>
                            <span>Vous avez accès aux <strong>{{ $limitePages }} premières pages</strong> du document. Pour consulter le mémoire en intégralité ou obtenir un exemplaire, vous pouvez formuler une demande d'accès complet.</span>
                        </div>
                    </div>
                @elseif ($accesComplet)
                    <div class="rounded-md bg-[#dcfce7] border-l-4 border-green-500 p-4 text-xs text-[#166534] flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        <div>
                            <strong class="font-semibold block text-sm">Accès Intégral Débloqué</strong>
                            <span>Vous disposez des droits complets pour lire ce mémoire de bout en bout en version numérique.</span>
                        </div>
                    </div>
                @endif

                <!-- Actions du Lecteur -->
                <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('lecteur.lire', $memoire) }}"
                        class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#1e3a8a] transition">
                        <svg class="w-4 h-4 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        {{ $limitePages ? 'Lire l\'aperçu (' . $limitePages . ' pages)' : 'Lire le mémoire en entier' }}
                    </a>

                    <form method="POST" action="{{ route('lecteur.favori', $memoire) }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition">
                            <span class="{{ $estFavori ? 'text-[#f5c518]' : 'text-gray-400' }}">★</span>
                            {{ $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
                        </button>
                    </form>

                    @if ($limitePages)
                        <a href="{{ route('lecteur.obtenir', $memoire) }}"
                            class="inline-flex items-center gap-2 rounded-md bg-[#f5c518] px-5 py-2.5 text-sm font-bold text-[#1e3a8a] hover:bg-yellow-400 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            Obtenir le mémoire complet
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
