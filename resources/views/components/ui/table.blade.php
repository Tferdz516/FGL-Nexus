{{--
    <x-ui.table>

    A presentational table shell: horizontal scroll on small screens,
    consistent header/row styling. Pass your own <thead>/<tbody> markup
    via the slots so the component carries no data assumptions.

    Slots:
    - head: <tr> content for the header row (use <x-ui.table.heading> per cell, see below)
    - default: <tr>/<td> rows for the body

    Usage:
        <x-ui.table>
            <x-slot:head>
                <th scope="col" class="px-4 py-3">Berth</th>
                <th scope="col" class="px-4 py-3">Status</th>
                <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
            </x-slot:head>

            @foreach ($berths as $berth)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $berth->code }}</td>
                    <td class="px-4 py-3"><x-ui.badge variant="success">Active</x-ui.badge></td>
                    <td class="px-4 py-3 text-right"><x-ui.button size="sm">Edit</x-ui.button></td>
                </tr>
            @endforeach
        </x-ui.table>
--}}
@props(['caption' => null])

<div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
    <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-gray-200 dark:divide-gray-700']) }}>
        @if ($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif

        @isset($head)
            <thead class="bg-gray-50 dark:bg-gray-900/40">
                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                    {{ $head }}
                </tr>
            </thead>
        @endisset

        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
            {{ $slot }}
        </tbody>
    </table>
</div>
