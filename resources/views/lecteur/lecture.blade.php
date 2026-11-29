<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('lecteur.detail', $memoire) }}" class="text-xs text-[#2563eb] hover:text-[#1e3a8a] font-semibold hover:underline flex items-center gap-1 mb-1">
                    &larr; Retour à la fiche du mémoire
                </a>
                <h2 class="text-xl font-bold text-[#1e3a8a] leading-tight max-w-2xl truncate">
                    {{ $memoire->titre }}
                </h2>
            </div>
            @if ($limitePages)
                <span class="rounded-full bg-[#fef9c3] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#854d0e]">
                    Aperçu limité : {{ $limitePages }} pages
                </span>
            @else
                <span class="rounded-full bg-[#dcfce7] px-3 py-1 text-xs font-semibold uppercase tracking-wider text-[#166534]">
                    Lecture intégrale
                </span>
            @endif
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-4">
        @if ($limitePages)
            <div class="rounded-md bg-[#fef9c3] border-l-4 border-yellow-500 p-4 text-xs text-[#854d0e] flex items-center justify-between">
                <span>Vous consultez un extrait autorisé de <strong>{{ $limitePages }} pages</strong>. Pour lire la suite :</span>
                <a href="{{ route('lecteur.obtenir', $memoire) }}" class="font-bold underline text-[#1e3a8a] hover:text-[#2563eb]">
                    Obtenir le mémoire complet &rarr;
                </a>
            </div>
        @endif

        <div class="rounded-lg bg-white border border-gray-200 shadow-sm overflow-hidden">
            <!-- Toolbar de lecture ENEAM -->
            <div class="bg-[#1e3a8a] px-4 py-3 flex items-center justify-between text-white text-xs">
                <div class="flex items-center gap-2">
                    <button id="precedent" type="button"
                        class="rounded-md bg-[#2563eb] px-3 py-1.5 font-semibold text-white hover:bg-blue-700 disabled:opacity-40 transition">
                        &larr; Précédent
                    </button>
                    <span id="compteur" class="min-w-28 text-center font-mono font-medium text-white/90">
                        Chargement…
                    </span>
                    <button id="suivant" type="button"
                        class="rounded-md bg-[#2563eb] px-3 py-1.5 font-semibold text-white hover:bg-blue-700 disabled:opacity-40 transition">
                        Suivant &rarr;
                    </button>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('lecteur.detail', $memoire) }}" class="text-white/80 hover:text-white hover:underline">
                        Fermer le lecteur
                    </a>
                </div>
            </div>

            <!-- Zone d'affichage PDF -->
            <div id="zone" class="p-6 bg-[#f4f6fa] overflow-auto text-center min-h-[600px] flex justify-center">
                <canvas id="page" class="mx-auto max-w-full shadow-lg rounded bg-white"></canvas>
            </div>

            <div id="finApercu" class="hidden p-4 bg-[#fef9c3] border-t border-yellow-200 text-center text-xs text-[#854d0e]">
                <p class="font-semibold text-sm mb-1">Fin de l'aperçu gratuit ({{ $limitePages }} pages).</p>
                <p>Pour lire la suite de ce mémoire de recherche, vous pouvez demander un accès complet.</p>
                <a href="{{ route('lecteur.obtenir', $memoire) }}" class="mt-2 inline-block rounded-md bg-[#1e3a8a] text-[#f5c518] font-bold px-4 py-1.5 uppercase tracking-wider text-xs shadow hover:bg-blue-900 transition">
                    Obtenir le document complet
                </a>
            </div>

            <p id="erreur" class="hidden p-4 bg-red-50 text-center text-xs text-red-600 font-medium"></p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        const urlPdf = @json(route('lecteur.pdf', $memoire));
        const limite = @json($limitePages);

        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const canvas = document.getElementById('page');
        const contexte = canvas.getContext('2d');
        const zone = document.getElementById('zone');
        const compteur = document.getElementById('compteur');
        const boutonPrecedent = document.getElementById('precedent');
        const boutonSuivant = document.getElementById('suivant');
        const finApercu = document.getElementById('finApercu');
        const erreur = document.getElementById('erreur');

        let document_pdf = null;
        let numero = 1;
        let pagesLisibles = 0;
        let totalPages = 0;
        let enCours = false;

        function mettreAJour() {
            compteur.textContent = 'Page ' + numero + ' / ' + pagesLisibles;
            boutonPrecedent.disabled = numero <= 1;
            boutonSuivant.disabled = numero >= pagesLisibles;
            const apercuTronque = limite !== null && totalPages > pagesLisibles;
            finApercu.classList.toggle('hidden', !(apercuTronque && numero === pagesLisibles));
        }

        async function afficher(n) {
            enCours = true;
            const page = await document_pdf.getPage(n);
            const base = page.getViewport({ scale: 1 });
            const echelle = Math.min((zone.clientWidth || 800) / base.width, 2);
            const vue = page.getViewport({ scale: echelle });

            canvas.width = vue.width;
            canvas.height = vue.height;
            await page.render({ canvasContext: contexte, viewport: vue }).promise;

            numero = n;
            enCours = false;
            mettreAJour();
        }

        boutonPrecedent.addEventListener('click', function () {
            if (!enCours && numero > 1) { afficher(numero - 1); }
        });
        boutonSuivant.addEventListener('click', function () {
            if (!enCours && numero < pagesLisibles) { afficher(numero + 1); }
        });

        pdfjsLib.getDocument(urlPdf).promise
            .then(function (doc) {
                document_pdf = doc;
                totalPages = doc.numPages;
                pagesLisibles = limite !== null ? Math.min(limite, totalPages) : totalPages;
                return afficher(1);
            })
            .catch(function () {
                compteur.textContent = '';
                erreur.textContent = 'Impossible de charger le fichier PDF.';
                erreur.classList.remove('hidden');
            });
    </script>
</x-app-layout>
