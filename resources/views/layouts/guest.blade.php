<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Gestion des Mémoires ENEAM') }} - ENEAM</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f4f6fa] min-h-screen flex flex-col justify-between selection:bg-[#f5c518] selection:text-[#1e3a8a]">

    {{-- Topbar --}}
    <div class="bg-[#1e3a8a] text-white text-xs py-2 px-4 text-center">
        ENEAM — Université d'Abomey-Calavi
    </div>

    {{-- Contenu centré --}}
    <div class="flex-1 flex flex-col items-center justify-center min-h-[calc(100vh-32px)] px-4 py-8">

        {{-- Logo --}}
        <a href="{{ route('accueil') }}" class="flex items-center gap-3 mb-6 group">
            <div class="w-12 h-12 bg-[#1e3a8a] rounded-full flex items-center justify-center font-bold text-[#f5c518] text-xl shadow-md group-hover:scale-105 transition-transform">
                E
            </div>
            <div class="text-left">
                <p class="font-bold text-[#1e3a8a] text-base leading-tight">ENEAM</p>
                <p class="text-xs text-gray-400 leading-tight">Bibliothèque des Mémoires</p>
            </div>
        </a>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8 border border-gray-100">
            {{ $slot }}
        </div>

        <p class="mt-4 text-xs text-gray-400 text-center">
            © {{ date('Y') }} ENEAM — Université d'Abomey-Calavi
        </p>
    </div>

    <x-popup />
</body>
</html>
