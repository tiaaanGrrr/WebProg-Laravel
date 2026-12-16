<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Review extends Model
{
    protected $fillable = ['order_id', 'product_id', 'user_id', 'rating', 'comment'];

    protected function casts(): array
    {
        return ['rating' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Nama pembeli disamarkan untuk tampilan publik, contoh: "C*******e". */
    public function maskedName(): string
    {
        $name = trim((string) $this->user?->name) ?: 'Pembeli';
        $first = Str::substr($name, 0, 1);
        $last = Str::length($name) > 2 ? Str::substr($name, -1) : '';

        return $first.str_repeat('*', max(3, Str::length($name) - 2)).$last;
    }
}
