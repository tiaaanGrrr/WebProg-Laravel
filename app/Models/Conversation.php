<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = ['user_id', 'last_message_at', 'customer_unread', 'admin_unread'];

    protected function casts(): array
    {
        return ['last_message_at' => 'datetime', 'customer_unread' => 'integer', 'admin_unread' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('id');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /** Simpan pesan baru dan perbarui penghitung pesan belum dibaca untuk lawan bicara. */
    public function post(string $sender, string $body, ?int $orderId = null): Message
    {
        $message = $this->messages()->create(['sender' => $sender, 'body' => $body, 'order_id' => $orderId]);
        $this->forceFill(['last_message_at' => $message->created_at])->save();
        $this->increment($sender === 'admin' ? 'customer_unread' : 'admin_unread');

        return $message;
    }
}
