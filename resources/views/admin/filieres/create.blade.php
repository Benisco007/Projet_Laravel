<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-[#1a2f6e] leading-tight">
                    Nouvelle Filière
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Ajout d'un nouveau département ou cycle à l'ENEAM
                </p>
            </div>
            <a href="{{ route('admin.filieres.index') }}" class="text-sm font-medium text-[#2952a3] hover:text-[#1a2f6e] hover:underline flex items-center gap-1">
                &larr; Retour aux filières
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @include('admin.messages')

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="bg-[#1a2f6e] px-6 py-4">
                <h3 class="text-base font-semibold text-white">Formulaire de création de filière</h3>
            </div>

            <form method="POST" action="{{ route('admin.filieres.store') }}" class="p-6">
                @include('admin.filieres.formulaire')
            </form>
        </div>
    </div>
</x-app-layout>
