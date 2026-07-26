{{--
    <x-ui.toast />

    Global toast/notification stack. Mount this ONCE, typically in your main
    layout (e.g. layouts/app.blade.php), then trigger toasts from anywhere —
    Alpine, Blade, or Livewire — by dispatching a window "toast" event:

        <button x-on:click="$dispatch('toast', { message: 'Berth saved', variant: 'success' })">
            Save
        </button>

    From a Livewire component / controller redirect, you can dispatch the
    same browser event via `$this->dispatch('toast', message: '...', variant: 'success')`
    (Livewire) or a small Alpine snippet reading a flash session value —
    this component only renders the stack, it does not read session state
    itself (no business logic).

    Event detail shape: { message: string, variant?: 'success'|'error'|'warning'|'info', duration?: number (ms, default 4000) }

    Props:
    - position: top-right | top-left | bottom-right | bottom-left   (default: top-right)
--}}
@props(['position' => 'top-right'])

@php
    $positions = [
        'top-right' => 'top-4 right-4 items-end',
        'top-left' => 'top-4 left-4 items-start',
        'bottom-right' => 'bottom-4 right-4 items-end',
        'bottom-left' => 'bottom-4 left-4 items-start',
    ];

    $variantStyles = [
        'success' => 'ring-green-200 dark:ring-green-500/20',
        'error' => 'ring-red-200 dark:ring-red-500/20',
        'warning' => 'ring-amber-200 dark:ring-amber-500/20',
        'info' => 'ring-blue-200 dark:ring-blue-500/20',
    ];

    $variantIconColor = [
        'success' => 'text-green-500 dark:text-green-400',
        'error' => 'text-red-500 dark:text-red-400',
        'warning' => 'text-amber-500 dark:text-amber-400',
        'info' => 'text-blue-500 dark:text-blue-400',
    ];
@endphp

<div
    x-data="{
        toasts: [],
        add(detail) {
            const id = Date.now() + Math.random();
            this.toasts.push({
                id,
                message: detail.message ?? '',
                variant: detail.variant ?? 'info',
            });
            setTimeout(() => this.remove(id), detail.duration ?? 4000);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        },
    }"
    x-on:toast.window="add($event.detail)"
    {{ $attributes->merge(['class' => 'pointer-events-none fixed z-[100] flex w-full max-w-sm flex-col gap-2 ' . ($positions[$position] ?? $positions['top-right'])]) }}
    aria-live="polite"
    aria-atomic="true"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="transform ease-out duration-200 transition"
            x-transition:enter-start="opacity-0 translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto w-full rounded-lg bg-white p-4 shadow-lg ring-1 dark:bg-gray-800"
            :class="{
                '{{ $variantStyles['success'] }}': toast.variant === 'success',
                '{{ $variantStyles['error'] }}': toast.variant === 'error',
                '{{ $variantStyles['warning'] }}': toast.variant === 'warning',
                '{{ $variantStyles['info'] }}': toast.variant === 'info',
            }"
            role="status"
        >
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    :class="{
                        '{{ $variantIconColor['success'] }}': toast.variant === 'success',
                        '{{ $variantIconColor['error'] }}': toast.variant === 'error',
                        '{{ $variantIconColor['warning'] }}': toast.variant === 'warning',
                        '{{ $variantIconColor['info'] }}': toast.variant === 'info',
                    }"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l2.25 2.25L15 8.25M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>

                <p class="flex-1 text-sm text-gray-700 dark:text-gray-200" x-text="toast.message"></p>

                <button
                    type="button"
                    @click="remove(toast.id)"
                    class="-m-1 shrink-0 rounded-md p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700"
                    aria-label="Dismiss notification"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </template>
</div>
