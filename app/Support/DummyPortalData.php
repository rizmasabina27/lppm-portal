<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DummyPortalData
{
    public const TIMEZONE = 'Asia/Makassar';

    public static function today(): Carbon
    {
        return Carbon::today(self::TIMEZONE);
    }

    public static function grantStatus(string $openDate, string $closeDate): string
    {
        $today = self::today();
        $open = Carbon::parse($openDate, self::TIMEZONE)->startOfDay();
        $close = Carbon::parse($closeDate, self::TIMEZONE)->startOfDay();

        if ($today->lt($open)) {
            return 'Belum Dibuka';
        }

        if ($today->gt($close)) {
            return 'Ditutup';
        }

        return 'Dibuka';
    }

    public static function formatRupiah(?int $amount): ?string
    {
        if ($amount === null) {
            return null;
        }

        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    public static function formatDate(string $date, bool $fullMonth = false): string
    {
        $monthsShort = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $monthsFull = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $carbon = Carbon::parse($date, self::TIMEZONE);
        $month = $fullMonth ? $monthsFull[$carbon->month] : $monthsShort[$carbon->month];

        return $carbon->day.' '.$month.' '.$carbon->year;
    }

    public static function formatDateTime(string $dateTime): string
    {
        $carbon = Carbon::parse($dateTime, self::TIMEZONE);

        return self::formatDate($dateTime, false).' • '.$carbon->format('H:i').' WITA';
    }

    public static function settings(): array
    {
        return [
            'sambutan' => "Selamat datang di Portal Resmi LPPM. Kami berkomitmen menghadirkan tata kelola penelitian dan pengabdian kepada masyarakat yang transparan, akuntabel, dan kolaboratif guna menjawab tantangan pembangunan daerah maupun nasional.\n\nMelalui portal ini, seluruh sivitas akademika dapat memantau jadwal hibah internal maupun eksternal secara akurat, mengakses panduan pengusulan proposal, serta mengikuti perkembangan hilirisasi riset lintas program studi.",
            'ketua_nama' => 'Prof. Dr. Ir. Hendrawan Kusuma, M.T.',
            'ketua_jabatan' => 'Ketua Lembaga Penelitian dan Pengabdian kepada Masyarakat',
            'ketua_image' => 'images/demo/ketua_lppm.jpg',
            'visi' => 'Menjadi pusat unggulan penelitian inovatif dan pengabdian kepada masyarakat yang berdaya saing nasional serta berkontribusi nyata bagi pembangunan berkelanjutan pada tahun 2030.',
            'misi' => [
                'Mengembangkan penelitian multidisiplin yang berorientasi pada publikasi bereputasi dan kekayaan intelektual.',
                'Menyelenggarakan pengabdian masyarakat berbasis hasil riset bersama pemerintah daerah, UMKM, dan desa binaan.',
                'Membangun tata kelola pendanaan hibah yang transparan, terukur, dan ramah peneliti.',
            ],
        ];
    }

    public static function grants(): Collection
    {
        $items = [
            [
                'id' => 1,
                'title' => 'Hibah Penelitian Terapan Unggulan Perguruan Tinggi',
                'slug' => 'hibah-penelitian-terapan-unggulan-perguruan-tinggi',
                'category' => 'penelitian',
                'provider' => 'Kemendiktisaintek RI',
                'description' => "Program Hibah Penelitian Terapan Unggulan Perguruan Tinggi ditujukan untuk mendorong hilirisasi hasil riset dosen agar menghasilkan produk, purwarupa, model kebijakan, atau teknologi tepat guna yang siap dimanfaatkan oleh mitra industri maupun pemerintah daerah.\n\nPenelitian yang diusulkan harus memiliki Tingkat Kesiapterapan Teknologi (TKT) minimal level 4 dan ditargetkan mencapai level 6 pada akhir masa pendanaan. Setiap tim pengusul wajib menyertakan surat pernyataan kesediaan mitra pengguna.",
                'requirements' => "1. Ketua pengusul adalah dosen tetap perguruan tinggi dengan NIDN/NUPTK aktif dan berpendidikan minimal Magister (S2) atau Doktor (S3).\n2. Memiliki rekam jejak publikasi ilmiah paling sedikit dua artikel pada jurnal nasional terakreditasi SINTA 1–2 atau jurnal internasional bereputasi dalam lima tahun terakhir.\n3. Melampirkan dokumen proposal sesuai templat resmi serta surat kesediaan mitra industri atau instansi pengguna.\n4. Luaran wajib berupa purwarupa teruji atau kekayaan intelektual terdaftar (paten/hak cipta) serta satu artikel ilmiah terpublikasi.",
                'max_funding' => 120000000,
                'open_date' => '2026-12-01',
                'close_date' => '2027-01-31',
                'document_url' => 'https://panduan.lppm.ac.id/hibah-terapan-2026',
            ],
            [
                'id' => 2,
                'title' => 'Hibah Pengabdian Pemberdayaan UMKM Daerah',
                'slug' => 'hibah-pengabdian-pemberdayaan-umkm-daerah',
                'category' => 'pengabdian',
                'provider' => 'Dana Internal LPPM',
                'description' => "Program pendanaan pengabdian masyarakat yang berfokus pada peningkatan kapasitas produksi, literasi keuangan digital, serta sertifikasi produk bagi pelaku UMKM binaan di wilayah Makassar dan sekitarnya.\n\nTim pelaksana diharapkan melibatkan mahasiswa secara aktif sebagai bagian dari pembelajaran berbasis proyek dan penguatan jejaring kemitraan daerah.",
                'requirements' => "1. Ketua pengusul adalah dosen tetap dengan minimal jabatan fungsional Asisten Ahli.\n2. Menggandeng minimal dua pelaku UMKM aktif sebagai mitra sasaran.\n3. Menyertakan rencana anggaran biaya yang rasional dan jadwal pelaksanaan selama enam bulan.\n4. Luaran wajib berupa video dokumentasi kegiatan, laporan akhir, dan publikasi pada jurnal pengabdian.",
                'max_funding' => 45000000,
                'open_date' => '2026-12-10',
                'close_date' => '2027-01-31',
                'document_url' => 'https://panduan.lppm.ac.id/pengabdian-umkm-2026',
            ],
            [
                'id' => 3,
                'title' => 'Hibah Riset Dosen Pemula Nasional',
                'slug' => 'hibah-riset-dosen-pemula-nasional',
                'category' => 'penelitian',
                'provider' => 'Kemendiktisaintek RI',
                'description' => "Skema pembinaan penelitian bagi dosen pemula untuk meningkatkan kemampuan menulis proposal kompetitif, mengelola dana riset, dan menghasilkan publikasi ilmiah pertama di jurnal terakreditasi.\n\nRuang lingkup riset terbuka bagi seluruh bidang ilmu dengan penekanan pada relevansi lokal dan potensi pengembangan jangka panjang.",
                'requirements' => "1. Ketua pengusul berstatus dosen tetap dengan jabatan fungsional paling tinggi Asisten Ahli.\n2. Anggota tim minimal satu dosen dan dua mahasiswa aktif.\n3. Belum pernah menjadi ketua peneliti pada skema kompetitif nasional.\n4. Luaran wajib berupa satu artikel ilmiah pada jurnal nasional terakreditasi minimal SINTA 4.",
                'max_funding' => 30000000,
                'open_date' => '2026-12-15',
                'close_date' => '2027-02-10',
                'document_url' => 'https://panduan.lppm.ac.id/riset-dosen-pemula',
            ],
            [
                'id' => 4,
                'title' => 'Program Kemitraan Masyarakat Desa Binaan',
                'slug' => 'program-kemitraan-masyarakat-desa-binaan',
                'category' => 'pengabdian',
                'provider' => 'Dana Internal LPPM',
                'description' => "Inisiatif pengabdian terpadu untuk mendampingi desa binaan dalam pengembangan layanan publik digital, pengelolaan sampah berbasis komunitas, serta penguatan ketahanan pangan lokal.\n\nProgram dilaksanakan secara berkelanjutan dengan evaluasi capaian bersama pemerintah desa dan kelompok masyarakat.",
                'requirements' => "1. Tim terdiri atas minimal tiga dosen lintas bidang keilmuan dan lima mahasiswa.\n2. Memperoleh surat dukungan resmi dari kepala desa atau lurah lokasi sasaran.\n3. Menyertakan indikator keberhasilan terukur sebelum dan sesudah program.",
                'max_funding' => 35000000,
                'open_date' => '2027-02-01',
                'close_date' => '2027-03-15',
                'document_url' => 'https://panduan.lppm.ac.id/desa-binaan-2027',
            ],
            [
                'id' => 5,
                'title' => 'Hibah Inovasi Teknologi Tepat Guna',
                'slug' => 'hibah-inovasi-teknologi-tepat-guna',
                'category' => 'penelitian',
                'provider' => 'Yayasan Riset Nusantara',
                'description' => "Skema pendanaan riset aplikatif untuk menciptakan perangkat, alat ukur, atau sistem otomasi sederhana yang dapat langsung diadopsi oleh komunitas pertanian, perikanan, dan industri rumah tangga.\n\nBesaran pendanaan akan ditentukan berdasarkan hasil telaah kelayakan proposal dan kebutuhan bahan uji coba.",
                'requirements' => "1. Pengusul merupakan dosen tetap yang memiliki rekam jejak pengembangan purwarupa.\n2. Melampirkan desain teknis awal dan analisis manfaat bagi pengguna akhir.\n3. Bersedia mengikuti proses monitoring dan evaluasi lapangan di tengah periode riset.",
                'max_funding' => null,
                'open_date' => '2027-02-10',
                'close_date' => '2027-03-30',
                'document_url' => null,
            ],
            [
                'id' => 6,
                'title' => 'Hibah Kolaborasi Riset Internasional Nusantara',
                'slug' => 'hibah-kolaborasi-riset-internasional-nusantara',
                'category' => 'penelitian',
                'provider' => 'Konsorsium Riset Asia Tenggara',
                'description' => "Pendanaan bersama untuk memperkuat jejaring penelitian lintas negara antara dosen LPPM dan peneliti dari perguruan tinggi mitra di kawasan Asia Tenggara.\n\nFokus tema periode ini meliputi energi terbarukan, perubahan iklim pesisir, dan ketahanan pangan berkelanjutan.",
                'requirements' => "1. Ketua pengusul bergelar Doktor (S3) dengan publikasi internasional bereputasi dalam tiga tahun terakhir.\n2. Wajib menyertakan surat kesepakatan kolaborasi (LoA) dari mitra luar negeri.\n3. Luaran wajib berupa artikel ilmiah bersama pada jurnal internasional terindeks.",
                'max_funding' => 175000000,
                'open_date' => '2026-09-01',
                'close_date' => '2026-10-30',
                'document_url' => 'https://panduan.lppm.ac.id/riset-internasional-2026',
            ],
            [
                'id' => 7,
                'title' => 'Hibah Pengabdian Literasi Kesehatan Pesisir',
                'slug' => 'hibah-pengabdian-literasi-kesehatan-pesisir',
                'category' => 'pengabdian',
                'provider' => 'Dinas Kesehatan Daerah',
                'description' => "Program edukasi kesehatan ibu dan anak, pencegahan stunting, serta peningkatan sanitasi lingkungan di wilayah permukiman pesisir.\n\nKegiatan dilaksanakan bekerja sama dengan puskesmas setempat dan kader posyandu.",
                'requirements' => "1. Terbuka bagi dosen bidang kesehatan masyarakat, gizi, kebidanan, dan bidang terkait.\n2. Melampirkan rencana pelatihan kader dan modul edukasi yang akan dibagikan.\n3. Menyampaikan laporan capaian indikator kesehatan sasaran pada akhir program.",
                'max_funding' => 50000000,
                'open_date' => '2026-08-15',
                'close_date' => '2026-10-05',
                'document_url' => 'https://panduan.lppm.ac.id/kesehatan-pesisir-2026',
            ],
            [
                'id' => 8,
                'title' => 'Hibah Penulisan Buku Ajar dan Monograf Ilmiah',
                'slug' => 'hibah-penulisan-buku-ajar-dan-monograf-ilmiah',
                'category' => 'penelitian',
                'provider' => 'Dana Internal LPPM',
                'description' => "Bantuan biaya penyuntingan, tata letak, dan penerbitan ber-ISBN bagi dosen yang menyusun buku ajar atau monograf berbasis hasil penelitian unggulan.\n\nNaskah harus lolos uji kemiripan dan tinjauan sejawat internal sebelum proses pencetakan.",
                'requirements' => "1. Naskah awal minimal 60 persen selesai saat pengajuan proposal.\n2. Tingkat kemiripan maksimal 20 persen berdasarkan hasil pengecekan resmi.\n3. Wajib diterbitkan oleh penerbit anggota IKAPI dalam jangka waktu 6 bulan.",
                'max_funding' => 20000000,
                'open_date' => '2026-12-05',
                'close_date' => '2027-01-20',
                'document_url' => 'https://panduan.lppm.ac.id/buku-ajar-2026',
            ],
            [
                'id' => 9,
                'title' => 'Hibah Pendampingan Digitalisasi Arsip Sekolah',
                'slug' => 'hibah-pendampingan-digitalisasi-arsip-sekolah',
                'category' => 'pengabdian',
                'provider' => 'Dana Internal LPPM',
                'description' => "Program pelatihan dan pendampingan bagi guru dan tenaga kependidikan dalam mengelola arsip akademik secara digital, aman, dan terstruktur.\n\nProgram juga menyediakan instalasi prototipe repositori dokumen sederhana di sekolah mitra.",
                'requirements' => "1. Tim pengusul berasal dari program studi bidang informatika, sistem informasi, atau pendidikan.\n2. Menyertakan surat kesediaan kepala sekolah mitra.\n3. Melaksanakan minimal dua sesi pelatihan luring bersama tenaga kependidikan.",
                'max_funding' => 25000000,
                'open_date' => '2027-03-01',
                'close_date' => '2027-04-15',
                'document_url' => null,
            ],
        ];

        return collect($items)->map(function (array $item) {
            $item['status'] = self::grantStatus($item['open_date'], $item['close_date']);
            $item['max_funding_formatted'] = self::formatRupiah($item['max_funding']);
            $item['open_date_formatted'] = self::formatDate($item['open_date']);
            $item['open_date_full'] = self::formatDate($item['open_date'], true);
            $item['close_date_formatted'] = self::formatDate($item['close_date']);
            $item['close_date_full'] = self::formatDate($item['close_date'], true);

            return $item;
        });
    }

    public static function posts(): Collection
    {
        $items = [
            // Berita (6 item)
            [
                'id' => 1,
                'type' => 'berita',
                'title' => 'LPPM Gelar Simposium Nasional Riset Terapan 2026',
                'slug' => 'lppm-gelar-simposium-nasional-riset-terapan-2026',
                'image' => 'images/demo/berita_simposium.jpg',
                'excerpt' => 'Sebanyak 84 peneliti lintas fakultas memaparkan luaran paten dan purwarupa siap guna di hadapan mitra industri.',
                'content' => "Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) sukses menyelenggarakan Simposium Nasional Riset Terapan 2026 yang berlangsung di Auditorium Gedung Riset Terpadu, Makassar.\n\nSebanyak 84 peneliti lintas program studi memaparkan hasil penelitian terapan yang telah menghasilkan purwarupa, perangkat lunak layanan publik, hingga draf paten sederhana. Kegiatan ini turut dihadiri mitra industri dan perwakilan pemerintah daerah untuk membuka peluang hilirisasi.\n\nMelalui forum tahunan ini, LPPM menargetkan peningkatan kolaborasi riset berdampak nyata sekaligus memperluas publikasi ilmiah di jurnal bereputasi.",
                'author' => 'Admin LPPM',
                'published_at' => '2026-12-22 10:00:00',
            ],
            [
                'id' => 2,
                'type' => 'berita',
                'title' => 'Penerapan Irigasi Cerdas di Tiga Desa Mitra Pesisir',
                'slug' => 'penerapan-irigasi-cerdas-di-tiga-desa-mitra-pesisir',
                'image' => 'images/demo/berita_pengabdian.jpg',
                'excerpt' => 'Tim dosen dan mahasiswa Fakultas Teknik mendampingi kelompok tani mengoperasikan sensor kelembapan lahan.',
                'content' => "Sebagai bagian dari program kemitraan masyarakat, tim dosen dan mahasiswa berhasil memasang sistem irigasi cerdas berbasis sensor kelembapan tanah di tiga desa mitra pesisir.\n\nSistem ini membantu kelompok tani memantau kebutuhan air secara otomatis sehingga penggunaan air bersih lebih hemat dan produktivitas hortikultura meningkat pada musim kemarau.\n\nSelain instalasi perangkat, tim juga memberikan pelatihan perawatan rutin dan penyusunan buku panduan operasional sederhana bagi pengurus kelompok tani.",
                'author' => 'Editor Riset',
                'published_at' => '2026-12-18 09:30:00',
            ],
            [
                'id' => 3,
                'type' => 'berita',
                'title' => 'Klinik Manuskrip Jurnal Internasional Bereputasi',
                'slug' => 'klinik-manuskrip-jurnal-internasional-bereputasi',
                'image' => 'images/demo/berita_workshop.jpg',
                'excerpt' => 'Pendampingan intensif penulisan artikel ilmiah guna meningkatkan kualitas publikasi terindeks global.',
                'content' => "LPPM menyelenggarakan Klinik Manuskrip selama dua hari untuk membantu dosen menyempurnakan draf artikel ilmiah sebelum dikirimkan ke jurnal internasional bereputasi.\n\nPeserta mendapatkan sesi tinjauan substansi, penyelarasan struktur penulisan akademik, serta strategi pemilihan jurnal sasaran yang sesuai dengan bidang keilmuan masing-masing.\n\nDiharapkan minimal dua puluh manuskrip siap disubmit pada kuartal pertama tahun 2027.",
                'author' => 'Admin LPPM',
                'published_at' => '2026-12-11 13:15:00',
            ],
            [
                'id' => 4,
                'type' => 'berita',
                'title' => 'Penandatanganan Kerja Sama Riset Bersama Industri Pangan Lokal',
                'slug' => 'penandatanganan-kerja-sama-riset-bersama-industri-pangan-lokal',
                'excerpt' => 'Kolaborasi difokuskan pada uji mutu bahan baku dan pengembangan kemasan ramah lingkungan untuk UMKM.',
                'content' => "LPPM menandatangani nota kesepahaman dengan asosiasi industri pangan lokal guna memperluas pengujian mutu bahan baku serta pengembangan teknologi pengemasan yang lebih tahan lama.\n\nMelalui kemitraan ini, hasil penelitian laboratorium dapat segera diuji di skala produksi dan memberikan manfaat langsung bagi pelaku usaha daerah.",
                'author' => 'Editor Riset',
                'published_at' => '2026-12-03 15:00:00',
            ],
            [
                'id' => 5,
                'type' => 'berita',
                'title' => 'Workshop Penyusunan Proposal Hibah Kompetitif Tahun 2027',
                'slug' => 'workshop-penyusunan-proposal-hibah-kompetitif-tahun-2027',
                'excerpt' => 'Puluhan dosen muda mengikuti simulasi penyusunan peta jalan riset dan rencana anggaran biaya.',
                'content' => "Dalam rangka menyambut pembukaan skema hibah tahun anggaran 2027, LPPM mengadakan workshop teknis penyusunan proposal yang menekankan kesesuaian peta jalan penelitian, kejelasan luaran wajib, serta penyusunan RAB.\n\nPeserta juga berdiskusi langsung dengan reviewer internal untuk memperbaiki rumusan masalah dan metode pelaksanaan riset.",
                'author' => 'Admin LPPM',
                'published_at' => '2026-11-28 11:00:00',
            ],
            [
                'id' => 6,
                'type' => 'berita',
                'title' => 'Pameran Produk Inovasi Mahasiswa dan Dosen Berjalan Meriah',
                'slug' => 'pameran-produk-inovasi-mahasiswa-dan-dosen-berjalan-meriah',
                'excerpt' => 'Lebih dari 30 purwarupa teknologi tepat guna dan produk olahan binaan ditampilkan kepada masyarakat umum.',
                'content' => "Pameran inovasi tahunan LPPM menampilkan lebih dari 30 hasil penelitian dan pengabdian masyarakat yang berasal dari berbagai program studi.\n\nPengunjung dapat mencoba langsung purwarupa alat uji kualitas air, aplikasi layanan desa, serta produk pangan fungsional hasil binaan UMKM.",
                'author' => 'Editor Riset',
                'published_at' => '2026-11-20 14:30:00',
            ],
            [
                'id' => 7,
                'type' => 'berita',
                'title' => 'Draf Rilis Laporan Tahunan LPPM (Tidak Tampil Publik)',
                'slug' => 'draf-rilis-laporan-tahunan-lppm',
                'excerpt' => 'Contoh konten draf dengan published_at kosong.',
                'content' => 'Konten ini masih berstatus draf dan tidak ditampilkan kepada pengunjung publik.',
                'author' => 'Admin LPPM',
                'published_at' => null,
            ],

            // Pengumuman (6 item)
            [
                'id' => 8,
                'type' => 'pengumuman',
                'title' => 'Batas Akhir Unggah Laporan Kemajuan Hibah Internal Semester Ganjil',
                'slug' => 'batas-akhir-unggah-laporan-kemajuan-hibah-internal-semester-ganjil',
                'excerpt' => 'Seluruh penerima hibah internal diimbau mengunggah laporan kemajuan beserta bukti luaran sebelum tenggat waktu.',
                'content' => "Diberitahukan kepada seluruh ketua peneliti dan pelaksana pengabdian penerima hibah internal semester ganjil agar segera mengunggah laporan kemajuan, catatan harian kegiatan, serta bukti penggunaan anggaran sementara.\n\nBatas akhir pengunggahan dokumen adalah 15 Januari 2027 pukul 23:59 WITA. Keterlambatan pengumpulan akan memengaruhi jadwal pencairan tahap berikutnya.\n\nApabila terdapat kendala teknis, silakan menghubungi sekretariat LPPM pada jam layanan Senin–Jumat pukul 08:00–16:00 WITA.",
                'author' => 'Admin LPPM',
                'published_at' => '2026-12-20 14:00:00',
            ],
            [
                'id' => 9,
                'type' => 'pengumuman',
                'title' => 'Jadwal Sosialisasi Panduan Pengabdian kepada Masyarakat Tahun Anggaran 2026',
                'slug' => 'jadwal-sosialisasi-panduan-pengabdian-kepada-masyarakat-2026',
                'excerpt' => 'Sosialisasi terbuka bagi seluruh dosen pengusul skema pengabdian internal maupun eksternal.',
                'content' => "LPPM mengundang seluruh dosen untuk menghadiri sesi sosialisasi panduan pengabdian kepada masyarakat yang akan dilaksanakan secara luring di Ruang Seminar Gedung Riset Terpadu Lantai 2.\n\nMateri sosialisasi meliputi pembaruan templat proposal, ketentuan kemitraan, serta mekanisme pelaporan luaran wajib.\n\nPendaftaran kehadiran dilakukan melalui sekretariat LPPM paling lambat dua hari sebelum kegiatan berlangsung.",
                'author' => 'Editor Riset',
                'published_at' => '2026-12-16 09:30:00',
            ],
            [
                'id' => 10,
                'type' => 'pengumuman',
                'title' => 'Pemutakhiran Data SINTA dan Verifikasi Akun Peneliti Periode Januari',
                'slug' => 'pemutakhiran-data-sinta-dan-verifikasi-akun-peneliti-periode-januari',
                'excerpt' => 'Pastikan tautan Google Scholar, Scopus, dan daftar publikasi terbaru sudah sinkron sebelum pengajuan hibah.',
                'content' => "Menjelang pembukaan beberapa skema hibah penelitian dan pengabdian, dosen diminta melakukan pemutakhiran profil SINTA serta memastikan afiliasi institusi telah tercatat dengan benar.\n\nVerifikasi data oleh operator LPPM akan dilakukan setiap hari Selasa dan Kamis selama periode Desember hingga Januari.",
                'author' => 'Admin LPPM',
                'published_at' => '2026-12-10 11:00:00',
            ],
            [
                'id' => 11,
                'type' => 'pengumuman',
                'title' => 'Pembukaan Layanan Pengajuan Etik Penelitian Kesehatan dan Sosial Humaniora',
                'slug' => 'pembukaan-layanan-pengajuan-etik-penelitian-kesehatan-dan-sosial',
                'excerpt' => 'Layanan penelaahan kelaikan etik kembali dibuka untuk proposal penelitian semester genap.',
                'content' => "Komisi Etik Penelitian di bawah koordinasi LPPM membuka kembali layanan penerimaan berkas pengajuan kelaikan etik untuk riset yang melibatkan subjek manusia.\n\nPengusul wajib melampirkan lembar penjelasan kepada subjek, formulir persetujuan, serta instrumen pengumpulan data lengkap.",
                'author' => 'Admin LPPM',
                'published_at' => '2026-12-04 08:00:00',
            ],
            [
                'id' => 12,
                'type' => 'pengumuman',
                'title' => 'Penerimaan Usulan Insentif Publikasi Jurnal Terakreditasi Tahun 2026',
                'slug' => 'penerimaan-usulan-insentif-publikasi-jurnal-terakreditasi-2026',
                'excerpt' => 'Dosen dengan artikel terbit pada tahun berjalan dapat mengajukan insentif publikasi melalui LPPM.',
                'content' => "LPPM membuka penerimaan berkas usulan insentif publikasi ilmiah bagi artikel yang telah terbit secara resmi pada jurnal nasional terakreditasi maupun jurnal internasional bereputasi selama tahun 2026.\n\nBerkas pengajuan mencakup salinan artikel lengkap, tautan resmi penerbit, serta surat pernyataan keaslian karya.",
                'author' => 'Editor Riset',
                'published_at' => '2026-11-26 10:15:00',
            ],
            [
                'id' => 13,
                'type' => 'pengumuman',
                'title' => 'Jadwal Penyesuaian Layanan Administrasi LPPM Akhir Tahun',
                'slug' => 'jadwal-penyesuaian-layanan-administrasi-lppm-akhir-tahun',
                'excerpt' => 'Informasi jam operasional loket layanan LPPM menjelang libur akhir tahun.',
                'content' => "Sehubungan dengan agenda tutup buku dan libur nasional akhir tahun, layanan tatap muka di sekretariat LPPM mengalami penyesuaian jadwal pada tanggal 30–31 Desember 2026.\n\nSeluruh informasi hibah dan pengumuman tetap dapat diakses selama 24 jam melalui Portal LPPM.",
                'author' => 'Admin LPPM',
                'published_at' => '2026-11-18 09:00:00',
            ],
        ];

        $now = Carbon::now(self::TIMEZONE);

        return collect($items)
            ->filter(function (array $item) use ($now) {
                return $item['published_at'] !== null
                    && Carbon::parse($item['published_at'], self::TIMEZONE)->lte($now);
            })
            ->map(function (array $item) {
                $item['published_date_formatted'] = self::formatDate($item['published_at']);
                $item['published_datetime_formatted'] = self::formatDateTime($item['published_at']);

                return $item;
            })
            ->sortByDesc('published_at')
            ->values();
    }

    public static function studyPrograms(): Collection
    {
        return collect([
            [
                'name' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'level' => 'Sarjana (S1)',
                'description' => 'Berfokus pada riset kecerdasan buatan terapan, sistem informasi publik, dan digitalisasi layanan desa.',
            ],
            [
                'name' => 'Agroteknologi',
                'slug' => 'agroteknologi',
                'level' => 'Magister (S2)',
                'description' => 'Mengembangkan inovasi pertanian berkelanjutan, ketahanan pangan lokal, dan pendampingan kelompok tani.',
            ],
            [
                'name' => 'Kesehatan Masyarakat',
                'slug' => 'kesehatan-masyarakat',
                'level' => 'Sarjana (S1)',
                'description' => 'Mengkaji epidemiologi daerah, sanitasi lingkungan, dan program promosi kesehatan berbasis komunitas.',
            ],
        ]);
    }

    public static function facilities(): Collection
    {
        return collect([
            [
                'name' => 'Laboratorium Riset Terpadu',
                'description' => 'Dilengkapi instrumen analisis material, uji mutu pangan, dan perangkat karakterisasi sampel.',
                'image' => 'images/demo/fasilitas_lab.jpg',
                'icon' => 'flask-conical',
            ],
            [
                'name' => 'Studio Inkubator Inovasi',
                'description' => 'Ruang kolaborasi hilirisasi hasil riset menuju purwarupa industri dan pendampingan paten.',
                'image' => 'images/demo/fasilitas_inkubator.jpg',
                'icon' => 'lightbulb',
            ],
            [
                'name' => 'Pusat Data & Repositori Ilmiah',
                'description' => 'Menyediakan akses arsip luaran penelitian, perangkat olah data statistik, dan klinik sitasi.',
                'image' => 'images/demo/fasilitas_pusat_data.jpg',
                'icon' => 'database',
            ],
        ]);
    }

    public static function paginate(Collection $items, int $perPage, int $page, string $path, array $query = []): LengthAwarePaginator
    {
        $page = max(1, $page);
        $total = $items->count();
        $results = $items->forPage($page, $perPage)->values();

        return (new LengthAwarePaginator(
            $results,
            $total,
            $perPage,
            $page,
            ['path' => $path]
        ))->appends($query);
    }
}
