<x-layouts.public title="Info Hibah — Portal LPPM">
    <div class="max-w-[1200px] w-full mx-auto px-4 sm:px-6 py-6 sm:py-10 flex flex-col gap-6 sm:gap-8">
        {{-- Breadcrumb & Header Halaman --}}
        <div class="flex flex-col gap-3">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Info Hibah'],
            ]" />

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-outline pb-6">
                <div class="flex flex-col gap-1.5">
                    <div class="h-1 w-12 bg-accent rounded-full mb-1"></div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-on-surface tracking-tight">
                        Info Hibah Penelitian &amp; Pengabdian
                    </h1>
                    <p class="text-sm leading-relaxed text-on-surface-variant max-w-prose">
                        Telusuri peluang pendanaan hibah internal maupun eksternal yang dikelola LPPM. Seluruh jadwal pendaftaran menggunakan acuan waktu Asia/Makassar (WITA) per {{ $todayFormatted }}.
                    </p>
                </div>
                <p class="text-xs sm:text-sm font-semibold text-on-surface-variant shrink-0 tabular-nums">
                    Menampilkan {{ $grants->total() }} program hibah
                </p>
            </div>
        </div>

        {{-- Bar Pencarian & Filter Form (server-side filter dengan query preservation) --}}
        <section aria-label="Pencarian dan filter hibah" class="bg-surface border border-outline rounded-xl p-4 sm:p-6 shadow-sm">
            <form method="GET" action="{{ route('grants.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                {{-- Input Pencarian Judul --}}
                <div class="sm:col-span-12 lg:col-span-5">
                    <label for="filter-search" class="flex flex-col gap-1.5 w-full">
                        <span class="text-xs sm:text-sm font-semibold text-on-surface">Cari Judul Hibah</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="absolute left-3 text-on-surface-variant pointer-events-none">
                                <x-icon name="search" class="w-4 h-4" />
                            </span>
                            <input id="filter-search"
                                   type="search"
                                   name="q"
                                   value="{{ $search }}"
                                   placeholder="Ketik kata kunci judul hibah..."
                                   class="w-full min-h-[44px] pl-10 pr-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none transition-colors duration-150">
                        </div>
                    </label>
                </div>

                {{-- Filter Jenis --}}
                <div class="sm:col-span-6 lg:col-span-2">
                    <label for="filter-category" class="flex flex-col gap-1.5 w-full">
                        <span class="text-xs sm:text-sm font-semibold text-on-surface">Jenis</span>
                        <select id="filter-category"
                                name="category"
                                class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none transition-colors duration-150">
                            <option value="">Semua Jenis</option>
                            <option value="penelitian" @selected($category === 'penelitian')>Penelitian</option>
                            <option value="pengabdian" @selected($category === 'pengabdian')>Pengabdian</option>
                        </select>
                    </label>
                </div>

                {{-- Filter Status (Belum Dibuka, Dibuka, Ditutup) --}}
                <div class="sm:col-span-6 lg:col-span-2">
                    <label for="filter-status" class="flex flex-col gap-1.5 w-full">
                        <span class="text-xs sm:text-sm font-semibold text-on-surface">Status</span>
                        <select id="filter-status"
                                name="status"
                                class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none transition-colors duration-150">
                            <option value="">Semua Status</option>
                            <option value="Belum Dibuka" @selected($status === 'Belum Dibuka')>Belum Dibuka</option>
                            <option value="Dibuka" @selected($status === 'Dibuka')>Dibuka</option>
                            <option value="Ditutup" @selected($status === 'Ditutup')>Ditutup</option>
                        </select>
                    </label>
                </div>

                {{-- Tombol Terapkan & Reset --}}
                <div class="sm:col-span-12 lg:col-span-3 flex items-center gap-2 justify-end">
                    <button type="submit"
                            class="flex-1 inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                        <span>Terapkan</span>
                    </button>

                    <a href="{{ route('grants.index') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-secondary text-sm font-semibold hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                        <span>Reset</span>
                    </a>
                </div>
            </form>
        </section>

        {{-- Daftar Kartu Hibah --}}
        <section aria-label="Daftar program hibah">
            @if ($grants->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch">
                    @foreach ($grants as $grant)
                        <x-grant-card :grant="$grant" />
                    @endforeach
                </div>

                <div class="mt-6">
                    <x-pagination :paginator="$grants" />
                </div>
            @else
                <div class="bg-surface border border-outline rounded-xl p-8 sm:p-12 text-center flex flex-col items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center">
                        <x-icon name="search-x" class="w-6 h-6" />
                    </div>
                    <div class="flex flex-col gap-1 max-w-md">
                        <h2 class="text-lg font-semibold text-on-surface">Tidak ada hibah yang sesuai dengan filter</h2>
                        <p class="text-sm text-on-surface-variant">Coba ubah kata kunci pencarian atau atur ulang pilihan jenis dan status hibah.</p>
                    </div>
                    <a href="{{ route('grants.index') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                        <span>Tampilkan Semua Hibah</span>
                    </a>
                </div>
            @endif
        </section>
    </div>
</x-layouts.public>
