{{--
    <x-ui.spinner>

    Props:
    - size:  xs | sm | md | lg   (default: md)
    - label: accessible label read by screen readers (default: "Loading")

    Usage:
        <x-ui.spinner />
        <x-ui.spinner size="lg" class="text-indigo-600" />
--}}
@props([
    'size' => 'md',
    'label' => 'Loading',
])

@php
    $sizes = [
        'xs' => 'h-3.5 w-3.5',
        'sm' => 'h-4 w-4',
        'md' => 'h-5 w-5',
        'lg' => 'h-8 w-8',
    ];
@endphp

<span role="status" {{ $attributes->merge(['class' => 'inline-flex']) }}>
    <svg
        class="animate-spin text-current {{ $sizes[$size] ?? $sizes['md'] }}"
        xmlns="http://www.w3.org/2000/svg"
        fill="none"
        viewBox="0 0 24 24"
        aria-hidden="true"
    >
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
    </svg>
    <span class="sr-only">{{ $label }}</span>
</span>
