<?php

namespace App\Support;

/**
 * Pusat data contoh dan placeholder untuk tahap pratinjau frontend.
 *
 * Seluruh angka, nama, jadwal placeholder, dan respons simulasi pada kelas ini
 * disiapkan agar nantinya mudah digantikan oleh Controller dan Model Eloquent (MySQL)
 * serta integrasi OpenAI API pada tahap backend.
 */
class LibrarySampleData
{
    public static function profile(): array
    {
        return [
            'nama' => 'Perpustakaan Desa Kampung Taman Barang',
            'singkatan' => 'Perpusdes Taman Barang',
            'tagline' => 'Ruang baca bersama bagi anak-anak, remaja, dan warga desa.',
            'is_placeholder' => true,
            'catatan_placeholder' => 'Sejarah singkat, lokasi wilayah, dan jam buka telah diisi. Beberapa data lain seperti visi, misi, nomor telepon, email, dan kegiatan masih berupa placeholder menunggu informasi resmi dari pengelola.',
            'identitas' => [
                'status_lembaga' => 'Perpustakaan Desa / Bagian Pengembangan Kampung Literasi',
                'tahun_berdiri' => 'Diresmikan 17 Agustus 2023',
                'pengelola' => '[Placeholder: Pengelola Perpustakaan Desa Kampung Taman Barang]',
                'npsn_npp' => '[Placeholder: Nomor Pokok Perpustakaan (NPP) belum diisi]',
            ],
            'sejarah' => [
                'Perpustakaan Kampung Taman Barang merupakan bagian dari pengembangan Kampung Literasi yang berada di Desa Sindangsari, Kecamatan Pabuaran, Kabupaten Serang. Kampung Literasi ini diresmikan pada 17 Agustus 2023 melalui kerja sama Universitas Sultan Ageng Tirtayasa (Untirta) dan Kementerian Koordinator Bidang Pembangunan Manusia dan Kebudayaan Republik Indonesia.',
                'Kehadirannya bertujuan menyediakan ruang belajar dan meningkatkan minat baca masyarakat melalui fasilitas pojok literasi dan perpustakaan desa. Pada 29 September 2023, kawasan ini mendapat dukungan fasilitas internet dari Untirta. Seiring perkembangannya, kegiatan literasi diperluas melalui pengembangan website Kampung Literasi Digital dan perpustakaan digital untuk memudahkan masyarakat mengakses berbagai sumber belajar.',
            ],
            'visi' => '[Placeholder Visi: Diisi dengan pernyataan visi resmi Perpustakaan Desa Kampung Taman Barang.]',
            'misi' => [
                '[Placeholder Misi 1: Menyediakan bahan bacaan yang ramah dan mudah diakses oleh anak sekolah dan masyarakat umum.]',
                '[Placeholder Misi 2: Menyelenggarakan ruang baca yang nyaman, tenang, dan tertib untuk kegiatan belajar warga.]',
                '[Placeholder Misi 3: Mengembangkan layanan pencarian buku dan koleksi digital agar mudah ditemukan.]',
            ],
            'layanan' => [
                [
                    'judul' => 'Baca di Tempat',
                    'deskripsi' => 'Ruang baca terbuka untuk anak SD, pelajar, dan warga desa tanpa perlu membuat akun online.',
                ],
                [
                    'judul' => 'Peminjaman Buku Fisik',
                    'deskripsi' => 'Peminjaman buku cetak dicatat oleh petugas perpustakaan menggunakan kartu atau daftar pengunjung.',
                ],
                [
                    'judul' => 'Koleksi E-book',
                    'deskripsi' => 'Akses bacaan digital pilihan yang dapat dibaca langsung dari perangkat pengunjung.',
                ],
                [
                    'judul' => 'Asisten Perpustakaan',
                    'deskripsi' => 'Layanan tanya jawab untuk membantu mencari rekomendasi buku dan memeriksa ketersediaan koleksi.',
                ],
            ],
            'alamat' => 'Kampung Taman Barang, Desa Sindangsari, Kecamatan Pabuaran, Kabupaten Serang',
            'kontak' => [
                'telepon' => '[Placeholder Nomor Telepon / WhatsApp Petugas]',
                'email' => '[Placeholder Email Resmi Perpustakaan]',
                'jam_operasional' => [
                    ['hari' => 'Senin – Jumat', 'waktu' => '10.00 – 19.00 WIB'],
                    ['hari' => 'Sabtu', 'waktu' => '10.00 – 19.00 WIB'],
                    ['hari' => 'Minggu', 'waktu' => '10.00 – 19.00 WIB'],
                ],
            ],
            'kegiatan' => [
                [
                    'judul' => '[Placeholder Kegiatan 1: Jam Membaca Anak Desa]',
                    'jadwal' => '[Placeholder: Jadwal kegiatan belum ditetapkan]',
                    'ringkasan' => '[Placeholder deskripsi singkat kegiatan literasi atau membaca bersama untuk anak-anak di desa.]',
                ],
                [
                    'judul' => '[Placeholder Kegiatan 2: Kelas Bercerita & Mengenal Buku]',
                    'jadwal' => '[Placeholder: Jadwal kegiatan belum ditetapkan]',
                    'ringkasan' => '[Placeholder deskripsi singkat kegiatan pendampingan membaca atau bedah buku warga.]',
                ],
            ],
        ];
    }

