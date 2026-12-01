<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Akun admin untuk login ke /admin/login (password otomatis di-hash oleh cast 'hashed' di model User)
        User::create([
            'name' => 'Admin Era Jaya',
            'email' => 'admin@erajaya.test',
            'password' => 'tberajaya123',
            'role' => 'admin',
        ]);

        $this->call([
            CategorySeeder::class,
            BarangSeeder::class,
            FaqSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
