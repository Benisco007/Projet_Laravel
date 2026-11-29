<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('etudiant.dashboard') }}" class="text-xs text-[#2563eb] hover:text-[#1e3a8a] font-semibold hover:underline flex items-center gap-1 mb-1">
                    &larr; Retour à mes mémoires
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
                @else
                    <span class="rounded-full bg-gray-100 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-gray-700">
                        {{ $memoire->statut }}
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        @include('admin.messages')

        @if ($memoire->statut === 'rejete' && $memoire->motif_rejet)
            <div class="rounded-r-md border-l-4 border-red-500 bg-[#fee2e2] p-5 shadow-sm text-[#991b1b]">
                <h4 class="font-bold text-sm uppercase tracking-wider mb-1 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                    Motif du rejet communiqué par le comité :
                </h4>
                <p class="text-sm mt-1 whitespace-pre-line">{{ $memoire->motif_rejet }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Colonne 1 & 2 : Visionneuse PDF et Résumé -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Visionneuse PDF interactive -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-[#1e3a8a] px-6 py-3.5 flex items-center justify-between text-white">
                        <div class="flex items-center gap-2 font-semibold text-sm">
                            <svg class="w-4 h-4 text-[#f5c518]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" /></svg>
                            Aperçu du document PDF
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <button id="pdf-prev" class="px-2.5 py-1 bg-[#2563eb] hover:bg-[#1e3a8a] rounded text-white font-medium disabled:opacity-40">&larr; Précédent</button>
                            <span id="pdf-counter" class="font-mono text-white/90">Page 1</span>
                            <button id="pdf-next" class="px-2.5 py-1 bg-[#2563eb] hover:bg-[#1e3a8a] rounded text-white font-medium disabled:opacity-40">Suivant &rarr;</button>
                        </div>
                    </div>

                    <div id="pdf-container" class="p-4 bg-[#f4f6fa] overflow-auto flex justify-center min-h-[450px]">
                        <canvas id="pdf-canvas" class="shadow-md bg-white rounded max-w-full"></canvas>
                    </div>

                    <div class="px-6 py-3 bg-white border-t border-gray-200 flex items-center justify-between">
                        <span class="text-xs text-gray-500">Document hébergé sur la plateforme sécurisée ENEAM</span>
                        @if ($memoire->fichier_pdf)
                            <a href="{{ asset('storage/' . $memoire->fichier_pdf) }}" target="_blank" download
                                class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-[#1e3a8a] transition shadow-sm">
                                <svg class="w-4 h-4 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Télécharger le PDF
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Résumé -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                    <h3 class="text-base font-bold text-[#1e3a8a] mb-3">Résumé du travail</h3>
                    <p class="text-sm text-[#374151] whitespace-pre-line leading-relaxed">{{ $memoire->resume }}</p>

                    @if ($memoire->mots_cles)
                        <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Mots-clés :</span>
                            @foreach (explode(',', $memoire->mots_cles) as $mot)
                                <span class="rounded bg-[#f4f6fa] border border-gray-200 px-2.5 py-0.5 text-xs font-medium text-[#1e3a8a]">
                                    {{ trim($mot) }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Colonne 3 : Métadonnées et Anti-plagiat -->
            <div class="space-y-6">
                <!-- Carte Informations académiques -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-[#1e3a8a] px-5 py-3">
                        <h3 class="text-sm font-semibold text-white">Détails académiques</h3>
                    </div>
                    <div class="p-5 space-y-4 text-sm">
                        @php
                            $auteurs = $memoire->getAuteurs();
                            $estBinome = $memoire->est_binome;
                        @endphp

                        <div>
                            <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider mb-1">
                                {{ $estBinome ? 'Binôme (Auteurs)' : 'Auteur' }}
                            </dt>
                            @if ($estBinome)
                                <div class="space-y-2">
                                    @foreach ($auteurs as $index => $auteur)
                                        @php
                                            $estSoumetteur = isset($auteur->pivot) ? (bool)$auteur->pivot->est_soumetteur : ($auteur->id === $memoire->etudiant_id);
                                        @endphp
                                        <div class="p-2.5 rounded-md bg-purple-50/70 border border-purple-100">
                                            <div class="flex items-center justify-between">
                                                <p class="font-bold text-[#1e3a8a] text-xs">{{ $auteur->name }}</p>
                                                @if ($estSoumetteur)
                                                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-blue-100 text-[#1e3a8a] font-bold uppercase tracking-wider">Dépositaire</span>
                                                @else
                                                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold uppercase tracking-wider">Binôme</span>
                                                @endif
                                            </div>
                                            <p class="text-[11px] font-mono text-gray-600 mt-0.5">Matricule : {{ $auteur->matricule ?? '—' }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <dd class="font-medium text-[#1e3a8a] mt-0.5">{{ $memoire->etudiant?->name ?? auth()->user()->name }}</dd>
                                <dd class="text-xs text-gray-500 font-mono">Matricule : {{ $memoire->etudiant?->matricule ?? auth()->user()->matricule }}</dd>
                            @endif
                        </div>
                        <div>
                            <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Filière</dt>
                            <dd class="font-medium text-[#1e3a8a] mt-0.5">{{ $memoire->filiere?->nom ?? 'Non définie' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Année académique</dt>
                            <dd class="font-mono font-medium text-gray-700 mt-0.5">{{ $memoire->annee_academique }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase font-semibold text-gray-500 tracking-wider">Date de dépôt</dt>
                            <dd class="text-gray-700 mt-0.5">{{ $memoire->created_at->format('d/m/Y à H:i') }}</dd>
                        </div>
                    </div>
                </div>

                <!-- Carte Anti-Plagiat -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-[#1e3a8a] px-5 py-3 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-white">Analyse Anti-plagiat</h3>
                        <span class="text-xs text-[#f5c518] font-bold">Système ENEAM</span>
                    </div>
                    <div class="p-5">
                        @if (!is_null($memoire->score_similarite))
                            <div class="text-center py-2">
                                <div class="text-3xl font-extrabold {{ $memoire->score_similarite > 25 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $memoire->score_similarite }} %
                                </div>
                                <p class="text-xs text-gray-500 mt-1 uppercase font-semibold tracking-wider">Taux de similarité détecté</p>

                                <div class="w-full bg-gray-200 rounded-full h-2.5 mt-3 overflow-hidden">
                                    <div class="h-2.5 rounded-full {{ $memoire->score_similarite > 25 ? 'bg-red-500' : 'bg-green-500' }}"
                                         style="width: {{ min(100, $memoire->score_similarite) }}%"></div>
                                </div>

                                <p class="text-xs text-gray-600 mt-3 text-left">
                                    @if ($memoire->score_similarite > 25)
                                        <span class="text-red-600 font-semibold">Attention :</span> Taux élevé de similarité textuelle avec les mémoires antérieurs.
                                    @else
                                        <span class="text-green-600 font-semibold">Conforme :</span> Taux de similarité acceptable selon les critères académiques.
                                    @endif
                                </p>
                            </div>
                        @else
                            <div class="text-center py-4 text-gray-500 text-xs">
                                <p>Analyse anti-plagiat en cours de traitement...</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script PDF.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        const pdfUrl = @json(asset('storage/' . $memoire->fichier_pdf));
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const pdfCanvas = document.getElementById('pdf-canvas');
        const pdfCtx = pdfCanvas.getContext('2d');
        const pdfCounter = document.getElementById('pdf-counter');
        const btnPrev = document.getElementById('pdf-prev');
        const btnNext = document.getElementById('pdf-next');

        let pdfDoc = null;
        let currentPage = 1;
        let totalPages = 0;

        function updatePdfUI() {
            pdfCounter.textContent = 'Page ' + currentPage + ' / ' + totalPages;
            btnPrev.disabled = currentPage <= 1;
            btnNext.disabled = currentPage >= totalPages;
        }

        async function renderPdfPage(num) {
            if (!pdfDoc) return;
            const page = await pdfDoc.getPage(num);
            const containerWidth = document.getElementById('pdf-container').clientWidth - 40;
            const viewport = page.getViewport({ scale: 1 });
            const scale = Math.min((containerWidth || 700) / viewport.width, 1.8);
            const scaledViewport = page.getViewport({ scale: scale });

            pdfCanvas.width = scaledViewport.width;
            pdfCanvas.height = scaledViewport.height;

            await page.render({ canvasContext: pdfCtx, viewport: scaledViewport }).promise;
            currentPage = num;
            updatePdfUI();
        }

        btnPrev.addEventListener('click', () => { if (currentPage > 1) renderPdfPage(currentPage - 1); });
        btnNext.addEventListener('click', () => { if (currentPage < totalPages) renderPdfPage(currentPage + 1); });

        pdfjsLib.getDocument(pdfUrl).promise.then(doc => {
            pdfDoc = doc;
            totalPages = doc.numPages;
            renderPdfPage(1);
        }).catch(err => {
            pdfCounter.textContent = 'Erreur chargement PDF';
        });
    </script>
</x-app-layout>