    public static function books(): array
    {
        return [
            [
                'id' => 1,
                'kode_buku' => 'TB-590-01',
                'isbn' => '978-602-0000-01-1',
                'judul' => 'Mengenal Satwa Nusantara untuk Pembaca Muda',
                'penulis' => 'Rina Kusuma',
                'penerbit' => 'Penerbit Contoh Nusantara',
                'tahun_terbit' => 2021,
                'kategori' => 'Pengetahuan Alam & Hewan',
                'rak' => 'Rak B2 — Ilmu Pengetahuan',
                'stok' => 4,
                'status' => 'tersedia',
                'ringkasan' => 'Pengenalan habitat, makanan, dan ciri khas berbagai hewan Indonesia dengan bahasa sederhana yang mudah dipahami siswa SD.',
            ],
            [
                'id' => 2,
                'kode_buku' => 'TB-523-02',
                'isbn' => '978-602-0000-02-8',
                'judul' => 'Perjalanan Mengelilingi Tata Surya',
                'penulis' => 'Bagus Pratama',
                'penerbit' => 'Penerbit Contoh Langit',
                'tahun_terbit' => 2020,
                'kategori' => 'Sains & Antariksa',
                'rak' => 'Rak B1 — Sains',
                'stok' => 0,
                'status' => 'kosong',
                'ringkasan' => 'Membahas matahari, delapan planet, bulan, serta fenomena gerhana dengan penjelasan ringkas untuk anak dan remaja.',
            ],
            [
                'id' => 3,
                'kode_buku' => 'TB-899-03',
                'isbn' => '978-602-0000-03-5',
                'judul' => 'Cerita Anak dari Tepi Sungai',
                'penulis' => 'Dewi Lestariyani',
                'penerbit' => 'Pustaka Contoh Desa',
                'tahun_terbit' => 2022,
                'kategori' => 'Cerita Anak',
                'rak' => 'Rak A1 — Bacaan Anak',
                'stok' => 3,
                'status' => 'tersedia',
                'ringkasan' => 'Kumpulan kisah persahabatan, gotong royong, dan kecintaan terhadap lingkungan yang cocok untuk siswa sekolah dasar.',
            ],
            [
                'id' => 4,
                'kode_buku' => 'TB-959-04',
                'isbn' => '978-602-0000-04-2',
                'judul' => 'Jejak Sejarah Indonesia: Dari Kerajaan hingga Kemerdekaan',
                'penulis' => 'Hendra Wijaya',
                'penerbit' => 'Balai Contoh Pustaka',
                'tahun_terbit' => 2019,
                'kategori' => 'Sejarah & Budaya',
                'rak' => 'Rak C1 — Sejarah',
                'stok' => 2,
                'status' => 'tersedia',
                'ringkasan' => 'Ringkasan peristiwa penting sejarah Indonesia yang disusun kronologis untuk pelajar SMP, SMA, dan masyarakat umum.',
            ],
            [
                'id' => 5,
                'kode_buku' => 'TB-398-05',
                'isbn' => '978-602-0000-05-9',
                'judul' => 'Kumpulan Dongeng Nusantara Pilihan',
                'penulis' => 'Siti Aminah',
                'penerbit' => 'Pustaka Contoh Desa',
                'tahun_terbit' => 2018,
                'kategori' => 'Cerita Anak',
                'rak' => 'Rak A2 — Dongeng',
                'stok' => 0,
                'status' => 'kosong',
                'ringkasan' => 'Cerita rakyat dari berbagai daerah di Indonesia yang memuat pesan kejujuran dan kebersamaan.',
            ],
            [
                'id' => 6,
                'kode_buku' => 'TB-635-06',
                'isbn' => '978-602-0000-06-6',
                'judul' => 'Panduan Praktis Berkebun Sayur di Pekarangan',
                'penulis' => 'Taufik Hidayat',
                'penerbit' => 'Tani Contoh Mandiri',
                'tahun_terbit' => 2023,
                'kategori' => 'Keterampilan & Pertanian',
                'rak' => 'Rak D1 — Keterampilan',
                'stok' => 5,
                'status' => 'tersedia',
                'ringkasan' => 'Langkah sederhana menyiapkan media tanam, kompos rumah tangga, dan perawatan tanaman sayur di lahan sempit.',
            ],
        ];
    }

