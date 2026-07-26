{{--
    <x-ui.select>

    Props:
    - name:        field name/id, also used to auto-resolve $errors->first($name)  (required)
    - label:       visible label text
    - options:     associative array [value => label] used to render <option> tags.
                   Omit this and pass raw <option> tags via the slot instead if preferred.
    - selected:    currently selected value (only used with the `options` prop)
    - placeholder: optional first disabled option, e.g. "Select an option"
    - hint:        helper text shown under the field when there's no error
    - error:       explicit error message override (defaults to Laravel's $errors bag)
    - required:    boolean

    Usage (with options array):
        <x-ui.select
            name="status"
            label="Status"
            :options="['active' => 'Active', 'inactive' => 'Inactive']"
            :selected="$berth->status"
            placeholder="Select a status"
        />

    Usage (with slot):
        <x-ui.select name="status" label="Status">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </x-ui.select>
--}}
@props([
    'name' => null,
    'label' => null,
    'options' => null,
    'selected' => null,
    'placeholder' => null,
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

    <select
        id="{{ $inputId }}"
        @if ($name) name="{{ $name }}" @endif
        @required($required)
        @if ($errorMessage) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif ($hint) aria-describedby="{{ $inputId }}-hint" @endif
        {{ $attributes->merge([
            'class' => 'block w-full rounded-md border-0 py-1.5 pl-3 pr-8 text-sm text-gray-900 shadow-sm ring-1 ring-inset
                focus:ring-2 focus:ring-inset focus:ring-indigo-600
                disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500
                dark:bg-gray-900 dark:text-gray-100 dark:ring-gray-700
                ' . ($errorMessage ? 'ring-red-300 focus:ring-red-500' : 'ring-gray-300'),
        ]) }}
    >
        @if ($placeholder)
            <option value="" disabled {{ $selected === null ? 'selected' : '' }}>{{ $placeholder }}</option>
        @endif

        @if (is_array($options))
            @foreach ($options as $value => $label)
                <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ $label }}</option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </select>

    @if ($errorMessage)
        <p id="{{ $inputId }}-error" class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errorMessage }}</p>
    @elseif ($hint)
        <p id="{{ $inputId }}-hint" class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">{{ $hint }}</p>
    @endif
</div>
