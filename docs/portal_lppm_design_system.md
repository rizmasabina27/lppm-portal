---
name: "Portal LPPM — Sistem Desain Akademik"
description: "Sistem desain web modern bergaya akademik dan institusional untuk Portal LPPM perguruan tinggi di Indonesia."
---

# Sistem Desain Portal LPPM

## Overview

Portal LPPM (Lembaga Penelitian dan Pengabdian kepada Masyarakat) dirancang dengan gaya **Corporate / Modern Academic**: bersih, tepercaya, rapi, dan formal tanpa terasa kaku. Ruang putih yang lega, hierarki tipografi yang tegas, serta palet Biru Akademik (`#0F2B46`), Biru Riset (`#1D5B8E`), dan aksen Emas Akademik (`#C89B3C`) membangun kredibilitas institusi riset perguruan tinggi di Indonesia. Seluruh antarmuka menggunakan Bahasa Indonesia dengan standar responsif untuk **Mobile 360px** dan **Desktop 1366px**.

## Colors

Palet warna berakar pada identitas institusional perguruan tinggi dengan kontras tinggi (WCAG AA) pada latar terang `#F8FAFC` maupun permukaan gelap `#0F2B46`. Warna tidak pernah menjadi satu-satunya penanda status—selalu pasangkan dengan label teks atau ikon.

- **Primary (`#0F2B46`):** Biru Akademik / Navy untuk header, footer, tombol utama, dan sidebar admin.
- **Secondary (`#1D5B8E`):** Biru Riset untuk tautan aktif, hover, dan ikon sorotan.
- **Accent (`#C89B3C`):** Emas Akademik untuk garis aksen tipis, penanda kategori, dan sorotan penting.
- **Status & Tag:** Pasangan warna latar dan teks khusus untuk status hibah (`Belum Dibuka`, `Dibuka`, `Ditutup`), tag jenis (`Penelitian`, `Pengabdian`), serta aksi berbahaya / error `403`.

```yaml
colors:
  primary: "#0F2B46"
  on-primary: "#FFFFFF"
  secondary: "#1D5B8E"
  on-secondary: "#FFFFFF"
  accent: "#C89B3C"
  on-accent: "#0F172A"
  background: "#F8FAFC"
  on-background: "#0F172A"
  surface: "#FFFFFF"
  on-surface: "#0F172A"
  surface-variant: "#F1F5F9"
  on-surface-variant: "#475569"
  outline: "#E2E8F0"
  outline-strong: "#CBD5E1"
  status-open: "#DCFCE7"
  on-status-open: "#15803D"
  status-closed: "#F1F5F9"
  on-status-closed: "#475569"
  status-upcoming: "#FEF3C7"
  on-status-upcoming: "#B45309"
  tag-research: "#E0F2FE"
  on-tag-research: "#1D5B8E"
  tag-community: "#CCFBF1"
  on-tag-community: "#0F766E"
  error: "#B91C1C"
  on-error: "#FFFFFF"
  error-container: "#FEE2E2"
  on-error-container: "#B91C1C"
```

## Typography

Tipografi menggunakan **Plus Jakarta Sans** untuk seluruh elemen UI, navigasi, judul, dan isi konten dengan bobot tebal pada judul untuk hierarki ukuran yang tegas dan mudah dibaca di desktop maupun mobile. Ikon menggunakan gaya garis tipis (outline icons).

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.015em
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.01em
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.01em
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.01em
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.03em
```

## Layout & Spacing

Tata letak menggunakan **Fluid Grid** 1 kolom pada **Mobile 360px** (tanpa overflow horizontal, menu menjadi drawer, target sentuh tombol minimal `44px`) dan **Fixed-Max-Width Grid** (`max-width: 1200px` terpusat) dengan grid kartu 3 kolom pada **Desktop 1366px** untuk halaman publik. Panel admin menggunakan sidebar kiri tetap (`240px–260px`) pada desktop dan drawer geser pada mobile. Skala spasi berbasis kelipatan `8px` (`4px` setengah langkah).

```yaml
spacing:
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
  3xl: 64px
```

## Elevation & Depth

Hierarki visual mengandalkan **Low-contrast outlines** (`1px solid #E2E8F0`) di atas permukaan putih `#FFFFFF` dengan latar halaman `#F8FAFC`, dipadukan dengan bayangan sangat ringan (`0 1px 2px rgba(15, 23, 42, 0.04)`) untuk menjaga kesan bersih, terstruktur, dan formal.

