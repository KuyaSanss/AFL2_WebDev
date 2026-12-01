<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::truncate();

        $hargaJual = [];

        $isi = file_get_contents(database_path('data/HargaJual.csv'));
        $isi = str_replace("\r\n", "\n", $isi);
        $isi = str_replace("\r", "\n", $isi);

        foreach (explode("\n", $isi) as $teks) {
            $baris = explode(';', $teks);

            if (!isset($baris[1]) || !is_numeric($baris[1])) {
                continue;
            }

            $nama = trim($baris[3]);
            $hargaJual[$nama] = $baris[9];
        }

        // Kata pertama nama barang -> nama category
        $aturan = [
            'Cat & Finishing'     => ['CAT', 'KUAS', 'AMPLAS', 'PELITUR', 'DEMPUL'],
            'Baut, Paku & Sekrup' => ['BAUT', 'SEKRUP', 'PAKU', 'MUR', 'RIVET'],
            'Perkakas'            => ['MATA', 'OBENG', 'TANG', 'PALU', 'GERGAJI', 'METERAN', 'PHILLIPS'],
            'Kunci & Engsel'      => ['KUNCI', 'GEMBOK', 'ENGSEL', 'HANDLE', 'GRENDEL', 'TARIKAN'],
            'Listrik & Lampu'     => ['KABEL', 'LAMPU', 'LED', 'FITING', 'SAKLAR', 'ISOLASI', 'STEKER'],
            'Pipa & Sambungan'    => ['PIPA', 'SOK', 'VSOK', 'TEE', 'KENI', 'KLEM', 'DOP', 'SIKU', 'S/K'],
            'Kran & Sanitasi'     => ['KRAN', 'SELANG', 'BALL', 'SHOWER'],
            'Kebersihan'          => ['SAPU', 'SIKAT', 'TIMBA', 'PARFUM'],
        ];

        $categoryIds = Category::pluck('id', 'name');

        $kataKeCategory = [];
        foreach ($aturan as $namaCategory => $daftarKata) {
            foreach ($daftarKata as $kata) {
                $kataKeCategory[$kata] = $categoryIds[$namaCategory];
            }
        }

        $idLainnya = $categoryIds['Lainnya'];

        $isi = file_get_contents(database_path('data/Barang.csv'));
        $isi = str_replace("\r\n", "\n", $isi);
        $isi = str_replace("\r", "\n", $isi);

        foreach (explode("\n", $isi) as $teks) {
            $baris = explode(';', $teks);

            if (!isset($baris[1]) || !is_numeric($baris[1])) {
                continue;
            }

            $nama = trim($baris[4]);

            $stok = (float) $baris[10];
            if ($stok < 0) {
                $stok = 0;
            }

            $harga = null;
            if (isset($hargaJual[$nama]) && is_numeric($hargaJual[$nama])) {
                $harga = $hargaJual[$nama];
            }

            $kataPertama = explode(' ', $nama)[0];
            $categoryId  = $kataKeCategory[$kataPertama] ?? $idLainnya;

            Barang::create([
                'category_id' => $categoryId,
                'number'    => $baris[1],
                'code'      => trim($baris[2]),
                'name'      => $nama,
                'satuan'    => trim($baris[9]),
                'stok'      => $stok,
                'hargaJual' => $harga,
            ]);
        }
    }
}