<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Gestion des Mémoires ENEAM') }} - ENEAM</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#374151] min-h-screen bg-gradient-to-br from-[#1a2f6e] via-[#203f8a] to-[#2952a3] flex flex-col justify-between">
        <!-- Top bar with brand -->
        <div class="w-full py-4 px-6 flex justify-between items-center border-b border-white/10 bg-[#1a2f6e]/60 backdrop-blur-sm">
            <a href="/" class="flex items-center gap-3">
                <x-application-logo class="w-9 h-9" />
                <span class="text-white font-bold tracking-wide">ENEAM</span>
            </a>
            <a href="/" class="text-xs text-white/80 hover:text-[#f5c518] transition flex items-center gap-1 font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Retour à l'accueil
            </a>
        </div>

        <div class="flex-1 flex flex-col sm:justify-center items-center px-4 py-8">
            <div class="w-full sm:max-w-md text-center mb-6">
                <div class="inline-flex p-3 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 shadow-lg mb-3">
                    <x-application-logo class="w-16 h-16 drop-shadow" />
                </div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Gestion des Mémoires</h1>
                <p class="text-sm text-[#f5c518] font-medium mt-1">École Nationale d'Économie Appliquée et de Management</p>
            </div>

            <div class="w-full sm:max-w-md bg-white shadow-2xl rounded-xl border border-gray-100 overflow-hidden">
                <div class="h-1.5 bg-[#f5c518] w-full"></div>
                <div class="p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <!-- Footer simple -->
        <div class="py-4 text-center text-xs text-white/70 border-t border-white/10 bg-[#1a2f6e]/60">
            © 2024 ENEAM — Université d'Abomey-Calavi
        </div>
    </body>
</html>
