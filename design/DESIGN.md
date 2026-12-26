# Portal LPPM — Design System

Acuan visual Portal LPPM (Lembaga Penelitian dan Pengabdian kepada Masyarakat).
Dokumen ini merangkum sistem desain yang sudah diterapkan di `resources/css/app.css`
(Tailwind CSS 4 `@theme`), mockup `design/*.html`, Blade components, dan
`docs/portal_lppm_design_system.md`. Jika ada perbedaan, token di `resources/css/app.css`
adalah sumber kebenaran untuk implementasi.

## Prinsip

- **Corporate / Modern Academic:** bersih, tepercaya, rapi, formal tanpa kaku.
- Seluruh antarmuka **Bahasa Indonesia**, acuan waktu **Asia/Makassar (WITA)**.
- Ruang putih lega, border halus 1px, bayangan sangat ringan, ikon garis tipis (outline).
- Warna tidak pernah menjadi satu-satunya penanda status — selalu pasangkan label teks/ikon.
- Konten teks (`content`, `description`, `requirements`) ditampilkan sebagai plain text ter-escape.

## Warna

| Token | Nilai | Penggunaan |
|---|---|---|
| `primary` | `#0F2B46` | Biru Akademik: header, footer, tombol utama, sidebar admin |
| `on-primary` | `#FFFFFF` | Teks di atas primary |
| `secondary` | `#1D5B8E` | Biru Riset: tautan aktif, hover, fokus |
| `on-secondary` | `#FFFFFF` | Teks di atas secondary |
| `accent` | `#C89B3C` | Emas Akademik: garis aksen, penanda kategori/sorotan |
| `on-accent` | `#0F172A` | Teks di atas accent |
| `background` | `#F8FAFC` | Latar halaman |
| `on-background` | `#0F172A` | Teks utama |
| `surface` | `#FFFFFF` | Kartu, tabel, form |
| `on-surface` | `#0F172A` | Teks utama di surface |
| `surface-variant` | `#F1F5F9` | Latar sekunder, placeholder |
| `on-surface-variant` | `#475569` | Teks sekunder/meta |
| `outline` | `#E2E8F0` | Border halus kartu/input |
| `outline-strong` | `#CBD5E1` | Border input, hover kartu |

### Status hibah

Status dihitung dari `open_date`/`close_date` (bukan kolom tersimpan).

| Status | Latar (`bg-`) | Teks (`text-on-`) |
|---|---|---|
| Dibuka | `status-open` `#DCFCE7` | `#15803D` |
| Belum Dibuka | `status-upcoming` `#FEF3C7` | `#B45309` |
| Ditutup | `status-closed` `#F1F5F9` | `#475569` |

Hibah Belum Dibuka juga menampilkan keterangan jadwal mulai (mis. “Mulai 1 Feb 2027”).

### Tag kategori hibah

| Kategori | Latar | Teks |
|---|---|---|
| Penelitian (`tag-research`) | `#E0F2FE` | `#1D5B8E` |
| Pengabdian (`tag-community`) | `#CCFBF1` | `#0F766E` |

### Error

`error` `#B91C1C` di atas `error-container` `#FEE2E2` (teks `on-error-container` `#B91C1C`).

## Tipografi

Font tunggal **Plus Jakarta Sans** (`--font-sans`) untuk seluruh UI, navigasi, judul, dan isi.

| Peran | Ukuran/bobot tipikal (Tailwind) | Catatan |
|---|---|---|
| Display hero | `text-3xl`–`text-4xl`, bold | Judul beranda |
| Headline halaman | `text-2xl sm:text-3xl font-bold tracking-tight` | Judul halaman publik |
| Judul kartu | `text-lg font-semibold` | Judul berita/hibah |
| Body | `text-sm`/`text-base leading-relaxed` | Isi kartu & artikel |
| Meta/label | `text-xs sm:text-sm font-semibold text-on-surface-variant` | Tanggal, label field |
| Angka tabular | `tabular-nums` | Total item, info pagination, dana |

Tanggal selalu berbahasa Indonesia dan berlabel WITA; dana format Rupiah (`Rp 120.000.000`).

## Spacing, Radius, Elevasi

