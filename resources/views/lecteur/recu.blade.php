<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Reçu de Demande
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Attestation de simulation d'accès au mémoire
                </p>
            </div>
            <a href="{{ route('lecteur.detail', $memoire) }}" class="text-sm font-medium text-[#2563eb] hover:text-[#1e3a8a] hover:underline flex items-center gap-1">
                &larr; Retour au mémoire
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 flex items-center justify-between text-white">
                <div class="flex items-center gap-2">
                    <x-application-logo class="w-6 h-6" />
                    <span class="font-bold text-sm tracking-wide">ENEAM — Reçu Numérique</span>
                </div>
                <span class="font-mono text-xs text-[#f5c518]">Réf : {{ $demande->reference }}</span>
            </div>

            <div class="p-6 space-y-6">
                <div class="rounded-md bg-[#dcfce7] border-l-4 border-green-500 p-4 text-sm text-[#166534]">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        Paiement simulé validé avec succès !
                    </div>
                    @if ($demande->paye_le)
                        Votre droit d'accès a été enregistré et transmis aux services de la bibliothèque universitaire.
                    @else
                        Votre demande a été enregistrée avec succès.
                    @endif
                </div>

                <dl class="divide-y divide-gray-100 text-sm">
                    <div class="py-3 flex justify-between">
                        <dt class="text-gray-500">Référence de transaction</dt>
                        <dd class="font-mono font-bold text-[#1e3a8a]">{{ $demande->reference }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-gray-500">Document concerné</dt>
                        <dd class="text-right font-medium text-[#1e3a8a] max-w-xs">{{ $memoire->titre }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-gray-500">Option souscrite</dt>
                        <dd class="font-semibold text-gray-800">{{ $demande->libelleMode() }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-gray-500">Montant payé</dt>
                        <dd class="font-extrabold text-[#1e3a8a]">{{ \App\Models\DemandeAchat::prixLibelle($demande->montant) }}</dd>
                    </div>
                    <div class="py-3 flex justify-between">
                        <dt class="text-gray-500">Date et heure</dt>
                        <dd class="font-mono text-gray-700">{{ $demande->created_at->format('d/m/Y à H:i') }}</dd>
                    </div>
                </dl>

                <p class="text-xs text-gray-400 text-center italic">Document généré dans le cadre de la plateforme académique ENEAM (Environnement de démonstration).</p>

                <div class="pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('lecteur.detail', $memoire) }}" class="text-sm font-medium text-gray-600 hover:text-[#1e3a8a] hover:underline">
                        &larr; Fiche du mémoire
                    </a>

                    @if ($demande->mode === 'en_ligne' && $demande->paye_le)
                        <a href="{{ route('lecteur.lire', $memoire) }}"
                            class="inline-flex items-center gap-2 rounded-md bg-[#2563eb] px-5 py-2.5 text-sm font-semibold uppercase tracking-wider text-white shadow hover:bg-[#1e3a8a] transition">
                            Lire le mémoire complet &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
