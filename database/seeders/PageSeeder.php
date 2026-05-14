<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title'        => 'Tentang Kami',
                'content'      => '<h2>Siapa Kami</h2><p>PT Daya Prima Nusantara adalah perusahaan penyedia solusi daya listrik terpercaya yang telah berdiri sejak 2005. Selama hampir dua dekade, kami telah melayani ratusan klien dari berbagai sektor industri di seluruh Indonesia.</p><p>Berawal dari usaha kecil sewa genset di Jakarta, kini kami telah berkembang menjadi perusahaan dengan armada lebih dari 150 unit genset, tim teknisi bersertifikat, dan jaringan layanan yang mencakup Jawa, Bali, dan Sumatera.</p><h2>Visi Kami</h2><p>Menjadi mitra solusi daya listrik terpercaya nomor satu di Indonesia, yang dikenal atas keandalan, profesionalisme, dan komitmen terhadap kepuasan pelanggan.</p><h2>Misi Kami</h2><ul><li>Menyediakan layanan sewa dan perawatan genset berkualitas tinggi dengan harga yang kompetitif.</li><li>Memastikan setiap pelanggan mendapatkan solusi daya yang tepat sesuai kebutuhan spesifik mereka.</li><li>Membangun hubungan jangka panjang dengan pelanggan berdasarkan kepercayaan dan hasil nyata.</li><li>Terus berinovasi dalam teknologi dan layanan untuk menghadapi tantangan industri yang terus berkembang.</li></ul><h2>Mengapa Memilih Kami</h2><ul><li><strong>Pengalaman 19+ tahun</strong> di industri solusi daya listrik.</li><li><strong>Armada 150+ unit</strong> genset dari 20 kVA hingga 2.000 kVA.</li><li><strong>Teknisi bersertifikat</strong> dengan pelatihan dari produsen mesin terkemuka.</li><li><strong>Layanan 24/7</strong> termasuk respons darurat.</li><li><strong>Jangkauan nasional</strong> dengan kantor di Jakarta, Semarang, dan Yogyakarta.</li></ul>',
                'is_published' => true,
            ],
            [
                'title'        => 'Karir',
                'content'      => '<h2>Bergabunglah dengan Tim Kami</h2><p>PT Daya Prima Nusantara selalu mencari individu berbakat dan berdedikasi untuk bergabung dalam tim kami yang terus berkembang. Kami percaya bahwa karyawan adalah aset terbesar perusahaan.</p><h2>Budaya Kerja</h2><p>Kami membangun lingkungan kerja yang kolaboratif, inovatif, dan berorientasi pada hasil. Setiap anggota tim dihargai kontribusinya dan didukung untuk terus berkembang secara profesional.</p><h2>Posisi yang Sering Kami Butuhkan</h2><ul><li>Teknisi Genset (pengalaman min. 2 tahun)</li><li>Sales Engineer</li><li>Koordinator Lapangan</li><li>Staf Administrasi & Keuangan</li><li>Driver & Helper Pengiriman</li></ul><h2>Cara Melamar</h2><p>Kirimkan CV dan surat lamaran Anda ke <strong>hrd@dayaprimanusantara.co.id</strong> dengan subjek: <em>[Posisi yang Dilamar] – Nama Anda</em>.</p><p>Kami akan menghubungi kandidat yang memenuhi kualifikasi dalam 14 hari kerja.</p>',
                'is_published' => true,
            ],
        ];

        foreach ($pages as $data) {
            Page::create($data);
        }
    }
}
