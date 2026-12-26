<x-layouts.public title="Beranda — Portal LPPM">
    {{-- 1. Hero Banner Akademik --}}
    <section class="relative bg-primary text-on-primary overflow-hidden border-b border-accent">
        <div class="absolute inset-0 opacity-10 pointer-events-none" aria-hidden="true">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="research-grid" width="48" height="48" patternUnits="userSpaceOnUse">
                        <path d="M 48 0 L 0 0 0 48" fill="none" stroke="#FFFFFF" stroke-width="1"></path>
                        <circle cx="24" cy="24" r="1.5" fill="#C89B3C"></circle>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#research-grid)"></rect>
            </svg>
        </div>

        <div class="relative max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 flex flex-col gap-5 sm:gap-6">
                <div class="inline-flex items-center gap-2">
                    <span class="h-1 w-8 bg-accent rounded-full shrink-0"></span>
                    <span class="text-xs sm:text-sm font-semibold text-accent uppercase tracking-wider">
                        Lembaga Penelitian dan Pengabdian kepada Masyarakat
                    </span>
                </div>

                <h1 class="text-[30px] sm:text-4xl lg:text-[44px] font-bold text-on-primary leading-[38px] sm:leading-[44px] lg:leading-[52px] tracking-tight text-balance">
                    Mendorong Riset Unggulan &amp; Pengabdian Berdampak Nyata
                </h1>

                <p class="text-sm sm:text-base leading-6 sm:leading-[26px] text-white/90 max-w-prose text-pretty">
                    Portal resmi pengelolaan hibah penelitian, program pengabdian masyarakat, publikasi ilmiah, serta diseminasi informasi akademik bagi dosen dan peneliti LPPM.
                </p>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
                    <a href="{{ route('grants.index') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-lg bg-accent text-on-accent text-sm font-semibold hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white transition-opacity duration-150">
                        <span>Lihat Info Hibah</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </a>

                    <a href="{{ route('news.index') }}"
                       class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-lg bg-transparent border border-white/40 text-white text-sm font-semibold hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white transition-colors duration-150">
                        <span>Berita Terbaru</span>
                    </a>
                </div>
            </div>

            {{-- Widget Ringkasan Hibah Sedang Dibuka --}}
            <div class="lg:col-span-4 bg-secondary/40 border border-white/20 rounded-xl p-5 sm:p-6 flex flex-col gap-4 backdrop-blur-sm">
                <div class="flex items-center gap-2 text-white">
                    <x-icon name="calendar-check" class="w-5 h-5 text-accent shrink-0" />
                    <span class="text-xs font-semibold uppercase tracking-wider">Hibah Sedang Dibuka</span>
                </div>

                <div class="flex flex-col divide-y divide-white/20">
                    @forelse ($featuredOpenGrants as $featured)
                        <a href="{{ route('grants.show', $featured['slug']) }}"
                           class="py-3 first:pt-0 last:pb-0 flex flex-col gap-1 hover:opacity-90 transition-opacity duration-150">
                            <span class="text-sm font-semibold text-white leading-snug line-clamp-2">
                                {{ $featured['title'] }}
                            </span>
                            <span class="text-xs text-white/80 tabular-nums">
                                Batas: {{ $featured['close_date_formatted'] }} (WITA)
                            </span>
                        </a>
                    @empty
                        <p class="text-xs text-white/70 py-2">Belum ada hibah yang sedang dibuka saat ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Sambutan Ketua LPPM --}}
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-14">
        <article class="bg-surface border border-outline rounded-xl p-6 sm:p-8 lg:p-10 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-center">
            <div class="md:col-span-4 flex justify-center">
                @if (! empty($settings['ketua_image']))
                    <img src="{{ asset($settings['ketua_image']) }}"
                         alt="{{ $settings['ketua_nama'] }}, {{ $settings['ketua_jabatan'] }}"
                         class="w-full max-w-[320px] md:max-w-none aspect-square object-cover object-top rounded-xl border border-outline shadow-sm">
                @else
                    <div class="w-full max-w-[240px] aspect-[4/5] rounded-xl overflow-hidden bg-surface-variant border border-outline shadow-inner flex flex-col items-center justify-center p-4 text-center">
                        <div class="w-20 h-20 rounded-full bg-secondary text-on-primary flex items-center justify-center border-2 border-accent mb-3">
                            <x-icon name="user" class="w-10 h-10 text-accent" />
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant">Foto Profil</span>
                        <span class="text-[11px] text-on-surface-variant mt-1">Ketua LPPM</span>
                    </div>
                @endif
            </div>

            <div class="md:col-span-8 flex flex-col gap-4">
                <div class="h-1 w-12 bg-accent rounded-full"></div>
                <h2 class="text-xl sm:text-2xl font-bold text-on-surface tracking-tight">
                    Sambutan Ketua LPPM
                </h2>

                <div class="flex flex-col gap-3 text-sm sm:text-base leading-relaxed text-on-surface-variant">
                    @foreach (explode("\n\n", $settings['sambutan']) as $paragraph)
                        <p class="text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="pt-4 border-t border-outline">
                    <p class="text-base font-semibold text-on-surface">{{ $settings['ketua_nama'] }}</p>
                    <p class="text-xs sm:text-sm text-on-surface-variant">{{ $settings['ketua_jabatan'] }}</p>
                </div>
            </div>
        </article>
    </section>

    {{-- 3. Info Hibah Terbaru --}}
    <section id="info-hibah" class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-14 border-t border-outline">
        <div class="mb-6 sm:mb-8">
            <x-section-heading
                title="Info Hibah Terbaru"
                description="Program pendanaan penelitian dan pengabdian masyarakat terkini (acuan waktu: WITA)."
                actionLabel="Lihat Semua Hibah"
                :actionUrl="route('grants.index')"
            />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
            @foreach ($latestGrants as $grant)
                <x-grant-card :grant="$grant" />
            @endforeach
        </div>

        <div class="mt-6 sm:hidden">
            <a href="{{ route('grants.index') }}"
               class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                <span>Lihat Semua Hibah</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </section>

    {{-- 4. Berita Terbaru --}}
    <section id="berita" class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-14 border-t border-outline">
        <div class="mb-6 sm:mb-8">
            <x-section-heading
                title="Berita Terbaru"
                description="Liputan kegiatan penelitian, diseminasi hasil riset, dan pengabdian sivitas akademika."
                actionLabel="Lihat Semua Berita"
                :actionUrl="route('news.index')"
            />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
            @foreach ($latestNews as $index => $item)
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
                            />
                        @endif
                    </a>

                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-3">
                        <div class="flex flex-col gap-2">
                            <p class="text-xs font-semibold text-on-surface-variant tabular-nums">
                                {{ $item['published_date_formatted'] }} • WITA
                            </p>
                            <h3 class="text-lg font-semibold text-on-surface leading-snug">
                                <a href="{{ route('news.show', $item['slug']) }}" class="hover:text-secondary transition-colors duration-150">
                                    {{ $item['title'] }}
                                </a>
                            </h3>
                            <p class="text-sm leading-[22px] text-on-surface-variant line-clamp-3">
                                {{ $item['excerpt'] }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-outline">
                            <a href="{{ route('news.show', $item['slug']) }}"
                               class="inline-flex items-center gap-1 text-sm font-semibold text-secondary hover:text-primary transition-colors duration-150 min-h-[36px]">
                                <span>Baca Selengkapnya</span>
                                <x-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6 sm:hidden">
            <a href="{{ route('news.index') }}"
               class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                <span>Lihat Semua Berita</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </section>

    {{-- 5. Pengumuman Terbaru --}}
    <section id="pengumuman" class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-14 border-t border-outline">
        <div class="mb-6 sm:mb-8">
            <x-section-heading
                title="Pengumuman Terbaru"
                description="Pemberitahuan resmi jadwal unggah laporan, sosialisasi, dan administrasi riset."
                actionLabel="Lihat Semua Pengumuman"
                :actionUrl="route('announcements.index')"
            />
        </div>

        <div class="bg-surface border border-outline rounded-xl divide-y divide-outline shadow-sm overflow-hidden">
            @foreach ($latestAnnouncements as $item)
                <a href="{{ route('announcements.show', $item['slug']) }}"
                   class="p-4 sm:p-5 flex items-start sm:items-center justify-between gap-3 sm:gap-4 hover:bg-surface-variant transition-colors duration-150">
                    <div class="flex items-start sm:items-center gap-3 sm:gap-4 min-w-0">
                        <div class="w-10 h-10 rounded-lg bg-tag-research text-on-tag-research flex items-center justify-center shrink-0">
                            <x-icon name="megaphone" class="w-5 h-5" />
                        </div>
                        <div class="flex flex-col gap-1 min-w-0">
                            <span class="text-sm sm:text-base font-semibold text-on-surface leading-snug text-balance sm:truncate">
                                {{ $item['title'] }}
                            </span>
                            <span class="text-xs text-on-surface-variant tabular-nums">
                                {{ $item['published_datetime_formatted'] }}
                            </span>
                        </div>
                    </div>

                    <x-icon name="chevron-right" class="w-5 h-5 text-on-surface-variant shrink-0 mt-1 sm:mt-0" />
                </a>
            @endforeach
        </div>

        <div class="mt-6 sm:hidden">
            <a href="{{ route('announcements.index') }}"
               class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                <span>Lihat Semua Pengumuman</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>
    </section>

    {{-- 6. Visi & Misi --}}
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-14 border-t border-outline">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            <div class="bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-3">
                <div class="h-1 w-12 bg-accent rounded-full"></div>
                <h2 class="text-xl sm:text-2xl font-bold text-on-surface tracking-tight">Visi LPPM</h2>
                <p class="text-sm sm:text-base leading-relaxed text-on-surface-variant text-pretty">
                    {{ $settings['visi'] }}
                </p>
            </div>

            <div class="bg-surface border border-outline rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-3">
                <div class="h-1 w-12 bg-accent rounded-full"></div>
                <h2 class="text-xl sm:text-2xl font-bold text-on-surface tracking-tight">Misi LPPM</h2>
                <ul class="flex flex-col gap-2.5 text-sm sm:text-base leading-relaxed text-on-surface-variant">
                    @foreach ($settings['misi'] as $misi)
                        <li class="flex items-start gap-2.5">
                            <x-icon name="check-circle-2" class="w-5 h-5 text-secondary shrink-0 mt-0.5" />
                            <span>{{ $misi }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- 7. Program Studi (HANYA tampil pada beranda, TANPA tombol atau halaman detail) --}}
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-14 border-t border-outline">
        <div class="flex flex-col gap-1.5 mb-6 sm:mb-8">
            <div class="h-1 w-12 bg-accent rounded-full mb-1"></div>
            <h2 class="text-xl sm:text-2xl font-bold text-on-surface tracking-tight">Program Studi</h2>
            <p class="text-sm text-on-surface-variant max-w-prose">
                Unit pelaksana akademik yang aktif berkolaborasi dalam klaster penelitian dan pengabdian LPPM.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
            @foreach ($studyPrograms as $prodi)
                <article class="h-full bg-surface border border-outline rounded-xl p-5 sm:p-6 shadow-sm flex flex-col gap-2.5">
                    <x-badge variant="level" class="self-start">{{ $prodi['level'] }}</x-badge>
                    <h3 class="text-lg font-semibold text-on-surface">{{ $prodi['name'] }}</h3>
                    <p class="text-sm leading-[22px] text-on-surface-variant text-pretty">
                        {{ $prodi['description'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- 8. Fasilitas (HANYA tampil pada beranda, TANPA tombol atau halaman detail) --}}
    <section class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-14 border-t border-outline">
        <div class="flex flex-col gap-1.5 mb-6 sm:mb-8">
            <div class="h-1 w-12 bg-accent rounded-full mb-1"></div>
            <h2 class="text-xl sm:text-2xl font-bold text-on-surface tracking-tight">Fasilitas Riset &amp; Pengabdian</h2>
            <p class="text-sm text-on-surface-variant max-w-prose">
                Sarana penunjang yang dapat dimanfaatkan oleh peneliti dan tim pengabdian terdaftar.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
            @foreach ($facilities as $facility)
                <article class="h-full bg-surface border border-outline rounded-xl overflow-hidden shadow-sm flex flex-col">
                    @if (! empty($facility['image_url']))
                        <img src="{{ $facility['image_url'] }}"
                             alt="{{ $facility['name'] }}"
                             loading="lazy"
                             class="w-full aspect-video object-cover">
                    @else
                        <x-media-placeholder :icon="$facility['icon']" tone="teal" aspect="aspect-video" />
                    @endif
                    <div class="p-5 sm:p-6 flex flex-col gap-2">
                        <h3 class="text-lg font-semibold text-on-surface">{{ $facility['name'] }}</h3>
                        <p class="text-sm leading-[22px] text-on-surface-variant text-pretty">
                            {{ $facility['description'] }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.public>
