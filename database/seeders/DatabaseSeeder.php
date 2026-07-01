<?php

namespace Database\Seeders;

use App\Models\Campaign;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->updateOrInsert(
            ['username' => 'admin'],
            [
                'password' => Hash::make('admin123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $campaigns = [
            [
                'id_campaign' => 'CMP001',
                'gambar' => 'campaigns/kopisenja.png',
                'nama_produk' => 'Kopi Senja Premium',
                'platform' => 'Instagram',
                'durasi' => '30 Hari',
                'biaya' => 1500000,
            ],
            [
                'id_campaign' => 'CMP002',
                'gambar' => 'campaigns/skincare.png',
                'nama_produk' => 'Skincare GlowUp',
                'platform' => 'TikTok',
                'durasi' => '14 Hari',
                'biaya' => 2000000,
            ],
            [
                'id_campaign' => 'CMP003',
                'gambar' => 'campaigns/sepatuurban.png',
                'nama_produk' => 'Sepatu UrbanStep',
                'platform' => 'YouTube',
                'durasi' => '21 Hari',
                'biaya' => 3500000,
            ],
            [
                'id_campaign' => 'CMP004',
                'gambar' => 'campaigns/freshpop.png',
                'nama_produk' => 'Minuman FreshPop',
                'platform' => 'Facebook',
                'durasi' => '10 Hari',
                'biaya' => 850000,
            ],
            [
                'id_campaign' => 'CMP005',
                'gambar' => 'campaigns/kursusdesain.png',
                'nama_produk' => 'Kursus Desain Pro',
                'platform' => 'Google Ads',
                'durasi' => '30 Hari',
                'biaya' => 4000000,
            ],
        ];

        foreach ($campaigns as $campaign) {
            Campaign::updateOrCreate(
                ['id_campaign' => $campaign['id_campaign']],
                $campaign
            );
        }
    }
}
