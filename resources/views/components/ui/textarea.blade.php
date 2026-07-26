{{--
    <x-ui.textarea>

    Props:
    - name:     field name/id, also used to auto-resolve $errors->first($name)  (required)
    - label:    visible label text
    - rows:     number of visible rows (default: 4)
    - hint:     helper text shown under the field when there's no error
    - error:    explicit error message override (defaults to Laravel's $errors bag)
    - required: boolean

    Usage:
        <x-ui.textarea name="notes" label="Internal notes" rows="6" />
--}}
@props([
    'name' => null,
    'label' => null,
    'rows' => 4,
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

    <textarea
        id="{{ $inputId }}"
        @if ($name) name="{{ $name }}" @endif
        rows="{{ $rows }}"
        @required($required)
        @if ($errorMessage) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif ($hint) aria-describedby="{{ $inputId }}-hint" @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border-0 py-1.5 px-3 text-sm text-gray-900 shadow-sm ring-1 ring-inset
                placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600
                disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500
                dark:bg-gray-900 dark:text-gray-100 dark:ring-gray-700 dark:placeholder:text-gray-500
                ' . ($errorMessage ? 'ring-red-300 focus:ring-red-500' : 'ring-gray-300'),
        ]) }}
    >{{ $slot }}</textarea>

    @if ($errorMessage)
        <p id="{{ $inputId }}-error" class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errorMessage }}</p>
    @elseif ($hint)
        <p id="{{ $inputId }}-hint" class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
</div>
