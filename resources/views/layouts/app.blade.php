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
    <body class="font-sans antialiased bg-[#f4f6fa] text-[#374151] flex flex-col min-h-screen">
        {{-- Topbar officielle ENEAM --}}
        <div class="bg-[#1e3a8a] text-white text-xs py-1.5 px-4 flex justify-between items-center border-b border-white/10">
            <span>Université d'Abomey-Calavi — ENEAM</span>
            <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-[#f5c518]" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                </svg>
                contact@eneam.uac.bj
            </span>
        </div>
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main class="flex-1 py-6">
            {{ $slot }}
        </main>

        <!-- Footer ENEAM -->
        <footer class="bg-[#1e3a8a] border-t-[3px] border-[#f5c518] text-white/80 py-6 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <x-application-logo class="w-7 h-7" />
                    <div>
                        <p class="text-sm font-semibold text-white">École Nationale d'Économie Appliquée et de Management</p>
                        <p class="text-xs text-white/70">Université d'Abomey-Calavi — République du Bénin</p>
                    </div>
                </div>
                <div class="text-center sm:text-right text-xs">
                    <p>© 2024 ENEAM — Université d'Abomey-Calavi</p>
                    <p class="text-white/60">Plateforme de Gestion et Consultation des Mémoires</p>
                </div>
            </div>
        </footer>
        <x-popup />
    </body>
</html>
