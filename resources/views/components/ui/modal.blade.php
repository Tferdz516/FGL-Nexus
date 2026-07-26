{{--
    <x-ui.modal>

    Alpine-driven modal. Opened/closed via a browser CustomEvent so any part
    of the page can trigger it without wiring component state manually.

    Props:
    - name:       unique identifier used for the open/close event (required)
    - title:      optional heading shown in the modal header
    - maxWidth:   sm | md | lg | xl | 2xl   (default: md)

    Slots:
    - default: modal body
    - footer:  optional footer (usually action buttons)

    Usage:
        <x-ui.button x-on:click="$dispatch('open-modal', 'confirm-delete')">
            Delete
        </x-ui.button>

        <x-ui.modal name="confirm-delete" title="Delete berth?">
            This action cannot be undone.

            <x-slot:footer>
                <x-ui.button variant="ghost" x-on:click="$dispatch('close-modal', 'confirm-delete')">Cancel</x-ui.button>
                <x-ui.button variant="danger">Delete</x-ui.button>
            </x-slot:footer>
        </x-ui.modal>
--}}
@props([
    'name',
    'title' => null,
    'maxWidth' => 'md',
])

@php
    $maxWidths = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
    ];
@endphp

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 overflow-y-auto"
    role="dialog"
    aria-modal="true"
    @if ($title) aria-labelledby="modal-{{ $name }}-title" @endif
>
    <!-- Overlay -->
    <div
        x-show="open"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900/50"
        @click="open = false"
    ></div>

    <!-- Panel -->
    <div class="flex min-h-full items-center justify-center p-4">
        <div
            x-show="open"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.stop
            {{ $attributes->merge(['class' => 'relative w-full rounded-lg bg-white shadow-xl dark:bg-gray-800 ' . ($maxWidths[$maxWidth] ?? $maxWidths['md'])]) }}
        >
            @if ($title)
                <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4 dark:border-gray-700">
                    <h2 id="modal-{{ $name }}-title" class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                        {{ $title }}
                    </h2>
                    <button
                        type="button"
                        @click="open = false"
                        class="-m-1.5 rounded-md p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700"
                        aria-label="Close"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            <div class="px-5 py-4 text-sm text-gray-600 dark:text-gray-300">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="flex items-center justify-end gap-2 border-t border-gray-200 px-5 py-4 dark:border-gray-700">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
