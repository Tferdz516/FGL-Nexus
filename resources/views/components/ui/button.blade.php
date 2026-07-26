{{--
    <x-ui.button>

    Props:
    - variant: primary | secondary | danger | success | outline | ghost   (default: primary)
    - size:    sm | md | lg                                               (default: md)
    - type:    button | submit | reset                                    (default: button)
    - href:    if set, renders an <a> styled as a button instead of a <button>
    - disabled: boolean
    - loading:  boolean — shows a spinner and disables interaction

    Usage:
        <x-ui.button variant="primary">Save</x-ui.button>
        <x-ui.button variant="danger" size="sm" wire:click="delete">Delete</x-ui.button>
        <x-ui.button href="{{ route('dashboard') }}" variant="outline">Cancel</x-ui.button>
        <x-ui.button type="submit" :loading="$loading ?? false">Submit</x-ui.button>
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'loading' => false,
])

@php
    $variants = [
        'primary'   => 'bg-indigo-600 text-white hover:bg-indigo-500 focus-visible:outline-indigo-600 disabled:bg-indigo-300',
        'secondary' => 'bg-white text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:outline-indigo-600 dark:bg-gray-800 dark:text-gray-100 dark:ring-gray-700 dark:hover:bg-gray-700',
        'danger'    => 'bg-red-600 text-white hover:bg-red-500 focus-visible:outline-red-600 disabled:bg-red-300',
        'success'   => 'bg-green-600 text-white hover:bg-green-500 focus-visible:outline-green-600 disabled:bg-green-300',
        'outline'   => 'bg-transparent text-indigo-600 ring-1 ring-inset ring-indigo-300 hover:bg-indigo-50 focus-visible:outline-indigo-600 dark:text-indigo-400 dark:ring-indigo-700 dark:hover:bg-indigo-950/40',
        'ghost'     => 'bg-transparent text-gray-700 hover:bg-gray-100 focus-visible:outline-indigo-600 dark:text-gray-200 dark:hover:bg-gray-800',
    ];

    $sizes = [
        'sm' => 'px-2.5 py-1.5 text-xs gap-1.5',
        'md' => 'px-3.5 py-2 text-sm gap-2',
        'lg' => 'px-4 py-2.5 text-base gap-2',
    ];

    $isDisabled = $disabled || $loading;

    $classes = 'inline-flex items-center justify-center rounded-md font-semibold shadow-sm transition
        focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2
        disabled:cursor-not-allowed disabled:opacity-70
        ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href && ! $isDisabled)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        @if ($href) type="button" @else type="{{ $type }}" @endif
        @disabled($isDisabled)
        {{ $attributes->merge(['class' => $classes]) }}
    >
        @if ($loading)
            <x-ui.spinner size="sm" class="-ms-0.5" />
        @endif
        {{ $slot }}
    </button>
@endif
