@props([
    'title',
    'description' => null,
    'actionLabel' => null,
    'actionUrl' => null,
    'size' => 'md',
])

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 sm:gap-6">
    <div class="flex flex-col gap-1.5">
        <div class="h-1 w-12 bg-accent rounded-full mb-1"></div>
        <h2 @class([
            'font-bold text-on-surface tracking-tight',
            'text-xl sm:text-2xl leading-7 sm:leading-8' => $size === 'md',
            'text-2xl sm:text-[32px] leading-8 sm:leading-10' => $size === 'lg',
        ])>
            {{ $title }}
        </h2>
        @if ($description)
            <p class="text-sm leading-[22px] text-on-surface-variant max-w-prose">
                {{ $description }}
            </p>
        @endif
    </div>

    @if ($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}"
           class="hidden sm:inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150 shrink-0">
            <span>{{ $actionLabel }}</span>
            <x-icon name="arrow-right" class="w-4 h-4" />
        </a>
    @endif
</div>
