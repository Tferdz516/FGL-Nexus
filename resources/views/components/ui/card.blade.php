{{--
    <x-ui.card>

    Props:
    - padded: boolean — apply default body padding (default: true)

    Slots:
    - default: card body content
    - header:  optional header row (title / actions)
    - footer:  optional footer row (actions / meta)

    Usage:
        <x-ui.card>
            <x-slot:header>
                <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Berths</h2>
            </x-slot:header>

            Card body content goes here.

            <x-slot:footer>
                <x-ui.button size="sm">View all</x-ui.button>
            </x-slot:footer>
        </x-ui.card>
--}}
@props(['padded' => true])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800']) }}>
    @isset($header)
        <div class="flex items-center justify-between gap-4 border-b border-gray-200 px-5 py-4 dark:border-gray-700">
            {{ $header }}
        </div>
    @endisset

    <div class="{{ $padded ? 'p-5' : '' }}">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-700">
            {{ $footer }}
        </div>
    @endisset
</div>
