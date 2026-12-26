<x-layouts.admin title="Kelola Info Hibah — Panel Admin LPPM" heading="Kelola Info Hibah">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant max-w-prose">
            Kelola seluruh program hibah penelitian dan pengabdian masyarakat. Status ditentukan otomatis dari tanggal buka &amp; tutup (WITA).
        </p>

        <a href="{{ route('admin.grants.create') }}"
           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors duration-150 shrink-0">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Hibah</span>
        </a>
    </div>

    {{-- Bar Pencarian & Filter --}}
    <section aria-label="Filter tabel hibah" class="bg-surface border border-outline rounded-xl p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.grants.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-12 lg:col-span-5 relative flex items-center">
                <span aria-hidden="true" class="absolute left-3.5 text-on-surface-variant pointer-events-none">
                    <x-icon name="search" class="w-4 h-4" />
                </span>
                <input type="search"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari judul hibah..."
                       aria-label="Cari judul hibah"
                       class="w-full min-h-[44px] pl-10 pr-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
            </div>

            <div class="sm:col-span-6 lg:col-span-2">
                <select name="category"
                        aria-label="Filter jenis hibah"
                        class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <option value="">Semua Jenis</option>
                    <option value="penelitian" @selected($category === 'penelitian')>Penelitian</option>
                    <option value="pengabdian" @selected($category === 'pengabdian')>Pengabdian</option>
                </select>
            </div>

            <div class="sm:col-span-6 lg:col-span-2">
                <select name="status"
                        aria-label="Filter status hibah"
                        class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="Belum Dibuka" @selected($status === 'Belum Dibuka')>Belum Dibuka</option>
                    <option value="Dibuka" @selected($status === 'Dibuka')>Dibuka</option>
                    <option value="Ditutup" @selected($status === 'Ditutup')>Ditutup</option>
                </select>
            </div>

            <div class="sm:col-span-12 lg:col-span-3 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors duration-150">
                    Filter
                </button>
                <a href="{{ route('admin.grants.index') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-sm font-semibold text-secondary hover:bg-surface-variant transition-colors duration-150">
                    Reset
                </a>
            </div>
        </form>
    </section>

    {{-- Tabel Info Hibah --}}
    <section class="bg-surface border border-outline rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px]">
                <thead class="bg-surface-variant border-b border-outline">
                    <tr>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant">Judul Hibah</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Jenis</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Pemberi Dana</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Dana Maks.</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Jadwal (WITA)</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Status</th>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($grants as $grant)
                        @php($statusLabel = $grant->status())
                        <tr class="hover:bg-surface-variant/50 transition-colors duration-150">
                            <td class="px-5 py-4">
                                <a href="{{ route('grants.show', $grant->slug) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="text-sm font-semibold text-on-surface hover:text-secondary transition-colors">
                                    {{ $grant->title }}
                                </a>
                            </td>
                            <td class="px-4 py-4">
                                <x-badge :variant="$grant->category">{{ ucfirst($grant->category) }}</x-badge>
                            </td>
                            <td class="px-4 py-4 text-sm text-on-surface-variant">{{ $grant->provider }}</td>
                            <td class="px-4 py-4 text-sm text-on-surface tabular-nums">
                                {{ $grant->maxFundingFormatted() ?? '—' }}
                            </td>
                            <td class="px-4 py-4 text-[13px] text-on-surface-variant tabular-nums whitespace-nowrap">
                                {{ $grant->openDateFormatted() }} – {{ $grant->closeDateFormatted() }}
                            </td>
                            <td class="px-4 py-4">
                                <x-badge :variant="$statusLabel">{{ $statusLabel }}</x-badge>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.grants.edit', $grant) }}"
                                       class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg border border-outline-strong text-xs font-semibold text-secondary hover:bg-surface-variant transition-colors">
                                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                                        <span>Ubah</span>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.grants.destroy', $grant) }}"
                                          onsubmit="return confirm('Hapus info hibah ini?');">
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
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-on-surface-variant">
                                Belum ada data info hibah yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($grants->hasPages())
            <div class="px-5 py-4 border-t border-outline">
                <x-pagination :paginator="$grants" />
            </div>
        @endif
    </section>
</x-layouts.admin>
