<?php

namespace Database\Seeders;

use App\Models\BookCategory;
use Illuminate\Database\Seeder;

class BookCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Fiksi & Novel',
            'Pengembangan Diri',
            'Bisnis & Keuangan',
            'Teknologi & Pemrograman',
            'Sejarah & Biografi',
            'Sains & Pengetahuan',
        ];

        foreach ($categories as $name) {
            BookCategory::firstOrCreate(['name' => $name]);
        }
    }
}
