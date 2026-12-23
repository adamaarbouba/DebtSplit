<nav x-data="{ open: false }" class="bg-white dark:bg-[#0a0a0a] border-b border-[#19140010] dark:border-[#3E3E3A]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                <div class="shrink-0 flex items-center transition hover:scale-105 duration-300">
                    <a href="/" class="flex items-center gap-2">
                        <svg class="ds-mark" width="34" height="34" viewBox="0 0 64 64" aria-hidden="true"><defs><linearGradient id="dsg34" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f53003"/><stop offset="1" stop-color="#ff9f43"/></linearGradient></defs><rect width="64" height="64" rx="16" fill="#0d0b12" stroke="rgba(255,255,255,.12)" stroke-width="2"/><circle cx="25" cy="32" r="14" fill="url(#dsg34)"/><circle cx="39" cy="32" r="14" fill="#34d399" fill-opacity=".85"/><path d="M32 20.1a14 14 0 0 1 0 23.8 14 14 0 0 1 0-23.8z" fill="#fff" fill-opacity=".92"/></svg>
                        <span class="text-xl font-bold tracking-tighter dark:text-white">
                            Debt<span class="text-[#f53003]">Split</span>
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link href="/" :active="request()->is('/')"
                        class="text-sm font-bold uppercase tracking-widest !text-[#706f6c] dark:!text-[#A1A09A] hover:!text-black dark:hover:!text-white border-b-2 border-transparent">
                        {{ __('Home') }}
                    </x-nav-link>

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="text-sm font-bold uppercase tracking-widest !text-black dark:!text-white border-b-2 border-transparent data-[active=true]:border-[#f53003]">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if (Auth::user()->role_id === 1)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')"
                            class="text-sm font-bold uppercase tracking-widest !text-[#f53003] border-b-2 border-transparent data-[active=true]:border-[#f53003]">
                            {{ __('Admin Panel') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-4 py-2 border border-[#19140015] dark:border-[#3E3E3A] text-sm leading-4 font-bold rounded-xl text-[#1b1b18] dark:text-[#EDEDEC] bg-white dark:bg-[#161615] hover:bg-gray-50 dark:hover:bg-white/5 transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 opacity-50" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="p-2 space-y-1">
                            <x-dropdown-link :href="route('profile.edit')" class="rounded-lg font-medium">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    class="rounded-lg font-medium text-red-500 hover:text-red-600"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-[#f53003] hover:bg-gray-100 dark:hover:bg-white/5 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }"
        class="hidden sm:hidden bg-white dark:bg-[#0a0a0a] border-t border-gray-100 dark:border-[#3E3E3A]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="/" :active="request()->is('/')" class="font-bold uppercase tracking-widest text-xs">
                {{ __('Home') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="font-bold uppercase tracking-widest text-xs">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if (Auth::user()->role_id === 1)
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')"
                    class="font-bold uppercase tracking-widest text-xs text-[#f53003]">
                    {{ __('Admin Panel') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-[#3E3E3A]">
            <div class="px-4">
                <div class="font-black text-base text-gray-800 dark:text-white tracking-tight">{{ Auth::user()->name }}
                </div>
                <div class="font-medium text-sm text-gray-500 dark:text-[#A1A09A]">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="font-medium">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" class="font-medium text-red-500"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
