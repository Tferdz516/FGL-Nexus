{{--
    <x-ui.badge>

    Props:
    - variant: gray | primary | success | warning | danger | info   (default: gray)
    - size:    sm | md                                              (default: md)

    Usage:
        <x-ui.badge variant="success">Active</x-ui.badge>
        <x-ui.badge variant="warning" size="sm">Pending</x-ui.badge>
--}}
@props([
    'variant' => 'gray',
    'size' => 'md',
])

@php
    $variants = [
        'gray'    => 'bg-gray-100 text-gray-700 dark:bg-gray-700/40 dark:text-gray-300',
        'primary' => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400',
        'success' => 'bg-green-100 text-green-700 dark:bg-green-500/10 dark:text-green-400',
        'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400',
        'danger'  => 'bg-red-100 text-red-700 dark:bg-red-500/10 dark:text-red-400',
        'info'    => 'bg-blue-100 text-blue-700 dark:bg-blue-500/10 dark:text-blue-400',
    ];

    $sizes = [
        'sm' => 'px-2 py-0.5 text-xs',
        'md' => 'px-2.5 py-1 text-xs',
    ];
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1 rounded-full font-medium
        ' . ($variants[$variant] ?? $variants['gray']) . ' ' . ($sizes[$size] ?? $sizes['md']),
]) }}>
    {{ $slot }}
</span>