## Shapes

Sudut kartu, tombol, dan input membulat sedang (`8px–12px`) agar terasa modern namun tetap institusional. Badge status dan tag kategori menggunakan sudut penuh (`9999px`).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat dan tenang. Umpan balik hover dan fokus berlangsung dalam `150ms`, sedangkan kemunculan drawer atau modal menggunakan perlambatan `220ms` agar perpindahan konteks terasa mulus. Selalu hormati `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

Seluruh salinan antarmuka menggunakan **Bahasa Indonesia** yang baku, lugas, dan informatif. Gunakan format tanggal dan waktu **WITA (Asia/Makassar)** serta format mata uang Rupiah (`Rp 50.000.000`). Label tombol menggunakan frasa kata kerja yang jelas (misalnya *"Lihat Info Hibah"*, *"Simpan Perubahan"*, *"Masuk Admin"*). Pesan kosong dan error harus menyebutkan langkah berikutnya dengan sopan.

---

# Prompt Desain Portal LPPM (Google Stitch)

Dokumen ini berisi prompt siap pakai untuk **Google Stitch** berdasarkan `docs/PRD.md`. Gunakan **Prompt Utama (Sistem Desain)** terlebih dahulu untuk menjaga konsistensi visual, lalu salin prompt per halaman sesuai kebutuhan.

---

## 1. Sistem Desain & Panduan Visual (Acuan Semua Layar)

```text
Rancang antarmuka web modern bergaya akademik dan institusional untuk "Portal LPPM" (Lembaga Penelitian dan Pengabdian kepada Masyarakat) perguruan tinggi di Indonesia. Bahasa antarmuka seluruhnya Bahasa Indonesia.

Gaya visual:
- Akademik, bersih, tepercaya, rapi, dan formal tanpa terasa kaku.
- Ruang putih lega, sudut kartu membulat sedang (8px–12px), border halus 1px, bayangan sangat ringan.
- Ikon garis tipis (outline icons, gaya Lucide/Heroicons).
- Tipografi jelas dan mudah dibaca: "Plus Jakarta Sans" (atau "Inter") untuk UI, navigasi, dan isi; bobot tebal untuk judul dengan hierarki ukuran yang tegas.

Palet warna:
- Primary (Biru Akademik / Navy): #0F2B46 (header/footer, tombol utama, sidebar admin)
- Secondary (Biru Riset): #1D5B8E (tautan aktif, hover, ikon sorotan)
- Accent (Emas Akademik): #C89B3C (garis aksen tipis, penanda kategori/sorotan penting)
- Latar halaman: #F8FAFC
- Permukaan kartu/tabel: #FFFFFF
- Border halus: #E2E8F0
- Teks utama: #0F172A
- Teks sekunder/meta: #475569
- Status Hibah Dibuka: teks #15803D, latar #DCFCE7
- Status Hibah Ditutup: teks #475569, latar #F1F5F9
- Status Hibah Belum Dibuka: teks #B45309, latar #FEF3C7
- Tag Penelitian: teks #1D5B8E, latar #E0F2FE
- Tag Pengabdian: teks #0F766E, latar #CCFBF1
- Aksi berbahaya / error / 403: teks #B91C1C, latar #FEE2E2

Standar responsif wajib (buat dua variasi viewport):
- Mobile 360 px: satu kolom penuh, tanpa scroll horizontal halaman, menu publik menjadi tombol hamburger (drawer), sidebar admin menjadi drawer geser, target sentuh tombol minimal 44 px, tabel admin berubah menjadi daftar kartu ringkas atau wrapper scroll horizontal yang rapi.
- Desktop 1366 px: lebar konten utama maksimal 1200 px (terpusat) untuk publik, layout sidebar kiri 240–260 px tetap + area konten utama untuk admin, grid kartu 3 kolom yang proporsional.
```

---

## 2. Prompt Halaman Publik

### 2.1 Beranda
```text
Desain halaman Beranda Portal LPPM (versi desktop 1366 px dan mobile 360 px) menggunakan sistem desain akademik di atas.

