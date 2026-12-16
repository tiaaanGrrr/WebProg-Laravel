<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Varian hio/dupa beserta profil wanginya.
 * Aman dijalankan berkali-kali: produk baru hanya ditambahkan sekali (berdasarkan nama),
 * dan profil wangi produk lama hanya diisi kalau masih kosong (tidak menimpa isian admin).
 */
class IncenseProductSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        foreach (require database_path('data/incense_products.php') as [$name, $description, $price, $stock, $image, $family, $notes, $intensity, $burn]) {
            $aroma = ['aroma_family' => $family, 'aroma_notes' => $notes, 'aroma_intensity' => $intensity, 'burn_minutes' => $burn];
            $existing = DB::table('products')->where('name', $name)->first();

            if ($existing) {
                if ($existing->aroma_family === null) {
                    DB::table('products')->where('id', $existing->id)->update([...$aroma, 'updated_at' => $now]);
                }
            } elseif ($description !== null) {
                DB::table('products')->insert([
                    'name' => $name, 'category' => 'Hio & Incense', 'description' => $description, 'price' => $price,
                    'stock' => $stock, 'image' => 'images/cahaya/'.$image, ...$aroma, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }
}
