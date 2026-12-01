<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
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

        foreach ($daftar as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        // Barang yang belum punya category dimasukkan ke "Lainnya"
        $lainnya = Category::where('name', 'Lainnya')->first();

        Barang::query()
            ->whereNull('category_id')
            ->update(['category_id' => $lainnya->id]);
    }
}
