{{--
    <x-ui.breadcrumb>

    Props:
    - items: ordered array of ['label' => string, 'href' => string|null].
             The last item is treated as the current page (no link, aria-current).

    Usage:
        <x-ui.breadcrumb :items="[
            ['label' => 'Dashboard', 'href' => route('dashboard')],
            ['label' => 'Berths', 'href' => route('dashboard')],
            ['label' => 'A-014'],
        ]" />
--}}
@props(['items' => []])

<nav {{ $attributes->merge(['class' => 'flex']) }} aria-label="Breadcrumb">
    <ol class="flex items-center gap-1.5 text-sm">
        @foreach ($items as $index => $item)
            @php $isLast = $index === count($items) - 1; @endphp

            <li class="flex items-center gap-1.5">
                @if ($index > 0)
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                @endif

                @if (! $isLast && ! empty($item['href']))
                    <a href="{{ $item['href'] }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="font-medium text-gray-900 dark:text-gray-100" @if ($isLast) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
