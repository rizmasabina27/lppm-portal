<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal LPPM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center p-4 sm:p-8">
        <div class="w-full max-w-[960px] bg-surface border border-outline rounded-2xl shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12">
            {{-- Panel Kiri: Identitas Akademik LPPM --}}
            <aside class="md:col-span-5 bg-primary text-on-primary p-6 sm:p-10 lg:p-12 flex flex-col justify-between gap-8 border-b md:border-b-0 md:border-r border-accent">
                <div class="flex flex-col gap-5">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-lg bg-secondary text-on-primary flex items-center justify-center border border-accent shrink-0">
                            <x-icon name="graduation-cap" class="w-6 h-6 text-accent" />
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-bold text-on-primary leading-tight">LPPM</span>
                            <span class="text-xs font-semibold text-white/80 leading-tight">Portal Pengelola Konten</span>
                        </div>
                    </div>

                    <div class="h-1 w-12 bg-accent rounded-full"></div>

                    <h1 class="text-xl sm:text-2xl font-bold text-on-primary leading-snug text-balance">
                        Panel Pengelola Konten (Admin &amp; Editor)
                    </h1>

                    <p class="text-sm leading-[22px] text-white/85 text-pretty">
                        Masuk menggunakan akun resmi yang terdaftar untuk mengelola berita, pengumuman, info hibah penelitian dan pengabdian, serta pengaturan profil LPPM.
                    </p>
                </div>

                <div class="pt-5 border-t border-white/20">
                    <p class="text-[13px] text-white/75">Acuan waktu sistem: Asia/Makassar (WITA)</p>
                </div>
            </aside>

            {{-- Panel Kanan: Form Login (tanpa pendaftaran publik) --}}
            <main class="md:col-span-7 p-6 sm:p-10 lg:p-12 flex flex-col justify-center gap-6">
                <div class="flex flex-col gap-1.5">
                    <h2 class="text-2xl font-bold text-on-surface tracking-tight">Masuk ke Panel Admin</h2>
                    <p class="text-sm text-on-surface-variant">Masukkan email institusi dan password Anda.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="rounded-lg bg-error-container border border-error/20 px-4 py-3 text-sm text-on-error-container">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-5" novalidate>
                    @csrf

                    <label class="flex flex-col gap-1.5 w-full">
                        <span class="text-xs sm:text-sm font-semibold text-on-surface">Email</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="absolute left-3.5 text-on-surface-variant pointer-events-none">
                                <x-icon name="mail" class="w-4 h-4" />
                            </span>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="admin@lppm.ac.id"
                                   inputmode="email"
                                   autocomplete="email"
                                   required
                                   class="w-full min-h-[44px] pl-10 pr-4 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                        </div>
                        @error('email')
                            <span class="text-xs font-medium text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <div x-data="{ show: false }" class="flex flex-col gap-1.5 w-full">
                        <label for="login-password" class="text-xs sm:text-sm font-semibold text-on-surface">Password</label>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="absolute left-3.5 text-on-surface-variant pointer-events-none">
                                <x-icon name="lock" class="w-4 h-4" />
                            </span>
                            <input id="login-password"
                                   :type="show ? 'text' : 'password'"
                                   type="password"
                                   name="password"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required
                                   class="w-full min-h-[44px] pl-10 pr-12 py-2 rounded-lg bg-surface border border-outline-strong text-sm text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring-2 focus:ring-secondary/20 focus:outline-none">
                            <button type="button"
                                    @click="show = !show"
                                    :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'"
                                    class="absolute right-2 inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                                <x-icon name="eye" class="w-4 h-4" x-show="!show" />
                                <x-icon name="eye-off" class="w-4 h-4" x-show="show" x-cloak />
                            </button>
                        </div>
                        @error('password')
                            <span class="text-xs font-medium text-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <label class="inline-flex items-center gap-2 cursor-pointer min-h-[44px]">
                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   @checked(old('remember'))
                                   class="w-4 h-4 rounded border-outline-strong text-primary focus:ring-secondary">
                            <span class="text-sm text-on-surface">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-6 py-2.5 rounded-lg bg-primary text-on-primary text-sm font-semibold hover:bg-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 transition-colors duration-150">
                        <span>Masuk</span>
                        <x-icon name="arrow-right" class="w-4 h-4" />
                    </button>
                </form>

                <div class="pt-4 border-t border-outline">
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-secondary hover:text-primary transition-colors duration-150">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        <span>Kembali ke Beranda Portal</span>
                    </a>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
