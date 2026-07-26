{{--
    <x-ui.input>

    Props:
    - name:     input name/id, also used to auto-resolve $errors->first($name)   (required)
    - label:    visible label text
    - type:     text | email | password | number | date | ... (default: text)
    - hint:     helper text shown under the field when there's no error
    - error:    explicit error message override (defaults to Laravel's $errors bag for `name`)
    - required: boolean, adds the visual asterisk + required attribute

    Anything else passed (placeholder, value, wire:model, autocomplete, etc.)
    is forwarded to the underlying <input> via $attributes.

    Usage:
        <x-ui.input name="email" label="Email address" type="email" required />
        <x-ui.input name="berth_code" label="Berth code" hint="e.g. A-014" />
--}}
@props([
    'name' => null,
    'label' => null,
    'type' => 'text',
    'hint' => null,
    'error' => null,
    'required' => false,
])

@php
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $inputId = $attributes->get('id', $name);
@endphp

<div>
    @if ($label)
        <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-200">
            {{ $label }}
            @if ($required)
                <span class="text-red-500" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        @if ($name) name="{{ $name }}" @endif
        type="{{ $type }}"
        @required($required)
        @if ($errorMessage) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif ($hint) aria-describedby="{{ $inputId }}-hint" @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border-0 py-1.5 px-3 text-sm text-gray-900 shadow-sm ring-1 ring-inset
                placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600
                disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500
                dark:bg-gray-900 dark:text-gray-100 dark:ring-gray-700 dark:placeholder:text-gray-500
                ' . ($errorMessage ? 'ring-red-300 focus:ring-red-500' : 'ring-gray-300'),
        ]) }}
    />

    @if ($errorMessage)
        <p id="{{ $inputId }}-error" class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errorMessage }}</p>
    @elseif ($hint)
        <p id="{{ $inputId }}-hint" class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
</div>
