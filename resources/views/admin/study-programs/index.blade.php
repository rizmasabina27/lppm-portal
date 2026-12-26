<x-layouts.admin title="Kelola Program Studi — Panel Admin LPPM" heading="Program Studi">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant max-w-prose">
            Ditampilkan pada halaman beranda publik (tanpa halaman detail publik).
        </p>

        <a href="{{ route('admin.study-programs.create') }}"
           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors shrink-0">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Program Studi</span>
        </a>
    </div>

    <section class="bg-surface border border-outline rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[680px]">
                <thead class="bg-surface-variant border-b border-outline">
                    <tr>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant">Nama Program Studi</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Slug</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Jenjang</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Deskripsi Singkat</th>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($studyPrograms as $prodi)
                        <tr class="hover:bg-surface-variant/50 transition-colors">
                            <td class="px-5 py-4 text-sm font-semibold text-on-surface">{{ $prodi->name }}</td>
                            <td class="px-4 py-4 text-[13px] text-on-surface-variant">{{ $prodi->slug }}</td>
                            <td class="px-4 py-4">
                                <x-badge variant="level">{{ $prodi->level }}</x-badge>
                            </td>
                            <td class="px-4 py-4 text-sm text-on-surface-variant max-w-xs">
                                {{ \Illuminate\Support\Str::limit($prodi->description ?? '—', 80) }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.study-programs.edit', $prodi) }}"
                                       class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg border border-outline-strong text-xs font-semibold text-secondary hover:bg-surface-variant transition-colors">
                                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                                        <span>Ubah</span>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.study-programs.destroy', $prodi) }}"
                                          onsubmit="return confirm('Hapus program studi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg border border-outline-strong text-xs font-semibold text-error hover:bg-error-container transition-colors">
                                            <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-on-surface-variant">
                                Belum ada data program studi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($studyPrograms->hasPages())
            <div class="px-5 py-4 border-t border-outline">
                <x-pagination :paginator="$studyPrograms" />
            </div>
        @endif
    </section>
</x-layouts.admin>
