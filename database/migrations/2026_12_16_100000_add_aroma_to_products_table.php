<?php

use Database\Seeders\IncenseProductSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Profil wangi untuk produk hio/dupa + tambahan varian dupa.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('aroma_family')->nullable();               // kayu, bunga, rempah, resin, herbal (config/toko.php)
            $table->string('aroma_notes', 500)->nullable();           // deskripsi wangi
            $table->unsignedTinyInteger('aroma_intensity')->nullable(); // 1 lembut, 2 sedang, 3 kuat
            $table->unsignedSmallInteger('burn_minutes')->nullable();  // perkiraan lama bakar per batang
        });

        // Isi varian dupa sekali saja (database online ikut terisi). Dilewati saat tes otomatis.
        if (! app()->runningUnitTests()) {
            (new IncenseProductSeeder)->run();
        }
    }

    public function down(): void
    {
        $names = array_column(array_filter(require database_path('data/incense_products.php'), fn ($row) => $row[1] !== null), 0);
        DB::table('products')->whereIn('name', $names)->whereNotExists(
            fn ($q) => $q->select(DB::raw(1))->from('order_items')->whereColumn('order_items.product_id', 'products.id')
        )->delete();
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['aroma_family', 'aroma_notes', 'aroma_intensity', 'burn_minutes']);
        });
    }
};
