@csrf

<div class="space-y-4">
    <div>
        <x-input-label for="nom" value="Intitulé officiel de la filière *" />
        <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full"
            :value="old('nom', $filiere->nom ?? '')" required autofocus placeholder="Ex: Informatique et Gestion" />
        <x-input-error :messages="$errors->get('nom')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="code" value="Code abrégé / Sigle *" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full font-mono uppercase"
            :value="old('code', $filiere->code ?? '')" required placeholder="Ex: IG" />
        <x-input-error :messages="$errors->get('code')" class="mt-1" />
    </div>

    <div>
        <x-input-label for="description" value="Description / Précisions (facultatif)" />
        <textarea id="description" name="description" rows="3"
            class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-[#2952a3] focus:ring-2 focus:ring-[#2952a3] focus:ring-opacity-40"
            placeholder="Cycles concernés, débouchés ou mentions...">{{ old('description', $filiere->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-1" />
    </div>

    <div class="mt-6 flex items-center justify-between pt-4 border-t border-gray-100">
        <a href="{{ route('admin.filieres.index') }}" class="text-sm font-medium text-gray-600 hover:text-[#1a2f6e] hover:underline">
            Annuler
        </a>
        <x-primary-button>
            Enregistrer la filière
        </x-primary-button>
    </div>
</div>
