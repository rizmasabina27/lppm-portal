# PRD Portal LPPM

**Nomor project:** 21
**Penyusun:** Rizma Sabina (NIM: C050425045)
**Nama institusi:** LPPM

## 1. Latar belakang dan tujuan
Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) membutuhkan satu portal untuk menyampaikan profil, berita, pengumuman, serta informasi hibah penelitian dan pengabdian. Konten dikelola sendiri oleh admin dan editor.

## 2. Pengguna
| Pengguna | Kebutuhan |
|---|---|
| Pengunjung (dosen, mahasiswa, umum) | Membaca informasi dan mencari hibah tanpa login |
| Editor | Mengelola seluruh konten berita, pengumuman, dan hibah |
| Admin | Mengelola semua modul, termasuk pengguna |

## 3. Fitur publik
- **Beranda:** hero, sambutan ketua LPPM, hibah terbaru (ringkas, mis. 3–6 item), berita terbaru, pengumuman terbaru, visi-misi, program studi, fasilitas, dan footer.
- **Berita dan pengumuman:** daftar berpaginasi dan halaman detail dengan URL `slug`. Hanya menampilkan konten yang sudah terbit (`published_at` terisi dan `<= waktu sekarang`).
- **Program studi dan fasilitas:** hanya tampil pada beranda (tanpa halaman detail).
- **Modul khusus, Info Hibah:**
  - Daftar berpaginasi dengan pencarian judul, filter jenis (`penelitian` atau `pengabdian`), dan filter status (`Belum Dibuka`, `Dibuka`, atau `Ditutup`).
  - Pencarian dan filter dapat digabung dan tetap terbawa saat berpindah halaman paginasi.
  - Urutan default berdasarkan `close_date` terdekat/terbaru.
  - Halaman detail melalui URL `slug` (mis. `/hibah/{slug}`).
  - `max_funding` ditampilkan dalam format Rupiah (`Rp ...`) jika diisi.
  - `document_url` hanya berupa tautan URL (`http`/`https`) yang ditampilkan jika diisi dan dibuka di tab baru (tanpa unggah PDF).
  - Status hibah ditentukan otomatis dari `open_date` dan `close_date` (WITA): **Belum Dibuka** (`hari ini < open_date`), **Dibuka** (`open_date <= hari ini <= close_date`), dan **Ditutup** (`hari ini > close_date`).

## 4. Fitur admin
- Login dan logout. Tidak ada pendaftaran publik (akun Admin/Editor awal dibuat melalui seeder).
- Dashboard berisi jumlah berita, pengumuman, dan hibah.
- CRUD: berita, pengumuman, hibah, program studi, fasilitas, dan pengguna.
  - Pada manajemen pengguna: `password` bersifat opsional saat ubah data; admin tidak dapat menghapus atau menurunkan `role` akunnya sendiri.
  - Pada unggahan gambar (`posts.image` dan `facilities.image`): validasi format (`jpg`, `jpeg`, `png`, `webp`) dan ukuran file di server.
- Ubah Profil / Pengaturan (`sambutan`, `visi`, `misi`).

## 5. Hak akses
| Modul | Admin | Editor | Tamu |
|---|---|---|---|
| Berita, pengumuman, hibah | Ya | Ya (termasuk milik pengguna lain) | Dialihkan ke login |
| Program studi, fasilitas | Ya | Tidak (403) | Dialihkan ke login |
| Profil / Pengaturan (`sambutan`, `visi`, `misi`) | Ya | Tidak (403) | Dialihkan ke login |
| Manajemen pengguna | Ya | Tidak (403) | Dialihkan ke login |

Catatan: pengguna dengan `role` tidak valid atau tidak berwenang wajib ditolak dengan status `403`. Editor diperbolehkan mengubah dan menghapus seluruh berita, pengumuman, dan hibah, termasuk yang dibuat oleh pengguna lain.

## 6. Data
Seluruh tabel memiliki `id` dan `timestamps` (`created_at`, `updated_at`).

