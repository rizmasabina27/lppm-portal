<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak — Portal LPPM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-sans antialiased">
    <main class="min-h-screen flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-[480px] bg-surface border border-outline rounded-2xl p-6 sm:p-10 shadow-sm text-center flex flex-col items-center gap-5">
            <div class="w-16 h-16 rounded-full bg-error-container text-on-error-container flex items-center justify-center">
                <x-icon name="shield-alert" class="w-8 h-8" />
            </div>

            <div class="flex flex-col gap-2">
                <p class="text-4xl font-bold text-error tracking-tight">403</p>
                <h1 class="text-xl sm:text-2xl font-bold text-on-surface">Akses Tidak Diizinkan</h1>
                <p class="text-sm leading-relaxed text-on-surface-variant">
                    Anda tidak memiliki izin untuk membuka halaman ini. Hubungi Admin LPPM jika Anda memerlukan akses.
                </p>
            </div>

            <div class="w-full flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3 pt-2">
                @if (auth()->check())
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary transition-colors duration-150">
                        Kembali ke Dashboard
                    </a>
                @endif
                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-lg bg-surface border border-outline-strong text-primary text-sm font-semibold hover:bg-surface-variant transition-colors duration-150">
                    Ke Beranda Portal
                </a>
            </div>
        </div>
    </main>
</body>
</html>
