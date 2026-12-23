<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DebtSplit | Simple Expense Sharing</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <meta name="theme-color" content="#07060a">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-gray-900 dark:text-white antialiased font-sans">

    <nav class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg class="ds-mark" width="34" height="34" viewBox="0 0 64 64" aria-hidden="true"><defs><linearGradient id="dsg34" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f53003"/><stop offset="1" stop-color="#ff9f43"/></linearGradient></defs><rect width="64" height="64" rx="16" fill="#0d0b12" stroke="rgba(255,255,255,.12)" stroke-width="2"/><circle cx="25" cy="32" r="14" fill="url(#dsg34)"/><circle cx="39" cy="32" r="14" fill="#34d399" fill-opacity=".85"/><path d="M32 20.1a14 14 0 0 1 0 23.8 14 14 0 0 1 0-23.8z" fill="#fff" fill-opacity=".92"/></svg>
            <span class="text-xl font-bold tracking-tight dark:text-white">Debt<span
                    class="text-[#f53003]">Split</span></span>
        </div>

        <div class="flex items-center gap-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-5 py-2 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-full text-sm font-semibold transition hover:scale-105">Dashboard</a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-[#d92602] dark:hover:text-[#f53003] transition">Log
                        in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-5 py-2 bg-[#f53003] text-white rounded-full text-sm font-semibold shadow-lg shadow-red-500/20 transition hover:scale-105">Get
                            Started</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <header class="max-w-5xl mx-auto px-6 pt-14 pb-20 text-center">
        <span class="ds-chip ds-rise"><i></i> Shared ledger for colocations</span>
        <h1 class="ds-hero-title ds-rise ds-rise-2 text-5xl sm:text-7xl lg:text-8xl dark:text-white mt-7 mb-8">
            Shared living. <br>
            <span class="ds-grad">Simple math.</span>
        </h1>
        <p class="ds-rise ds-rise-3 text-lg lg:text-xl text-gray-600 dark:text-gray-300 max-w-2xl mx-auto leading-relaxed mb-10">
            The easiest way to track house expenses, split bills, and manage debts without the awkward conversations.
            Built for modern colocations.
        </p>

        <div class="ds-rise ds-rise-4 flex justify-center gap-4">
            <div class="flex -space-x-3 overflow-hidden">
                @foreach ([1, 2, 3, 4] as $i)
                    <div
                        class="inline-flex h-10 w-10 rounded-full ring-2 ring-white dark:ring-[#07060a] bg-gray-200 dark:bg-gray-800 items-center justify-center text-xs font-bold text-gray-600 dark:text-gray-300">
                        {{ $i }}
                    </div>
                @endforeach
            </div>
            <div class="text-sm self-center font-medium text-gray-600 dark:text-gray-400 ml-2">
                Joined by 1,000+ roommates
            </div>
        </div>

        {{-- Decorative preview of a house ledger (static sample data) --}}
        <div class="ds-ledger" aria-hidden="true">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-gray-400">Sample &middot; Rue des Lilas</span>
                <span class="ds-chip"><i></i> Active</span>
            </div>
            <div class="ds-row"><div class="ds-av">A</div><div class="flex-1 font-bold">Amina</div><div class="font-black ds-owed">+ 120.00 <small>DH</small></div></div>
            <div class="ds-row"><div class="ds-av" style="--c1:#7c3aed;--c2:#ec4899">Y</div><div class="flex-1 font-bold">Youssef</div><div class="font-black ds-owe">- 85.50 <small>DH</small></div></div>
            <div class="ds-row"><div class="ds-av" style="--c1:#0ea5e9;--c2:#34d399">S</div><div class="flex-1 font-bold">Sara</div><div class="font-black ds-owe">- 34.50 <small>DH</small></div></div>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-6 pb-32 ds-rise ds-rise-3">
        <div class="grid md:grid-cols-3 gap-8">
            <div
                class="bg-white dark:bg-[#161615] p-8 rounded-3xl border border-gray-200 dark:border-[#3E3E3A] hover:border-[#d92602] dark:hover:border-[#f53003] transition-colors group">
                <div
                    class="w-12 h-12 bg-red-50 dark:bg-red-900/30 rounded-2xl flex items-center justify-center mb-6 text-[#d92602] dark:text-[#f53003] group-hover:bg-[#d92602] dark:group-hover:bg-[#f53003] group-hover:text-white transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 dark:text-white">Create a House</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                    Generate a unique token and invite your roommates in seconds. One house, one shared ledger.
                </p>
            </div>

            <div
                class="bg-white dark:bg-[#161615] p-8 rounded-3xl border border-gray-200 dark:border-[#3E3E3A] hover:border-[#d92602] dark:hover:border-[#f53003] transition-colors group">
                <div
                    class="w-12 h-12 bg-red-50 dark:bg-red-900/30 rounded-2xl flex items-center justify-center mb-6 text-[#d92602] dark:text-[#f53003] group-hover:bg-[#d92602] dark:group-hover:bg-[#f53003] group-hover:text-white transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 dark:text-white">Track Everything</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                    From rent to groceries. Categorize your spending with custom colors and see real-time debt balances.
                </p>
            </div>

            <div
                class="bg-white dark:bg-[#161615] p-8 rounded-3xl border border-gray-200 dark:border-[#3E3E3A] hover:border-[#d92602] dark:hover:border-[#f53003] transition-colors group">
                <div
                    class="w-12 h-12 bg-red-50 dark:bg-red-900/30 rounded-2xl flex items-center justify-center mb-6 text-[#d92602] dark:text-[#f53003] group-hover:bg-[#d92602] dark:group-hover:bg-[#f53003] group-hover:text-white transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3 dark:text-white">Settle Instantly</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                    No more "who paid what." Clear your balance with a single click and keep your colocation vibes
                    positive.
                </p>
            </div>
        </div>
    </section>

    <div class="ds-footer-line max-w-5xl mx-auto"></div>
    <footer
        class="max-w-7xl mx-auto px-6 py-12 border-t border-transparent flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="text-sm font-bold tracking-tight text-gray-500 dark:text-gray-400">
            &copy; {{ date('Y') }} DEBTSPLIT.
        </div>
        <div class="flex gap-8 text-xs font-black uppercase tracking-widest text-gray-500 dark:text-gray-400">
            <span>CodeWave</span>
            <span>Laravel SC</span>
            <span>MVC PHP</span>
        </div>
    </footer>

</body>

</html>
