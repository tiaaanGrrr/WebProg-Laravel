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
        'aroma_family',
        'aroma_notes',
        'aroma_intensity',
        'burn_minutes',
    ];

    protected function casts(): array
    {
        return ['aroma_intensity' => 'integer', 'burn_minutes' => 'integer'];
    }

    /** Punya profil wangi (dupa/hio)? */
    public function hasAroma(): bool
    {
        return $this->aroma_family !== null || $this->aroma_notes !== null;
    }

    /** @return array{label: string, icon: string, ciri: string}|null */
    public function aromaFamily(): ?array
    {
        return config('toko.aroma.keluarga.'.$this->aroma_family);
    }

    public function aromaIntensityLabel(): ?string
    {
        return config('toko.aroma.intensitas.'.$this->aroma_intensity);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Tambahkan reviews_avg_rating & reviews_count (dipakai kartu produk dan halaman detail). */
    public function scopeWithRating(Builder $query): Builder
    {
        return $query->withAvg('reviews', 'rating')->withCount('reviews');
    }

    /** Rata-rata bintang (1 desimal) atau null kalau belum ada ulasan. */
    public function ratingAverage(): ?float
    {
        $avg = array_key_exists('reviews_avg_rating', $this->attributes) ? $this->attributes['reviews_avg_rating'] : $this->reviews()->avg('rating');

        return $avg === null ? null : round((float) $avg, 1);
    }

    public function ratingCount(): int
    {
        return (int) (array_key_exists('reviews_count', $this->attributes) ? $this->attributes['reviews_count'] : $this->reviews()->count());
    }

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
