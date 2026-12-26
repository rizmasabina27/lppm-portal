@php
    $heading = $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna';
    $action = $isEdit ? route('admin.users.update', $managedUser) : route('admin.users.store');
    $isSelf = $isEdit && $managedUser->id === auth()->id();
@endphp

<x-layouts.admin :title="$heading . ' — Panel Admin LPPM'" :heading="$heading">
    <div>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-secondary hover:text-primary transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            <span>Kembali ke Daftar Pengguna</span>
        </a>
    </div>

    <form method="POST"
          action="{{ $action }}"
          class="bg-surface border border-outline rounded-xl p-5 sm:p-8 shadow-sm flex flex-col gap-6 max-w-[760px]">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Nama Lengkap <span class="text-error">*</span></span>
                    <input type="text"
                           name="name"
                           value="{{ old('name', $managedUser->name) }}"
                           required
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    @error('name')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Email <span class="text-error">*</span></span>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $managedUser->email) }}"
                           required
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    @error('email')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">Peran <span class="text-error">*</span></span>
                    <select name="role"
                            required
                            class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                        <option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Admin</option>
                        <option value="editor" @selected(old('role', $managedUser->role) === 'editor') @disabled($isSelf)>Editor</option>
                    </select>
                    @if ($isSelf)
                        <span class="text-xs text-on-surface-variant">Anda tidak dapat menurunkan peran akun Anda sendiri.</span>
                    @endif
                    @error('role')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-12 pt-2 border-t border-outline">
                <p class="text-xs text-on-surface-variant">
                    @if ($isEdit)
                        Kosongkan kolom password jika tidak ingin mengubah password pengguna ini.
                    @else
                        Password minimal 8 karakter.
                    @endif
                </p>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">
                        Password @if (! $isEdit)<span class="text-error">*</span>@endif
                    </span>
                    <input type="password"
                           name="password"
                           autocomplete="new-password"
                           @required(! $isEdit)
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    @error('password')
                        <span class="text-xs font-medium text-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="md:col-span-6">
                <label class="flex flex-col gap-1.5 w-full">
                    <span class="text-xs sm:text-sm font-semibold text-on-surface">
                        Konfirmasi Password @if (! $isEdit)<span class="text-error">*</span>@endif
                    </span>
                    <input type="password"
                           name="password_confirmation"
                           autocomplete="new-password"
                           @required(! $isEdit)
                           class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                </label>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-3 pt-5 border-t border-outline">
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors">
                Batal
            </a>

            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors">
                <x-icon name="save" class="w-4 h-4" />
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</span>
            </button>
        </div>
    </form>
</x-layouts.admin>
