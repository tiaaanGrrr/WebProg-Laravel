<?php

use Database\Seeders\AltarProductSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Paket Custom: catat diskon paket pada pesanan.
     * Simulasi Altar: tambahkan produk meja altar & perlengkapan persembahan (jika belum ada).
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('discount')->default(0);      // potongan harga paket custom (Rp)
            $table->string('package_name')->nullable();          // contoh: "Paket Custom (4 kebutuhan, hemat 8%)"
        });

        // Isi produk altar sekali saja (database online ikut terisi saat migrasi otomatis).
        // Dilewati saat tes otomatis supaya tes yang mengharapkan katalog kosong tetap valid.
        if (! app()->runningUnitTests()) {
            (new AltarProductSeeder)->run();
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['discount', 'package_name']);
        });
        $names = array_column(require database_path('data/altar_products.php'), 0);
        DB::table('products')->whereIn('name', $names)->whereNotExists(
            fn ($q) => $q->select(DB::raw(1))->from('order_items')->whereColumn('order_items.product_id', 'products.id')
        )->delete();
    }
};