| Tabel | Kolom utama dan aturan |
|---|---|
| `users` | `name` (string), `email` (string, unique), `password` (string), `role` (string, validasi: `admin`/`editor`), `remember_token` (nullable) |
| `posts` | `user_id` (foreign key `users.id`), `type` (string, validasi: `berita`/`pengumuman`), `title` (string), `slug` (string, unique), `content` (text, plain text ter-escape), `image` (string, nullable), `published_at` (timestamp, nullable; kosong dianggap draf) |
| `grants` | `user_id` (foreign key `users.id`, nullable, `nullOnDelete`), `title` (string), `slug` (string, unique), `category` (string, validasi: `penelitian`/`pengabdian`), `provider` (string), `description` (text, plain text ter-escape), `requirements` (text, nullable, plain text ter-escape), `max_funding` (unsignedBigInteger, nullable, satuan Rupiah), `open_date` (date), `close_date` (date), `document_url` (string, nullable, hanya URL `http`/`https`, tanpa unggah PDF) |
| `study_programs` | `name` (string), `slug` (string, unique), `level` (string), `description` (text, nullable). Tidak memiliki halaman detail publik. |
| `facilities` | `name` (string), `description` (text, nullable), `image` (string, nullable) |
| `settings` | `key` (string, unique: `sambutan`, `visi`, `misi`), `value` (text, nullable) |

**Aturan status dan tanggal hibah:**
- Zona waktu acuan: `Asia/Makassar` (WITA).
- Status **Belum Dibuka** jika `hari ini < open_date`.
- Status **Dibuka** jika `open_date <= hari ini <= close_date` (inklusif).
- Status **Ditutup** jika `hari ini > close_date`.
- Validasi server: `close_date` tidak boleh lebih awal dari `open_date` (`after_or_equal:open_date`), berlaku saat tambah maupun ubah data (hibah 1 hari diperbolehkan).

## 7. Kebutuhan teknis
- Laravel 13, Blade, Tailwind CSS 4, Alpine.js 3.
- Zona waktu aplikasi: `Asia/Makassar` (WITA).
- Database: SQLite (testing), MySQL (lokal), dan PostgreSQL (Supabase) untuk online. Migrasi dan query harus portabel lintas DBMS (hindari `ENUM` dan sintaks tanggal khusus satu DBMS).
- Deployment online di Vercel. Jika memakai driver `database` untuk sesi/cache/queue, migrasi tabel bawaan Laravel (`sessions`, `cache`, `jobs`) wajib ikut dijalankan di Supabase.
- Unggahan gambar disimpan di disk `public` (`storage:link`) saat lokal dan Supabase Storage saat online.
- Validasi di server, `slug` unik (dibuat otomatis dari judul/nama dan diberi akhiran unik bila duplikat), validasi `document_url` hanya skema `http`/`https`, escaping output Blade (pencegahan XSS), dan paginasi.
- Data API Supabase dinonaktifkan.
- `.env`, API key, dan password tidak diunggah ke GitHub.

## 8. Kriteria selesai
- [ ] Semua fitur publik dan admin di atas berfungsi (termasuk pencarian dan filter hibah beserta paginasi, serta `study_programs` tanpa halaman detail).
- [ ] Akun Admin dan Editor awal tersedia melalui seeder tanpa registrasi publik.
- [ ] Tamu diarahkan ke login pada seluruh halaman admin.
- [ ] Editor ditolak (403) pada program studi, fasilitas, Profil / Pengaturan (`settings`), dan manajemen pengguna, serta dapat mengubah/menghapus semua berita, pengumuman, dan hibah.
- [ ] Validasi server berjalan untuk `close_date >= open_date` (tambah dan ubah), `slug` unik, `document_url` hanya URL `http`/`https`, serta format dan ukuran unggahan gambar.
- [ ] Minimal 8 feature test lulus:
  1. Pengunjung dapat membuka beranda.
  2. Pengunjung dapat melihat detail hibah lewat slug.
  3. Pengunjung dapat mencari dan memfilter hibah (judul, `category`, dan status: `Belum Dibuka`, `Dibuka`, atau `Ditutup`).
  4. Tamu diarahkan ke login saat membuka halaman admin.
  5. Editor ditolak (403) pada manajemen pengguna, program studi, fasilitas, dan Profil / Pengaturan.
  6. Editor dapat mengubah/menghapus hibah, berita, atau pengumuman milik pengguna lain.
  7. Admin dapat menambah hibah.
  8. Hibah dengan tanggal tidak valid (`close_date < open_date`) ditolak saat tambah maupun ubah.
- [ ] Tampilan rapi pada lebar 360 px dan 1366 px.
- [ ] Data API Supabase dinonaktifkan.
- [ ] `.env`, API key, dan password tidak ada di repositori GitHub.
- [ ] Portal dapat diakses lewat URL Vercel.