    public static function ebooks(): array
    {
        return [
            [
                'id' => 1,
                'kode_ebook' => 'EB-001',
                'judul' => 'Atlas Mini Tata Surya dan Planet',
                'penulis' => 'Bagus Pratama',
                'kategori' => 'Sains & Antariksa',
                'tahun_terbit' => 2022,
                'halaman' => 28,
                'format' => 'PDF (Data Contoh)',
                'status_file' => 'pratinjau_teks',
                'status_publikasi' => 'Tersedia untuk dibaca',
                'sampul_aksen' => '#48829E',
                'ringkasan' => 'Bacaan pengantar tata surya untuk anak SD dan SMP. Pada tahap frontend ini, berkas PDF asli belum ditautkan sehingga tombol Baca menampilkan pratinjau struktur pembaca.',
                'pratinjau_bab' => [
                    'Bab 1: Matahari sebagai Pusat Tata Surya — Matahari adalah bintang terdekat dari Bumi yang menjadi sumber cahaya dan panas.',
                    'Bab 2: Planet Dalam dan Planet Luar — Merkurius, Venus, Bumi, dan Mars tersusun atas batuan, sedangkan Jupiter hingga Neptunus berukuran raksasa.',
                    'Catatan Pratinjau: Konten lengkap akan dimuat dari berkas PDF resmi setelah backend dan penyimpanan file diaktifkan.',
                ],
            ],
            [
                'id' => 2,
                'kode_ebook' => 'EB-002',
                'judul' => 'Mengenal Hewan di Sekitar Rumah dan Kebun',
                'penulis' => 'Rina Kusuma',
                'kategori' => 'Pengetahuan Alam & Hewan',
                'tahun_terbit' => 2023,
                'halaman' => 22,
                'format' => 'PDF (Data Contoh)',
                'status_file' => 'pratinjau_teks',
                'status_publikasi' => 'Tersedia untuk dibaca',
                'sampul_aksen' => '#648E4D',
                'ringkasan' => 'Buku bacaan bergambar konsep tentang serangga penyerbuk, burung desa, dan hewan pemeliharaan untuk anak sekolah dasar.',
                'pratinjau_bab' => [
                    'Bab 1: Mengapa Lebah dan Kupu-kupu Penting? — Mereka membantu penyerbukan bunga di halaman dan kebun warga.',
                    'Catatan Pratinjau: Berkas PDF asli belum diunggah pada tahap pengembangan frontend.',
                ],
            ],
            [
                'id' => 3,
                'kode_ebook' => 'EB-003',
                'judul' => 'Dasar-Dasar Mekanika dan Robot Sederhana',
                'penulis' => 'Fajar Nugroho',
                'kategori' => 'Sains & Teknologi',
                'tahun_terbit' => 2023,
                'halaman' => 34,
                'format' => 'PDF (Data Contoh)',
                'status_file' => 'pratinjau_teks',
                'status_publikasi' => 'Tersedia untuk dibaca',
                'sampul_aksen' => '#D56C50',
                'ringkasan' => 'Pengenalan roda gigi, sensor cahaya, dan prinsip kerja alat otomatis untuk pelajar SMP yang tertarik teknologi.',
                'pratinjau_bab' => [
                    'Bab 1: Apa Itu Sensor dan Penggerak? — Pengenalan komponen dasar secara sederhana tanpa rumus rumit.',
                    'Catatan Pratinjau: Berkas PDF asli belum tersedia pada tahap pratinjau frontend.',
                ],
            ],
            [
                'id' => 4,
                'kode_ebook' => 'EB-004',
                'judul' => 'Kumpulan Cerita Pendek Anak Kampung',
                'penulis' => 'Dewi Lestariyani',
                'kategori' => 'Cerita Anak',
                'tahun_terbit' => 2021,
                'halaman' => 30,
                'format' => 'Belum ada file',
                'status_file' => 'belum_tersedia',
                'status_publikasi' => 'Menunggu unggah file',
                'sampul_aksen' => '#A9691E',
                'ringkasan' => 'Contoh entri E-book yang datanya tercatat di katalog namun berkas bacaannya belum tersedia untuk dibuka.',
                'pratinjau_bab' => [],
            ],
            [
                'id' => 5,
                'kode_ebook' => 'EB-005',
                'judul' => 'Ringkasan Tokoh Pergerakan Nasional Indonesia',
                'penulis' => 'Hendra Wijaya',
                'kategori' => 'Sejarah & Budaya',
                'tahun_terbit' => 2022,
                'halaman' => 40,
                'format' => 'PDF (Data Contoh)',
                'status_file' => 'pratinjau_teks',
                'status_publikasi' => 'Tersedia untuk dibaca',
                'sampul_aksen' => '#2F6B5E',
                'ringkasan' => 'Mengenal pemikiran para tokoh pendidikan dan pergerakan kemerdekaan Indonesia secara ringkas.',
                'pratinjau_bab' => [
                    'Bab 1: Taman Siswa dan Semangat Belajar untuk Semua — Pengantar singkat peran pendidikan dalam sejarah Indonesia.',
                    'Catatan Pratinjau: Berkas PDF penuh akan tersedia setelah tahap integrasi backend.',
                ],
            ],
        ];
    }

