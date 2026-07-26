{{--
    <x-ui.dropdown>

    Alpine-driven trigger + menu. Closes on outside click and on Escape.

    Props:
    - align: left | right   (default: right)
    - width: Tailwind width class for the panel   (default: w-48)

    Slots:
    - trigger: the clickable element that opens the menu (usually a button)
    - default: the menu content — use <x-ui.dropdown.item> for each entry (see below)

    Usage:
        <x-ui.dropdown>
            <x-slot:trigger>
                <x-ui.button variant="ghost" size="sm">Actions</x-ui.button>
            </x-slot:trigger>

            <x-ui.dropdown.item href="{{ route('dashboard') }}">Edit</x-ui.dropdown.item>
            <x-ui.dropdown.item type="button" x-on:click="$dispatch('open-modal', 'confirm-delete')">Delete</x-ui.dropdown.item>
        </x-ui.dropdown>
--}}
@props([
    'align' => 'right',
    'width' => 'w-48',
])

<div x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false" class="relative inline-block text-left">
    <div @click="open = !open" aria-haspopup="true" :aria-expanded="open.toString()">
        {{ $trigger }}
    </div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        x-cloak
        @click="open = false"
        role="menu"
        {{ $attributes->merge(['class' => 'absolute z-40 mt-2 origin-top-' . $align . ' rounded-md bg-white py-1 shadow-lg ring-1 ring-black/5 focus:outline-none dark:bg-gray-800 dark:ring-white/10 ' . $width . ' ' . ($align === 'right' ? 'right-0' : 'left-0')]) }}
    >
        {{ $slot }}
    </div>
</div>