Struktur dari atas ke bawah:
1. Navbar lengket (sticky): logo/identitas "LPPM" di kiri, menu "Beranda", "Info Hibah", "Berita", "Pengumuman", dan tombol sekunder "Masuk Admin" di kanan (hamburger menu pada 360 px).
2. Hero banner akademik (latar #0F2B46 dengan pola geometris riset halus dan aksen emas #C89B3C): judul utama, ringkasan singkat peran LPPM dalam penelitian dan pengabdian masyarakat, tombol utama "Lihat Info Hibah" dan tombol outline "Berita Terbaru".
3. Sambutan Ketua LPPM: kartu bersih berisi teks sambutan ketua LPPM yang terstruktur dan nyaman dibaca.
4. Hibah Terbaru (3–6 kartu, grid 3 kolom di 1366 px / 1 kolom di 360 px): setiap kartu menampilkan badge status ("Belum Dibuka", "Dibuka", atau "Ditutup"), tag jenis ("Penelitian" atau "Pengabdian"), judul hibah, nama pemberi dana, plafon maksimal format Rupiah ("Rp ..."), rentang tanggal open_date–close_date (WITA), serta keterangan jadwal mulai untuk hibah berstatus Belum Dibuka. Sertakan tombol "Lihat Semua Hibah".
5. Berita Terbaru (3 kartu dengan thumbnail opsional, tanggal terbit, judul, cuplikan) dan tautan "Lihat Semua Berita".
6. Pengumuman Terbaru (daftar ringkas 3–5 item dengan ikon pengumuman, tanggal terbit, judul) dan tautan "Lihat Semua Pengumuman".
7. Visi & Misi: dua kolom seimbang di desktop (bertumpuk di mobile) dengan aksen garis emas akademik.
8. Program Studi (grid kartu sederhana berisi jenjang, nama program studi, dan deskripsi singkat — TANPA tombol detail atau tautan halaman detail).
9. Fasilitas (grid kartu foto opsional, nama fasilitas, dan deskripsi singkat — TANPA tautan detail).
10. Footer #0F2B46 berisi identitas LPPM, tautan cepat ke Beranda/Info Hibah/Berita/Pengumuman, serta hak cipta.
```

### 2.2 Daftar Info Hibah (Modul Khusus)
```text
Desain halaman daftar "Info Hibah" Portal LPPM (desktop 1366 px dan mobile 360 px) dengan nuansa akademik modern dan fokus pada kemudahan pencarian hibah.

Isi halaman:
1. Navbar dan breadcrumb "Beranda / Info Hibah".
2. Header halaman ringkas: judul "Info Hibah Penelitian & Pengabdian" dan deskripsi singkat (catatan acuan waktu: WITA).
3. Bar pencarian & filter (sejajar horizontal di 1366 px, bertumpuk rapi di 360 px) dalam satu kartu putih:
   - Input pencarian berdasarkan judul hibah
   - Dropdown filter Jenis: "Semua Jenis", "Penelitian", "Pengabdian"
   - Dropdown filter Status: "Semua Status", "Belum Dibuka", "Dibuka", "Ditutup"
   - Tombol "Terapkan" dan tautan teks "Reset"
4. Daftar hibah berpaginasi (grid 2–3 kolom di 1366 px, 1 kolom di 360 px), diurutkan berdasarkan tenggat terdekat/terbaru. Setiap kartu menampilkan:
   - Badge status ("Belum Dibuka" amber / "Dibuka" hijau / "Ditutup" abu), ditentukan otomatis dari `open_date` dan `close_date`
   - Badge jenis ("Penelitian" / "Pengabdian")
   - Judul hibah
   - Pemberi dana (provider)
   - Dana maksimal format Rupiah (contoh: "Maks. Rp 50.000.000") atau teks netral jika tidak dicantumkan
   - Rentang jadwal buka–tutup (WITA)
   - Keterangan jadwal mulai "Mulai [Tanggal]" khusus untuk hibah berstatus Belum Dibuka
   - Tautan "Lihat Detail"
5. Tampilkan juga contoh state kosong ("Tidak ada hibah yang sesuai dengan filter") dan komponen paginasi bernomor yang ramah sentuhan di mobile.
6. Footer konsisten.
```

### 2.3 Detail Info Hibah
```text
Desain halaman Detail Info Hibah Portal LPPM (desktop 1366 px dan mobile 360 px), diakses melalui URL slug.

Isi halaman:
1. Navbar dan breadcrumb "Beranda / Info Hibah / [Judul Hibah]".
2. Layout 2 kolom di 1366 px (konten utama kiri ~70%, panel ringkasan kanan ~30%), 1 kolom bertumpuk di 360 px (panel ringkasan tampil jelas di bagian atas atau setelah judul).
3. Header artikel: badge status ("Belum Dibuka"/"Dibuka"/"Ditutup"), badge jenis ("Penelitian"/"Pengabdian"), banner info amber opsional jika berstatus Belum Dibuka ("Pendaftaran belum dibuka, dijadwalkan mulai [Tanggal]"), judul hibah tegas, dan nama pemberi dana.
4. Konten utama: bagian "Deskripsi" dan "Persyaratan" dalam format teks biasa berparagraf rapi dengan pemisah baris yang jelas.
5. Panel ringkasan hibah (kartu sticky di desktop):
   - Status saat ini
   - Pemberi dana
   - Dana maksimal (Rupiah)
   - Tanggal buka & tanggal tutup (WITA)
   - Tombol utama "Buka Dokumen Panduan" (ikon tautan eksternal, dibuka di tab baru; hanya tampil bila document_url terisi, tanpa fitur unggah/unduh PDF lokal)
6. Tautan "← Kembali ke Daftar Hibah" dan footer.
```

### 2.4 Daftar Berita & Daftar Pengumuman
```text
Desain dua halaman publik serupa untuk "Berita" dan "Pengumuman" Portal LPPM (desktop 1366 px dan mobile 360 px).

Isi halaman:
1. Navbar dengan penanda menu aktif ("Berita" atau "Pengumuman") dan breadcrumb.
2. Header halaman dengan judul dan deskripsi singkat.
3. Daftar item berpaginasi (hanya konten yang sudah terbit):
   - Versi Berita: grid 3 kolom (1366 px) / 1 kolom (360 px), kartu gambar rasio 16:9 (atau placeholder akademik halus bila tanpa gambar), tanggal terbit, judul, dan cuplikan singkat.
   - Versi Pengumuman: daftar kartu memanjang bersih dengan ikon/tanggal terbit menonjol, judul pengumuman, cuplikan, dan tombol "Baca selengkapnya".
4. Paginasi bernomor di bawah daftar dan footer konsisten.
```

### 2.5 Detail Berita / Pengumuman
```text
Desain halaman Detail Berita / Pengumuman Portal LPPM (desktop 1366 px dan mobile 360 px), diakses melalui URL slug.

Isi halaman:
1. Navbar dan breadcrumb ("Beranda / Berita / [Judul]" atau "Beranda / Pengumuman / [Judul]").
2. Area baca terpusat (lebar maksimal 760 px di desktop untuk kenyamanan membaca):
   - Label tipe ("Berita" atau "Pengumuman")
   - Judul besar tegas
   - Metadata penulis dan tanggal terbit (WITA)
   - Gambar utama opsional dengan rasio proporsional dan sudut membulat
   - Isi artikel berformat plain text berparagraf rapi dan jarak antarbaris lega
3. Tombol "← Kembali ke Daftar Berita/Pengumuman" dan footer konsisten.
```

---

## 3. Prompt Halaman Admin

### 3.1 Login Admin
```text
Desain halaman Login Admin Portal LPPM (desktop 1366 px dan mobile 360 px).

Isi halaman:
- Latar #F8FAFC dengan aksen split atau kartu terpusat bergaya akademik (#0F2B46 dan aksen emas #C89B3C).
- Identitas LPPM dan subjudul "Panel Pengelola Konten (Admin & Editor)".
- Form bersih berisi: input Email, input Password (dengan tombol tampil/sembunyikan), checkbox "Ingat saya", tombol utama "Masuk".
- Area pesan validasi/error login yang jelas di atas atau di bawah input.
- Tanpa tautan pendaftaran/registrasi publik. Tautan kecil "← Kembali ke Beranda Portal".
```

### 3.2 Shell Admin & Dashboard
```text
Desain shell panel admin dan halaman Dashboard Portal LPPM (desktop 1366 px dan mobile 360 px).

Layout shell:
- Sidebar kiri #0F2B46 (tetap 250 px di 1366 px; drawer hamburger di 360 px): logo LPPM, navigasi:
  - Dashboard
  - Berita
  - Pengumuman
  - Info Hibah
  - Pemisah menu bertanda "Khusus Admin" (disembunyikan atau diberi catatan hanya tampil untuk Admin): Program Studi, Fasilitas, Profil / Pengaturan, Pengguna
- Topbar putih: judul halaman aktif, nama pengguna login, badge peran ("Admin" atau "Editor"), tautan "Lihat Situs", dan tombol "Keluar".

Isi Dashboard:
- 3 kartu ringkasan statistik (grid 3 kolom di 1366 px, 1 kolom di 360 px): Total Berita, Total Pengumuman, dan Total Hibah, masing-masing dengan ikon akademik halus dan tautan cepat ke modul terkait.
- Pintasan aksi cepat: "+ Tambah Berita", "+ Tambah Pengumuman", "+ Tambah Hibah".
- Catatan informasi zona waktu acuan: "Asia/Makassar (WITA)".
```

### 3.3 CRUD Berita & Pengumuman (Admin & Editor)
```text
Desain halaman Daftar dan Form Tambah/Edit untuk modul Berita dan Pengumuman di panel admin Portal LPPM (desktop 1366 px dan mobile 360 px).

Halaman daftar:
- Header dengan judul, tombol utama "+ Tambah Berita/Pengumuman", dan filter tipe opsional (Semua / Berita / Pengumuman).
- Tabel bersih (scroll horizontal rapi atau kartu di 360 px): thumbnail kecil, judul, tipe, status ("Terbit" jika published_at <= sekarang, "Draf" jika kosong, "Terjadwal" jika di masa depan), penulis, tanggal terbit, dan aksi Edit / Hapus (Editor dapat mengedit & menghapus semua data termasuk milik pengguna lain).
- Paginasi dan dialog konfirmasi hapus.

Halaman form tambah/edit:
- Kartu form terstruktur: Tipe (Berita / Pengumuman), Judul, Slug (terisi otomatis dari judul, dapat disesuaikan, unik), Isi Konten (textarea plain text lega), Tanggal Terbit `published_at` (opsional, keterangan "Kosongkan untuk simpan sebagai draf"), Unggah Gambar opsional (JPG/JPEG/PNG/WEBP dengan pratinjau gambar & catatan batas ukuran).
- Tombol "Simpan" dan "Batal". Tampilkan contoh pesan error validasi server di bawah input.
```

### 3.4 CRUD Info Hibah (`grants`, Admin & Editor)
```text
Desain halaman Daftar dan Form Tambah/Edit untuk modul khusus "Info Hibah" di panel admin Portal LPPM (desktop 1366 px dan mobile 360 px).

Halaman daftar:
- Header "Kelola Info Hibah" dan tombol "+ Tambah Hibah".
- Bar pencarian judul + filter jenis (Penelitian / Pengabdian) dan status (Belum Dibuka / Dibuka / Ditutup).
- Tabel bersih (kartu ringkas/scroll horizontal di 360 px): Judul Hibah, Jenis, Pemberi Dana, Dana Maks. (Rupiah), Jadwal (open_date – close_date, WITA), Status otomatis ("Belum Dibuka"/"Dibuka"/"Ditutup" dari `open_date` dan `close_date`), dan aksi Edit / Hapus (dengan konfirmasi; Editor boleh mengelola seluruh hibah termasuk milik pengguna lain).
- Paginasi di bawah tabel.

Halaman form tambah/edit:
- Dua kolom di 1366 px (satu kolom di 360 px) dalam kartu putih rapi:
  - Judul Hibah, Slug (otomatis & unik)
  - Jenis / Kategori (Penelitian / Pengabdian)
  - Pemberi Dana (provider)
  - Dana Maksimal opsional (input angka dengan awalan "Rp", satuan Rupiah)
  - Tanggal Buka (`open_date`) dan Tanggal Tutup (`close_date`) dengan catatan zona waktu WITA serta pesan validasi bahwa tanggal tutup tidak boleh lebih awal dari tanggal buka
  - Deskripsi (textarea plain text)
  - Persyaratan opsional (textarea plain text)
  - URL Dokumen Panduan opsional (`document_url`, teks URL `https://...`, sertakan keterangan "Hanya tautan URL, tanpa unggah file PDF")
- Tombol "Simpan Hibah" dan "Batal". Tampilkan contoh state error validasi tanggal (`close_date < open_date`).
```

### 3.5 CRUD Program Studi & Fasilitas (Khusus Admin)
```text
Desain halaman Daftar dan Form Tambah/Edit untuk modul "Program Studi" dan "Fasilitas" (khusus Admin) di panel admin Portal LPPM (desktop 1366 px dan mobile 360 px).

1. Program Studi:
   - Daftar tabel: Nama, Slug, Jenjang (level), Deskripsi singkat, aksi Edit / Hapus. Catatan kecil: "Ditampilkan pada halaman beranda (tanpa halaman detail publik)."
   - Form: Nama, Slug (otomatis & unik), Jenjang, Deskripsi opsional.
2. Fasilitas:
   - Daftar tabel: Foto kecil opsional, Nama Fasilitas, Deskripsi singkat, aksi Edit / Hapus.
   - Form: Nama Fasilitas, Deskripsi opsional, Unggah Gambar opsional (JPG/JPEG/PNG/WEBP dengan pratinjau).
- Responsif 360 px (kartu/scroll tabel rapi) dan tombol aksi ramah sentuhan.
```

### 3.6 Profil / Pengaturan (`settings`, Khusus Admin)
```text
Desain halaman "Profil / Pengaturan" (khusus Admin) di panel admin Portal LPPM (desktop 1366 px dan mobile 360 px).

Isi halaman:
- Header "Profil & Pengaturan LPPM" dengan keterangan singkat bahwa perubahan langsung tampil pada beranda publik.
- Satu form rapi berisi 3 textarea besar terpisah dalam kartu:
  1. Sambutan Ketua LPPM (`sambutan`)
  2. Visi (`visi`)
  3. Misi (`misi`)
- Notifikasi sukses (toast/banner hijau lembut) setelah disimpan, tombol utama "Simpan Perubahan".
```

### 3.7 Manajemen Pengguna (Khusus Admin)
```text
Desain halaman Daftar dan Form Tambah/Edit "Manajemen Pengguna" (khusus Admin) di panel admin Portal LPPM (desktop 1366 px dan mobile 360 px).

Halaman daftar:
- Header dengan tombol "+ Tambah Pengguna".
- Tabel bersih: Nama, Email, Badge Peran ("Admin" navy / "Editor" biru riset), Aksi Edit / Hapus.
- Pada baris akun admin yang sedang login: tombol Hapus dan opsi turun peran dinonaktifkan/diberi tooltip "Tidak dapat menghapus atau menurunkan peran akun sendiri".

Halaman form tambah/edit:
- Field: Nama, Email (unik), Peran (Admin / Editor), Password, Konfirmasi Password (pada mode edit beri keterangan "Kosongkan jika tidak ingin mengubah password").
- Tombol "Simpan Pengguna" dan "Batal".
```

### 3.8 Halaman Akses Ditolak (403)
```text
Desain halaman error "403 — Akses Ditolak" untuk panel admin Portal LPPM (desktop 1366 px dan mobile 360 px).

Isi halaman:
- Kartu terpusat bergaya akademik bersih dengan ikon gembok/perisai berwarna #B91C1C di atas latar lembut #FEE2E2.
- Angka besar "403", judul "Akses Tidak Diizinkan", pesan singkat "Anda tidak memiliki izin untuk membuka halaman ini. Hubungi Admin LPPM jika Anda memerlukan akses."
- Tombol utama "Kembali ke Dashboard" dan tautan sekunder "Ke Beranda Portal".
```

---

## 4. Checklist Verifikasi Hasil Desain
- [ ] Semua halaman publik (Beranda, Berita, Pengumuman, Detail Berita/Pengumuman, Info Hibah, Detail Hibah) tersedia.
- [ ] Semua halaman admin (Login, Dashboard, Berita/Pengumuman, Info Hibah, Program Studi, Fasilitas, Profil/Pengaturan, Pengguna, 403) tersedia.
- [ ] `Program Studi` dan `Fasilitas` tidak menampilkan tautan ke halaman detail publik.
- [ ] Form `Info Hibah` memakai input URL untuk `document_url` (tanpa unggah PDF) dan menampilkan aturan `close_date >= open_date` (WITA).
- [ ] Tampilan teruji pada **360 px** (tanpa overflow horizontal, navigasi/sidebar menjadi drawer) dan **1366 px** (grid & proporsi rapi).
- [ ] Kontras warna memenuhi keterbacaan teks di atas latar terang maupun header/sidebar `#0F2B46`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
