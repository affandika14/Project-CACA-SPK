<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpkMarketingSeeder extends Seeder
{
    public function run()
    {
        // --- DATA KRITERIA & SUB KRITERIA ---
        $criterias = [
            [
                'nama' => 'Biaya Iklan (Cost)',
                'subs' => [
                    ['nama' => 'Biaya per klik (CPC)', 'bobot' => 4],
                    ['nama' => 'Biaya per seribu tayangan (CPM)', 'bobot' => 3],
                    ['nama' => 'Biaya per konversi (CPA)', 'bobot' => 2],
                    ['nama' => 'Biaya tinggi', 'bobot' => 1],
                ]
            ],
            [
                'nama' => 'Jangkauan & Targeting (Reach)',
                'subs' => [
                    ['nama' => 'Luas jangkauan audiens', 'bobot' => 4],
                    ['nama' => 'Ketepatan Targeting', 'bobot' => 3],
                    ['nama' => 'Relevansi audiens dengan bisnis kuliner', 'bobot' => 2],
                    ['nama' => 'Jangkauan terbatas', 'bobot' => 1],
                ]
            ],
            [
                'nama' => 'Engagement Rate',
                'subs' => [
                    ['nama' => 'Like & share', 'bobot' => 4],
                    ['nama' => 'Komentar & Interaksi', 'bobot' => 3],
                    ['nama' => 'Potensi Viral', 'bobot' => 2],
                    ['nama' => 'Engagement rendah', 'bobot' => 1],
                ]
            ],
            [
                'nama' => 'Kemudahan Pengguna',
                'subs' => [
                    ['nama' => 'Kemudahan pembuatan konten', 'bobot' => 4],
                    ['nama' => 'Kemudahan navigasi dashboard iklan', 'bobot' => 3],
                    ['nama' => 'Bantuan & tutorial support', 'bobot' => 2],
                    ['nama' => 'Sulit digunakan', 'bobot' => 1],
                ]
            ],
            [
                'nama' => 'Potensi Konversi',
                'subs' => [
                    ['nama' => 'Klik ke pembelian tinggi', 'bobot' => 4],
                    ['nama' => 'Cocok untuk produk makanan', 'bobot' => 3],
                    ['nama' => 'Efektivitas Funnel', 'bobot' => 2],
                    ['nama' => 'Rasio Konversi Rendah', 'bobot' => 1],
                ]
            ],
            [
                'nama' => 'Fitur Analitik',
                'subs' => [
                    ['nama' => 'Kelengkapan Insight', 'bobot' => 4],
                    ['nama' => 'Kemudahan Interpretasi laporan', 'bobot' => 3],
                    ['nama' => 'Pemantauan performa secara realtime', 'bobot' => 2],
                    ['nama' => 'Fitur analitik terbatas', 'bobot' => 1],
                ]
            ],
            [
                'nama' => 'Dukungan Konten Kreatif',
                'subs' => [
                    ['nama' => 'Dukungan konten video', 'bobot' => 4],
                    ['nama' => 'Ketersediaan format kreatif', 'bobot' => 3],
                    ['nama' => 'Keselarasan dengan brand', 'bobot' => 2],
                    ['nama' => 'Fitur kreatif terbatas', 'bobot' => 1],
                ]
            ],
        ];

        foreach ($criterias as $c) {
            $criteriaId = DB::table('kriterias')->insertGetId([
                'nama_kriteria' => $c['nama'],
                'bobot' => 0, // Akan terupdate otomatis saat proses AHP
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($c['subs'] as $s) {
                DB::table('sub_kriterias')->insert([
                    'id_kriteria' => $criteriaId,
                    'nama_subkriteria' => $s['nama'],
                    'bobot_subkriteria' => $s['bobot'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // --- DATA ALTERNATIF ---
        $alternatives = [
            ['nama' => 'Instagram', 'cat' => 'Media Sosial', 'desc' => 'Platform visual populer'],
            ['nama' => 'TikTok', 'cat' => 'Media Sosial', 'desc' => 'Platform video pendek kreatif'],
            ['nama' => 'Facebook', 'cat' => 'Media Sosial', 'desc' => 'Jaringan sosial global'],
            ['nama' => 'Whatsapp Business', 'cat' => 'Messenger', 'desc' => 'Komunikasi langsung pelanggan'],
            ['nama' => 'Google Ads', 'cat' => 'Ads Platform', 'desc' => 'Iklan pencarian berbayar'],
            ['nama' => 'Google My Business', 'cat' => 'Search Engine', 'desc' => 'Profil bisnis lokal'],
            ['nama' => 'Youtube', 'cat' => 'Media Sosial', 'desc' => 'Platform berbagi video'],
            ['nama' => 'Shopee', 'cat' => 'Marketplace', 'desc' => 'E-commerce terkemuka'],
            ['nama' => 'Shopee Live', 'cat' => 'Marketplace', 'desc' => 'Live streaming shopping'],
            ['nama' => 'Tokopedia', 'cat' => 'Marketplace', 'desc' => 'E-commerce populer lokal'],
            ['nama' => 'Tokopedia Live', 'cat' => 'Marketplace', 'desc' => 'Live shopping Tokopedia'],
            ['nama' => 'Lazada', 'cat' => 'Marketplace', 'desc' => 'Platform belanja regional'],
            ['nama' => 'Bukalapak', 'cat' => 'Marketplace', 'desc' => 'Marketplace Indonesia'],
            ['nama' => 'Blibli', 'cat' => 'Marketplace', 'desc' => 'Platform belanja online'],
            ['nama' => 'Traveloka Eats', 'cat' => 'Marketplace', 'desc' => 'Layanan pesan antar makanan'],
            ['nama' => 'GrabFood', 'cat' => 'Marketplace', 'desc' => 'Pesan antar makanan Grab'],
            ['nama' => 'GoFood', 'cat' => 'Marketplace', 'desc' => 'Pesan antar makanan Gojek'],
            ['nama' => 'Maxim', 'cat' => 'Messenger', 'desc' => 'Layanan transportasi & makanan'],
            ['nama' => 'Website', 'cat' => 'Search Engine', 'desc' => 'Aset digital mandiri'],
            ['nama' => 'SEO', 'cat' => 'Search Engine', 'desc' => 'Optimasi mesin pencari'],
            ['nama' => 'Email Marketing', 'cat' => 'Messenger', 'desc' => 'Pemasaran via email'],
            ['nama' => 'Blog', 'cat' => 'Search Engine', 'desc' => 'Konten artikel informasi'],
            ['nama' => 'Influencer Instagram', 'cat' => 'Media Sosial', 'desc' => 'Promosi via tokoh publik IG'],
            ['nama' => 'Influencer TikTok', 'cat' => 'Media Sosial', 'desc' => 'Promosi via tokoh publik TikTok'],
            ['nama' => 'Affiliate Marketing', 'cat' => 'Ads Platform', 'desc' => 'Pemasaran sistem komisi'],
            ['nama' => 'Telegram', 'cat' => 'Messenger', 'desc' => 'Grup & Channel broadcast'],
            ['nama' => 'Line Official Account', 'cat' => 'Messenger', 'desc' => 'Akun resmi bisnis Line'],
            ['nama' => 'Twitter (X)', 'cat' => 'Media Sosial', 'desc' => 'Platform informasi realtime'],
            ['nama' => 'Pinterest', 'cat' => 'Media Sosial', 'desc' => 'Platform inspirasi visual'],
            ['nama' => 'SnackVideo', 'cat' => 'Media Sosial', 'desc' => 'Platform video pendek'],
        ];

        foreach ($alternatives as $alt) {
            DB::table('alternatifs')->insert([
                'nama_alternatif' => $alt['nama'],
                'category' => $alt['cat'],
                'deskripsi' => $alt['desc'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}