- Skala spasi kelipatan 8px (`4, 8, 16, 24, 32, 48px`); padding kartu `p-5 sm:p-6`.
- Radius token: `sm 6px`, `md 12px`, `lg 16px`. Praktiknya: kartu `rounded-xl`, input/tombol `rounded-lg`, badge status `rounded-full`.
- Elevasi: border `1px solid outline` di atas `surface` putih + `shadow-sm` sangat ringan; hover menaikkan ke `outline-strong`.
- Transisi hover/fokus `150ms`; drawer/sidebar `200–220ms`; hormati `prefers-reduced-motion`.

## Layout & Responsif

- **Mobile 360px:** fluid 1 kolom, tanpa overflow horizontal; navbar menjadi hamburger/drawer (Alpine.js), sidebar admin menjadi drawer geser, tabel admin menjadi kartu/scroll rapi, target sentuh minimal `44px`.
- **Desktop 1366px:** konten publik `max-width: 1200px` terpusat (`px-4 sm:px-6`), grid kartu 3 kolom; admin sidebar tetap `250px` + area konten.
- Area baca artikel publik dibatasi lebar baca yang nyaman (maks. ±760px).

## Komponen

Implementasi di `resources/views/components/`:

- **Layout publik/admin** (`layouts/public`, `layouts/admin`): navbar lengket, breadcrumb, footer navy.
- **Navbar publik:** logo LPPM (ikon `graduation-cap` dalam kotak `primary` berborder `accent`), menu Beranda/Info Hibah/Berita/Pengumuman, tombol “Masuk Admin”, drawer mobile (`aria-controls="mobile-nav-drawer"`).
- **Footer publik:** latar `primary` beraksen emas — identitas LPPM, “Tautan Cepat”, “Sistem Informasi” (SINTA & BIMA, tautan eksternal `target="_blank" rel="noopener noreferrer"` dengan ikon `external-link`), “Kontak Resmi”, garis hak cipta + keterangan WITA.
- **Tombol:** primary `bg-primary hover:bg-secondary min-h-[44px] rounded-lg font-semibold`; sekunder/link `text-secondary hover:bg-surface-variant`. Fokus selalu memakai ring `secondary`.
- **Input & select:** `border-outline-strong rounded-lg min-h-[44px]`, ikon pencarian di kiri, fokus `border-secondary + ring-secondary/20`. Label di atas field, error validasi server di bawah field.
- **Badge** (`components/badge`): pill `rounded-full` untuk status hibah (3 status) dan tag kategori; selalu berisi teks label.
- **Kartu berita:** gambar `aspect-video` atau `media-placeholder` akademik, tanggal `• WITA`, judul, cuplikan `line-clamp-3`, tautan “Baca Selengkapnya”.
- **Kartu hibah** (`grant-card`): badge status & kategori, judul, provider, dana maks., rentang tanggal WITA, keterangan mulai bila Belum Dibuka.
- **Bar pencarian/filter:** kartu putih berisi form GET (server-side) — input `q`, select kategori/status bila relevan, tombol “Terapkan”/“Cari” dan “Reset”; query dipertahankan pada pagination (`withQueryString()`).
- **Pagination:** bernomor, target sentuh `min-w/min-h-[44px]`, halaman aktif `bg-primary`, info “Halaman X dari Y”.
- **Empty state:** lingkaran ikon `surface-variant`, judul singkat, teks langkah berikutnya, tombol reset/tampilkan semua bila berupa hasil filter.
- **Ikon** (`components/icon`): SVG outline gaya Lucide, `stroke-width=2`, `aria-hidden`: `search`, `external-link`, `newspaper`, `megaphone`, `calendar`, dll.
- **Admin:** sidebar `primary` 250px (logo, navigasi, bagian “Khusus Admin” disembunyikan untuk Editor), topbar dengan badge peran Admin/Editor, toast sukses `bg-status-open`.

## Aksesibilitas

- Kontras teks utama/sekunder memenuhi keterbacaan di latar terang maupun `primary`.
- Semua elemen interaktif: target sentuh ≥44px, `focus-visible` ring yang terlihat, label `<label for>` pada input.
- Status/tag selalu berlabel teks, tidak hanya warna.
- `aria-label`/`aria-controls` pada navigasi mobile, pagination, dan pencarian.
