@php
    $heading = $isEdit ? 'Ubah Program Studi' : 'Tambah Program Studi';
    $action = $isEdit ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store');
@endphp

<x-layouts.admin :title="$heading . ' — Panel Admin LPPM'" :heading="$heading">
    <div>
        <a href="{{ route('admin.study-programs.index') }}"
           class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-secondary hover:text-primary transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Program Studi</span>
        </a>
    </div>

    <form method="POST"
          action="{{ $action }}"
          x-data="{
              isEdit: {{ $isEdit ? 'true' : 'false' }},
              name: @js(old('name', $studyProgram->name ?? '')),
              slug: @js(old('slug', $studyProgram->slug ?? '')),
              slugTouched: {{ ($isEdit || old('slug')) ? 'true' : 'false' }},
              syncSlug() {
                  if (this.slugTouched || this.isEdit) return;
                  this.slug = this.name.toLowerCase().trim()
                      .replace(/[^a-z0-9\s-]/g, '')
                      .replace(/\s+/g, '-')
                      .replace(/-+/g, '-');
              }
          }"
          class="bg-surface border border-outline rounded-xl p-5 sm:p-8 shadow-sm flex flex-col gap-6 max-w-[800px]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Nama Program Studi <span class="text-error">*</span></span>
                    <input type="text"
                           name="name"
                           x-model="name"
                           @input="syncSlug()"
                           required
                           placeholder="Contoh: Teknik Informatika"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    @error('name')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Slug (Opsional)</span>
                    <input type="text"
                           name="slug"
                           x-model="slug"
                           @input="slugTouched = true"
                           placeholder="teknik-informatika"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <span class="text-xs text-on-surface-variant">Terisi otomatis dari nama dan dijamin unik.</span>
                    @error('slug')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Jenjang <span class="text-error">*</span></span>
                    <input type="text"
                           name="level"
                           value="{{ old('level', $studyProgram->level) }}"
                           required
                           placeholder="Contoh: Sarjana (S1)"
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    @error('level')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-12">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Deskripsi (Opsional)</span>
                    <textarea name="description"
                              rows="4"
                              placeholder="Tuliskan fokus keilmuan dan kontribusi riset program studi..."
                              class="w-full px-3.5 py-2.5 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">{{ old('description', $studyProgram->description) }}</textarea>
                    @error('description')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-5 border-t border-outline">
            <a href="{{ route('admin.study-programs.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors">
                <x-icon name="save" class="w-4 h-4" />
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program Studi' }}</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
