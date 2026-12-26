@php
    $isAnnouncement = ($post['type'] ?? 'berita') === 'pengumuman';
    $typeLabel = $isAnnouncement ? 'Pengumuman' : 'Berita';
    $indexRoute = $isAnnouncement ? route('announcements.index') : route('news.index');
    $backLabel = $isAnnouncement ? 'Kembali ke Daftar Pengumuman' : 'Kembali ke Daftar Berita';

    $paragraphs = collect(preg_split('/\r?\n\s*\r?\n/', trim((string) ($post['content'] ?? ''))))
        ->map(fn (string $p) => trim($p))
        ->filter()
        ->values();
@endphp

<x-layouts.public :title="$post['title'] . ' — ' . $typeLabel . ' — Portal LPPM'">
    <div class="max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-6 sm:py-10 flex flex-col gap-6 sm:gap-8">
        {{-- Breadcrumb --}}
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => $typeLabel, 'url' => $indexRoute],
            ['label' => $post['title']],
        ]" />

        {{-- Area Baca Terpusat (maks. 760 px di desktop) --}}
        <article class="w-full max-w-[760px] mx-auto flex flex-col gap-6 sm:gap-8">
            <header class="bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge :variant="$isAnnouncement ? 'research' : 'level'">
                        {{ $typeLabel }}
                    </x-badge>
                </div>

                <h1 class="text-2xl sm:text-[32px] font-bold text-on-surface leading-tight sm:leading-[40px] tracking-tight text-balance break-words">
                    {{ $post['title'] }}
                </h1>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-3 border-t border-outline text-[13px] leading-5 text-on-surface-variant">
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="user" class="w-4 h-4 text-secondary shrink-0" />
                        <span>{{ $post['author'] }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 tabular-nums">
                        <x-icon name="calendar" class="w-4 h-4 text-secondary shrink-0" />
                        <span>{{ $post['published_datetime_formatted'] }}</span>
                    </span>
                </div>
            </header>

            @if (! empty($post['image_url']))
                <figure class="w-full overflow-hidden rounded-xl border border-outline bg-surface shadow-sm">
                    <img src="{{ $post['image_url'] }}"
                         alt="{{ $post['title'] }}"
                         class="w-full aspect-video object-cover">
                </figure>
            @endif

            <section aria-label="Isi {{ strtolower($typeLabel) }}" class="bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-sm">
                <div class="flex flex-col gap-4 text-[15px] sm:text-base leading-7 text-on-surface-variant break-words">
                    @foreach ($paragraphs as $paragraph)
                        <p class="whitespace-pre-line text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </section>

            <div class="pt-1">
                <a href="{{ $indexRoute }}"
                   class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-secondary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-lg transition-colors duration-150">
                    <x-icon name="arrow-left" class="w-4 h-4 shrink-0" />
                    <span>{{ $backLabel }}</span>
                </a>
            </div>
        </article>
    </div>
</x-layouts.public>
