@php
    $pageHeading = match ($type) {
        'berita' => 'Kelola Berita',
        'pengumuman' => 'Kelola Pengumuman',
        default => 'Kelola Berita & Pengumuman',
    };
    $createParams = $type !== '' ? ['type' => $type] : [];
@endphp

<x-layouts.admin :title="$pageHeading . ' — Panel Admin LPPM'" :heading="$pageHeading">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-on-surface-variant max-w-prose">
            Kelola berita dan pengumuman Portal LPPM. Konten tanpa tanggal terbit otomatis tersimpan sebagai draf.
        </p>

        <a href="{{ route('admin.posts.create', $createParams) }}"
           class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors duration-150 shrink-0">
            <x-icon name="plus" class="w-4 h-4" />
            <span>{{ $type === 'pengumuman' ? 'Tambah Pengumuman' : ($type === 'berita' ? 'Tambah Berita' : 'Tambah Konten') }}</span>
        </a>
    </div>

    <section class="bg-surface border border-outline rounded-xl p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.posts.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-6 lg:col-span-6 relative flex items-center">
                <span aria-hidden="true" class="absolute left-3.5 text-on-surface-variant pointer-events-none">
                    <x-icon name="search" class="w-4 h-4" />
                </span>
                <input type="search"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari judul berita/pengumuman..."
                       aria-label="Cari judul konten"
                       class="w-full min-h-[44px] pl-10 pr-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
            </div>

            <div class="sm:col-span-6 lg:col-span-3">
                <select name="type"
                        aria-label="Filter tipe konten"
                        class="w-full min-h-[44px] px-3 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                    <option value="">Semua Tipe</option>
                    <option value="berita" @selected($type === 'berita')>Berita</option>
                    <option value="pengumuman" @selected($type === 'pengumuman')>Pengumuman</option>
                </select>
            </div>

            <div class="sm:col-span-12 lg:col-span-3 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.posts.index') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-sm font-semibold text-secondary hover:bg-surface-variant transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section class="bg-surface border border-outline rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[760px]">
                <thead class="bg-surface-variant border-b border-outline">
                    <tr>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant">Konten</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Tipe</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Status</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Penulis</th>
                        <th class="px-4 py-3.5 text-xs font-semibold text-on-surface-variant">Tanggal Terbit (WITA)</th>
                        <th class="px-5 py-3.5 text-xs font-semibold text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline">
                    @forelse ($posts as $post)
                        @php
                            $statusLabel = $post->statusLabel();
                            $badgeVariant = match ($statusLabel) {
                                'Terbit' => 'open',
                                'Terjadwal' => 'upcoming',
                                default => 'closed',
                            };
                        @endphp
                        <tr class="hover:bg-surface-variant/50 transition-colors duration-150">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($post->imageUrl())
                                        <img src="{{ $post->imageUrl() }}"
                                             alt="{{ $post->title }}"
                                             class="w-12 h-9 rounded object-cover border border-outline shrink-0">
                                    @else
                                        <div class="w-12 h-9 rounded bg-surface-variant border border-outline flex items-center justify-center text-on-surface-variant shrink-0">
                                            <x-icon :name="$post->type === 'pengumuman' ? 'megaphone' : 'newspaper'" class="w-4 h-4" />
                                        </div>
                                    @endif
                                    <span class="text-sm font-semibold text-on-surface">{{ $post->title }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <x-badge :variant="$post->type === 'pengumuman' ? 'research' : 'level'">
                                    {{ ucfirst($post->type) }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-4">
                                <x-badge :variant="$badgeVariant">{{ $statusLabel }}</x-badge>
                            </td>
                            <td class="px-4 py-4 text-sm text-on-surface-variant">{{ $post->authorName() }}</td>
                            <td class="px-4 py-4 text-[13px] text-on-surface-variant tabular-nums whitespace-nowrap">
                                {{ $post->publishedDateTimeFormatted() ?? '—' }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.posts.edit', $post) }}"
                                       class="inline-flex items-center gap-1 min-h-[36px] px-3 rounded-lg border border-outline-strong text-xs font-semibold text-secondary hover:bg-surface-variant transition-colors">
                                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                                        <span>Ubah</span>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.posts.destroy', $post) }}"
                                          onsubmit="return confirm('Hapus konten ini?');">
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
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-on-surface-variant">
                                Belum ada berita atau pengumuman yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->hasPages())
            <div class="px-5 py-4 border-t border-outline">
                <x-pagination :paginator="$posts" />
            </div>
        @endif
    </section>
</x-layouts.admin>
