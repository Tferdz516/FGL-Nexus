{{--
    <x-ui.pagination>

    Purely presentational pagination bar for any Laravel paginator
    (LengthAwarePaginator / Paginator). Reads standard paginator methods
    only (onFirstPage, previousPageUrl, nextPageUrl, links, etc.) — no
    query building or business logic lives here.

    Props:
    - paginator: an Illuminate\Contracts\Pagination\Paginator instance   (required)

    Usage:
        <x-ui.pagination :paginator="$berths" />
--}}
@props(['paginator'])

@if ($paginator instanceof \Illuminate\Contracts\Pagination\Paginator && $paginator->hasPages())
    <nav class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700" aria-label="Pagination">
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="cursor-not-allowed rounded-md px-3 py-1.5 text-sm text-gray-400">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-md px-3 py-1.5 text-sm text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:text-gray-200 dark:ring-gray-700 dark:hover:bg-gray-800">Previous</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-md px-3 py-1.5 text-sm text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:text-gray-200 dark:ring-gray-700 dark:hover:bg-gray-800">Next</a>
            @else
                <span class="cursor-not-allowed rounded-md px-3 py-1.5 text-sm text-gray-400">Next</span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
                @if ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Showing <span class="font-medium">{{ $paginator->firstItem() }}</span>
                        to <span class="font-medium">{{ $paginator->lastItem() }}</span>
                        of <span class="font-medium">{{ $paginator->total() }}</span> results
                    </p>
                @endif
            </div>

            <div class="flex items-center gap-1">
                @if ($paginator->onFirstPage())
                    <span class="cursor-not-allowed rounded-md px-3 py-1.5 text-sm text-gray-400">Previous</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" class="rounded-md px-3 py-1.5 text-sm text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:text-gray-200 dark:ring-gray-700 dark:hover:bg-gray-800">Previous</a>
                @endif

                @if ($paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
                    @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span aria-current="page" class="rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="rounded-md px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" class="rounded-md px-3 py-1.5 text-sm text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:text-gray-200 dark:ring-gray-700 dark:hover:bg-gray-800">Next</a>
                @else
                    <span class="cursor-not-allowed rounded-md px-3 py-1.5 text-sm text-gray-400">Next</span>
                @endif
            </div>
        </div>
    </nav>
@endif
