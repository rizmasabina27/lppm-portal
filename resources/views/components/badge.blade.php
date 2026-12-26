@props(['variant' => 'neutral'])

@php
    $styles = match ($variant) {
        'open', 'Dibuka' => 'bg-status-open text-on-status-open',
        'upcoming', 'Belum Dibuka' => 'bg-status-upcoming text-on-status-upcoming',
        'closed', 'Ditutup' => 'bg-status-closed text-on-status-closed',
        'research', 'penelitian' => 'bg-tag-research text-on-tag-research',
        'community', 'pengabdian' => 'bg-tag-community text-on-tag-community',
        'level' => 'bg-surface-variant text-primary',
        default => 'bg-surface-variant text-on-surface-variant',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-1 rounded-full text-xs leading-3.5 font-semibold tracking-wide {$styles}"]) }}>
    {{ $slot }}
</span>
