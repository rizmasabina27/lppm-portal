@props(['grant'])

<article class="h-full bg-surface border border-outline rounded-xl p-5 sm:p-6 shadow-sm hover:border-outline-strong transition-colors duration-150 flex flex-col justify-between gap-4">
    <header class="flex flex-col gap-2.5">
        <div class="flex flex-wrap items-center gap-2">
            <x-badge :variant="$grant['status']" role="status">{{ $grant['status'] }}</x-badge>
            <x-badge :variant="$grant['category']">{{ ucfirst($grant['category']) }}</x-badge>
        </div>

        <h3 class="text-lg leading-[26px] font-semibold text-on-surface text-balance">
            <a href="{{ route('grants.show', $grant['slug']) }}" class="hover:text-secondary transition-colors duration-150">
                {{ $grant['title'] }}
            </a>
        </h3>

        <p class="text-[13px] leading-5 text-on-surface-variant">
            {{ $grant['provider'] }}
        </p>
    </header>

    <div class="flex flex-col gap-1.5 border-t border-outline pt-4">
        @if ($grant['max_funding_formatted'])
            <p class="text-base leading-6 font-semibold text-on-surface tabular-nums">
                Maks. {{ $grant['max_funding_formatted'] }}
            </p>
        @else
            <p class="text-sm leading-[22px] text-on-surface-variant">
                Plafon dana disesuaikan proposal
            </p>
        @endif

        <p class="text-[13px] leading-5 text-on-surface-variant tabular-nums">
            {{ $grant['open_date_formatted'] }} – {{ $grant['close_date_formatted'] }} (WITA)
        </p>

        @if ($grant['status'] === 'Belum Dibuka')
            <p class="text-xs leading-4 font-semibold text-on-status-upcoming mt-0.5">
                Mulai {{ $grant['open_date_formatted'] }}
            </p>
        @endif
    </div>

    <footer>
        <a href="{{ route('grants.show', $grant['slug']) }}"
           class="w-full sm:w-auto min-h-[44px] sm:min-h-0 inline-flex items-center justify-center sm:justify-start gap-1.5 rounded-lg sm:rounded-none bg-surface-variant sm:bg-transparent text-sm font-semibold text-secondary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
            <span>Lihat Detail</span>
            <x-icon name="arrow-right" class="w-4 h-4" />
        </a>
    </footer>
</article>
