<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderLifecycle;
use Database\Seeders\DemoReviewSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Data demo: pesanan selesai + rating & ulasan (database online ikut terisi).
     * Dilewati saat tes otomatis. Bisa dihapus lewat admin kapan saja.
     */
    public function up(): void
    {
        // Database baru (migrate --seed) belum punya katalog di tahap ini; seeder dijalankan oleh DatabaseSeeder.
        if (! app()->runningUnitTests() && Product::where('name', 'Hio Gaharu Wangi Lembut (Isi 300)')->exists()) {
            (new DemoReviewSeeder)->run(app(OrderLifecycle::class));
        }
    }

    public function down(): void
    {
        Order::where('reference', 'like', 'CS-ULS%')->delete(); // ulasan ikut terhapus (cascade)
        User::where('email', 'like', '%@toko.test')->where('email', '!=', 'pembeli@toko.test')->doesntHave('orders')->delete();
    }
};
