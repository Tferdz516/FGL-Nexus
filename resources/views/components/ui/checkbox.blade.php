{{--
    <x-ui.checkbox>

    Props:
    - name:     field name/id
    - label:    label text shown beside the checkbox
    - checked:  boolean, initial checked state
    - hint:     optional helper text under the label
    - error:    explicit error message override (defaults to Laravel's $errors bag)

    Usage:
        <x-ui.checkbox name="terms" label="I agree to the terms of service" />
        <x-ui.checkbox name="active" label="Active" :checked="$berth->is_active" />
--}}
@props([
    'name' => null,
    'label' => null,
    'checked' => false,
    'hint' => null,
    'error' => null,
])

@php
    $errorMessage = $error ?? ($name && isset($errors) ? $errors->first($name) : null);
    $inputId = $attributes->get('id', $name);
@endphp

<div>
    <div class="flex items-start gap-3">
        <div class="flex h-6 items-center">
            <input
                id="{{ $inputId }}"
                @if ($name) name="{{ $name }}" @endif
                type="checkbox"
                value="1"
                @checked($checked)
                {{ $attributes->merge([
                    'class' => 'h-4 w-4 rounded border-gray-300 text-indigo-600 shadow-sm
                        focus:ring-2 focus:ring-indigo-600 focus:ring-offset-0
                        dark:border-gray-600 dark:bg-gray-900',
                ]) }}
            />
        </div>

        @if ($label)
            <div class="text-sm leading-6">
                <label for="{{ $inputId }}" class="font-medium text-gray-700 dark:text-gray-200">
                    {{ $label }}
                </label>
                @if ($hint && ! $errorMessage)
                    <p class="text-gray-500 dark:text-gray-400">{{ $hint }}</p>
                @endif
            </div>
        @endif
    </div>

    @if ($errorMessage)
        <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $errorMessage }}</p>
    @endif
</div>
