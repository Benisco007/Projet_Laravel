<a href="{{ route('lecteur.detail', $memoire) }}"
    class="group flex flex-col justify-between rounded-lg bg-white p-5 border border-gray-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200">
    <div>
        <div class="flex items-center justify-between gap-2 mb-3">
            <span class="rounded-full bg-[#1a2f6e] px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider text-[#f5c518]">
                {{ $memoire->filiere?->code ?? 'Sans filière' }}
            </span>
            <span class="text-xs font-mono text-gray-500">
                {{ $memoire->annee_academique }}
            </span>
        </div>

        <h3 class="font-bold text-[#1a2f6e] group-hover:text-[#2952a3] text-base leading-snug line-clamp-2 transition">
            {{ $memoire->titre }}
        </h3>

        <p class="mt-2 text-xs font-medium text-gray-600 flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
            {{ $memoire->etudiant?->name ?? 'Auteur non renseigné' }}
        </p>

        <p class="mt-3 text-xs text-[#374151] line-clamp-3 leading-relaxed">
            {{ \Illuminate\Support\Str::limit($memoire->resume, 140) }}
        </p>
    </div>

    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
        <span class="text-[#2952a3] font-semibold flex items-center gap-1 group-hover:translate-x-0.5 transition">
            Consulter le mémoire &rarr;
        </span>
        @if ($memoire->telechargement_autorise)
            <span class="text-[10px] text-green-700 bg-green-50 px-2 py-0.5 rounded font-medium">Téléchargeable</span>
        @endif
    </div>
</a>
