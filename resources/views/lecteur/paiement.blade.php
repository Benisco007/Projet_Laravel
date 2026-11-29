<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1e3a8a] leading-tight">
                    Règlement de la Demande
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Simulation de paiement sécurisé pour consultation académique
                </p>
            </div>
            <a href="{{ route('lecteur.obtenir', $memoire) }}" class="text-sm font-medium text-[#2563eb] hover:text-[#1e3a8a] hover:underline flex items-center gap-1">
                &larr; Changer d'option
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($montant > 0)
            <div class="mb-4 rounded-md bg-[#fef9c3] border-l-4 border-yellow-500 p-4 text-xs text-[#854d0e]">
                <strong>Environnement de test / simulation :</strong> Aucun montant réel ne sera débité. Les données saisies servent uniquement à valider la demande.
            </div>
        @endif

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1e3a8a] px-6 py-4 text-white">
                <h3 class="text-base font-semibold">Récapitulatif de votre demande</h3>
            </div>

            <form method="POST" action="{{ route('lecteur.payer', $memoire) }}" class="p-6">
                @csrf
                <input type="hidden" name="mode" value="{{ $mode }}">

                <div class="mb-6 pb-4 border-b border-gray-100">
                    <h4 class="font-bold text-[#1e3a8a] text-base">{{ $memoire->titre }}</h4>
                    <dl class="mt-4 space-y-2 text-sm bg-[#f4f6fa] p-4 rounded-lg border border-gray-100">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Option choisie :</dt>
                            <dd class="font-semibold text-[#1e3a8a]">{{ $libelleMode }}</dd>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-gray-200 text-base">
                            <dt class="font-bold text-[#1e3a8a]">Montant :</dt>
                            <dd class="font-extrabold {{ $montant > 0 ? 'text-[#1e3a8a]' : 'text-green-700' }}">
                                {{ $montant > 0 ? \App\Models\DemandeAchat::prixLibelle($montant) : 'Gratuit' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                @if ($montant > 0)
                    <div class="space-y-4">
                        <div>
                            <x-input-label value="Moyen de paiement (simulation)" />
                            <div class="mt-2 space-y-2">
                                @foreach ($moyens as $cle => $libelle)
                                    <label class="flex items-center gap-3 rounded-md border border-gray-200 p-3 text-sm hover:border-[#2563eb] hover:bg-gray-50 cursor-pointer transition">
                                        <input type="radio" name="moyen" value="{{ $cle }}" @checked(old('moyen', 'mtn') === $cle) required
                                            class="text-[#2563eb] focus:ring-[#f5c518]">
                                        <span class="font-medium text-[#1e3a8a]">{{ $libelle }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('moyen')" class="mt-1" />
                        </div>

                        <div>
                            <x-input-label for="numero" value="Numéro Mobile Money (fictif) *" />
                            <x-text-input id="numero" name="numero" type="text" class="mt-1 block w-full font-mono"
                                :value="old('numero')" placeholder="Ex: 97000000" required />
                            <x-input-error :messages="$errors->get('numero')" class="mt-1" />
                        </div>
                    </div>
                @else
                    <div class="rounded-md bg-green-50 border border-green-200 p-4 text-xs text-green-800 flex items-start gap-2">
                        <svg class="w-5 h-5 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        <div>
                            <strong class="font-semibold block text-sm">Consultation sur place</strong>
                            <span>Votre demande sera enregistrée pour que vous puissiez consulter le mémoire directement à la bibliothèque de l'ENEAM. Aucun paiement n'est exigé.</span>
                        </div>
                    </div>
                @endif

                <x-input-error :messages="$errors->get('mode')" class="mt-2" />

                <div class="mt-8 flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('lecteur.detail', $memoire) }}" class="text-sm font-medium text-gray-600 hover:text-[#1e3a8a] hover:underline">
                        Annuler
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-md {{ $montant > 0 ? 'bg-[#16a34a] hover:bg-green-700' : 'bg-[#2563eb] hover:bg-[#1e3a8a]' }} px-6 py-2.5 text-sm font-semibold uppercase tracking-wider text-white shadow transition">
                        {{ $montant > 0 ? 'Payer ' . \App\Models\DemandeAchat::prixLibelle($montant) . ' (simulation)' : 'Confirmer ma demande' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
