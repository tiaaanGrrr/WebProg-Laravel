<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil seeder produk di sini
        $this->call([
            ProductSeeder::class,
            DemoOrderSeeder::class, // pesanan contoh: pembayaran, pengiriman, produk terlaris
            DemoReviewSeeder::class, // pesanan selesai + rating & ulasan contoh
        ]);
    }
}
