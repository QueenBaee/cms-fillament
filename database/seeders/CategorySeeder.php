<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Product categories
            ['name' => 'Sewa Generator', 'type' => 'product', 'description' => 'Layanan sewa genset untuk berbagai kebutuhan industri dan komersial.'],
            ['name' => 'Jasa Perawatan', 'type' => 'product', 'description' => 'Perawatan dan servis berkala genset dan peralatan mekanikal.'],
            ['name' => 'Penjualan Unit', 'type' => 'product', 'description' => 'Penjualan genset baru dan bekas berkualitas.'],

            // Article categories
            ['name' => 'Berita & Update', 'type' => 'article', 'description' => 'Berita terbaru seputar perusahaan dan industri.'],
            ['name' => 'Tips & Panduan', 'type' => 'article', 'description' => 'Tips perawatan dan panduan penggunaan genset.'],
            ['name' => 'Referensi Proyek', 'type' => 'article', 'description' => 'Dokumentasi proyek dan klien yang telah kami tangani.'],
        ];

        foreach ($categories as $data) {
            Category::create($data);
        }
    }
}
