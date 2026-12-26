@php
    $heading = $isEdit ? 'Ubah Info Hibah' : 'Tambah Info Hibah';
    $action = $isEdit ? route('admin.grants.update', $grant) : route('admin.grants.store');
@endphp

<x-layouts.admin :title="$heading . ' — Panel Admin LPPM'" :heading="$heading">
    <div>
        <a href="{{ route('admin.grants.index') }}"
           class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-secondary hover:text-primary transition-colors duration-150">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Kelola Info Hibah</span>
        </a>
    </div>

    <form method="POST"
          action="{{ $action }}"
          x-data="{
              isEdit: {{ $isEdit ? 'true' : 'false' }},
              title: @js(old('title', $grant->title ?? '')),
              slug: @js(old('slug', $grant->slug ?? '')),
              slugTouched: {{ ($isEdit || old('slug')) ? 'true' : 'false' }},
              syncSlug() {
                  if (this.slugTouched || this.isEdit) return;
                  this.slug = this.title.toLowerCase().trim()
                      .replace(/[^a-z0-9\s-]/g, '')
                      .replace(/\s+/g, '-')
                      .replace(/-+/g, '-');
              }
          }"
          class="bg-surface border border-outline rounded-xl p-5 sm:p-8 shadow-sm flex flex-col gap-6 max-w-[1040px]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Judul Hibah <span class="text-error">*</span></span>
                    <input type="text"
                           name="title"
                           x-model="title"
                           @input="syncSlug()"
                           required
                           placeholder="Contoh: Hibah Penelitian Terapan 2027"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    @error('title')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Slug URL (Opsional)</span>
                    <input type="text"
                           name="slug"
                           x-model="slug"
                           @input="slugTouched = true"
                           placeholder="hibah-penelitian-terapan-2027"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <span class="text-xs text-on-surface-variant">Terisi otomatis dari judul dan dijamin unik di server.</span>
                    @error('slug')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-4">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Jenis / Kategori <span class="text-error">*</span></span>
                    <select name="category"
                            required
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                        <option value="penelitian" @selected(old('category', $grant->category) === 'penelitian')>Penelitian</option>
                        <option value="pengabdian" @selected(old('category', $grant->category) === 'pengabdian')>Pengabdian</option>
                    </select>
                    @error('category')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-4">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Pemberi Dana <span class="text-error">*</span></span>
                    <input type="text"
                           name="provider"
                           value="{{ old('provider', $grant->provider) }}"
                           required
                           placeholder="Contoh: Kemendiktisaintek RI"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    @error('provider')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-4">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Dana Maksimal (Opsional)</span>
                    <div class="relative flex items-center">
                        <span class="absolute left-3.5 text-xs font-semibold text-on-surface-variant pointer-events-none">Rp</span>
                        <input type="number"
                               name="max_funding"
                               value="{{ old('max_funding', $grant->max_funding) }}"
                               min="0"
                               step="1"
                               inputmode="numeric"
                               placeholder="50000000"
                               class="w-full min-h-[44px] pl-10 pr-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    </div>
                    @error('max_funding')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Tanggal Buka (WITA) <span class="text-error">*</span></span>
                    <input type="date"
                           name="open_date"
                           value="{{ old('open_date', $grant->open_date?->toDateString()) }}"
                           required
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    @error('open_date')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Tanggal Tutup (WITA) <span class="text-error">*</span></span>
                    <input type="date"
                           name="close_date"
                           value="{{ old('close_date', $grant->close_date?->toDateString()) }}"
                           required
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <span class="text-xs text-on-surface-variant">Tanggal tutup tidak boleh lebih awal dari tanggal buka (WITA).</span>
                    @error('close_date')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-12">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Deskripsi <span class="text-error">*</span></span>
                    <textarea name="description"
                              rows="4"
                              required
                              placeholder="Tuliskan deskripsi program hibah, ruang lingkup, dan tujuan pendanaan..."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">{{ old('description', $grant->description) }}</textarea>
                    @error('description')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-12">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Persyaratan (Opsional)</span>
                    <textarea name="requirements"
                              rows="4"
                              placeholder="Tuliskan syarat pengusul, kriteria tim, dan luaran wajib..."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">{{ old('requirements', $grant->requirements) }}</textarea>
                    @error('requirements')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-12">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">URL Dokumen Panduan (Opsional)</span>
                    <input type="url"
                           name="document_url"
                           value="{{ old('document_url', $grant->document_url) }}"
                           placeholder="https://panduan.lppm.ac.id/dokumen-panduan"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <span class="text-xs text-on-surface-variant">Hanya tautan URL http/https, tanpa unggah file PDF.</span>
                    @error('document_url')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-5 border-t border-outline">
            <a href="{{ route('admin.grants.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                <x-icon name="save" class="w-4 h-4" />
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Hibah' }}</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
