@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-outline">
        <p class="text-[13px] leading-5 text-on-surface-variant tabular-nums">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </p>

        <ul class="flex flex-wrap items-center justify-center gap-2">
            {{-- Previous Page Link --}}
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true"
                          class="inline-flex items-center gap-1 min-h-[44px] px-3 sm:px-4 rounded-lg bg-surface-variant border border-outline text-on-surface-variant text-sm font-semibold opacity-60 cursor-not-allowed">
                        <x-icon name="chevron-left" class="w-4 h-4" />
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}"
                       aria-label="Halaman sebelumnya"
                       class="inline-flex items-center gap-1 min-h-[44px] px-3 sm:px-4 rounded-lg bg-surface border border-outline text-primary text-sm font-semibold hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                        <x-icon name="chevron-left" class="w-4 h-4" />
                        <span class="hidden sm:inline">Sebelumnya</span>
                    </a>
                @endif
            </li>

            {{-- Page Numbers --}}
            @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                <li>
                    @if ($page === $paginator->currentPage())
                        <span aria-current="page"
                              class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg bg-primary text-on-primary text-sm font-semibold tabular-nums">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $paginator->url($page) }}"
                           class="inline-flex items-center justify-center min-w-[44px] min-h-[44px] px-3 rounded-lg bg-surface border border-outline text-on-surface text-sm font-semibold hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150 tabular-nums">
                            {{ $page }}
                        </a>
                    @endif
                </li>
            @endfor

            {{-- Next Page Link --}}
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}"
                       aria-label="Halaman berikutnya"
                       class="inline-flex items-center gap-1 min-h-[44px] px-3 sm:px-4 rounded-lg bg-surface border border-outline text-primary text-sm font-semibold hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                        <span class="hidden sm:inline">Berikutnya</span>
                        <x-icon name="chevron-right" class="w-4 h-4" />
                    </a>
                @else
                    <span aria-disabled="true"
                          class="inline-flex items-center gap-1 min-h-[44px] px-3 sm:px-4 rounded-lg bg-surface-variant border border-outline text-on-surface-variant text-sm font-semibold opacity-60 cursor-not-allowed">
                        <span class="hidden sm:inline">Berikutnya</span>
                        <x-icon name="chevron-right" class="w-4 h-4" />
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
