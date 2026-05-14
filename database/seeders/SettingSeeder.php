<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'company_name'  => 'PT Daya Prima Nusantara',
            'tagline'       => 'Solusi Daya Listrik Terpercaya untuk Bisnis Anda',
            'address'       => 'Jl. Raya Industri No. 88, Cakung, Jakarta Timur 13910',
            'phone'         => '+62 21 4600 8800',
            'whatsapp'      => '628118008800',
            'email'         => 'info@dayaprimanusantara.co.id',
            'facebook'      => 'https://facebook.com/dayaprimanusantara',
            'instagram'     => 'https://instagram.com/dayaprimanusantara',
            'youtube'       => 'https://youtube.com/@dayaprimanusantara',
            'footer_text'   => '© ' . date('Y') . ' PT Daya Prima Nusantara. Seluruh hak cipta dilindungi.',
            'logo'          => '',
            'meta_description' => 'PT Daya Prima Nusantara — penyedia layanan sewa genset, perawatan, dan penjualan unit genset terpercaya di Indonesia sejak 2005.',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
