<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentEvent extends Model
{
    protected $fillable = ['stage', 'location', 'description', 'happened_at'];

    protected function casts(): array
    {
        return ['happened_at' => 'datetime'];
    }

    /**
     * Tahapan pelacakan, berurutan dari awal sampai akhir.
     * label = judul di timeline, icon = Bootstrap Icons, text = deskripsi bawaan.
     */
    public const STAGES = [
        'dibuat' => ['label' => 'Pesanan Dibuat', 'icon' => 'bi-receipt', 'text' => 'Pesanan dibuat dan menunggu pembayaran.'],
        'dibayar' => ['label' => 'Pembayaran Diterima', 'icon' => 'bi-credit-card-2-front', 'text' => 'Pembayaran berhasil dikonfirmasi.'],
        'dikemas' => ['label' => 'Sedang Dikemas', 'icon' => 'bi-box-seam', 'text' => 'Penjual sedang menyiapkan dan mengemas pesanan.'],
        'dikirim' => ['label' => 'Diserahkan ke Kurir', 'icon' => 'bi-truck', 'text' => 'Paket telah diserahkan ke kurir.'],
        'transit' => ['label' => 'Dalam Perjalanan', 'icon' => 'bi-signpost-split', 'text' => 'Paket sedang dalam perjalanan.'],
        'diantar' => ['label' => 'Sedang Diantar', 'icon' => 'bi-scooter', 'text' => 'Kurir sedang menuju alamat penerima.'],
        'diterima' => ['label' => 'Pesanan Diterima', 'icon' => 'bi-house-check', 'text' => 'Paket telah diterima.'],
    ];

    /** Tahap yang boleh ditambahkan admin lewat formulir update pelacakan. */
    public const ADMIN_STAGES = ['transit', 'diantar', 'diterima'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function label(): string
    {
        return self::STAGES[$this->stage]['label'] ?? ucfirst($this->stage);
    }

    public function icon(): string
    {
        return self::STAGES[$this->stage]['icon'] ?? 'bi-dot';
    }
}
