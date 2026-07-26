@props(['label', 'value', 'icon' => 'chart'])

<div {{ $attributes->merge(['class' => 'rounded-lg border border-gray-200 bg-white p-5 shadow-sm']) }}>
    <div class="flex items-center gap-4">
        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-indigo-50 text-indigo-600">
            <x-ui.icon :name="$icon" class="h-5 w-5" />
        </div>
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
            <p class="text-2xl font-semibold text-gray-900">{{ $value }}</p>
        </div>
    </div>
</div>
