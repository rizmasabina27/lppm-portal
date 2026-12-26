<x-layouts.public title="Pengumuman — Portal LPPM">
    <div class="max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-6 sm:py-10 flex flex-col gap-6 sm:gap-8">
        {{-- Breadcrumb & Header Halaman --}}
        <div class="flex flex-col gap-3">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Pengumuman'],
            ]" />

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-outline pb-6">
                <div class="flex flex-col gap-1.5">
                    <div class="h-1 w-12 bg-accent rounded-full mb-1"></div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-on-surface tracking-tight">
                        Pengumuman Resmi
                    </h1>
                    <p class="text-sm leading-relaxed text-on-surface-variant max-w-prose">
                        Pemberitahuan resmi jadwal unggah laporan, sosialisasi program, pemutakhiran data peneliti, dan administrasi LPPM (acuan waktu: WITA).
                    </p>
                </div>
                <p class="text-xs sm:text-sm font-semibold text-on-surface-variant shrink-0 tabular-nums">
                    Menampilkan {{ $posts->total() }} pengumuman terbit
                </p>
            </div>
        </div>

        {{-- Daftar Kartu Pengumuman --}}
        <section aria-label="Daftar pengumuman">
            @if ($posts->count() > 0)
                <div class="flex flex-col gap-4">
                    @foreach ($posts as $item)
                        <article class="bg-surface border border-outline rounded-xl p-5 sm:p-6 shadow-sm hover:border-outline-strong transition-colors duration-150 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6">
                            <div class="flex items-start gap-3.5 sm:gap-4 min-w-0">
                                <div class="w-11 h-11 rounded-lg bg-tag-research text-on-tag-research flex items-center justify-center shrink-0 mt-0.5">
                                    <x-icon name="megaphone" class="w-5 h-5" />
                                </div>

                                <div class="flex flex-col gap-1.5 min-w-0">
                                    <p class="text-xs font-semibold text-on-surface-variant tabular-nums">
                                        {{ $item['published_datetime_formatted'] }}
                                    </p>

                                    <h2 class="text-base sm:text-lg font-semibold text-on-surface leading-snug text-balance">
                                        <a href="{{ route('announcements.show', $item['slug']) }}" class="hover:text-secondary transition-colors duration-150">
                                            {{ $item['title'] }}
                                        </a>
                                    </h2>

                                    <p class="text-sm leading-[22px] text-on-surface-variant text-pretty max-w-prose">
                                        {{ $item['excerpt'] }}
                                    </p>
                                </div>
                            </div>

                            <div class="sm:shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-outline">
                                <a href="{{ route('announcements.show', $item['slug']) }}"
                                   class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-surface-variant sm:bg-surface sm:border sm:border-outline-strong text-sm font-semibold text-secondary sm:text-primary hover:bg-surface-variant hover:text-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150 whitespace-nowrap">
                                    <span>Baca selengkapnya</span>
                                    <x-icon name="arrow-right" class="w-4 h-4 shrink-0" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6">
                    <x-pagination :paginator="$posts" />
                </div>
            @else
                <div class="bg-surface border border-outline rounded-xl p-8 sm:p-12 text-center flex flex-col items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center">
                        <x-icon name="megaphone" class="w-6 h-6" />
                    </div>
                    <h2 class="text-lg font-semibold text-on-surface">Belum ada pengumuman yang diterbitkan</h2>
                    <p class="text-sm text-on-surface-variant max-w-md">
                        Pemberitahuan resmi terbaru dari LPPM akan ditampilkan di halaman ini.
                    </p>
                </div>
            @endif
        </section>
    </div>
</x-layouts.public>
