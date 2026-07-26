{{--
    <x-ui.empty-state>

    Props:
    - icon:        icon name resolved via <x-ui.icon> (default: chart)
    - title:       short heading (required)
    - description: supporting one-liner

    Slots:
    - default: optional action, typically an <x-ui.button>

    Usage:
        <x-ui.empty-state
            icon="anchor"
            title="No berths yet"
            description="Get started by adding the first berth to this marina."
        >
            <x-ui.button variant="primary">Add berth</x-ui.button>
        </x-ui.empty-state>
--}}
@props([
    'icon' => 'chart',
    'title',
    'description' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-lg border border-dashed border-gray-300 px-6 py-12 text-center dark:border-gray-700']) }}>
    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-gray-700 dark:text-gray-500">
        <x-ui.icon :name="$icon" class="h-6 w-6" />
    </div>

    <h3 class="mt-4 text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</h3>

    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p>
    @endif

    @if ($slot->isNotEmpty())
        <div class="mt-6">
            {{ $slot }}
        </div>
    @endif
</div>