    public static function assistantQuickQuestions(): array
    {
        return [
            [
                'label' => 'Ada buku tentang hewan?',
                'scenario_key' => 'hewan',
            ],
            [
                'label' => 'Saya mau cari buku tentang tata surya.',
                'scenario_key' => 'tata_surya',
            ],
            [
                'label' => 'Buku cerita apa yang cocok untuk anak SD?',
                'scenario_key' => 'cerita_sd',
            ],
            [
                'label' => 'Apakah buku yang saya cari masih tersedia?',
                'scenario_key' => 'dongeng_kosong',
            ],
            [
                'label' => 'Bisa rekomendasikan buku tentang sejarah Indonesia?',
                'scenario_key' => 'sejarah',
            ],
        ];
    }

    public static function assistantScenarios(): array
    {
        return [
            'hewan' => [
                'kondisi' => 1,
                'kondisi_label' => 'Kondisi 1 — Buku fisik ditemukan dan stok tersedia',
                'pertanyaan' => 'Ada buku tentang hewan?',
                'jawaban_pengantar' => 'Ada. Di rak perpustakaan kami mencatat buku pengenalan satwa yang cocok dibaca oleh anak-anak maupun pendamping belajar.',
                'buku_fisik' => [
                    'judul' => 'Mengenal Satwa Nusantara untuk Pembaca Muda',
                    'penulis' => 'Rina Kusuma',
                    'kategori' => 'Pengetahuan Alam & Hewan',
                    'status' => 'Tersedia',
                    'stok' => 4,
                    'lokasi_rak' => 'Rak B2 — Ilmu Pengetahuan',
                    'alasan' => 'Buku ini menjelaskan ciri-ciri hewan Indonesia beserta habitatnya dengan kalimat singkat dan jelas untuk pembaca muda.',
                ],
                'ebook_alternatif' => null,
            ],
            'tata_surya' => [
                'kondisi' => 2,
                'kondisi_label' => 'Kondisi 2 — Buku fisik ditemukan tetapi stok kosong (E-book tersedia)',
                'pertanyaan' => 'Saya mau cari buku tentang tata surya.',
                'jawaban_pengantar' => 'Buku fisik tentang tata surya ada dalam daftar koleksi perpustakaan, tetapi seluruh eksemplarnya sedang dipinjam atau stoknya kosong.',
                'buku_fisik' => [
                    'judul' => 'Perjalanan Mengelilingi Tata Surya',
                    'penulis' => 'Bagus Pratama',
                    'kategori' => 'Sains & Antariksa',
                    'status' => 'Stok Kosong',
                    'stok' => 0,
                    'lokasi_rak' => 'Rak B1 — Sains',
                    'alasan' => 'Membahas matahari, delapan planet, dan gerhana dengan bahasa yang mudah diikuti siswa.',
                ],
                'ebook_alternatif' => [
                    'tersedia' => true,
                    'id' => 1,
                    'judul' => 'Atlas Mini Tata Surya dan Planet',
                    'penulis' => 'Bagus Pratama',
                    'kategori' => 'Sains & Antariksa',
                    'keterangan' => 'Alternatif E-book ini dicari dari katalog digital perpustakaan sebagai pengganti sementara selagi buku fisik belum tersedia.',
                ],
            ],
            'dongeng_kosong' => [
                'kondisi' => 2,
                'kondisi_label' => 'Kondisi 2 — Buku fisik ditemukan tetapi stok kosong (E-book belum tersedia)',
                'pertanyaan' => 'Apakah buku yang saya cari masih tersedia?',
                'jawaban_pengantar' => 'Berdasarkan contoh pengecekan judul "Kumpulan Dongeng Nusantara Pilihan", buku fisiknya tercatat di katalog namun saat ini stoknya sedang kosong.',
                'buku_fisik' => [
                    'judul' => 'Kumpulan Dongeng Nusantara Pilihan',
                    'penulis' => 'Siti Aminah',
                    'kategori' => 'Cerita Anak',
                    'status' => 'Stok Kosong',
                    'stok' => 0,
                    'lokasi_rak' => 'Rak A2 — Dongeng',
                    'alasan' => 'Berisi cerita rakyat dari berbagai daerah yang sering diminati siswa sekolah dasar.',
                ],
                'ebook_alternatif' => [
                    'tersedia' => false,
                    'pesan' => 'Alternatif E-book untuk topik yang sama belum tersedia di koleksi digital kami. Anda dapat menanyakan jadwal pengembalian buku fisik ke petugas perpustakaan.',
                ],
            ],
            'cerita_sd' => [
                'kondisi' => 1,
                'kondisi_label' => 'Kondisi 1 — Buku fisik ditemukan dan stok tersedia',
                'pertanyaan' => 'Buku cerita apa yang cocok untuk anak SD?',
                'jawaban_pengantar' => 'Untuk anak sekolah dasar, ada buku cerita dengan tema persahabatan dan kehidupan desa yang saat ini masih tersedia di rak bacaan anak.',
                'buku_fisik' => [
                    'judul' => 'Cerita Anak dari Tepi Sungai',
                    'penulis' => 'Dewi Lestariyani',
                    'kategori' => 'Cerita Anak',
                    'status' => 'Tersedia',
                    'stok' => 3,
                    'lokasi_rak' => 'Rak A1 — Bacaan Anak',
                    'alasan' => 'Alurnya sederhana, dekat dengan suasana kampung, dan nyaman dibaca mandiri oleh siswa kelas 3–6 SD.',
                ],
                'ebook_alternatif' => null,
            ],
            'sejarah' => [
                'kondisi' => 1,
                'kondisi_label' => 'Kondisi 1 — Buku fisik ditemukan dan stok tersedia',
                'pertanyaan' => 'Bisa rekomendasikan buku tentang sejarah Indonesia?',
                'jawaban_pengantar' => 'Tersedia buku ringkasan sejarah Indonesia yang tersusun runtut dari masa kerajaan hingga kemerdekaan.',
                'buku_fisik' => [
                    'judul' => 'Jejak Sejarah Indonesia: Dari Kerajaan hingga Kemerdekaan',
                    'penulis' => 'Hendra Wijaya',
                    'kategori' => 'Sejarah & Budaya',
                    'status' => 'Tersedia',
                    'stok' => 2,
                    'lokasi_rak' => 'Rak C1 — Sejarah',
                    'alasan' => 'Cocok untuk tugas sekolah maupun pembaca umum yang ingin memahami garis waktu sejarah nasional.',
                ],
                'ebook_alternatif' => null,
            ],
            'tidak_ada_dengan_ebook' => [
                'kondisi' => 3,
                'kondisi_label' => 'Kondisi 3 — Buku fisik tidak ditemukan (E-book alternatif tersedia)',
                'pertanyaan' => 'Ada buku tentang robotika dasar untuk pemula?',
                'jawaban_pengantar' => 'Buku fisik yang relevan dengan topik robotika dasar belum ditemukan pada koleksi perpustakaan saat ini.',
                'buku_fisik' => null,
                'ebook_alternatif' => [
                    'tersedia' => true,
                    'id' => 3,
                    'judul' => 'Dasar-Dasar Mekanika dan Robot Sederhana',
                    'penulis' => 'Fajar Nugroho',
                    'kategori' => 'Sains & Teknologi',
                    'keterangan' => 'Sistem katalog menemukan bacaan E-book yang mendekati topik Anda untuk dibaca sementara.',
                ],
            ],
            'tidak_ada_tanpa_ebook' => [
                'kondisi' => 3,
                'kondisi_label' => 'Kondisi 3 — Buku fisik tidak ditemukan dan E-book belum tersedia',
                'pertanyaan' => 'Apakah ada buku panduan budidaya ikan hias air tawar?',
                'jawaban_pengantar' => 'Buku fisik yang membahas panduan budidaya ikan hias air tawar belum ditemukan pada koleksi perpustakaan kami.',
                'buku_fisik' => null,
                'ebook_alternatif' => [
                    'tersedia' => false,
                    'pesan' => 'Alternatif E-book yang sesuai juga belum tersedia saat ini. Pertanyaan seperti ini dapat dicatat pada History Pencarian Admin sebagai bahan pertimbangan pengadaan buku baru.',
                ],
            ],
        ];
    }

