<header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-gray-200 bg-white px-4 sm:px-6 lg:px-8">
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
            <p class="text-sm font-medium text-gray-500">Marina Operations</p>
        </div>

        {{--
            No authentication package is installed yet (Sprint 004).
            The user menu (name, avatar, logout) is intentionally omitted
            here rather than assumed. Once an auth strategy is defined,
            this section will be implemented against real user data.
        --}}
    </div>
</header>
