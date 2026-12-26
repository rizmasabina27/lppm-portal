<x-layouts.public title="Berita — Portal LPPM">
    <div class="max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-6 sm:py-10 flex flex-col gap-6 sm:gap-8">
        {{-- Breadcrumb & Header Halaman --}}
        <div class="flex flex-col gap-3">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Berita'],
            ]" />

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-outline pb-6">
                <div class="flex flex-col gap-1.5">
                    <div class="h-1 w-12 bg-accent rounded-full mb-1"></div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-on-surface tracking-tight">
                        Berita LPPM
                    </h1>
                    <p class="text-sm leading-relaxed text-on-surface-variant max-w-prose">
                        Liputan kegiatan penelitian, diseminasi hasil riset, kerja sama kelembagaan, dan pengabdian masyarakat terkini (acuan waktu: WITA).
                    </p>
                </div>
                <p class="text-xs sm:text-sm font-semibold text-on-surface-variant shrink-0 tabular-nums">
                    Menampilkan {{ $posts->total() }} berita terbit
                </p>
            </div>
        </div>

        {{-- Bar Pencarian Berita (server-side, query dipertahankan saat pagination) --}}
        <section aria-label="Pencarian berita" class="bg-surface border border-outline rounded-xl p-4 sm:p-6 shadow-sm">
            <form method="GET" action="{{ route('news.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                <div class="sm:col-span-12 lg:col-span-8">
                    <label for="news-search" class="flex flex-col gap-1.5 w-full">
                        <span class="text-xs sm:text-sm font-semibold text-on-surface">Cari Berita</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="absolute left-3 text-on-surface-variant pointer-events-none">
                                <x-icon name="search" class="w-4 h-4" />
                            </span>
                            <input id="news-search"
                                   type="search"
                                   name="q"
                                   value="{{ $search }}"
                                   placeholder="Ketik kata kunci judul atau isi berita..."
                                   class="w-full min-h-[44px] pl-10 pr-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none transition-colors duration-150">
                        </div>
                    </label>
                </div>
                <div class="sm:col-span-12 lg:col-span-4 flex items-center gap-2 justify-end">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                        <span>Cari</span>
                    </button>
                    <a href="{{ route('news.index') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-secondary text-sm font-semibold hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                        <span>Reset</span>
                    </a>
                </div>
            </form>
        </section>

        {{-- Daftar Kartu Berita --}}
        <section aria-label="Daftar berita">
            @if ($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
                    @foreach ($posts as $index => $item)
                        <article class="h-full bg-surface border border-outline rounded-xl overflow-hidden shadow-sm hover:border-outline-strong transition-colors duration-150 flex flex-col">
                            <a href="{{ route('news.show', $item['slug']) }}" class="block overflow-hidden">
                                @if (! empty($item['image_url']))
                                    <img src="{{ $item['image_url'] }}"
                                         alt="{{ $item['title'] }}"
                                         loading="lazy"
                                         class="w-full aspect-video object-cover">
                                @else
                                    <x-media-placeholder
                                        icon="newspaper"
                                        :label="$item['type']"
                                        :tone="$index % 2 === 0 ? 'navy' : 'slate'"
                                        aspect="aspect-video"
                                    />
                                @endif
                            </a>

                            <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                                <div class="flex flex-col gap-2">
                                    <p class="text-xs font-semibold text-on-surface-variant tabular-nums">
                                        {{ $item['published_date_formatted'] }} • WITA
                                    </p>
                                    <h2 class="text-lg font-semibold text-on-surface leading-snug text-balance">
                                        <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-secondary transition-colors duration-150">
                                            {{ $item['title'] }}
                                        </a>
                                    </h2>
                                    <p class="text-sm leading-[22px] text-on-surface-variant line-clamp-3 text-pretty">
                                        {{ $item['excerpt'] }}
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-outline">
                                    <a href="{{ route('news.show', $item['slug']) }}"
                                       class="w-full sm:w-auto min-h-[44px] sm:min-h-[36px] inline-flex items-center justify-center sm:justify-start gap-1.5 rounded-lg sm:rounded-none bg-surface-variant sm:bg-transparent text-sm font-semibold text-secondary hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                                        <span>Baca Selengkapnya</span>
                                        <x-icon name="arrow-right" class="w-4 h-4 shrink-0" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6">
                    <x-pagination :paginator="$posts" />
                </div>
            @else
                @if ($search !== '')
                    <div class="bg-surface border border-outline rounded-xl p-8 sm:p-12 text-center flex flex-col items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center">
                            <x-icon name="search-x" class="w-6 h-6" />
                        </div>
                        <div class="flex flex-col gap-1 max-w-md">
                            <h2 class="text-lg font-semibold text-on-surface">Tidak ada berita yang sesuai dengan pencarian</h2>
                            <p class="text-sm text-on-surface-variant">Coba ubah kata kunci pencarian atau tampilkan kembali seluruh berita terbit.</p>
                        </div>
                        <a href="{{ route('news.index') }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                            <span>Tampilkan Semua Berita</span>
                        </a>
                    </div>
                @else
                    <div class="bg-surface border border-outline rounded-xl p-8 sm:p-12 text-center flex flex-col items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center">
                            <x-icon name="newspaper" class="w-6 h-6" />
                        </div>
                        <h2 class="text-lg font-semibold text-on-surface">Belum ada berita yang diterbitkan</h2>
                        <p class="text-sm text-on-surface-variant max-w-md">
                            Silakan kembali lagi nanti untuk membaca informasi kegiatan penelitian dan pengabdian LPPM terbaru.
                        </p>
                    </div>
                @endif
            @endif
        </section>
    </div>
</x-layouts.public>