    public static function assistantConversationHistory(): array
    {
        return [
            [
                'id' => 'conv-1',
                'judul' => 'Pencarian buku tentang hewan',
                'waktu' => 'Contoh sesi aktif',
                'scenario_key' => 'hewan',
            ],
            [
                'id' => 'conv-2',
                'judul' => 'Buku tata surya (stok kosong)',
                'waktu' => 'Simulasi Kondisi 2',
                'scenario_key' => 'tata_surya',
            ],
            [
                'id' => 'conv-3',
                'judul' => 'Topik robotika (tidak ditemukan)',
                'waktu' => 'Simulasi Kondisi 3',
                'scenario_key' => 'tidak_ada_dengan_ebook',
            ],
            [
                'id' => 'conv-4',
                'judul' => 'Budidaya ikan hias (belum ada koleksi)',
                'waktu' => 'Simulasi Kondisi 3',
                'scenario_key' => 'tidak_ada_tanpa_ebook',
            ],
        ];
    }

    public static function adminDashboardSummary(): array
    {
        return [
            'is_sample' => true,
            'metrics' => [
                ['label' => 'Total Judul Buku', 'nilai' => '6', 'keterangan' => 'Data Contoh katalog'],
                ['label' => 'Total Pengunjung Terdaftar', 'nilai' => '5', 'keterangan' => 'Data Contoh pengunjung'],
                ['label' => 'Peminjaman Aktif', 'nilai' => '3', 'keterangan' => 'Data Contoh transaksi'],
                ['label' => 'Pengembalian Tercatat', 'nilai' => '3', 'keterangan' => 'Data Contoh riwayat'],
                ['label' => 'Total Donasi Buku', 'nilai' => '24 eks', 'keterangan' => 'Data Contoh donasi'],
            ],
            'six_month_loans' => [
                ['bulan' => 'Jun', 'jumlah' => 12],
                ['bulan' => 'Jul', 'jumlah' => 18],
                ['bulan' => 'Agu', 'jumlah' => 15],
                ['bulan' => 'Sep', 'jumlah' => 22],
                ['bulan' => 'Okt', 'jumlah' => 19],
                ['bulan' => 'Nov', 'jumlah' => 25],
            ],
            'top_categories' => [
                ['kategori' => 'Cerita Anak', 'jumlah_buku' => 2, 'persen' => 33],
                ['kategori' => 'Sains & Antariksa', 'jumlah_buku' => 1, 'persen' => 17],
                ['kategori' => 'Pengetahuan Alam & Hewan', 'jumlah_buku' => 1, 'persen' => 17],
                ['kategori' => 'Sejarah & Budaya', 'jumlah_buku' => 1, 'persen' => 17],
                ['kategori' => 'Keterampilan & Pertanian', 'jumlah_buku' => 1, 'persen' => 16],
            ],
        ];
    }

