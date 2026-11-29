<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Dépôt de Mémoire
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Soumettez votre document de fin d'études pour évaluation académique
                </p>
            </div>
            <a href="{{ route('etudiant.dashboard') }}" class="text-sm font-medium text-[#2563eb] hover:text-[#1e3a8a] hover:underline flex items-center gap-1">
                &larr; Retour à mes mémoires
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @include('admin.messages')

        @if($errors->any())
            <div class="mb-6 p-4 rounded-md bg-red-50 border-l-4 border-red-500 text-red-700 text-sm shadow-sm">
                <p class="font-bold mb-1">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- STEPPER HORIZONTAL GARANTI (FLEX ROW) -->
        <div class="mb-8 bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between max-w-2xl mx-auto">
                <!-- Étape 1 -->
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-[#1e3a8a] text-[#f5c518] font-bold text-xs flex items-center justify-center shrink-0 shadow">1</span>
                    <span class="text-xs font-bold text-[#1e3a8a] hidden md:inline uppercase tracking-wider">Informations</span>
                </div>
                <div class="flex-1 h-0.5 bg-[#f5c518] mx-2 sm:mx-3"></div>

                <!-- Étape 2 -->
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-[#1e3a8a] text-[#f5c518] font-bold text-xs flex items-center justify-center shrink-0 shadow">2</span>
                    <span class="text-xs font-bold text-[#1e3a8a] hidden md:inline uppercase tracking-wider">Soutenance</span>
                </div>
                <div class="flex-1 h-0.5 bg-[#f5c518] mx-2 sm:mx-3"></div>

                <!-- Étape 3 -->
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-[#1e3a8a] text-[#f5c518] font-bold text-xs flex items-center justify-center shrink-0 shadow">3</span>
                    <span class="text-xs font-bold text-[#1e3a8a] hidden md:inline uppercase tracking-wider">Fichier PDF</span>
                </div>
                <div class="flex-1 h-0.5 bg-gray-200 mx-2 sm:mx-3"></div>

                <!-- Étape 4 -->
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-[#2563eb] text-white font-bold text-xs flex items-center justify-center shrink-0 shadow">4</span>
                    <span class="text-xs font-bold text-[#2563eb] hidden md:inline uppercase tracking-wider">Vérification</span>
                </div>
            </div>
        </div>

        <form id="form-depot" method="POST" action="{{ route('etudiant.deposer.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Section 1 : Informations Générales -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="bg-[#1e3a8a] px-6 py-3.5 flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-[#f5c518] text-[#1e3a8a] text-xs font-bold flex items-center justify-center">1</span>
                    <h3 class="text-base font-semibold text-white">Informations Générales</h3>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <x-input-label for="titre" value="Titre complet du mémoire *" />
                        <x-text-input id="titre" name="titre" type="text" class="mt-1 block w-full"
                            :value="old('titre')" required placeholder="Ex: Analyse de l'impact de la digitalisation sur les PME béninoises" />
                        <x-input-error :messages="$errors->get('titre')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="filiere_nom" value="Filière académique" />
                            <p id="filiere_nom" class="mt-1 px-3 py-2 bg-[#f4f6fa] border border-gray-200 rounded-md text-[#1e3a8a] font-semibold text-sm">
                                {{ $filiere->nom ?? 'Non définie' }}
                            </p>
                            <input type="hidden" name="filiere_id" value="{{ $filiere->id ?? '' }}">
                            <x-input-error :messages="$errors->get('filiere_id')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="annee_academique" value="Année académique *" />
                            <select id="annee_academique" name="annee_academique" required
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] focus:ring-opacity-40 font-mono">
                                <option value="">Sélectionnez l'année académique</option>
                                @php
                                    $anneeActuelle = (int) date('Y');
                                    $anneeDefaut = old('annee_academique', ($anneeActuelle - 1) . '-' . $anneeActuelle);
                                    for ($debut = 2018; $debut <= $anneeActuelle; $debut++) {
                                        $val = $debut . '-' . ($debut + 1);
                                        echo '<option value="' . $val . '"' . ($anneeDefaut === $val ? ' selected' : '') . '>' . $val . '</option>';
                                    }
                                @endphp
                            </select>
                            <x-input-error :messages="$errors->get('annee_academique')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="resume" value="Résumé / Abstract du mémoire *" />
                        <textarea id="resume" name="resume" rows="4" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] focus:ring-opacity-40"
                            placeholder="Présentez brièvement le contexte, la problématique, la méthodologie et les principaux résultats...">{{ old('resume') }}</textarea>
                        <x-input-error :messages="$errors->get('resume')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="mots_cles" value="Mots-clés (séparés par des virgules)" />
                        <x-text-input id="mots_cles" name="mots_cles" type="text" class="mt-1 block w-full"
                            :value="old('mots_cles')" placeholder="Ex: Finance, Numérique, Économie, Bénin" />
                        <p class="text-xs text-gray-500 mt-1">Facilite la recherche de votre document dans le catalogue.</p>
                        <x-input-error :messages="$errors->get('mots_cles')" class="mt-1" />
                    </div>
                </div>
            </div>

            <!-- Section 2 : Modalité de Soutenance (Solo ou Binôme) -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="bg-[#1e3a8a] px-6 py-3.5 flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-[#f5c518] text-[#1e3a8a] text-xs font-bold flex items-center justify-center">2</span>
                    <h3 class="text-base font-semibold text-white">Modalité de Soutenance</h3>
                </div>

                <div class="p-6">
                    @if($partenaire)
                        <!-- CAS 1 : L'étudiant est officiellement en binôme -> SOUTENANCE SOLO STRICTEMENT BLOQUÉE -->
                        <div class="p-4 bg-blue-50 border-2 border-[#2563eb]/30 rounded-lg">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#1e3a8a] text-[#f5c518] flex items-center justify-center font-bold text-sm shrink-0 mt-0.5">
                                    👥
                                </div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <h4 class="text-sm font-bold text-[#1e3a8a]">Soutenance en Binôme Obligatoire</h4>
                                        <span class="text-[11px] font-bold bg-[#f5c518] text-[#1e3a8a] px-2 py-0.5 rounded-full uppercase">
                                            Officiel
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-700 leading-relaxed">
                                        Vous êtes officiellement associé en binôme avec <strong>{{ $partenaire->name }}</strong> (Matricule : <span class="font-mono font-bold text-[#2563eb]">{{ $partenaire->matricule }}</span>).
                                        Conformément au règlement de l'ENEAM, <strong>vous ne pouvez pas déposer de mémoire en solo</strong>.
                                    </p>
                                    <p class="text-[11px] text-green-700 font-semibold pt-1">
                                        ✓ Votre mémoire sera automatiquement rattaché aux deux membres du binôme.
                                    </p>
                                </div>
                            </div>

                            <!-- Champs obligatoires envoyés directement -->
                            <input type="hidden" name="type_soutenance" value="binome">
                            <input type="hidden" name="matricule_binome" value="{{ $partenaire->matricule }}">
                        </div>
                    @else
                        <!-- CAS 2 : L'étudiant n'est pas pré-associé -> Choix Solo ou saisie du binôme -->
                        <div>
                            <div class="flex items-center gap-6 mb-4">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="radio" name="type_soutenance" value="solo"
                                           {{ old('type_soutenance', 'solo') === 'solo' ? 'checked' : '' }} id="solo"
                                           class="text-[#2563eb] focus:ring-[#f5c518] h-4 w-4">
                                    <span class="text-sm font-semibold text-[#1e3a8a]">Soutenance en Solo (Individuelle)</span>
                                </label>
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="radio" name="type_soutenance" value="binome"
                                           {{ old('type_soutenance') === 'binome' ? 'checked' : '' }} id="binome"
                                           class="text-[#2563eb] focus:ring-[#f5c518] h-4 w-4">
                                    <span class="text-sm font-semibold text-[#1e3a8a]">Soutenance en Binôme</span>
                                </label>
                            </div>

                            <!-- Champ de saisie matricule binôme -->
                            <div id="section-binome" class="{{ old('type_soutenance') === 'binome' ? '' : 'hidden' }} mt-4 pt-4 border-t border-gray-100">
                                <x-input-label for="matricule_binome" value="Matricule de votre binôme (8 chiffres) *" />
                                <x-text-input id="matricule_binome" type="text" name="matricule_binome"
                                       :value="old('matricule_binome')"
                                       placeholder="ex: 10204423"
                                       maxlength="8"
                                       class="mt-1 block w-full max-w-xs font-mono uppercase tracking-wider" />
                                <x-input-error :messages="$errors->get('matricule_binome')" class="mt-1" />
                                <p class="text-xs text-gray-500 mt-1">
                                    Le binôme doit être préalablement validé et enregistré par l'administration de l'ENEAM au sein de votre filière.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Section 3 : Upload PDF -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="bg-[#1e3a8a] px-6 py-3.5 flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-[#f5c518] text-[#1e3a8a] text-xs font-bold flex items-center justify-center">3</span>
                    <h3 class="text-base font-semibold text-white">Document PDF</h3>
                </div>

                <div class="p-6">
                    <div>
                        <x-input-label for="fichier_pdf" value="Fichier PDF du mémoire *" />

                        <!-- Zone Drag & Drop fonctionnelle -->
                        <div id="dropzone"
                             class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-[#2563eb]/40 rounded-lg bg-[#f4f6fa]/60 cursor-pointer transition"
                             ondragover="event.preventDefault(); this.classList.add('border-[#f5c518]','bg-[#fef9c3]/40');"
                             ondragleave="this.classList.remove('border-[#f5c518]','bg-[#fef9c3]/40');"
                             ondrop="dropFichier(event)"
                             onclick="document.getElementById('fichier_pdf').click()">
                            <div class="space-y-2 text-center pointer-events-none">
                                <div class="mx-auto w-12 h-12 rounded-full bg-[#dbeafe] text-[#1e3a8a] flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold text-[#2563eb]">Cliquez pour sélectionner</span>
                                    ou <strong class="text-[#1e3a8a]">glissez-déposez</strong> votre fichier ici
                                </p>
                                <p id="nom_fichier_selectionne" class="text-xs font-semibold text-[#1e3a8a] mt-1"></p>
                                <p class="text-xs text-gray-500">Format PDF uniquement · Taille max : {{ config('memoire.max_pdf_size_mb', 20) }} Mo</p>
                            </div>
                        </div>

                        <input id="fichier_pdf" name="fichier_pdf" type="file" accept=".pdf,application/pdf" class="hidden" required
                            onchange="afficherNomFichier(this.files[0])">

                        <x-input-error :messages="$errors->get('fichier_pdf')" class="mt-2" />
                    </div>

                    <div class="mt-4 rounded-md bg-[#fef9c3] p-3 text-xs text-[#854d0e] flex items-start gap-2 border-l-4 border-yellow-500">
                        <svg class="w-4 h-4 text-yellow-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <span>Le document soumis fera automatiquement l'objet d'un contrôle anti-plagiat avant transmission aux validateurs.</span>
                    </div>
                </div>
            </div>

            <!-- Boutons de soumission -->
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('etudiant.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-[#1e3a8a] hover:underline">
                    Annuler le dépôt
                </a>
                <!-- Ce bouton ouvre d'abord la consultation/vérification finale -->
                <button type="button" onclick="ouvrirRecapitulatif()"
                    class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-[#1e3a8a] focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:ring-offset-2 transition duration-150">
                    <svg class="w-5 h-5 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Vérifier et déposer mon mémoire
                </button>
            </div>
        </form>
    </div>

    <!-- MODAL / ÉCRAN DE VÉRIFICATION ET CONFIRMATION FINALE -->
    <div id="modal-recapitulatif" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white rounded-xl shadow-2xl border border-gray-200 max-w-2xl w-full my-8 overflow-hidden transform transition-all">
            <!-- En-tête du récapitulatif -->
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between text-white border-b-4 border-[#f5c518]">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-[#f5c518] text-[#1e3a8a] font-extrabold flex items-center justify-center text-sm">4</span>
                    <div>
                        <h3 class="text-lg font-bold">Vérification finale du Mémoire</h3>
                        <p class="text-xs text-white/80">Consultez attentivement vos informations avant validation définitive</p>
                    </div>
                </div>
                <button type="button" onclick="fermerRecapitulatif()" class="text-white/80 hover:text-white text-2xl font-bold leading-none">&times;</button>
            </div>

            <!-- Corps du récapitulatif -->
            <div class="p-6 space-y-5 max-h-[70vh] overflow-y-auto text-sm">
                <!-- Titre -->
                <div class="bg-[#f4f6fa] p-4 rounded-lg border border-gray-200">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 block mb-1">Titre complet :</span>
                    <h4 id="recap-titre" class="text-base font-bold text-[#1e3a8a] leading-snug"></h4>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Filière -->
                    <div class="bg-gray-50 p-3.5 rounded-md border border-gray-100">
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 block">Filière académique</span>
                        <p class="font-bold text-[#1e3a8a] mt-1">{{ $filiere->nom ?? 'Non définie' }}</p>
                    </div>

                    <!-- Année -->
                    <div class="bg-gray-50 p-3.5 rounded-md border border-gray-100">
                        <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 block">Année académique</span>
                        <p id="recap-annee" class="font-mono font-bold text-[#1e3a8a] mt-1"></p>
                    </div>
                </div>

                <!-- Modalité & Partenaire -->
                <div class="bg-gray-50 p-3.5 rounded-md border border-gray-100">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 block">Modalité de soutenance</span>
                    <p id="recap-modalite" class="font-bold text-[#1e3a8a] mt-1 flex items-center gap-2"></p>
                </div>

                <!-- Document PDF -->
                <div class="p-3.5 rounded-md bg-blue-50/70 border border-blue-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#2563eb] text-white flex items-center justify-center font-bold text-xs">PDF</div>
                        <div>
                            <span class="text-xs font-semibold text-gray-500 block">Fichier sélectionné</span>
                            <span id="recap-fichier" class="font-semibold text-[#1e3a8a]"></span>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-green-700 bg-green-100 px-2.5 py-1 rounded">Prêt</span>
                </div>

                <!-- Résumé -->
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 block mb-1">Résumé / Abstract :</span>
                    <div id="recap-resume" class="text-xs text-gray-700 bg-[#f4f6fa] p-3.5 rounded-md border border-gray-200 whitespace-pre-line leading-relaxed max-h-36 overflow-y-auto"></div>
                </div>

                <!-- Mots-clés -->
                <div id="recap-mots-cles-box">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 block mb-1">Mots-clés :</span>
                    <p id="recap-mots-cles" class="text-xs font-medium text-[#1e3a8a]"></p>
                </div>

                <!-- Avertissement solennel -->
                <div class="p-3 bg-yellow-50 border-l-4 border-yellow-500 text-[#854d0e] text-xs rounded-r">
                    <strong>Attention :</strong> Une fois validé, votre mémoire sera enregistré et fera l'objet d'un contrôle anti-plagiat automatique. Aucun nouveau dépôt ne sera autorisé si le document est validé.
                </div>
            </div>

            <!-- Pied de page avec actions -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
                <button type="button" onclick="fermerRecapitulatif()"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-md border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">
                    &larr; Modifier mes informations
                </button>
                <button type="button" onclick="confirmerDepotFinal()"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-md bg-[#16a34a] hover:bg-green-700 px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg transition">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Confirmer et déposer définitivement
                </button>
            </div>
        </div>
    </div>

    <script>
        function afficherNomFichier(file) {
            const el = document.getElementById('nom_fichier_selectionne');
            const dz = document.getElementById('dropzone');
            if (file) {
                el.textContent = '\u2714 ' + file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' Mo)';
                el.classList.add('text-green-700');
                dz.style.borderColor = '#16a34a';
                dz.style.background = 'rgba(220,252,231,0.4)';
            } else {
                el.textContent = '';
            }
        }

        function dropFichier(event) {
            event.preventDefault();
            const dz = document.getElementById('dropzone');
            dz.classList.remove('border-[#f5c518]', 'bg-[#fef9c3]/40');
            const files = event.dataTransfer.files;
            if (files.length > 0 && files[0].type === 'application/pdf') {
                const input = document.getElementById('fichier_pdf');
                try {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    input.files = dt.files;
                } catch(e) {}
                afficherNomFichier(files[0]);
            } else if (files.length > 0) {
                if (typeof Popup !== 'undefined') {
                    Popup.erreur('Seuls les fichiers PDF sont acceptés.');
                } else {
                    alert('Seuls les fichiers PDF sont acceptés.');
                }
            }
        }

        // Gestion de l'affichage du champ binôme pour les étudiants sans binôme pré-enregistré
        document.querySelectorAll('input[name="type_soutenance"]').forEach(radio => {
            radio.addEventListener('change', function() {
                const section = document.getElementById('section-binome');
                if (section) {
                    section.classList.toggle('hidden', this.value !== 'binome');
                }
            });
        });

        // OUVERTURE DU RÉCAPITULATIF DE VÉRIFICATION
        function ouvrirRecapitulatif() {
            const form = document.getElementById('form-depot');

            // Vérification HTML5 de base
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const fichierInput = document.getElementById('fichier_pdf');
            if (!fichierInput.files || fichierInput.files.length === 0) {
                if (typeof Popup !== 'undefined') {
                    Popup.erreur('Veuillez sélectionner votre fichier PDF de mémoire.');
                } else {
                    alert('Veuillez sélectionner votre fichier PDF de mémoire.');
                }
                return;
            }

            // Récupération des valeurs saisies
            const titre = document.getElementById('titre').value.trim();
            const anneeSelect = document.getElementById('annee_academique');
            const annee = anneeSelect.value;
            const resume = document.getElementById('resume').value.trim();
            const motsCles = document.getElementById('mots_cles').value.trim();
            const file = fichierInput.files[0];

            // Remplissage du récapitulatif
            document.getElementById('recap-titre').textContent = titre;
            document.getElementById('recap-annee').textContent = annee;
            document.getElementById('recap-resume').textContent = resume;
            document.getElementById('recap-fichier').textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' Mo)';

            if (motsCles) {
                document.getElementById('recap-mots-cles').textContent = motsCles;
                document.getElementById('recap-mots-cles-box').classList.remove('hidden');
            } else {
                document.getElementById('recap-mots-cles-box').classList.add('hidden');
            }

            // Modalité de soutenance
            @if($partenaire)
                document.getElementById('recap-modalite').innerHTML = `
                    <span class="px-2 py-0.5 bg-purple-100 text-purple-700 text-xs rounded font-bold uppercase">Binôme</span>
                    <span>Avec {{ $partenaire->name }} (Matricule: {{ $partenaire->matricule }})</span>
                `;
            @else
                const typeRadio = document.querySelector('input[name="type_soutenance"]:checked');
                const isBinome = typeRadio && typeRadio.value === 'binome';
                if (isBinome) {
                    const matriculePartenaire = document.getElementById('matricule_binome').value.trim();
                    document.getElementById('recap-modalite').innerHTML = `
                        <span class="px-2 py-0.5 bg-purple-100 text-purple-700 text-xs rounded font-bold uppercase">Binôme</span>
                        <span>Partenaire matricule : <strong>${matriculePartenaire}</strong></span>
                    `;
                } else {
                    document.getElementById('recap-modalite').innerHTML = `
                        <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded font-bold uppercase">Solo</span>
                        <span>Soutenance individuelle</span>
                    `;
                }
            @endif

            // Affichage du modal
            document.getElementById('modal-recapitulatif').classList.remove('hidden');
        }

        function fermerRecapitulatif() {
            document.getElementById('modal-recapitulatif').classList.add('hidden');
        }

        function confirmerDepotFinal() {
            const form = document.getElementById('form-depot');
            form.submit();
        }
    </script>
</x-app-layout>
