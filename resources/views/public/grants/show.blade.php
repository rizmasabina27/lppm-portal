@php
    $safeDocumentUrl = null;
    if (! empty($grant['document_url'])) {
        $scheme = strtolower((string) parse_url($grant['document_url'], PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https'], true)) {
            $safeDocumentUrl = $grant['document_url'];
        }
    }

    $descriptionParagraphs = collect(preg_split('/\r?\n\s*\r?\n/', trim((string) ($grant['description'] ?? ''))))
        ->map(fn (string $p) => trim($p))
        ->filter()
        ->values();

    $requirementLines = collect(preg_split('/\r?\n/', trim((string) ($grant['requirements'] ?? ''))))
        ->map(fn (string $line) => trim($line))
        ->filter()
        ->values();
@endphp

<x-layouts.public :title="$grant['title'] . ' — Info Hibah — Portal LPPM'">
    <div class="max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-6 sm:py-10 flex flex-col gap-6 sm:gap-8">
        {{-- Breadcrumb --}}
        <x-breadcrumb :items="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Info Hibah', 'url' => route('grants.index')],
            ['label' => $grant['title']],
        ]" />

        {{-- Layout 2 Kolom (Desktop 1366px: Konten Utama Kiri + Panel Ringkasan Sticky Kanan) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            {{-- Header Artikel --}}
            <header class="lg:col-span-8 bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge :variant="$grant['status']" role="status">{{ $grant['status'] }}</x-badge>
                    <x-badge :variant="$grant['category']">{{ ucfirst($grant['category']) }}</x-badge>
                </div>

                @if ($grant['status'] === 'Belum Dibuka')
                    <div role="note" class="flex items-start gap-2.5 rounded-lg bg-status-upcoming/60 border border-on-status-upcoming/25 px-4 py-3 text-sm text-on-status-upcoming">
                        <x-icon name="info" class="w-4 h-4 shrink-0 mt-0.5" />
                        <p class="leading-snug">
                            Pendaftaran belum dibuka, dijadwalkan mulai <strong class="font-semibold">{{ $grant['open_date_full'] }}</strong> (WITA).
                        </p>
                    </div>
                @endif

                <h1 class="text-2xl sm:text-[32px] font-bold text-on-surface leading-tight sm:leading-[40px] tracking-tight text-balance">
                    {{ $grant['title'] }}
                </h1>

                <div class="flex items-center gap-2 text-sm text-on-surface-variant">
                    <x-icon name="building-2" class="w-4 h-4 text-secondary shrink-0" />
                    <span>Pemberi Dana: <strong class="font-semibold text-on-surface">{{ $grant['provider'] }}</strong></span>
                </div>
            </header>

            {{-- Panel Ringkasan Hibah (Muncul setelah header di mobile, sticky di kanan pada desktop) --}}
            <aside aria-label="Ringkasan hibah" class="lg:col-start-9 lg:col-span-4 lg:row-start-1 lg:row-span-2 lg:sticky lg:top-[96px] bg-surface border border-outline rounded-xl p-5 sm:p-6 shadow-sm flex flex-col gap-5">
                <div class="flex flex-col gap-1 border-b border-outline pb-4">
                    <h2 class="text-lg font-semibold text-on-surface">Ringkasan Hibah</h2>
                    <p class="text-[13px] leading-5 text-on-surface-variant">Acuan waktu: Asia/Makassar (WITA)</p>
                </div>

                <dl class="flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-2">
                        <dt class="text-[13px] leading-5 text-on-surface-variant">Status Saat Ini</dt>
                        <dd>
                            <x-badge :variant="$grant['status']" role="status">{{ $grant['status'] }}</x-badge>
                        </dd>
                    </div>

                    <div class="flex flex-col gap-1 border-t border-outline pt-4">
                        <dt class="text-[13px] leading-5 text-on-surface-variant">Pemberi Dana</dt>
                        <dd class="text-base font-semibold text-on-surface">{{ $grant['provider'] }}</dd>
                    </div>

                    <div class="flex flex-col gap-1 border-t border-outline pt-4">
                        <dt class="text-[13px] leading-5 text-on-surface-variant">Dana Maksimal</dt>
                        @if ($grant['max_funding_formatted'])
                            <dd class="text-lg font-semibold text-primary tabular-nums">{{ $grant['max_funding_formatted'] }}</dd>
                        @else
                            <dd class="text-sm text-on-surface-variant">Plafon dana disesuaikan proposal</dd>
                        @endif
                    </div>

                    <div class="flex flex-col gap-1 border-t border-outline pt-4">
                        <dt class="text-[13px] leading-5 text-on-surface-variant">Tanggal Buka</dt>
                        <dd class="text-sm font-medium text-on-surface tabular-nums">{{ $grant['open_date_full'] }} (WITA)</dd>
                    </div>

                    <div class="flex flex-col gap-1 border-t border-outline pt-4">
                        <dt class="text-[13px] leading-5 text-on-surface-variant">Tanggal Tutup</dt>
                        <dd class="text-sm font-medium text-on-surface tabular-nums">{{ $grant['close_date_full'] }} (WITA)</dd>
                    </div>
                </dl>

                @if ($safeDocumentUrl)
                    <div class="pt-4 border-t border-outline">
                        <a href="{{ $safeDocumentUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                            <span>Buka Dokumen Panduan</span>
                            <x-icon name="external-link" class="w-4 h-4 shrink-0" />
                        </a>
                    </div>
                @endif
            </aside>

            {{-- Deskripsi & Persyaratan --}}
            <article class="lg:col-span-8 flex flex-col gap-6 sm:gap-8">
                <section class="bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-4">
                    <div class="flex flex-col gap-1.5">
                        <div class="h-1 w-12 bg-accent rounded-full"></div>
                        <h2 class="text-xl font-semibold text-on-surface">Deskripsi</h2>
                    </div>

                    <div class="flex flex-col gap-4 text-sm sm:text-base leading-relaxed text-on-surface-variant max-w-prose">
                        @foreach ($descriptionParagraphs as $paragraph)
                            <p class="whitespace-pre-line text-pretty">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </section>

                @if ($requirementLines->isNotEmpty())
                    <section class="bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-4">
                        <div class="flex flex-col gap-1.5">
                            <div class="h-1 w-12 bg-accent rounded-full"></div>
                            <h2 class="text-xl font-semibold text-on-surface">Persyaratan</h2>
                        </div>

                        <div class="flex flex-col gap-2.5 text-sm leading-[22px] text-on-surface-variant max-w-prose">
                            @foreach ($requirementLines as $line)
                                <p class="text-pretty">{{ $line }}</p>
                            @endforeach
                        </div>
                    </section>
                @endif

                <div>
                    <a href="{{ route('grants.index') }}"
                       class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-secondary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-lg transition-colors duration-150">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        <span>Kembali ke Daftar Hibah</span>
                    </a>
                </div>
            </article>
        </div>
    </div>
</x-layouts.public>
