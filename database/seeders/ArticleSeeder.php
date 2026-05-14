<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $berita    = Category::where('name', 'Berita & Update')->first()->id;
        $tips      = Category::where('name', 'Tips & Panduan')->first()->id;
        $referensi = Category::where('name', 'Referensi Proyek')->first()->id;

        $articles = [
            [
                'category_id'  => $referensi,
                'title'        => 'Suksesnya Pasokan Daya untuk Java Jazz Festival 2024',
                'excerpt'      => 'Kami dipercaya menyediakan 4 unit genset 250 kVA untuk mendukung penuh perhelatan Java Jazz Festival 2024 di JIExpo Kemayoran.',
                'content'      => '<p>Pada bulan Maret 2024, tim kami mendapat kepercayaan untuk menjadi penyedia daya utama di Java Jazz Festival 2024 yang berlangsung selama tiga hari di JIExpo Kemayoran, Jakarta.</p><p>Sebanyak 4 unit genset silent 250 kVA kami kerahkan untuk memastikan pasokan daya yang stabil bagi panggung utama, panggung pendukung, area pameran, dan fasilitas umum. Tim teknisi standby kami berjaga selama 72 jam penuh tanpa gangguan.</p><p>Hasilnya: nol downtime selama festival berlangsung. Penyelenggara menyatakan kepuasan penuh atas profesionalisme dan keandalan layanan kami. Ini adalah ketiga kalinya kami dipercaya untuk event bergengsi ini.</p><h2>Detail Proyek</h2><ul><li>Lokasi: JIExpo Kemayoran, Jakarta</li><li>Durasi: 3 hari (72 jam operasi)</li><li>Unit yang digunakan: 4 × Genset Silent 250 kVA</li><li>Total daya: 1.000 kVA</li><li>Tim teknisi: 6 orang standby</li></ul>',
                'is_published' => true,
                'published_at' => '2024-03-15 08:00:00',
            ],
            [
                'category_id'  => $referensi,
                'title'        => 'Proyek Pembangunan Gedung Perkantoran di Sudirman — 8 Bulan Tanpa Gangguan',
                'excerpt'      => 'Selama 8 bulan proyek konstruksi gedung 32 lantai di kawasan Sudirman, genset kami menjadi tulang punggung pasokan daya di lapangan.',
                'content'      => '<p>Proyek pembangunan gedung perkantoran 32 lantai di kawasan Sudirman, Jakarta Pusat, membutuhkan pasokan daya yang andal selama fase konstruksi. Kontraktor utama mempercayakan kebutuhan ini kepada kami sejak Januari hingga Agustus 2024.</p><p>Kami menyediakan 2 unit genset open frame 200 kVA yang beroperasi secara bergantian untuk memastikan ketersediaan daya 24/7. Sistem monitoring jarak jauh kami memungkinkan tim teknisi memantau kondisi unit secara real-time dan merespons potensi masalah sebelum terjadi gangguan.</p><p>Selama 8 bulan operasi, tidak ada satu pun insiden pemadaman yang disebabkan oleh kegagalan genset. Proyek selesai tepat waktu, dan kontraktor telah memperpanjang kontrak untuk proyek berikutnya.</p>',
                'is_published' => true,
                'published_at' => '2024-09-02 09:00:00',
            ],
            [
                'category_id'  => $tips,
                'title'        => '5 Tanda Genset Anda Perlu Segera Diservis',
                'excerpt'      => 'Jangan tunggu genset mati total. Kenali 5 tanda peringatan dini ini agar Anda bisa bertindak sebelum terjadi kerusakan serius.',
                'content'      => '<p>Genset yang tidak dirawat dengan baik bisa mogok di saat yang paling tidak tepat — tepat ketika Anda paling membutuhkannya. Berikut adalah 5 tanda yang harus Anda waspadai:</p><h2>1. Asap Hitam atau Putih Berlebihan</h2><p>Asap hitam menandakan pembakaran tidak sempurna, biasanya akibat filter udara kotor atau injector bermasalah. Asap putih bisa mengindikasikan kebocoran coolant ke ruang bakar — masalah serius yang harus segera ditangani.</p><h2>2. Genset Sulit Dinyalakan</h2><p>Jika genset membutuhkan beberapa kali percobaan sebelum menyala, periksa kondisi aki, busi (untuk genset bensin), atau sistem injeksi bahan bakar.</p><h2>3. Konsumsi Bahan Bakar Meningkat Drastis</h2><p>Peningkatan konsumsi BBM lebih dari 20% tanpa perubahan beban adalah tanda ada komponen yang tidak bekerja efisien.</p><h2>4. Getaran atau Suara Tidak Normal</h2><p>Suara ketukan, getaran berlebih, atau bunyi berdecit adalah tanda ada komponen mekanis yang aus atau longgar.</p><h2>5. Tegangan Output Tidak Stabil</h2><p>Tegangan yang naik-turun dapat merusak peralatan elektronik yang terhubung. Segera periksa AVR (Automatic Voltage Regulator) dan kondisi alternator.</p><p><strong>Jangan tunda servis!</strong> Hubungi tim kami untuk jadwal perawatan berkala dan hindari biaya perbaikan yang jauh lebih mahal.</p>',
                'is_published' => true,
                'published_at' => '2024-10-10 10:00:00',
            ],
            [
                'category_id'  => $tips,
                'title'        => 'Cara Menghitung Kebutuhan Daya Genset yang Tepat',
                'excerpt'      => 'Memilih kapasitas genset yang salah bisa merugikan. Pelajari cara menghitung kebutuhan daya yang tepat untuk bisnis Anda.',
                'content'      => '<p>Salah satu kesalahan paling umum saat menyewa atau membeli genset adalah memilih kapasitas yang tidak sesuai. Genset terlalu kecil akan overload, sementara genset terlalu besar boros bahan bakar dan biaya.</p><h2>Langkah 1: Daftar Semua Peralatan</h2><p>Catat semua peralatan yang akan menggunakan daya genset beserta daya masing-masing (tertera di label atau buku manual).</p><h2>Langkah 2: Hitung Total Watt</h2><p>Jumlahkan semua daya peralatan. Perhatikan bahwa motor listrik (AC, pompa, lift) membutuhkan daya starting 3–6× daya normalnya.</p><h2>Langkah 3: Tambahkan Safety Factor</h2><p>Kalikan total daya dengan 1,25 (tambah 25% sebagai cadangan). Ini mencegah genset beroperasi di kapasitas penuh terus-menerus.</p><h2>Langkah 4: Konversi ke kVA</h2><p>Bagi total watt dengan power factor (biasanya 0,8): <strong>kVA = Total Watt ÷ (1.000 × 0,8)</strong></p><p>Contoh: Total beban 40.000 watt → 40.000 ÷ 800 = 50 kVA. Pilih genset 60 kVA untuk keamanan.</p><p>Masih bingung? Tim konsultan kami siap membantu menghitung kebutuhan daya Anda secara gratis. Hubungi kami sekarang.</p>',
                'is_published' => true,
                'published_at' => '2024-11-05 08:30:00',
            ],
            [
                'category_id'  => $berita,
                'title'        => 'Kami Resmi Memperluas Layanan ke Wilayah Jawa Tengah dan DIY',
                'excerpt'      => 'Mulai Januari 2025, kami hadir di Semarang dan Yogyakarta untuk melayani kebutuhan sewa dan perawatan genset di wilayah Jawa Tengah dan DIY.',
                'content'      => '<p>Dengan bangga kami mengumumkan ekspansi layanan ke wilayah Jawa Tengah dan Daerah Istimewa Yogyakarta mulai Januari 2025.</p><p>Dua kantor cabang baru kami berlokasi di:</p><ul><li><strong>Semarang:</strong> Jl. Pemuda No. 45, Semarang Tengah</li><li><strong>Yogyakarta:</strong> Jl. Ring Road Utara No. 12, Sleman</li></ul><p>Dengan kehadiran ini, kami dapat memberikan respons lebih cepat untuk pelanggan di wilayah Jawa Tengah dan DIY, termasuk layanan darurat 24 jam dengan waktu respons maksimal 3 jam untuk area kota.</p><p>Armada di kedua cabang mencakup genset silent 20–250 kVA dan tim teknisi bersertifikat yang siap melayani kebutuhan sewa, perawatan, dan perbaikan genset Anda.</p>',
                'is_published' => true,
                'published_at' => '2025-01-08 07:00:00',
            ],
        ];

        foreach ($articles as $data) {
            Article::create($data);
        }
    }
}