    public static function visitors(): array
    {
        return [
            [
                'id' => 1,
                'kode' => 'PGJ-001',
                'nama' => 'Contoh Pengunjung 01 (Pelajar SD)',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'RT 01 Kampung Taman Barang (Contoh)',
                'telepon' => '08xx-xxxx-0001 (Contoh)',
                'tanggal_daftar' => '2026-09-04',
            ],
            [
                'id' => 2,
                'kode' => 'PGJ-002',
                'nama' => 'Contoh Pengunjung 02 (Pelajar SMP)',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'RT 02 Kampung Taman Barang (Contoh)',
                'telepon' => '08xx-xxxx-0002 (Contoh)',
                'tanggal_daftar' => '2026-09-12',
            ],
            [
                'id' => 3,
                'kode' => 'PGJ-003',
                'nama' => 'Contoh Pengunjung 03 (Masyarakat Umum)',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'RT 03 Kampung Taman Barang (Contoh)',
                'telepon' => '08xx-xxxx-0003 (Contoh)',
                'tanggal_daftar' => '2026-10-02',
            ],
            [
                'id' => 4,
                'kode' => 'PGJ-004',
                'nama' => 'Contoh Pengunjung 04 (Pelajar SMA)',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'RT 01 Kampung Taman Barang (Contoh)',
                'telepon' => '08xx-xxxx-0004 (Contoh)',
                'tanggal_daftar' => '2026-10-18',
            ],
            [
                'id' => 5,
                'kode' => 'PGJ-005',
                'nama' => 'Contoh Pengunjung 05 (Masyarakat Umum)',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'RT 04 Kampung Taman Barang (Contoh)',
                'telepon' => '08xx-xxxx-0005 (Contoh)',
                'tanggal_daftar' => '2026-11-05',
            ],
        ];
    }

