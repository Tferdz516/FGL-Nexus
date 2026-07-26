@php
    $navigation = [
        ['name' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home'],
        // Additional Marina Operations modules will be registered here
        // as they are implemented (Berths, Vessels, Contracts, Billing...).
    ];
@endphp

<!-- Mobile sidebar backdrop -->
<div
    x-show="sidebarOpen"
    x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-40 bg-gray-900/50 lg:hidden"
    x-cloak
    @click="sidebarOpen = false"
></div>

<!-- Sidebar -->
<aside
    class="fixed inset-y-0 left-0 z-50 w-64 transform bg-gray-900 transition-transform duration-300 ease-in-out lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    x-cloak
>
    <div class="flex h-16 items-center gap-2 px-6 border-b border-gray-800">
        <div class="flex h-8 w-8 items-center justify-center rounded-md bg-indigo-600 text-sm font-bold text-white">
            FN
        </div>
        <span class="text-lg font-semibold text-white">FGL Nexus</span>
    </div>

    <nav class="mt-4 px-3 space-y-1">
        @foreach ($navigation as $item)
            @php $isActive = request()->routeIs($item['route']); @endphp
            <a
                href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}"
                class="group flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition
                    {{ $isActive ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
            >
                <x-ui.icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                {{ $item['name'] }}
            </a>
        @endforeach
    </nav>
</aside>
