<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1a2f6e] leading-tight">
                    Dépôt de Mémoire
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Soumettez votre document de fin d'études pour évaluation
                </p>
            </div>
            <a href="{{ route('etudiant.dashboard') }}" class="text-sm font-medium text-[#2952a3] hover:text-[#1a2f6e] hover:underline flex items-center gap-1">
                &larr; Retour à mes mémoires
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @include('admin.messages')

        <!-- Stepper Visuel ENEAM (2 étapes) -->
        <div class="mb-8">
            <div class="grid grid-cols-2 text-center gap-2 max-w-xs mx-auto">
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-[#1a2f6e] text-[#f5c518] font-bold flex items-center justify-center shadow">1</div>
                    <span class="text-xs font-semibold text-[#1a2f6e] mt-2 uppercase tracking-wider">Informations</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-[#1a2f6e] text-[#f5c518] font-bold flex items-center justify-center shadow">2</div>
                    <span class="text-xs font-semibold text-[#1a2f6e] mt-2 uppercase tracking-wider">Document PDF</span>
                </div>
            </div>
            <div class="relative mt-3 max-w-xs mx-auto">
                <div class="h-1 bg-gray-200 rounded-full">
                    <div class="h-1 bg-[#f5c518] rounded-full w-full"></div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('etudiant.deposer.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Section 1 : Informations Générales -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="bg-[#1a2f6e] px-6 py-3.5 flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-[#f5c518] text-[#1a2f6e] text-xs font-bold flex items-center justify-center">1</span>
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
                            <x-input-label for="filiere_id" value="Filière académique *" />
                            <select id="filiere_id" name="filiere_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#2952a3] focus:ring-2 focus:ring-[#2952a3] focus:ring-opacity-40">
                                <option value="">Sélectionnez votre filière</option>
                                @foreach ($filieres as $filiere)
                                    <option value="{{ $filiere->id }}" @selected(old('filiere_id') == $filiere->id)>
                                        {{ $filiere->code }} — {{ $filiere->nom }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('filiere_id')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="annee_academique" value="Année académique *" />
                            <select id="annee_academique" name="annee_academique" required
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#2952a3] focus:ring-2 focus:ring-[#2952a3] focus:ring-opacity-40 font-mono">
                                <option value="">Sélectionnez l'année académique</option>
                                @php
                                    $anneeActuelle = (int) date('Y');
                                    $anneeDefaut = old('annee_academique', ($anneeActuelle - 1) . '-' . $anneeActuelle);
                                    for ($debut = 2018; $debut < $anneeActuelle; $debut++) {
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
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm focus:border-[#2952a3] focus:ring-2 focus:ring-[#2952a3] focus:ring-opacity-40"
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

            <!-- Section 2 : Upload PDF -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="bg-[#1a2f6e] px-6 py-3.5 flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-[#f5c518] text-[#1a2f6e] text-xs font-bold flex items-center justify-center">2</span>
                    <h3 class="text-base font-semibold text-white">Document PDF</h3>
                </div>

                <div class="p-6">
                    <div>
                        <x-input-label for="fichier_pdf" value="Fichier PDF du mémoire *" />

                        <!-- Zone Drag & Drop fonctionnelle -->
                        <div id="dropzone"
                             class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-[#2952a3]/40 rounded-lg bg-[#f4f6fa]/60 cursor-pointer"
                             ondragover="event.preventDefault(); this.classList.add('border-[#f5c518]','bg-[#fef9c3]/40');"
                             ondragleave="this.classList.remove('border-[#f5c518]','bg-[#fef9c3]/40');"
                             ondrop="dropFichier(event)"
                             onclick="document.getElementById('fichier_pdf').click()">
                            <div class="space-y-2 text-center pointer-events-none">
                                <div class="mx-auto w-12 h-12 rounded-full bg-[#dbeafe] text-[#1a2f6e] flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold text-[#2952a3]">Cliquez pour sélectionner</span>
                                    ou <strong class="text-[#1a2f6e]">glissez-déposez</strong> votre fichier ici
                                </p>
                                <p id="nom_fichier_selectionne" class="text-xs font-semibold text-[#1a2f6e] mt-1"></p>
                                <p class="text-xs text-gray-500">Format PDF uniquement · Taille max : {{ config('memoire.max_pdf_size_mb', 20) }} Mo</p>
                            </div>
                        </div>

                        <input id="fichier_pdf" name="fichier_pdf" type="file" accept=".pdf,application/pdf" class="hidden" required
                            onchange="afficherNomFichier(this.files[0])">

                        <x-input-error :messages="$errors->get('fichier_pdf')" class="mt-2" />
                    </div>

                    <div class="mt-4 rounded-md bg-[#fef9c3] p-3 text-xs text-[#854d0e] flex items-start gap-2 border-l-4 border-yellow-500">
                        <svg class="w-4 h-4 text-yellow-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <span>Le document soumis fera automatiquement l'objet d'un contrôle de similarité anti-plagiat avant transmission aux validateurs.</span>
                    </div>
                </div>
            </div>

            <!-- Boutons de soumission -->
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('etudiant.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-[#1a2f6e] hover:underline">
                    Annuler le dépôt
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-md bg-[#2952a3] px-6 py-3 text-sm font-semibold text-white shadow-md hover:bg-[#1a2f6e] focus:outline-none focus:ring-2 focus:ring-[#f5c518] focus:ring-offset-2 transition duration-150">
                    <svg class="w-5 h-5 text-[#f5c518]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Soumettre mon mémoire
                </button>
            </div>
        </form>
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
                // Utilise DataTransfer pour affecter les fichiers à l'input
                try {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    input.files = dt.files;
                } catch(e) {
                    // Fallback : si DataTransfer non supporté on informe simplement
                }
                afficherNomFichier(files[0]);
            } else if (files.length > 0) {
                alert('Seuls les fichiers PDF sont acceptés.');
            }
        }
    </script>
</x-app-layout>
