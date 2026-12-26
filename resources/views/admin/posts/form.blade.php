@php
    $heading = $isEdit ? 'Ubah Berita / Pengumuman' : 'Tambah Berita / Pengumuman';
    $action = $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store');
    $publishedValue = old('published_at', $post->published_at?->timezone('Asia/Makassar')->format('Y-m-d\TH:i'));
@endphp

<x-layouts.admin :title="$heading . ' — Panel Admin LPPM'" :heading="$heading">
    <div>
        <a href="{{ route('admin.posts.index', ['type' => $post->type]) }}"
           class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-secondary hover:text-primary transition-colors duration-150">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <form method="POST"
          action="{{ $action }}"
          enctype="multipart/form-data"
          x-data="{
              isEdit: {{ $isEdit ? 'true' : 'false' }},
              title: @js(old('title', $post->title ?? '')),
              slug: @js(old('slug', $post->slug ?? '')),
              slugTouched: {{ ($isEdit || old('slug')) ? 'true' : 'false' }},
              syncSlug() {
                  if (this.slugTouched || this.isEdit) return;
                  this.slug = this.title.toLowerCase().trim()
                      .replace(/[^a-z0-9\s-]/g, '')
                      .replace(/\s+/g, '-')
                      .replace(/-+/g, '-');
              }
          }"
          class="bg-surface border border-outline rounded-xl p-5 sm:p-8 shadow-sm flex flex-col gap-6 max-w-[960px]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
            <div class="md:col-span-4">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Tipe Konten <span class="text-error">*</span></span>
                    <select name="type"
                            required
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                        <option value="berita" @selected(old('type', $post->type) === 'berita')>Berita</option>
                        <option value="pengumuman" @selected(old('type', $post->type) === 'pengumuman')>Pengumuman</option>
                    </select>
                    @error('type')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-8">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Tanggal Terbit (WITA, Opsional)</span>
                    <input type="datetime-local"
                           name="published_at"
                           value="{{ $publishedValue }}"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface tabular-nums focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <span class="text-xs text-on-surface-variant">Kosongkan untuk menyimpan sebagai draf (tidak tampil di halaman publik).</span>
                    @error('published_at')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Judul <span class="text-error">*</span></span>
                    <input type="text"
                           name="title"
                           x-model="title"
                           @input="syncSlug()"
                           required
                           placeholder="Masukkan judul berita atau pengumuman"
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
                           placeholder="otomatis-dari-judul"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <span class="text-xs text-on-surface-variant">Terisi otomatis dari judul dan dijamin unik.</span>
                    @error('slug')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-12">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Isi Konten <span class="text-error">*</span></span>
                    <textarea name="content"
                              rows="8"
                              required
                              placeholder="Tuliskan isi berita atau pengumuman dalam format teks biasa..."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">{{ old('content', $post->content) }}</textarea>
                    @error('content')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-12">
                <div class="flex flex-col gap-2">
                    <label for="post-image" class="text-xs sm:text-sm font-semibold text-on-surface">Gambar Utama (Opsional)</label>
                    <input id="post-image"
                           type="file"
                           name="image"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-outline-strong file:text-sm file:font-semibold file:bg-surface-variant file:text-primary hover:file:bg-outline">
                    <span class="text-xs text-on-surface-variant">Format yang diizinkan: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</span>
                    @error('image')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror

                    @if ($isEdit && $post->imageUrl())
                        <div class="mt-2 flex flex-col sm:flex-row sm:items-center gap-4 p-3 rounded-lg bg-surface-variant border border-outline">
                            <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-32 aspect-video rounded object-cover border border-outline">
                            <label class="inline-flex items-center gap-2 text-sm text-on-surface cursor-pointer">
                                <input type="checkbox" name="remove_image" value="1" class="w-4 h-4 rounded border-outline-strong text-error focus:ring-error">
                                <span>Hapus gambar saat ini</span>
                            </label>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-5 border-t border-outline">
            <a href="{{ route('admin.posts.index', ['type' => $post->type]) }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors">
                <x-icon name="save" class="w-4 h-4" />
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Konten' }}</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
