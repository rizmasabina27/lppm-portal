<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

## Aturan Proyek Portal LPPM

Aturan berikut melengkapi panduan di atas dan mengacu pada `docs/PRD.md`.

### Stack & Lingkungan
- **Framework & frontend:** Laravel 13, Blade, Tailwind CSS 4, Alpine.js 3.
- **Database:** MySQL untuk lokal, SQLite untuk automated testing, dan PostgreSQL (Supabase) untuk produksi.
- **Deployment online:** Vercel (migrasi tabel bawaan Laravel seperti `sessions`, `cache`, dan `jobs` wajib ikut dijalankan bila memakai driver `database`).
- **Penyimpanan file:** disk `public` (`storage:link`) saat lokal dan Supabase Storage saat online.
- **Zona waktu aplikasi:** `Asia/Makassar` (WITA).

### Konvensi Laravel
- Gunakan struktur dan konvensi standar Laravel (MVC, Eloquent, Form Request/validasi terstruktur, named routes, middleware/policy otorisasi, dan seeder untuk akun Admin/Editor awal tanpa pendaftaran publik).
- Buat migrasi dan query portabel lintas SQLite, MySQL, dan PostgreSQL (hindari kolom `ENUM` dan sintaks tanggal spesifik satu DBMS). Gunakan `string` dengan validasi aplikasi untuk kolom seperti `users.role`, `posts.type`, dan `grants.category`.
- Buat `slug` unik secara otomatis dari judul/nama dan tambahkan akhiran unik bila terjadi duplikasi (`posts`, `grants`, `study_programs`).
- Gunakan paginasi pada daftar berita, pengumuman, dan hibah, serta pertahankan query pencarian/filter saat berpindah halaman (`withQueryString()`).
- Tampilkan konten teks (`content`, `description`, `requirements`) sebagai plain text ter-escape melalui Blade (`{{ }}`) untuk mencegah XSS.
- Jaga agar `study_programs` dan `facilities` hanya tampil di beranda tanpa halaman detail publik.
- Pastikan tampilan responsif dan rapi pada lebar **360 px** dan **1366 px**.

### Validasi Server & Aturan Bisnis
- Seluruh input wajib divalidasi di server (bukan hanya di sisi klien).
- **Hibah (`grants`):**
  - Status dihitung berdasarkan zona waktu `Asia/Makassar`: **dibuka** jika `open_date <= hari ini <= close_date` (inklusif), selain itu **ditutup** (termasuk yang belum mulai, dengan keterangan jadwal mulai di UI).
  - `close_date` wajib `after_or_equal:open_date` baik saat tambah maupun ubah data.
  - `document_url` bersifat opsional dan hanya boleh berupa URL `http`/`https` (tanpa unggah PDF).
  - `max_funding` disimpan sebagai `unsignedBigInteger` opsional (satuan Rupiah).
- **Unggahan gambar (`posts.image`, `facilities.image`):** validasi format (`jpg`, `jpeg`, `png`, `webp`) dan batas ukuran file di server.
- **Hak akses:** tamu diarahkan ke login pada seluruh halaman admin; Editor boleh mengelola (termasuk mengubah/menghapus) seluruh berita, pengumuman, dan hibah termasuk milik pengguna lain, tetapi ditolak (`403`) pada `study_programs`, `facilities`, Profil / Pengaturan (`settings`), dan manajemen pengguna; role tidak valid atau tidak berwenang ditolak (`403`).
- **Manajemen pengguna:** `password` opsional saat ubah data; Admin tidak boleh menghapus atau menurunkan `role` akunnya sendiri.

### Keamanan & Repositori
- **Jangan pernah commit `.env`, API key, password, atau kredensial lain ke Git.**
- Nonaktifkan Data API Supabase pada lingkungan online.
- Pastikan setiap perubahan penting disertai feature test relevan (mengacu pada minimal 8 skenario wajib di `docs/PRD.md`).
