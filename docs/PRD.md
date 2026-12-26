# PRD Portal LPPM

**Nomor project:** 21
**Penyusun:** Rizma Sabina (NIM: [isi])
**Nama institusi:** LPPM [isi nama perguruan tinggi]

## 1. Latar belakang dan tujuan
Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) membutuhkan satu portal untuk menyampaikan profil, berita, pengumuman, serta informasi hibah penelitian dan pengabdian. Konten dikelola sendiri oleh admin dan editor.

## 2. Pengguna
| Pengguna | Kebutuhan |
|---|---|
| Pengunjung (dosen, mahasiswa, umum) | Membaca informasi dan mencari hibah tanpa login |
| Editor | Mengelola konten berita, pengumuman, dan hibah |
| Admin | Mengelola semua modul, termasuk pengguna |

## 3. Fitur publik
- Beranda: hero, sambutan ketua LPPM, hibah terbaru, berita, pengumuman, visi-misi, program studi, fasilitas, footer.
- Berita dan pengumuman: daftar berpaginasi dan halaman detail dengan URL slug.
- **Modul khusus, Info Hibah:** daftar berpaginasi, pencarian judul, filter jenis (penelitian atau pengabdian) dan status (dibuka atau ditutup), serta halaman detail.

## 4. Fitur admin
- Login dan logout. Tidak ada pendaftaran publik.
- Dashboard berisi jumlah berita, pengumuman, dan hibah.
- CRUD: berita, pengumuman, hibah, program studi, fasilitas, pengguna.
- Ubah sambutan, visi, dan misi.

## 5. Hak akses
| Modul | Admin | Editor |
|---|---|---|
| Berita, pengumuman, hibah | Ya | Ya |
| Program studi, fasilitas, profil | Ya | Tidak (403) |
| Manajemen pengguna | Ya | Tidak (403) |

## 6. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (admin/editor) |
| posts | user_id, type (berita/pengumuman), title, slug, content, image, published_at |
| grants | title, slug, category (penelitian/pengabdian), provider, description, requirements, max_funding, open_date, close_date, document_url |
| study_programs | name, slug, level, description |
| facilities | name, description, image |
| settings | key, value (sambutan, visi, misi) |

Status hibah dihitung dari tanggal: **dibuka** jika hari ini berada di antara open_date dan close_date, selain itu **ditutup** (termasuk yang belum mulai).

## 7. Kebutuhan teknis
- Laravel 13, Blade, Tailwind CSS, Alpine.js.
- MySQL untuk lokal. PostgreSQL (Supabase) dan Vercel untuk online.
- Unggahan gambar disimpan di Supabase Storage pada versi online.
- Validasi di server, slug unik, paginasi.
- Data API Supabase dinonaktifkan.
- `.env`, API key, dan password tidak diunggah ke GitHub.

## 8. Kriteria selesai
- [ ] Semua fitur publik dan admin di atas berfungsi.
- [ ] Editor ditolak (403) pada modul yang tidak diizinkan.
- [ ] `close_date` tidak boleh lebih awal dari `open_date`.
- [ ] Minimal 5 feature test lulus:
  1. Pengunjung dapat membuka beranda.
  2. Pengunjung dapat melihat detail hibah lewat slug.
  3. Tamu diarahkan ke login saat membuka halaman admin.
  4. Editor ditolak (403) pada manajemen pengguna.
  5. Admin dapat menambah hibah.
  6. Hibah dengan tanggal tidak valid ditolak.
- [ ] Tampilan rapi pada lebar 360 px dan 1366 px.
- [ ] Portal dapat diakses lewat URL Vercel.
