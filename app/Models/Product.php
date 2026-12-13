<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected function imageUrl(): Attribute
    {
        return Attribute::make(get: fn (): string => preg_match('#^https?://#i', $this->image) ? $this->image : asset($this->image));
    }

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'stock',
        'image',
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Tambahkan kolom sold_count = jumlah unit terjual dari pesanan yang tidak dibatalkan.
     * Dipakai untuk fitur "Produk Terlaris".
     */
    public function scopeWithSoldCount(Builder $query): Builder
    {
        // COALESCE → produk yang belum pernah terjual bernilai 0 (bukan NULL).
        // Penting di PostgreSQL: NULL diurutkan paling atas pada ORDER BY ... DESC.
        $sold = OrderItem::query()
            ->selectRaw('COALESCE(SUM(order_items.quantity), 0)')
            ->whereColumn('order_items.product_id', 'products.id')
            ->whereHas('order', fn (Builder $order): Builder => $order->where('status', '!=', 'dibatalkan'));

        if ($query->getQuery()->columns === null) {
            $query->select('products.*');
        }

        return $query->selectSub($sold, 'sold_count');
    }

    /** Urutkan dari yang paling banyak terjual. */
    public function scopeBestSelling(Builder $query): Builder
    {
        return $query->withSoldCount()->orderByDesc('sold_count')->orderByDesc('id');
    }
}