    public static function loans(): array
    {
        return [
            [
                'id_peminjaman' => 'PJM-2026-001',
                'pengunjung' => 'Contoh Pengunjung 01 (Pelajar SD)',
                'kode_pengunjung' => 'PGJ-001',
                'judul_buku' => 'Perjalanan Mengelilingi Tata Surya',
                'kode_buku' => 'TB-523-02',
                'tanggal_pinjam' => '2026-11-18',
                'tanggal_kembali' => '2026-11-25',
                'status' => 'Terlambat (Contoh)',
                'hari_terlambat' => 3,
                'keterangan' => 'Contoh transaksi melewati jatuh tempo',
            ],
            [
                'id_peminjaman' => 'PJM-2026-002',
                'pengunjung' => 'Contoh Pengunjung 02 (Pelajar SMP)',
                'kode_pengunjung' => 'PGJ-002',
                'judul_buku' => 'Jejak Sejarah Indonesia: Dari Kerajaan hingga Kemerdekaan',
                'kode_buku' => 'TB-959-04',
                'tanggal_pinjam' => '2026-11-24',
                'tanggal_kembali' => '2026-12-01',
                'status' => 'Dipinjam',
                'hari_terlambat' => 0,
                'keterangan' => 'Tugas mata pelajaran IPS',
            ],
            [
                'id_peminjaman' => 'PJM-2026-003',
                'pengunjung' => 'Contoh Pengunjung 03 (Masyarakat Umum)',
                'kode_pengunjung' => 'PGJ-003',
                'judul_buku' => 'Panduan Praktis Berkebun Sayur di Pekarangan',
                'kode_buku' => 'TB-635-06',
                'tanggal_pinjam' => '2026-11-26',
                'tanggal_kembali' => '2026-12-03',
                'status' => 'Dipinjam',
                'hari_terlambat' => 0,
                'keterangan' => 'Bacaan kelompok tani pekarangan',
            ],
        ];
    }

    public static function returns(): array
    {
        return [
            [
                'id_peminjaman' => 'PJM-2026-000A',
                'pengunjung' => 'Contoh Pengunjung 04 (Pelajar SMA)',
                'judul_buku' => 'Mengenal Satwa Nusantara untuk Pembaca Muda',
                'tanggal_pinjam' => '2026-11-10',
                'tanggal_kembali_rencana' => '2026-11-17',
                'tanggal_dikembalikan' => '2026-11-17',
                'status_keterlambatan' => 'Tepat waktu',
                'hari_terlambat' => 0,
                'nominal_denda_contoh' => 0,
            ],
            [
                'id_peminjaman' => 'PJM-2026-000B',
                'pengunjung' => 'Contoh Pengunjung 05 (Masyarakat Umum)',
                'judul_buku' => 'Cerita Anak dari Tepi Sungai',
                'tanggal_pinjam' => '2026-11-05',
                'tanggal_kembali_rencana' => '2026-11-12',
                'tanggal_dikembalikan' => '2026-11-14',
                'status_keterlambatan' => 'Terlambat 2 hari (Contoh)',
                'hari_terlambat' => 2,
                'nominal_denda_contoh' => 2000,
            ],
            [
                'id_peminjaman' => 'PJM-2026-000C',
                'pengunjung' => 'Contoh Pengunjung 01 (Pelajar SD)',
                'judul_buku' => 'Kumpulan Dongeng Nusantara Pilihan',
                'tanggal_pinjam' => '2026-11-01',
                'tanggal_kembali_rencana' => '2026-11-08',
                'tanggal_dikembalikan' => '2026-11-08',
                'status_keterlambatan' => 'Tepat waktu',
                'hari_terlambat' => 0,
                'nominal_denda_contoh' => 0,
            ],
        ];
    }

