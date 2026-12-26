@props([
    'title' => 'Panel Admin — Portal LPPM',
    'heading' => 'Dashboard',
])

@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;
    $currentType = request()->query('type');

    $mainLinks = [
        [
            'label' => 'Dashboard',
            'url' => route('admin.dashboard'),
            'icon' => 'layout-dashboard',
            'active' => request()->routeIs('admin.dashboard'),
        ],
        [
            'label' => 'Berita',
            'url' => route('admin.posts.index', ['type' => 'berita']),
            'icon' => 'newspaper',
            'active' => request()->routeIs('admin.posts.*') && $currentType === 'berita',
        ],
        [
            'label' => 'Pengumuman',
            'url' => route('admin.posts.index', ['type' => 'pengumuman']),
            'icon' => 'megaphone',
            'active' => request()->routeIs('admin.posts.*') && $currentType === 'pengumuman',
        ],
        [
            'label' => 'Info Hibah',
            'url' => route('admin.grants.index'),
            'icon' => 'award',
            'active' => request()->routeIs('admin.grants.*'),
        ],
    ];

    $adminOnlyLinks = [
        [
            'label' => 'Program Studi',
            'url' => route('admin.study-programs.index'),
            'icon' => 'book-open',
            'active' => request()->routeIs('admin.study-programs.*'),
        ],
        [
            'label' => 'Fasilitas',
            'url' => route('admin.facilities.index'),
            'icon' => 'building',
            'active' => request()->routeIs('admin.facilities.*'),
        ],
        [
            'label' => 'Profil / Pengaturan',
            'url' => route('admin.settings.edit'),
            'icon' => 'settings',
            'active' => request()->routeIs('admin.settings.*'),
        ],
        [
            'label' => 'Pengguna',
            'url' => route('admin.users.index'),
            'icon' => 'users',
            'active' => request()->routeIs('admin.users.*'),
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-sans antialiased overflow-x-hidden">
    <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen flex w-full overflow-x-hidden">
        {{-- Mobile Sidebar Overlay --}}
        <div x-show="sidebarOpen"
             x-cloak
             @click="sidebarOpen = false"
             x-transition.opacity.duration.150ms
             class="fixed inset-0 z-40 bg-black/40 lg:hidden"
             aria-hidden="true"></div>

        {{-- Sidebar Kiri (Tetap 250px di Desktop, Drawer Geser di Mobile) --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:sticky top-0 left-0 z-50 lg:z-20 w-[250px] shrink-0 bg-primary text-on-primary h-screen flex flex-col justify-between border-r border-accent transition-transform duration-200 ease-out overflow-y-auto">
            <div class="flex flex-col">
                <div class="h-16 lg:h-[72px] px-5 flex items-center justify-between gap-2 border-b border-white/15 shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-lg bg-secondary text-on-primary flex items-center justify-center border border-accent shrink-0">
                            <x-icon name="graduation-cap" class="w-5 h-5 text-accent" />
                        </div>
                        <div class="flex flex-col">
                            <span class="text-base font-bold text-on-primary leading-tight">LPPM</span>
                            <span class="text-xs font-semibold text-white/75 leading-tight">Panel Admin</span>
                        </div>
                    </a>
                    <button type="button"
                            @click="sidebarOpen = false"
                            aria-label="Tutup menu admin"
                            class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg text-white/80 hover:bg-white/10 hover:text-white">
                        <x-icon name="x" class="w-5 h-5" />
                    </button>
                </div>

                <nav aria-label="Navigasi panel admin" class="p-4 flex flex-col gap-1">
                    @foreach ($mainLinks as $link)
                        <a href="{{ $link['url'] }}"
                           @click="sidebarOpen = false"
                           @if ($link['active']) aria-current="page" @endif
                           @class([
                               'min-h-[44px] px-3.5 rounded-lg flex items-center gap-2.5 text-sm font-semibold transition-colors duration-150',
                               'bg-secondary text-on-secondary border-l-2 border-accent' => $link['active'],
                               'text-white/85 hover:bg-secondary/60 hover:text-white' => ! $link['active'],
                           ])>
                            <x-icon :name="$link['icon']" @class(['w-4 h-4 shrink-0', 'text-accent' => $link['active']]) />
                            <span>{{ $link['label'] }}</span>
                        </a>
                    @endforeach

                    @if ($isAdmin)
                        <div class="pt-4 pb-1 px-3.5 border-t border-white/15 mt-2">
                            <span class="text-[11px] font-semibold text-accent uppercase tracking-wider">Khusus Admin</span>
                        </div>

                        @foreach ($adminOnlyLinks as $link)
                            <a href="{{ $link['url'] }}"
                               @click="sidebarOpen = false"
                               @if ($link['active']) aria-current="page" @endif
                               @class([
                                   'min-h-[44px] px-3.5 rounded-lg flex items-center gap-2.5 text-sm font-semibold transition-colors duration-150',
                                   'bg-secondary text-on-secondary border-l-2 border-accent' => $link['active'],
                                   'text-white/85 hover:bg-secondary/60 hover:text-white' => ! $link['active'],
                               ])>
                                <x-icon :name="$link['icon']" @class(['w-4 h-4 shrink-0', 'text-accent' => $link['active']]) />
                                <span>{{ $link['label'] }}</span>
                            </a>
                        @endforeach
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-white/15">
                <p class="text-xs text-white/75">Zona Waktu: Asia/Makassar (WITA)</p>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-10 h-16 lg:h-[72px] bg-surface border-b border-outline px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            @click="sidebarOpen = true"
                            aria-label="Buka menu admin"
                            class="lg:hidden inline-flex items-center justify-center w-[44px] h-[44px] rounded-lg border border-outline bg-surface text-primary hover:bg-surface-variant shrink-0">
                        <x-icon name="menu" class="w-5 h-5" />
                    </button>
                    <h1 class="text-lg sm:text-xl font-bold text-on-surface truncate">{{ $heading }}</h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <div class="hidden md:flex items-center gap-2">
                        <span class="text-sm font-semibold text-on-surface truncate max-w-[180px]">{{ $user?->name }}</span>
                        <span role="status" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-primary/10 text-primary border border-primary/20">
                            {{ $user?->roleLabel() }}
                        </span>
                    </div>

                    <a href="{{ route('home') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 min-h-[44px] px-3 rounded-lg text-sm font-semibold text-secondary hover:bg-surface-variant transition-colors duration-150">
                        <x-icon name="external-link" class="w-4 h-4" />
                        <span>Lihat Situs</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 min-h-[44px] px-3 sm:px-4 rounded-lg border border-outline-strong text-sm font-semibold text-on-surface hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                            <x-icon name="log-out" class="w-4 h-4" />
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-6 max-w-[1200px] w-full">
                @if (session('success'))
                    <div role="status" class="rounded-lg bg-status-open border border-on-status-open/20 px-4 py-3 text-sm font-medium text-on-status-open flex items-center gap-2">
                        <x-icon name="check-circle-2" class="w-4 h-4 shrink-0" />
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="rounded-lg bg-error-container border border-error/20 px-4 py-3 text-sm font-medium text-on-error-container flex items-center gap-2">
                        <x-icon name="shield-alert" class="w-4 h-4 shrink-0" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
