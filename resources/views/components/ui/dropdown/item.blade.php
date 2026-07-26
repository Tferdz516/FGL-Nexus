{{--
    <x-ui.dropdown.item>

    A single row inside <x-ui.dropdown>. Renders as a link when `href` is
    given, otherwise as a <button type="button"> so it never submits a form
    by accident — pass an Alpine `x-on:click` or `wire:click` for behavior.

    Props:
    - href:    optional URL — renders an <a> instead of a <button>
    - danger:  boolean — styles the item red (e.g. for destructive actions)

    Usage:
        <x-ui.dropdown.item href="{{ route('dashboard') }}">Edit</x-ui.dropdown.item>
        <x-ui.dropdown.item danger x-on:click="$dispatch('open-modal', 'confirm-delete')">Delete</x-ui.dropdown.item>
--}}
@props([
    'href' => null,
    'danger' => false,
])

@php
    $classes = 'block w-full px-4 py-2 text-left text-sm transition
        ' . ($danger
            ? 'text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10'
            : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700');
@endphp

@if ($href)
    <a href="{{ $href }}" role="menuitem" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="button" role="menuitem" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
