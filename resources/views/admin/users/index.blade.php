<x-layouts.admin title="Manajemen Pengguna — Panel Admin LPPM" heading="Manajemen Pengguna">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant max-w-prose">
            Kelola akun Admin dan Editor Portal LPPM. Anda tidak dapat menghapus atau menurunkan peran akun Anda sendiri.
        </p>

        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors shrink-0">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <section class="bg-surface border border-outline rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[640px]">
                <thead class="bg-surface-variant border-b border-outline">
                    <tr>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant">Nama</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Email</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Peran</th>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($users as $managedUser)
                        @php($isSelf = $managedUser->id === auth()->id())
                        <tr class="hover:bg-surface-variant/50 transition-colors">
                            <td class="px-5 py-4 text-sm font-semibold text-on-surface">
                                {{ $managedUser->name }}
                                @if ($isSelf)
                                    <span class="ml-1.5 text-xs font-normal text-on-surface-variant">(Anda)</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-sm text-on-surface-variant">{{ $managedUser->email }}</td>
                            <td class="px-4 py-4">
                                <span @class([
                                    'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold',
                                    'bg-primary text-on-primary' => $managedUser->isAdmin(),
                                    'bg-tag-research text-on-tag-research' => ! $managedUser->isAdmin(),
                                ])>
                                    {{ $managedUser->roleLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $managedUser) }}"
                                       class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg border border-outline-strong text-xs font-semibold text-secondary hover:bg-surface-variant transition-colors">
                                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                                        <span>Ubah</span>
                                    </a>

                                    @if ($isSelf)
                                        <button type="button"
                                                disabled
                                                title="Tidak dapat menghapus akun sendiri"
                                                class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg border border-outline text-xs font-semibold text-on-surface-variant opacity-50 cursor-not-allowed">
                                            <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    @else
                                        <form method="POST"
                                              action="{{ route('admin.users.destroy', $managedUser) }}"
                                              onsubmit="return confirm('Hapus akun pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg border border-outline-strong text-xs font-semibold text-error hover:bg-error-container transition-colors">
                                                <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-on-surface-variant">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-5 py-4 border-t border-outline">
                <x-pagination :paginator="$users" />
            </div>
        @endif
    </section>
</x-layouts.admin>
