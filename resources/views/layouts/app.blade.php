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

<body class="font-sans antialiased bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18]">
    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white dark:bg-[#0a0a0a] border-b border-[#19140005] dark:border-[#3E3E3A]">
                <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            <div class="transition-opacity duration-750 opacity-100">
                {{ $slot }}
            </div>
        </main>
    </div>

    <div class="ds-footer-line max-w-7xl mx-auto"></div>
    <footer class="max-w-7xl mx-auto px-6 py-10 opacity-50">
        <p class="text-[10px] font-black uppercase tracking-widest text-center">
            &copy; {{ date('Y') }} DEBTSPLIT SYSTEM
        </p>
    </footer>
</body>

</html>
