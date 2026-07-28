<header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-gray-200 bg-white px-4 sm:px-6 lg:px-8 dark:border-gray-700 dark:bg-gray-800">
    <!-- Mobile menu toggle -->
    <button
        type="button"
        class="text-gray-500 hover:text-gray-700 lg:hidden"
        @click="sidebarOpen = true"
        aria-label="Open sidebar"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <div class="flex flex-1 items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Marina Operations</p>
        </div>

        @auth
            <x-ui.dropdown align="right">
                <x-slot:trigger>
                    <button type="button" class="flex items-center gap-2 rounded-full text-sm focus:outline-none">
                        <span class="hidden sm:block font-medium text-gray-700 dark:text-gray-200">
                            {{ auth()->user()->name }}
                        </span>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-600 text-sm font-semibold text-white">
                            {{ Str::of(auth()->user()->name)->substr(0, 1)->upper() }}
                        </span>
                    </button>
                </x-slot:trigger>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        role="menuitem"
                        class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10"
                    >
                        Log out
                    </button>
                </form>
            </x-ui.dropdown>
        @endauth
    </div>
</header>
