<x-layouts.admin title="Kelola Fasilitas — Panel Admin LPPM" heading="Fasilitas">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant max-w-prose">
            Sarana riset dan pengabdian yang tampil pada halaman beranda publik (tanpa halaman detail).
        </p>

        <a href="{{ route('admin.facilities.create') }}"
           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors shrink-0">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Fasilitas</span>
        </a>
    </div>

    <section class="bg-surface border border-outline rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[640px]">
                <thead class="bg-surface-variant border-b border-outline">
                    <tr>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant">Fasilitas</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Deskripsi Singkat</th>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($facilities as $facility)
                        <tr class="hover:bg-surface-variant/50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($facility->imageUrl())
                                        <img src="{{ $facility->imageUrl() }}"
                                             alt="{{ $facility->name }}"
                                             class="w-12 h-9 rounded object-cover border border-outline shrink-0">
                                    @else
                                        <div class="w-12 h-9 rounded bg-surface-variant border border-outline flex items-center justify-center text-on-surface-variant shrink-0">
                                            <x-icon name="building" class="w-4 h-4" />
                                        </div>
                                    @endif
                                    <span class="text-sm font-semibold text-on-surface">{{ $facility->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-on-surface-variant max-w-md">
                                {{ \Illuminate\Support\Str::limit($facility->description ?? '—', 100) }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}"
                                       class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg border border-outline-strong text-xs font-semibold text-secondary hover:bg-surface-variant transition-colors">
                                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                                        <span>Ubah</span>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.facilities.destroy', $facility) }}"
                                          onsubmit="return confirm('Hapus fasilitas ini?');">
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
                            <td colspan="3" class="px-6 py-10 text-center text-sm text-on-surface-variant">
                                Belum ada data fasilitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($facilities->hasPages())
            <div class="px-5 py-4 border-t border-outline">
                <x-pagination :paginator="$facilities" />
            </div>
        @endif
    </section>
</x-layouts.admin>
