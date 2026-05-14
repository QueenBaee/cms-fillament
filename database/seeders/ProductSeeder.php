<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $sewa = Category::where('name', 'Sewa Generator')->first()->id;
        $perawatan = Category::where('name', 'Jasa Perawatan')->first()->id;
        $penjualan = Category::where('name', 'Penjualan Unit')->first()->id;

        $products = [
            [
                'category_id'    => $sewa,
                'name'           => 'Sewa Genset Silent 20 kVA',
                'excerpt'        => 'Genset silent 20 kVA ideal untuk kantor, toko, dan acara skala kecil. Suara halus, bahan bakar irit.',
                'description'    => '<p>Layanan sewa genset silent 20 kVA kami cocok untuk kebutuhan daya cadangan kantor, toko retail, dan acara indoor. Unit dilengkapi dengan peredam suara sehingga tidak mengganggu lingkungan sekitar.</p><p>Setiap unit dikirim dalam kondisi prima, telah melalui pengecekan teknis menyeluruh, dan disertai operator berpengalaman jika diperlukan. Tersedia paket harian, mingguan, dan bulanan.</p>',
                'specifications' => [
                    'Daya Terpasang'   => '20 kVA / 16 kW',
                    'Tegangan Output'  => '220V / 380V',
                    'Frekuensi'        => '50 Hz',
                    'Mesin'            => 'Diesel 4-silinder',
                    'Konsumsi BBM'     => '±4 liter/jam',
                    'Dimensi'          => '1.800 × 750 × 1.100 mm',
                    'Berat'            => '±480 kg',
                    'Tingkat Kebisingan' => '≤65 dB(A) pada 7 m',
                ],
                'is_published'   => true,
                'sort_order'     => 1,
            ],
            [
                'category_id'    => $sewa,
                'name'           => 'Sewa Genset Silent 60 kVA',
                'excerpt'        => 'Genset silent 60 kVA untuk kebutuhan daya menengah — restoran, hotel butik, dan perkantoran.',
                'description'    => '<p>Unit genset silent 60 kVA kami merupakan pilihan andalan untuk bisnis yang membutuhkan pasokan daya stabil tanpa gangguan kebisingan. Cocok untuk restoran, hotel butik, klinik, dan gedung perkantoran skala menengah.</p><p>Dilengkapi sistem ATS (Automatic Transfer Switch) opsional untuk perpindahan daya otomatis saat PLN padam. Pengiriman dan pemasangan ditangani oleh tim teknisi bersertifikat kami.</p>',
                'specifications' => [
                    'Daya Terpasang'   => '60 kVA / 48 kW',
                    'Tegangan Output'  => '220V / 380V',
                    'Frekuensi'        => '50 Hz',
                    'Mesin'            => 'Diesel Turbo 4-silinder',
                    'Konsumsi BBM'     => '±12 liter/jam',
                    'Dimensi'          => '2.400 × 900 × 1.400 mm',
                    'Berat'            => '±950 kg',
                    'Tingkat Kebisingan' => '≤68 dB(A) pada 7 m',
                ],
                'is_published'   => true,
                'sort_order'     => 2,
            ],
            [
                'category_id'    => $sewa,
                'name'           => 'Sewa Genset Open 100 kVA',
                'excerpt'        => 'Genset open frame 100 kVA bertenaga tinggi untuk proyek konstruksi dan industri.',
                'description'    => '<p>Genset open frame 100 kVA dirancang untuk lingkungan kerja berat seperti proyek konstruksi, pabrik, dan area industri. Desain terbuka memudahkan akses perawatan di lapangan.</p><p>Tersedia dengan tangki bahan bakar kapasitas besar untuk operasi jangka panjang tanpa perlu pengisian ulang yang sering. Tim kami siap memberikan dukungan teknis 24 jam selama masa sewa.</p>',
                'specifications' => [
                    'Daya Terpasang'   => '100 kVA / 80 kW',
                    'Tegangan Output'  => '380V / 3-phase',
                    'Frekuensi'        => '50 Hz',
                    'Mesin'            => 'Diesel Turbo 6-silinder',
                    'Konsumsi BBM'     => '±20 liter/jam',
                    'Kapasitas Tangki' => '200 liter',
                    'Dimensi'          => '2.800 × 1.000 × 1.500 mm',
                    'Berat'            => '±1.400 kg',
                ],
                'is_published'   => true,
                'sort_order'     => 3,
            ],
            [
                'category_id'    => $sewa,
                'name'           => 'Sewa Genset Event 250 kVA',
                'excerpt'        => 'Solusi daya lengkap untuk konser, pameran, dan event berskala besar.',
                'description'    => '<p>Paket sewa genset event 250 kVA kami adalah solusi daya terpadu untuk penyelenggara acara berskala besar. Cocok untuk konser musik, pameran dagang, festival, dan acara korporat outdoor.</p><p>Paket sudah termasuk kabel distribusi, panel distribusi daya, dan teknisi standby selama acara berlangsung. Kami berpengalaman menangani event nasional dan internasional di seluruh Indonesia.</p>',
                'specifications' => [
                    'Daya Terpasang'   => '250 kVA / 200 kW',
                    'Tegangan Output'  => '380V / 3-phase',
                    'Frekuensi'        => '50 Hz',
                    'Mesin'            => 'Diesel Turbo 6-silinder',
                    'Konsumsi BBM'     => '±50 liter/jam',
                    'Kapasitas Tangki' => '500 liter',
                    'Fitur Tambahan'   => 'Panel distribusi, kabel 50m, teknisi standby',
                ],
                'is_published'   => true,
                'sort_order'     => 4,
            ],
            [
                'category_id'    => $perawatan,
                'name'           => 'Servis & Perawatan Berkala Genset',
                'excerpt'        => 'Paket perawatan rutin genset untuk menjaga performa optimal dan memperpanjang usia mesin.',
                'description'    => '<p>Program perawatan berkala kami dirancang untuk memastikan genset Anda selalu dalam kondisi prima. Teknisi bersertifikat kami akan melakukan pengecekan menyeluruh meliputi sistem bahan bakar, sistem pendingin, sistem kelistrikan, dan komponen mekanis.</p><p>Tersedia paket bulanan, triwulanan, dan tahunan. Setiap kunjungan disertai laporan kondisi unit secara tertulis. Kami melayani semua merek genset: Perkins, Cummins, Mitsubishi, Stamford, dan lainnya.</p>',
                'specifications' => [
                    'Cakupan Servis'   => 'Semua merek genset',
                    'Kapasitas'        => '10 kVA – 2.000 kVA',
                    'Paket Tersedia'   => 'Bulanan, Triwulanan, Tahunan',
                    'Laporan'          => 'Tertulis setiap kunjungan',
                    'Garansi Servis'   => '30 hari',
                ],
                'is_published'   => true,
                'sort_order'     => 5,
            ],
            [
                'category_id'    => $perawatan,
                'name'           => 'Perbaikan & Overhaul Genset',
                'excerpt'        => 'Layanan perbaikan darurat dan overhaul total untuk genset yang mengalami kerusakan.',
                'description'    => '<p>Tim teknisi kami siap menangani perbaikan darurat genset Anda dalam waktu respons cepat. Mulai dari kerusakan ringan seperti penggantian filter dan aki, hingga overhaul total mesin dan alternator.</p><p>Kami menyediakan suku cadang original dan aftermarket berkualitas untuk semua merek utama. Estimasi biaya diberikan sebelum pekerjaan dimulai — tidak ada biaya tersembunyi.</p>',
                'specifications' => [
                    'Waktu Respons'    => '2–4 jam (area Jabodetabek)',
                    'Cakupan'          => 'Perbaikan ringan hingga overhaul total',
                    'Suku Cadang'      => 'Original & aftermarket berkualitas',
                    'Garansi Perbaikan' => '90 hari',
                    'Layanan Darurat'  => '24 jam / 7 hari',
                ],
                'is_published'   => true,
                'sort_order'     => 6,
            ],
            [
                'category_id'    => $penjualan,
                'name'           => 'Jual Genset Baru Perkins 100 kVA',
                'excerpt'        => 'Genset baru bermesin Perkins 100 kVA, garansi resmi, siap kirim ke seluruh Indonesia.',
                'description'    => '<p>Kami menyediakan genset baru bermesin Perkins 100 kVA dengan alternator Stamford. Perkins adalah mesin diesel terpercaya yang digunakan di lebih dari 180 negara, dikenal dengan keandalan dan efisiensi bahan bakarnya.</p><p>Setiap unit dilengkapi garansi resmi 1 tahun atau 1.000 jam operasi, buku manual, dan sertifikat uji pabrik. Pengiriman ke seluruh Indonesia dengan asuransi pengiriman.</p>',
                'specifications' => [
                    'Mesin'            => 'Perkins 1104A-44TG2',
                    'Alternator'       => 'Stamford UCI274E',
                    'Daya Standby'     => '110 kVA / 88 kW',
                    'Daya Prime'       => '100 kVA / 80 kW',
                    'Tegangan'         => '380V / 3-phase / 50Hz',
                    'Garansi'          => '1 tahun / 1.000 jam',
                    'Sertifikasi'      => 'SNI, CE',
                ],
                'is_published'   => true,
                'sort_order'     => 7,
            ],
            [
                'category_id'    => $penjualan,
                'name'           => 'Jual Genset Bekas Rekondisi 60 kVA',
                'excerpt'        => 'Genset bekas rekondisi 60 kVA, telah melalui overhaul penuh, harga terjangkau dengan kualitas terjamin.',
                'description'    => '<p>Pilihan ekonomis untuk bisnis yang membutuhkan genset berkualitas dengan anggaran terbatas. Setiap unit bekas rekondisi kami telah melalui proses overhaul penuh: penggantian komponen aus, pengecatan ulang, dan uji beban selama 8 jam.</p><p>Dilengkapi sertifikat rekondisi dan garansi 6 bulan. Stok terbatas — hubungi kami untuk ketersediaan unit terkini.</p>',
                'specifications' => [
                    'Kondisi'          => 'Bekas rekondisi (overhaul penuh)',
                    'Daya'             => '60 kVA / 48 kW',
                    'Mesin'            => 'Diesel (merek bervariasi per stok)',
                    'Uji Beban'        => '8 jam sebelum pengiriman',
                    'Garansi'          => '6 bulan',
                    'Stok'             => 'Terbatas — konfirmasi ketersediaan',
                ],
                'is_published'   => true,
                'sort_order'     => 8,
            ],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}
