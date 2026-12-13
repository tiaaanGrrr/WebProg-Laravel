<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom pengiriman pada pesanan + tabel riwayat pelacakan paket (simulasi).
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('courier')->nullable();                    // jne, jnt, sicepat, anteraja
            $table->string('tracking_number')->nullable()->unique();  // nomor resi
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
        });

        Schema::create('shipment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('stage');          // lihat App\Models\ShipmentEvent::STAGES
            $table->string('location')->nullable();
            $table->string('description');
            $table->timestamp('happened_at');
            $table->timestamps();
            $table->index(['order_id', 'happened_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_events');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['tracking_number']);
            $table->dropColumn(['courier', 'tracking_number', 'shipped_at', 'delivered_at']);
        });
    }
};
