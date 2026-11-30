<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Velora') }} - Masuk & Daftar Akun</title>

        <!-- Google Fonts: Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

        <style>
            body {
                font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            }
        </style>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gradient-to-br from-indigo-50 via-purple-50/70 to-pink-50/60 text-slate-800 min-h-screen flex flex-col justify-between antialiased selection:bg-indigo-600 selection:text-white relative overflow-x-hidden">

        <!-- Vibrant Animated Ambient Gradient Orbs (Colorful Mesh Effect) -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
            <div class="absolute -top-32 -left-32 w-[32rem] h-[32rem] rounded-full bg-gradient-to-br from-indigo-400/25 to-blue-400/25 blur-3xl animate-float-slow"></div>
            <div class="absolute top-1/4 -right-32 w-[30rem] h-[30rem] rounded-full bg-gradient-to-bl from-pink-400/25 to-violet-400/25 blur-3xl animate-float-slow" style="animation-delay: -2.5s;"></div>
            <div class="absolute -bottom-32 left-1/4 w-[28rem] h-[28rem] rounded-full bg-gradient-to-tr from-cyan-400/20 to-teal-400/20 blur-3xl animate-float-slow" style="animation-delay: -5s;"></div>
        </div>

        <!-- Top Header: Back to Store -->
        <header class="relative z-10 max-w-7xl w-full mx-auto px-6 py-6 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-700 flex items-center justify-center shadow-md shadow-indigo-500/25 group-hover:scale-105 transition-all duration-300 shrink-0">
                    <svg width="26" height="26" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 6 L14 20 L22 6" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="14" cy="24" r="2" fill="white"/>
                    </svg>
                </div>
                <div>
                    <span class="text-2xl font-black tracking-tight text-gray-950 block leading-none">
                        Vel<span class="text-indigo-600">ora</span>
                    </span>
                    <span class="text-[10px] font-bold tracking-widest text-gray-400 uppercase mt-0.5 block">Temukan Gaya Terbaikmu</span>
                </div>
            </a>

            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-gray-700 hover:text-indigo-700 bg-white/80 hover:bg-white border border-gray-200/80 hover:border-indigo-300 px-4 py-2.5 rounded-xl transition duration-200 shadow-xs backdrop-blur-md"
            >
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </header>

        <!-- Main Auth Content Container -->
        <main class="relative z-10 flex-1 flex items-center justify-center px-4 sm:px-6 py-6 sm:py-10">
            <div class="w-full max-w-5xl">
                {{ $slot }}
            </div>
        </main>

        <!-- Footer -->
        <footer class="relative z-10 py-6 text-center text-xs text-gray-400">
            <p>&copy; {{ date('Y') }} Velora Retail. Semua hak cipta dilindungi.</p>
        </footer>

    </body>
</html>
