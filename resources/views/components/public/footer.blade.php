<footer class="bg-primary text-on-primary border-t border-accent">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-12 grid grid-cols-1 md:grid-cols-12 gap-8">
        <div class="md:col-span-3 flex flex-col gap-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-secondary text-on-primary flex items-center justify-center border border-accent shrink-0">
                    <x-icon name="graduation-cap" class="w-5 h-5 text-accent" />
                </div>
                <span class="text-lg font-semibold text-on-primary">LPPM</span>
            </div>
            <p class="text-sm leading-[22px] text-white/80 max-w-prose">
                Lembaga Penelitian dan Pengabdian kepada Masyarakat. Gedung Riset Terpadu Lantai 2, Jl. Pendidikan Raya No. 14, Makassar.
            </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-3">
            <h3 class="text-sm font-semibold text-accent">Tautan Cepat</h3>
            <ul class="flex flex-col gap-1.5">
                <li><a href="{{ route('home') }}" class="text-sm text-white/85 hover:text-white transition-colors duration-150 inline-flex items-center min-h-[44px] md:min-h-[32px]">Beranda</a></li>
                <li><a href="{{ route('grants.index') }}" class="text-sm text-white/85 hover:text-white transition-colors duration-150 inline-flex items-center min-h-[44px] md:min-h-[32px]">Info Hibah</a></li>
                <li><a href="{{ route('news.index') }}" class="text-sm text-white/85 hover:text-white transition-colors duration-150 inline-flex items-center min-h-[44px] md:min-h-[32px]">Berita</a></li>
                <li><a href="{{ route('announcements.index') }}" class="text-sm text-white/85 hover:text-white transition-colors duration-150 inline-flex items-center min-h-[44px] md:min-h-[32px]">Pengumuman</a></li>
            </ul>
        </div>

        <div class="md:col-span-3 flex flex-col gap-3">
            <h3 class="text-sm font-semibold text-accent">Sistem Informasi</h3>
            <ul class="flex flex-col gap-1.5">
                <li>
                    <a href="https://sinta.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer"
                       class="text-sm text-white/85 hover:text-white transition-colors duration-150 inline-flex items-center gap-1.5 min-h-[44px] md:min-h-[32px]">
                        <span>SINTA</span>
                        <x-icon name="external-link" class="w-3.5 h-3.5 shrink-0" />
                    </a>
                </li>
                <li>
                    <a href="https://bima.kemdiktisaintek.go.id/" target="_blank" rel="noopener noreferrer"
                       class="text-sm text-white/85 hover:text-white transition-colors duration-150 inline-flex items-center gap-1.5 min-h-[44px] md:min-h-[32px]">
                        <span>BIMA</span>
                        <x-icon name="external-link" class="w-3.5 h-3.5 shrink-0" />
                    </a>
                </li>
            </ul>
        </div>

        <div class="md:col-span-3 flex flex-col gap-3">
            <h3 class="text-sm font-semibold text-accent">Kontak Resmi</h3>
            <p class="text-sm text-white/85 break-all">lppm@kampus.ac.id</p>
            <p class="text-[13px] leading-5 text-white/80">Layanan: Senin–Jumat, 08:00–16:00 WITA</p>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <p class="text-[13px] text-white/75">© {{ date('Y') }} LPPM. Hak cipta dilindungi.</p>
            <p class="text-[13px] text-white/75">Acuan Waktu: Asia/Makassar (WITA)</p>
        </div>
    </div>
</footer>
