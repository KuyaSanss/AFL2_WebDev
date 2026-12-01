<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            'Cat & Finishing',
            'Baut, Paku & Sekrup',
            'Perkakas',
            'Kunci & Engsel',
            'Listrik & Lampu',
            'Pipa & Sambungan',
            'Kran & Sanitasi',
            'Kebersihan',
            'Lainnya',
        ];

        foreach ($daftar as $nama) {
            Category::firstOrCreate(['nama' => $nama]);
        }
    }
}
