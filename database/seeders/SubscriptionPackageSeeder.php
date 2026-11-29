<?php

namespace Database\Seeders;

use App\Models\SubscriptionPackage;
use Illuminate\Database\Seeder;

class SubscriptionPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name'        => 'NON-FICTION',
                'price'       => 49000,
                'description' => 'Akses koleksi buku non-fiksi, bisnis, sejarah, dan pengembangan diri selama 30 hari.',
                'color'       => '#a7f1c6',
            ],
            [
                'name'        => 'FICTION',
                'price'       => 49000,
                'description' => 'Akses berbagai novel dan karya fiksi populer tanpa batas selama 30 hari.',
                'color'       => '#fed7aa',
            ],
            [
                'name'        => 'TECH & SCIENCE',
                'price'       => 59000,
                'description' => 'Akses khusus buku teknologi, pemrograman, dan sains modern selama 30 hari.',
                'color'       => '#bfdbfe',
            ],
            [
                'name'        => 'PREMIUM',
                'price'       => 99000,
                'description' => 'Akses penuh ke seluruh 10+ koleksi buku dari semua kategori selama 30 hari.',
                'color'       => '#e9d5ff',
            ],
        ];

        foreach ($packages as $pkg) {
            SubscriptionPackage::updateOrCreate(
                ['name' => $pkg['name']],
                $pkg
            );
        }
    }
}
