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
        $category = Category::firstOrCreate([
            'name' => 'Belum dikategorikan',
        ]);

        Barang::query()
            ->whereNull('category_id')
            ->update(['category_id' => $category->id]);
    }
}
