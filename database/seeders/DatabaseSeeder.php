<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        \App\Models\Criteria::insert([
            ['code' => 'C1', 'name' => 'Biaya', 'type' => 'cost'],
            ['code' => 'C2', 'name' => 'Jangkauan', 'type' => 'benefit'],
            ['code' => 'C3', 'name' => 'Kemudahan', 'type' => 'benefit'],
            ['code' => 'C4', 'name' => 'Fitur Promosi', 'type' => 'benefit'],
        ]);

        \App\Models\Alternative::insert([
            ['name' => 'Instagram Ads'],
            ['name' => 'TikTok Ads'],
            ['name' => 'Shopee Live'],
            ['name' => 'Google Ads'],
        ]);

        $this->call([
        CriteriaSeeder::class,
        AlternativeSeeder::class,
        SpkMarketingSeeder::class,
        ]);
    }
}
