@props(['items' => []])

<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[13px] leading-5 text-on-surface-variant">
    @foreach ($items as $item)
        @if (! $loop->last && ! empty($item['url']))
            <a href="{{ $item['url'] }}" class="hover:text-secondary transition-colors duration-150">
                {{ $item['label'] }}
            </a>
            <span aria-hidden="true" class="text-outline-strong">/</span>
        @else
            <span class="font-semibold text-on-surface break-words" aria-current="page">
                {{ $item['label'] }}
            </span>
        @endif
    @endforeach
</nav>
