<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'DebtSplit') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <meta name="theme-color" content="#07060a">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#1b1b18] antialiased bg-[#FDFDFC] dark:bg-[#0a0a0a]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            
            <div class="mb-8 transition hover:scale-105 duration-300">
                <a href="/" class="flex items-center gap-2">
                    <svg class="ds-mark" width="44" height="44" viewBox="0 0 64 64" aria-hidden="true"><defs><linearGradient id="dsg44" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f53003"/><stop offset="1" stop-color="#ff9f43"/></linearGradient></defs><rect width="64" height="64" rx="16" fill="#0d0b12" stroke="rgba(255,255,255,.12)" stroke-width="2"/><circle cx="25" cy="32" r="14" fill="url(#dsg44)"/><circle cx="39" cy="32" r="14" fill="#34d399" fill-opacity=".85"/><path d="M32 20.1a14 14 0 0 1 0 23.8 14 14 0 0 1 0-23.8z" fill="#fff" fill-opacity=".92"/></svg>
                    <span class="text-2xl font-bold tracking-tighter dark:text-white">
                        Debt<span class="text-[#f53003]">Split</span>
                    </span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-4 sm:px-0"><div class="mt-2 px-8 py-10 bg-white dark:bg-[#161615] border border-[#19140010] dark:border-[#3E3E3A] shadow-sm overflow-hidden rounded-3xl">
                <div class="mb-6 text-center">
                    <h2 class="text-xl font-bold tracking-tight dark:text-white">{{ $title ?? 'Welcome back' }}</h2>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1 uppercase tracking-widest font-semibold">Secure Access</p>
                </div>

                {{ $slot }}
            </div></div>

            <footer class="mt-8">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-[#706f6c] opacity-40">
                    &copy; {{ date('Y') }} DEBTSPLIT
                </p>
            </footer>
        </div>
    </body>
</html>