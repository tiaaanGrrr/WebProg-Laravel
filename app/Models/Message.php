<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['sender', 'body', 'order_id'];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Bentuk JSON untuk tampilan chat (dirender di browser dengan textContent, aman dari XSS). */
    public function toChat(): array
    {
        return [
            'id' => $this->id,
            'sender' => $this->sender,
            'body' => $this->body,
            'time' => $this->created_at->timezone('Asia/Jakarta')->format('H:i'),
            'date' => $this->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y'),
            'order' => $this->order_id ? $this->order?->reference : null,
        ];
    }
}
