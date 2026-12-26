@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Info Hibah', 'url' => route('grants.index'), 'active' => request()->routeIs('grants.*')],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Pengumuman', 'url' => route('announcements.index'), 'active' => request()->routeIs('announcements.*')],
    ];
    $loginUrl = Route::has('login') ? route('login') : '#';
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false" class="sticky top-0 z-30 bg-surface border-b border-outline w-full">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-16 lg:h-[72px] flex items-center justify-between gap-4 lg:gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-lg shrink-0">
            <div class="w-10 h-10 rounded-lg bg-primary text-on-primary flex items-center justify-center border border-accent shrink-0">
                <x-icon name="graduation-cap" class="w-5 h-5 text-accent" />
            </div>
            <div class="flex flex-col">
                <span class="text-base font-bold text-primary leading-tight">LPPM</span>
                <span class="text-xs font-semibold text-on-surface-variant leading-tight">Portal Akademik</span>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-8">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @if ($item['active']) aria-current="page" @endif
                   @class([
                       'text-sm font-semibold py-1 transition-colors duration-150',
                       'text-secondary border-b-2 border-accent' => $item['active'],
                       'text-on-surface-variant hover:text-secondary' => ! $item['active'],
                   ])>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden lg:flex items-center">
            <a href="{{ $loginUrl }}"
               class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
                <x-icon name="log-in" class="w-4 h-4" />
                <span>Masuk Admin</span>
            </a>
        </div>

        {{-- Mobile Hamburger Button --}}
        <button type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav-drawer"
                :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                class="lg:hidden inline-flex items-center justify-center w-[44px] h-[44px] rounded-lg bg-surface border border-outline text-primary hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150 shrink-0">
            <x-icon name="menu" class="w-5 h-5" x-show="!open" />
            <x-icon name="x" class="w-5 h-5" x-show="open" x-cloak />
        </button>
    </div>

    {{-- Mobile Drawer --}}
    <div id="mobile-nav-drawer"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden bg-surface border-t border-outline px-4 py-5 flex flex-col gap-4 shadow-md">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Menu Navigasi</span>
            <button type="button"
                    @click="open = false"
                    aria-label="Tutup menu navigasi"
                    class="inline-flex items-center justify-center w-[44px] h-[44px] rounded-lg bg-surface border border-outline text-on-surface hover:bg-surface-variant">
                <x-icon name="x" class="w-5 h-5" />
            </button>
        </div>

        <nav aria-label="Navigasi utama mobile" class="flex flex-col gap-1">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @click="open = false"
                   @if ($item['active']) aria-current="page" @endif
                   @class([
                       'min-h-[44px] px-4 flex items-center rounded-lg text-sm font-semibold transition-colors duration-150',
                       'bg-surface-variant text-secondary border-l-4 border-accent' => $item['active'],
                       'text-on-surface hover:bg-surface-variant' => ! $item['active'],
                   ])>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <a href="{{ $loginUrl }}"
           @click="open = false"
           class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-150">
            <x-icon name="log-in" class="w-4 h-4" />
            <span>Masuk Admin</span>
        </a>
    </div>
</header>
