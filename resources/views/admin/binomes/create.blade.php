<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Enregistrer un Binôme
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Associez deux étudiants de la <strong>même filière</strong> autorisés à soutenir ensemble
                </p>
            </div>
            <a href="{{ route('admin.binomes.index') }}" class="text-sm font-medium text-[#2563eb] hover:text-[#1e3a8a] hover:underline flex items-center gap-1">
                &larr; Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4 sm:px-6">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 text-white flex items-center justify-between">
                <h3 class="text-base font-semibold">Formulaire d'association</h3>
                <span class="text-xs bg-[#f5c518] text-[#1e3a8a] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full">
                    Même filière requise
                </span>
            </div>

            @if($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.binomes.store') }}" class="p-6 space-y-5" id="binome-form">
                @csrf

                <!-- Choix Étudiant 1 -->
                <div>
                    <x-input-label for="etudiant1_id" value="1. Sélectionner le premier étudiant *" />
                    <select id="etudiant1_id" name="etudiant1_id" required
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] focus:ring-opacity-40">
                        <option value="">-- Choisir un étudiant --</option>
                        @foreach($etudiants as $e)
                            <option value="{{ $e->id }}"
                                    data-filiere-id="{{ $e->filiere_id }}"
                                    data-filiere-code="{{ $e->filiere?->code ?? 'N/A' }}"
                                    data-filiere-nom="{{ $e->filiere?->nom ?? 'Non définie' }}"
                                    @selected(old('etudiant1_id') == $e->id)>
                                {{ $e->name }} — [{{ $e->filiere?->code ?? 'Sans filière' }}] (Matricule: {{ $e->matricule ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('etudiant1_id')" class="mt-1" />
                </div>

                <!-- Indicateur visuel de filière détectée -->
                <div id="badge-filiere" class="hidden p-3 rounded-md bg-blue-50 border border-blue-200 text-xs text-[#1e3a8a] flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#2563eb]"></span>
                        <span>Filière : <strong id="nom-filiere-detectee" class="font-bold"></strong> (<span id="code-filiere-detectee" class="font-mono font-semibold"></span>)</span>
                    </div>
                    <span id="nb-partenaires" class="bg-blue-100 text-blue-800 font-semibold px-2 py-0.5 rounded text-[11px]"></span>
                </div>

                <!-- Choix Étudiant 2 (filtré dynamiquement) -->
                <div>
                    <x-input-label for="etudiant2_id" value="2. Sélectionner son partenaire (même filière uniquement) *" />
                    <select id="etudiant2_id" name="etudiant2_id" required disabled
                            class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#2563eb] focus:ring-2 focus:ring-[#2563eb] focus:ring-opacity-40 disabled:bg-gray-100 disabled:cursor-not-allowed">
                        <option value="">-- Sélectionnez d'abord le premier étudiant ci-dessus --</option>
                        @foreach($etudiants as $e)
                            <option value="{{ $e->id }}"
                                    data-filiere-id="{{ $e->filiere_id }}"
                                    data-filiere-code="{{ $e->filiere?->code ?? 'N/A' }}"
                                    data-filiere-nom="{{ $e->filiere?->nom ?? 'Non définie' }}"
                                    class="opt-etudiant2"
                                    @selected(old('etudiant2_id') == $e->id)>
                                {{ $e->name }} — [{{ $e->filiere?->code ?? 'Sans filière' }}] (Matricule: {{ $e->matricule ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1" id="aide-etudiant2">
                        La liste n'affiche que les étudiants appartenant à la même filière que le premier étudiant sélectionné.
                    </p>
                    <x-input-error :messages="$errors->get('etudiant2_id')" class="mt-1" />
                </div>

                <!-- Année Académique -->
                <div>
                    <x-input-label for="annee_academique" value="Année Académique *" />
                    <x-text-input id="annee_academique" type="text" name="annee_academique"
                           :value="old('annee_academique', date('Y') . '-' . (date('Y')+1))"
                           placeholder="2024-2025" required
                           class="mt-1 block w-full font-mono text-sm" />
                    <x-input-error :messages="$errors->get('annee_academique')" class="mt-1" />
                </div>

                <!-- Boutons -->
                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('admin.binomes.index') }}"
                       class="text-sm font-medium text-gray-600 hover:text-[#1e3a8a] hover:underline">
                        Annuler
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-5 py-2.5 text-sm font-semibold uppercase tracking-wider text-white shadow hover:bg-[#1e3a8a] transition">
                        Valider le binôme
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script de filtrage strict et dynamique par filière -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const select1 = document.getElementById('etudiant1_id');
            const select2 = document.getElementById('etudiant2_id');
            const badgeFiliere = document.getElementById('badge-filiere');
            const nomFiliereSpan = document.getElementById('nom-filiere-detectee');
            const codeFiliereSpan = document.getElementById('code-filiere-detectee');
            const nbPartenairesSpan = document.getElementById('nb-partenaires');
            const aideText = document.getElementById('aide-etudiant2');

            // Stockage de toutes les options initiales de l'étudiant 2
            const allOptions2 = Array.from(select2.querySelectorAll('.opt-etudiant2')).map(opt => ({
                value: opt.value,
                text: opt.textContent.trim(),
                filiereId: opt.getAttribute('data-filiere-id'),
                filiereCode: opt.getAttribute('data-filiere-code'),
                filiereNom: opt.getAttribute('data-filiere-nom'),
                selected: opt.selected
            }));

            function filtrerPartenaires() {
                const selectedOpt1 = select1.options[select1.selectedIndex];
                const student1Id = select1.value;
                const filiereId = selectedOpt1 ? selectedOpt1.getAttribute('data-filiere-id') : null;
                const filiereNom = selectedOpt1 ? selectedOpt1.getAttribute('data-filiere-nom') : '';
                const filiereCode = selectedOpt1 ? selectedOpt1.getAttribute('data-filiere-code') : '';

                // Valeur précédemment sélectionnée pour étudiant 2 (ou old value)
                const currentSelected2 = select2.value;

                // Vider le select 2
                select2.innerHTML = '';

                if (!student1Id || !filiereId) {
                    select2.disabled = true;
                    badgeFiliere.classList.add('hidden');
                    const defaultOpt = document.createElement('option');
                    defaultOpt.value = '';
                    defaultOpt.textContent = '-- Sélectionnez d\'abord le premier étudiant ci-dessus --';
                    select2.appendChild(defaultOpt);
                    aideText.textContent = "La liste n'affiche que les étudiants appartenant à la même filière que le premier étudiant sélectionné.";
                    return;
                }

                // Filtrer : MÊME filière ET ID différent du premier étudiant
                const eligibleStudents = allOptions2.filter(opt =>
                    opt.filiereId === filiereId && opt.value !== student1Id
                );

                select2.disabled = false;

                // Option par défaut
                const placeholderOpt = document.createElement('option');
                placeholderOpt.value = '';
                placeholderOpt.textContent = eligibleStudents.length > 0
                    ? `-- Choisir un partenaire dans la filière ${filiereCode} (${eligibleStudents.length} disponible(s)) --`
                    : `-- Aucun autre étudiant disponible dans la filière ${filiereCode} --`;
                select2.appendChild(placeholderOpt);

                // Ajouter UNIQUEMENT les étudiants de la même filière
                eligibleStudents.forEach(optData => {
                    const opt = document.createElement('option');
                    opt.value = optData.value;
                    opt.textContent = optData.text;
                    opt.setAttribute('data-filiere-id', optData.filiereId);

                    // Conserver la sélection si elle est encore éligible
                    if (optData.value === currentSelected2) {
                        opt.selected = true;
                    }
                    select2.appendChild(opt);
                });

                // Mettre à jour le badge visuel d'information
                nomFiliereSpan.textContent = filiereNom;
                codeFiliereSpan.textContent = filiereCode;
                nbPartenairesSpan.textContent = `${eligibleStudents.length} partenaire(s) possible(s)`;
                badgeFiliere.classList.remove('hidden');

                aideText.innerHTML = `✓ Seuls les étudiants inscrits en <strong class="text-[#1e3a8a]">${filiereNom} (${filiereCode})</strong> peuvent être sélectionnés.`;
            }

            select1.addEventListener('change', filtrerPartenaires);

            // Exécution immédiate au chargement (pour gérer les erreurs de validation old())
            if (select1.value) {
                filtrerPartenaires();
            }
        });
    </script>
</x-app-layout>
