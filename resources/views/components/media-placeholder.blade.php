@props([
    'icon' => 'newspaper',
    'label' => null,
    'aspect' => 'aspect-video',
    'tone' => 'navy',
])

@php
    $bgClass = match ($tone) {
        'teal' => 'from-[#0F2B46] via-[#0F4C5C] to-[#0F766E]',
        'slate' => 'from-[#0F2B46] via-[#1E3A5F] to-[#334155]',
        default => 'from-[#0F2B46] via-[#164168] to-[#1D5B8E]',
    };
    $patternId = 'grid-'.$icon.'-'.$tone.'-'.uniqid();
@endphp

<div {{ $attributes->merge(['class' => "relative {$aspect} w-full overflow-hidden bg-gradient-to-br {$bgClass} flex items-center justify-center"]) }}>
    <svg class="absolute inset-0 w-full h-full opacity-15 pointer-events-none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
            <pattern id="{{ $patternId }}" width="32" height="32" patternUnits="userSpaceOnUse">
                <path d="M 32 0 L 0 0 0 32" fill="none" stroke="#FFFFFF" stroke-width="0.75"></path>
                <circle cx="16" cy="16" r="1.2" fill="#C89B3C"></circle>
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#{{ $patternId }})"></rect>
    </svg>

    <div class="relative z-10 flex flex-col items-center gap-2 text-center px-4">
        <div class="w-12 h-12 rounded-xl bg-white/10 border border-accent/60 flex items-center justify-center text-accent backdrop-blur-[2px]">
            <x-icon :name="$icon" class="w-6 h-6" />
        </div>
        @if ($label)
            <span class="text-xs font-semibold tracking-wider uppercase text-white/85">{{ $label }}</span>
        @endif
    </div>
</div>
