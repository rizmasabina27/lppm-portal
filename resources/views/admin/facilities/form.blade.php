@php
    $heading = $isEdit ? 'Ubah Fasilitas' : 'Tambah Fasilitas';
    $action = $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store');
@endphp

<x-layouts.admin :title="$heading . ' — Panel Admin LPPM'" :heading="$heading">
    <div>
        <a href="{{ route('admin.facilities.index') }}"
           class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-secondary hover:text-primary transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Fasilitas</span>
        </a>
    </div>

    <form method="POST"
          action="{{ $action }}"
          enctype="multipart/form-data"
          class="bg-surface border border-outline rounded-xl p-5 sm:p-8 shadow-sm flex flex-col gap-6 max-w-[800px]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-5">
            <label class="flex flex-col gap-1.5 w-full">
                <span class="text-xs sm:text-sm font-semibold text-on-surface">Nama Fasilitas <span class="text-error">*</span></span>
                <input type="text"
                       name="name"
                       value="{{ old('name', $facility->name) }}"
                       required
                       placeholder="Contoh: Laboratorium Riset Terpadu"
                       class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                @error('name')
                    <span class="text-xs font-medium text-error">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-1.5 w-full">
                <span class="text-xs sm:text-sm font-semibold text-on-surface">Deskripsi (Opsional)</span>
                <textarea name="description"
                          rows="4"
                          placeholder="Jelaskan fungsi dan peralatan utama fasilitas..."
                          class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">{{ old('description', $facility->description) }}</textarea>
                @error('description')
                    <span class="text-xs font-medium text-error">{{ $message }}</span>
                @enderror
            </label>

            <div class="flex flex-col gap-2">
                <label for="facility-image" class="text-xs sm:text-sm font-semibold text-on-surface">Foto Fasilitas (Opsional)</label>
                <input id="facility-image"
                       type="file"
                       name="image"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       class="block w-full text-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-outline-strong file:text-sm file:font-semibold file:bg-surface-variant file:text-primary hover:file:bg-outline">
                <span class="text-xs text-on-surface-variant">Format yang diizinkan: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</span>
                @error('image')
                    <span class="text-xs font-medium text-error">{{ $message }}</span>
                @enderror

                @if ($isEdit && $facility->imageUrl())
                    <div class="mt-2 flex flex-col sm:flex-row sm:items-center gap-4 p-3 rounded-lg bg-surface-variant border border-outline">
                        <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }}" class="w-32 aspect-video rounded object-cover border border-outline">
                        <label class="inline-flex items-center gap-2 text-sm text-on-surface cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="w-4 h-4 rounded border-outline-strong text-error focus:ring-error">
                            <span>Hapus gambar saat ini</span>
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-5 border-t border-outline">
            <a href="{{ route('admin.facilities.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors">
                <x-icon name="save" class="w-4 h-4" />
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