    public static function fines(): array
    {
        return [
            [
                'id_denda' => 'DND-001',
                'id_peminjaman' => 'PJM-2026-000B',
                'pengunjung' => 'Contoh Pengunjung 05 (Masyarakat Umum)',
                'judul_buku' => 'Cerita Anak dari Tepi Sungai',
                'hari_terlambat' => 2,
                'nominal_contoh' => 'Rp 2.000 (Data Contoh)',
                'status_pembayaran' => 'Lunas (Contoh)',
                'tanggal_catat' => '2026-11-14',
            ],
            [
                'id_denda' => 'DND-002',
                'id_peminjaman' => 'PJM-2026-001',
                'pengunjung' => 'Contoh Pengunjung 01 (Pelajar SD)',
                'judul_buku' => 'Perjalanan Mengelilingi Tata Surya',
                'hari_terlambat' => 3,
                'nominal_contoh' => 'Rp 3.000 (Data Contoh)',
                'status_pembayaran' => 'Belum dibayar',
                'tanggal_catat' => '2026-11-28',
            ],
        ];
    }

    public static function donations(): array
    {
        return [
            [
                'id' => 1,
                'nama_donatur' => 'Donatur Contoh 01 — Karang Taruna Desa',
                'judul_buku' => 'Paket Bacaan Anak & Ensiklopedia Mini',
                'jumlah_buku' => 14,
                'tanggal_donasi' => '2026-10-15',
                'keterangan' => 'Contoh catatan donasi buku layak baca untuk rak anak.',
            ],
            [
                'id' => 2,
                'nama_donatur' => 'Donatur Contoh 02 — Warga Kampung Taman Barang',
                'judul_buku' => 'Buku Keterampilan Berkebun & Kerajinan',
                'jumlah_buku' => 10,
                'tanggal_donasi' => '2026-11-03',
                'keterangan' => 'Contoh catatan hibah buku koleksi pribadi warga.',
            ],
        ];
    }

    public static function llmSearchHistory(): array
    {
        return [
            [
                'id' => 1,
                'tanggal' => '2026-11-26',
                'pertanyaan' => 'Apakah ada buku panduan budidaya ikan hias air tawar?',
                'kata_kunci' => 'budidaya ikan hias',
                'hasil_fisik' => 'Tidak ditemukan',
                'alternatif_ebook' => 'Tidak tersedia',
                'status' => 'Belum ditindaklanjuti',
                'catatan_petugas' => '',
            ],
            [
                'id' => 2,
                'tanggal' => '2026-11-24',
                'pertanyaan' => 'Ada buku tentang robotika dasar untuk pemula?',
                'kata_kunci' => 'robotika dasar',
                'hasil_fisik' => 'Tidak ditemukan',
                'alternatif_ebook' => 'Ditemukan (EB-003)',
                'status' => 'Belum ditindaklanjuti',
                'catatan_petugas' => '',
            ],
            [
                'id' => 3,
                'tanggal' => '2026-11-19',
                'pertanyaan' => 'Buku kamus bahasa Inggris bergambar untuk anak SD',
                'kata_kunci' => 'kamus bahasa inggris anak',
                'hasil_fisik' => 'Tidak ditemukan',
                'alternatif_ebook' => 'Tidak tersedia',
                'status' => 'Sudah ditindaklanjuti',
                'catatan_petugas' => 'Dimasukkan ke daftar usulan pengadaan triwulan berikutnya (Contoh).',
            ],
        ];
    }

    public static function staffUsers(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Pengelola Contoh (Admin)',
                'username' => 'admin.contoh',
                'peran' => 'Admin',
                'hak_akses' => 'Kelola seluruh data, laporan, profil, dan akun petugas',
                'status' => 'Aktif (Contoh)',
            ],
            [
                'id' => 2,
                'nama' => 'Petugas Layanan Contoh 01',
                'username' => 'petugas.contoh1',
                'peran' => 'Petugas',
                'hak_akses' => 'Kelola buku, pengunjung, peminjaman, pengembalian, donasi, E-book',
                'status' => 'Aktif (Contoh)',
            ],
        ];
    }
}
