<x-layouts.admin title="Profil / Pengaturan LPPM — Panel Admin" heading="Profil & Pengaturan LPPM">
    <p class="text-sm text-on-surface-variant max-w-prose">
        Perubahan yang disimpan di halaman ini akan langsung ditampilkan pada halaman beranda publik Portal LPPM.
    </p>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="flex flex-col gap-6 max-w-[900px]">
        @csrf
        @method('PUT')

        <section class="bg-surface border border-outline rounded-xl p-5 sm:p-6 shadow-sm flex flex-col gap-3">
            <div class="h-1 w-10 bg-accent rounded-full"></div>
            <label for="setting-sambutan" class="text-base font-semibold text-on-surface">Sambutan Ketua LPPM</label>
            <textarea id="setting-sambutan"
                      name="sambutan"
                      rows="6"
                      placeholder="Tuliskan sambutan Ketua LPPM (pisahkan paragraf dengan baris kosong)..."
                      class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">{{ old('sambutan', $sambutan) }}</textarea>
            @error('sambutan')
                <span class="text-xs font-medium text-error">{{ $message }}</span>
            @enderror
        </section>

        <section class="bg-surface border border-outline rounded-xl p-5 sm:p-6 shadow-sm flex flex-col gap-3">
            <div class="h-1 w-10 bg-accent rounded-full"></div>
            <label for="setting-visi" class="text-base font-semibold text-on-surface">Visi LPPM</label>
            <textarea id="setting-visi"
                      name="visi"
                      rows="4"
                      placeholder="Tuliskan visi LPPM..."
                      class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">{{ old('visi', $visi) }}</textarea>
            @error('visi')
                <span class="text-xs font-medium text-error">{{ $message }}</span>
            @enderror
        </section>

        <section class="bg-surface border border-outline rounded-xl p-5 sm:p-6 shadow-sm flex flex-col gap-3">
            <div class="h-1 w-10 bg-accent rounded-full"></div>
            <label for="setting-misi" class="text-base font-semibold text-on-surface">Misi LPPM</label>
            <p class="text-xs text-on-surface-variant">Tuliskan satu butir misi per baris.</p>
            <textarea id="setting-misi"
                      name="misi"
                      rows="5"
                      placeholder="Butir misi pertama&#10;Butir misi kedua&#10;Butir misi ketiga"
                      class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">{{ old('misi', $misi) }}</textarea>
            @error('misi')
                <span class="text-xs font-medium text-error">{{ $message }}</span>
            @enderror
        </section>

        <div class="flex justify-end">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors">
                <x-icon name="save" class="w-4 h-4" />
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
