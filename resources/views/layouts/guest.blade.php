<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#111c44]">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Gestion des Mémoires ENEAM') }} - ENEAM</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Inter', sans-serif; }
            .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="font-sans antialiased text-gray-800 bg-[#111c44] min-h-screen flex flex-col justify-between selection:bg-[#f5c518] selection:text-[#1e3a8a]">
        
        <!-- Header minimal -->
        <header class="w-full py-4 px-6 flex justify-between items-center text-xs">
            <a href="/" class="flex items-center gap-2.5 text-white/90 hover:text-white transition">
                <x-application-logo class="w-8 h-8 shrink-0" />
                <div>
                    <span class="font-extrabold text-white tracking-wider font-display text-sm">ENEAM</span>
                    <span class="text-blue-200 text-[11px] block -mt-0.5">Université d'Abomey-Calavi</span>
                </div>
            </a>
            <a href="/" class="inline-flex items-center gap-1.5 text-white/70 hover:text-[#f5c518] font-medium transition py-1 px-2 rounded-md hover:bg-white/5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour à l'accueil
            </a>
        </header>

        <!-- Conteneur centré du formulaire -->
        <main class="flex-1 flex items-center justify-center p-4 sm:p-6 my-auto">
            <div class="w-full max-w-[420px]">
                <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden">
                    <div class="h-1.5 bg-[#f5c518] w-full"></div>
                    <div class="p-6 sm:p-7">
                        {{ $slot }}
                    </div>
                </div>

                <!-- Copyright discret sous la carte -->
                <p class="text-center text-[11px] text-white/40 mt-4">
                    © {{ date('Y') }} ENEAM — Bibliothèque Numérique des Mémoires
                </p>
            </div>
        </main>

        <!-- Footer minimal -->
        <footer class="py-3 text-center text-[11px] text-white/40">
            Plateforme officielle de conservation et d'archivage des mémoires
        </footer>

        <x-popup />
    </body>
</html>
