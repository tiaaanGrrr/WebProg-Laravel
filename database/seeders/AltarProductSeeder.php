<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Produk meja altar & perlengkapan persembahan untuk Simulasi Altar dan Paket Custom.
 * Aman dijalankan berkali-kali: produk yang sudah ada (berdasarkan nama) dilewati.
 * Dipanggil otomatis oleh migrasi 2026_12_14_090000 (agar database online ikut terisi) dan oleh ProductSeeder.
 */
class AltarProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        foreach (require database_path('data/altar_products.php') as [$name, $category, $description, $price, $stock, $image]) {
            if (! DB::table('products')->where('name', $name)->exists()) {
                DB::table('products')->insert([
                    'name' => $name, 'category' => $category, 'description' => $description, 'price' => $price,
                    'stock' => $stock, 'image' => 'images/cahaya/'.$image, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }
}
