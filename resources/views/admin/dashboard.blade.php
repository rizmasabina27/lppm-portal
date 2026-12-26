<x-layouts.admin title="Dashboard Admin — Portal LPPM" heading="Dashboard">
    {{-- 3 Kartu Ringkasan Statistik --}}
    <section aria-label="Ringkasan statistik konten" class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 items-stretch">
        <article class="bg-surface border border-outline rounded-xl p-6 shadow-sm flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="text-xs font-semibold text-on-surface-variant">Total Berita</span>
                    <p class="text-3xl font-bold text-on-surface tabular-nums">{{ $totalNews }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-tag-research text-on-tag-research flex items-center justify-center shrink-0">
                    <x-icon name="newspaper" class="w-5 h-5" />
                </div>
            </div>
            <div class="pt-4 border-t border-outline">
                <a href="{{ route('admin.posts.index', ['type' => 'berita']) }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary hover:text-primary transition-colors duration-150">
                    <span>Kelola Berita</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </article>

        <article class="bg-surface border border-outline rounded-xl p-6 shadow-sm flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="text-xs font-semibold text-on-surface-variant">Total Pengumuman</span>
                    <p class="text-3xl font-bold text-on-surface tabular-nums">{{ $totalAnnouncements }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-tag-community text-on-tag-community flex items-center justify-center shrink-0">
                    <x-icon name="megaphone" class="w-5 h-5" />
                </div>
            </div>
            <div class="pt-4 border-t border-outline">
                <a href="{{ route('admin.posts.index', ['type' => 'pengumuman']) }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary hover:text-primary transition-colors duration-150">
                    <span>Kelola Pengumuman</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </article>

        <article class="bg-surface border border-outline rounded-xl p-6 shadow-sm flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <span class="text-xs font-semibold text-on-surface-variant">Total Info Hibah</span>
                    <p class="text-3xl font-bold text-on-surface tabular-nums">{{ $totalGrants }}</p>
                </div>
                <div class="w-11 h-11 rounded-lg bg-status-upcoming text-on-status-upcoming flex items-center justify-center shrink-0">
                    <x-icon name="award" class="w-5 h-5" />
                </div>
            </div>
            <div class="pt-4 border-t border-outline">
                <a href="{{ route('admin.grants.index') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary hover:text-primary transition-colors duration-150">
                    <span>Kelola Info Hibah</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>
        </article>
    </section>

    {{-- Pintasan Aksi Cepat --}}
    <section class="bg-surface border border-outline rounded-xl p-6 shadow-sm flex flex-col gap-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="flex flex-col gap-1">
                <h2 class="text-lg font-semibold text-on-surface">Pintasan Aksi Cepat</h2>
                <p class="text-sm text-on-surface-variant">Tambahkan konten baru langsung ke Portal LPPM.</p>
            </div>
            <span class="text-xs font-semibold text-on-surface-variant">Acuan waktu: Asia/Makassar (WITA)</span>
        </div>

        <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 pt-1">
            <a href="{{ route('admin.posts.create', ['type' => 'berita']) }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors duration-150">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Berita</span>
            </a>

            <a href="{{ route('admin.posts.create', ['type' => 'pengumuman']) }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Pengumuman</span>
            </a>

            <a href="{{ route('admin.grants.create') }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Hibah</span>
            </a>
        </div>
    </section>
</x-layouts.admin>
