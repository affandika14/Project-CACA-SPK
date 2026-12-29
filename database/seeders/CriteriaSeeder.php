<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;
use App\Models\SubCriteria;

class CriteriaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'code' => 'K1', 'name' => 'Biaya Iklan (Cost)', 'type' => 'cost',
                'subs' => [
                    ['name' => 'Biaya per klik (CPC)', 'weight_value' => 4],
                    ['name' => 'Biaya per seribu tayangan (CPM)', 'weight_value' => 3],
                    ['name' => 'Biaya per konversi (CPA)', 'weight_value' => 2],
                    ['name' => 'Biaya tinggi', 'weight_value' => 1],
                ]
            ],
            [
                'code' => 'K2', 'name' => 'Jangakauan & Targeting (Reach)', 'type' => 'benefit',
                'subs' => [
                    ['name' => 'Luas jangkauan audiens', 'weight_value' => 4],
                    ['name' => 'Ketepatan Targeting', 'weight_value' => 3],
                    ['name' => 'Relevansi audiens dengan bisnis kuliner', 'weight_value' => 2],
                    ['name' => 'Jangkauan terbatas', 'weight_value' => 1],
                ]
            ],
            [
                'code' => 'K3', 'name' => 'Engagement Rate', 'type' => 'benefit',
                'subs' => [
                    ['name' => 'Like & share', 'weight_value' => 4],
                    ['name' => 'Komentar & Interaksi', 'weight_value' => 3],
                    ['name' => 'Potensi Viral', 'weight_value' => 2],
                    ['name' => 'Engagement rendah', 'weight_value' => 1],
                ]
            ],
            [
                'code' => 'K4', 'name' => 'Kemudahan Pengguna', 'type' => 'benefit',
                'subs' => [
                    ['name' => 'Kemudahan pembuatan konten', 'weight_value' => 4],
                    ['name' => 'Kemudahan navigasi dashboard iklan', 'weight_value' => 3],
                    ['name' => 'Bantuan & tutorial support', 'weight_value' => 2],
                    ['name' => 'Sulit digunakan', 'weight_value' => 1],
                ]
            ],
            [
                'code' => 'K5', 'name' => 'Potensi Konversi', 'type' => 'benefit',
                'subs' => [
                    ['name' => 'Klik ke pembelian tinggi', 'weight_value' => 4],
                    ['name' => 'Cocok untuk produk makanan', 'weight_value' => 3],
                    ['name' => 'Efektivitas Funnel', 'weight_value' => 2],
                    ['name' => 'Rasio Konversi Rendah', 'weight_value' => 1],
                ]
            ],
            [
                'code' => 'K6', 'name' => 'Fitur Analitik', 'type' => 'benefit',
                'subs' => [
                    ['name' => 'Kelengkapan Insight', 'weight_value' => 4],
                    ['name' => 'Kemudahan Interpretasi laporan', 'weight_value' => 3],
                    ['name' => 'Pemantauan performa secara realtime', 'weight_value' => 2],
                    ['name' => 'Fitur analitik terbatas', 'weight_value' => 1],
                ]
            ],
            [
                'code' => 'K7', 'name' => 'Dukungan Konten Kreatif', 'type' => 'benefit',
                'subs' => [
                    ['name' => 'Dukungan konten video', 'weight_value' => 4],
                    ['name' => 'Ketersediaan format kreatif', 'weight_value' => 3],
                    ['name' => 'Keselarasan dengan brand', 'weight_value' => 2],
                    ['name' => 'Fitur kreatif terbatas', 'weight_value' => 1],
                ]
            ],
        ];

        foreach ($data as $item) {
            $criteria = Criteria::create([
                'code' => $item['code'],
                'name' => $item['name'],
                'type' => $item['type'],
                'weight' => 0
            ]);

            foreach ($item['subs'] as $sub) {
                SubCriteria::create([
                    'criteria_id' => $criteria->id,
                    'name' => $sub['name'],
                    'weight_value' => $sub['weight_value']
                ]);
            }
        }
    }
}