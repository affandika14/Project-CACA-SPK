<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alternative;
use Illuminate\Support\Facades\DB;

class AlternativeSeeder extends Seeder
{
    public function run()
    {
        // Menonaktifkan foreign key check agar truncate aman jika ada relasi
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Alternative::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $alternatives = [
            // SOCIAL MEDIA & MESSAGING (Umum)
            ['name' => 'Instagram', 'category' => 'Kuliner, Fashion, Teknologi, Jasa, Pendidikan, Kecantikan'],
            ['name' => 'TikTok', 'category' => 'Kuliner, Fashion, Teknologi, Jasa, Pendidikan, Kecantikan'],
            ['name' => 'Facebook', 'category' => 'Kuliner, Fashion, Teknologi, Jasa, Pendidikan, Kecantikan'],
            ['name' => 'Whatsapp Business', 'category' => 'Kuliner, Fashion, Teknologi, Jasa, Otomotif'],
            ['name' => 'Youtube', 'category' => 'Kuliner, Fashion, Teknologi, Jasa, Pendidikan, Kecantikan'],
            ['name' => 'Telegram', 'category' => 'Teknologi, Jasa, Pendidikan'],
            ['name' => 'Line Official Account', 'category' => 'Kuliner, Fashion, Jasa'],
            ['name' => 'Twitter (X)', 'category' => 'Teknologi, Jasa, Pendidikan'],
            ['name' => 'Pinterest', 'category' => 'Fashion, Kecantikan, Jasa'],
            ['name' => 'SnackVideo', 'category' => 'Kuliner, Fashion, Jasa'],

            // ADS & SEO
            ['name' => 'Google Ads', 'category' => 'Kuliner, Fashion, Teknologi, Jasa, Pendidikan'],
            ['name' => 'Google My Business', 'category' => 'Kuliner, Jasa, Otomotif'],
            ['name' => 'SEO', 'category' => 'Teknologi, Jasa, Pendidikan, Fashion'],
            ['name' => 'Website', 'category' => 'Fashion, Teknologi, Jasa, Pendidikan'],
            ['name' => 'Blog', 'category' => 'Teknologi, Jasa, Pendidikan'],
            ['name' => 'Email Marketing', 'category' => 'Jasa, Teknologi, Pendidikan'],

            // E-COMMERCE & LIVE (Produk Fisik)
            ['name' => 'Shopee', 'category' => 'Fashion, Teknologi, Kecantikan, Kuliner'],
            ['name' => 'Shopee Live', 'category' => 'Fashion, Kecantikan, Kuliner'],
            ['name' => 'Tokopedia', 'category' => 'Fashion, Teknologi, Kecantikan, Kuliner'],
            ['name' => 'Tokopedia Live', 'category' => 'Fashion, Kecantikan, Kuliner'],
            ['name' => 'Lazada', 'category' => 'Fashion, Teknologi, Kecantikan'],
            ['name' => 'Bukalapak', 'category' => 'Fashion, Teknologi'],
            ['name' => 'Blibli', 'category' => 'Fashion, Teknologi, Kecantikan'],

            // FOOD DELIVERY (Khusus Kuliner)
            ['name' => 'Traveloka Eats', 'category' => 'Kuliner'],
            ['name' => 'GrabFood', 'category' => 'Kuliner'],
            ['name' => 'GoFood', 'category' => 'Kuliner'],
            ['name' => 'Maxim', 'category' => 'Kuliner, Jasa'],

            // INFLUENCER & AFFILIATE
            ['name' => 'Influencer Instagram', 'category' => 'Kuliner, Fashion, Kecantikan, Jasa'],
            ['name' => 'Influencer TikTok', 'category' => 'Kuliner, Fashion, Kecantikan, Jasa'],
            ['name' => 'Affiliate Marketing', 'category' => 'Fashion, Teknologi, Kecantikan'],
        ];

        foreach ($alternatives as $alt) {
            Alternative::create($alt);
        }
    }
}