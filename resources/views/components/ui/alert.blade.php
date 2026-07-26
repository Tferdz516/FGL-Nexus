{{--
    <x-ui.alert>

    Props:
    - variant:      success | error | warning | info   (default: info)
    - title:        optional bold title line above the slot content
    - dismissible:  boolean — shows a close button (Alpine-powered, no server round-trip)

    Usage:
        <x-ui.alert variant="success" title="Saved">
            The berth was updated successfully.
        </x-ui.alert>

        <x-ui.alert variant="error" dismissible>
            Something went wrong. Please try again.
        </x-ui.alert>
--}}
@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
])

@php
    $variants = [
        'success' => [
            'wrap' => 'bg-green-50 text-green-800 ring-1 ring-inset ring-green-200 dark:bg-green-500/10 dark:text-green-300 dark:ring-green-500/20',
            'icon' => 'text-green-500 dark:text-green-400',
            'path' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l2.25 2.25L15 8.25M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
        ],
        'error' => [
            'wrap' => 'bg-red-50 text-red-800 ring-1 ring-inset ring-red-200 dark:bg-red-500/10 dark:text-red-300 dark:ring-red-500/20',
            'icon' => 'text-red-500 dark:text-red-400',
            'path' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />',
        ],
        'warning' => [
            'wrap' => 'bg-amber-50 text-amber-800 ring-1 ring-inset ring-amber-200 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-500/20',
            'icon' => 'text-amber-500 dark:text-amber-400',
            'path' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />',
        ],
        'info' => [
            'wrap' => 'bg-blue-50 text-blue-800 ring-1 ring-inset ring-blue-200 dark:bg-blue-500/10 dark:text-blue-300 dark:ring-blue-500/20',
            'icon' => 'text-blue-500 dark:text-blue-400',
            'path' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />',
        ],
    ];

    $style = $variants[$variant] ?? $variants['info'];
@endphp

<div
    @if ($dismissible) x-data="{ show: true }" x-show="show" x-transition @endif
    role="alert"
    {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-md p-4 text-sm ' . $style['wrap']]) }}
>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mt-0.5 h-5 w-5 shrink-0 {{ $style['icon'] }}">
        {!! $style['path'] !!}
    </svg>

    <div class="flex-1">
        @if ($title)
            <p class="font-medium">{{ $title }}</p>
        @endif
        <div class="{{ $title ? 'mt-1' : '' }}">
            {{ $slot }}
        </div>
    </div>

    @if ($dismissible)
        <button
            type="button"
            @click="show = false"
            class="-m-1.5 shrink-0 rounded-md p-1.5 hover:bg-black/5 dark:hover:bg-white/10"
            aria-label="Dismiss"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>
