<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Chat pembeli ↔ admin. Satu percakapan per akun pembeli.
     */
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamp('last_message_at')->nullable();
            $table->unsignedInteger('customer_unread')->default(0); // pesan admin yang belum dibaca pembeli
            $table->unsignedInteger('admin_unread')->default(0);    // pesan pembeli yang belum dibaca admin
            $table->timestamps();
            $table->index('last_message_at');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->string('sender', 16); // customer | admin
            $table->text('body');
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete(); // pesan tentang pesanan tertentu
            $table->timestamps();
            $table->index(['conversation_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
