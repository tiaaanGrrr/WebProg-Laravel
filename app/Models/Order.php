<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = ['reference', 'checkout_token', 'customer_name', 'phone', 'address', 'notes', 'total', 'discount', 'package_name', 'user_id'];

    public const STATUS_LABELS = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const PAYABLE_STATUSES = ['baru', 'diproses'];

    /** Kurir simulasi untuk pengiriman. Nomor resi dibuat dari prefix + digit acak. */
    public const COURIERS = [
        'jne' => ['label' => 'JNE Reguler', 'prefix' => 'CGK', 'digits' => 12, 'eta' => '2–3 hari'],
        'jnt' => ['label' => 'J&T Express', 'prefix' => 'JP', 'digits' => 10, 'eta' => '2–3 hari'],
        'sicepat' => ['label' => 'SiCepat REG', 'prefix' => '0047', 'digits' => 8, 'eta' => '1–2 hari'],
        'anteraja' => ['label' => 'AnterAja Reguler', 'prefix' => '10000', 'digits' => 10, 'eta' => '2–4 hari'],
    ];

    protected function casts(): array
    {
        return ['paid_at' => 'datetime', 'shipped_at' => 'datetime', 'delivered_at' => 'datetime'];
    }

    public function isPayable(): bool
    {
        return $this->paid_at === null && in_array($this->status, self::PAYABLE_STATUSES, true);
    }

    /** Satu query bersyarat, jadi aman jika tombol bayar ditekan dua kali atau pesanan baru saja dibatalkan admin. */
    public function markAsPaid(): bool
    {
        return self::whereKey($this->id)->whereNull('paid_at')->whereIn('status', self::PAYABLE_STATUSES)->update(['paid_at' => now()]) === 1;
    }

    public function nextStatuses(): array
    {
        // Setelah paket diserahkan ke kurir, status mengikuti pelacakan (selesai otomatis saat paket diterima).
        if ($this->status === 'diproses' && $this->tracking_number !== null) {
            return [];
        }
        $statuses = match ($this->status) {
            'baru' => ['diproses', 'dibatalkan'],
            'diproses' => ['selesai', 'dibatalkan'],
            default => [],
        };

        return array_intersect_key(self::STATUS_LABELS, array_flip($statuses));
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Pembeli boleh memberi rating setelah pesanan selesai. */
    public function canBeReviewed(): bool
    {
        return $this->status === 'selesai' && $this->user_id !== null;
    }

    public function shipmentEvents(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class)->orderBy('happened_at')->orderBy('id');
    }

    public function courierLabel(): ?string
    {
        return $this->courier ? (self::COURIERS[$this->courier]['label'] ?? $this->courier) : null;
    }

    /** Total harga produk sebelum potongan paket custom. */
    public function subtotal(): int
    {
        return (int) $this->total + (int) $this->discount;
    }

    public function courierEta(): ?string
    {
        return $this->courier ? (self::COURIERS[$this->courier]['eta'] ?? null) : null;
    }

    /** Paket bisa diserahkan ke kurir kalau sudah dibayar, sedang diproses, dan belum punya resi. */
    public function canShip(): bool
    {
        return $this->status === 'diproses' && $this->paid_at !== null && $this->tracking_number === null;
    }

    public function canUpdateTracking(): bool
    {
        return $this->status === 'diproses' && $this->tracking_number !== null && $this->delivered_at === null;
    }

    public static function makeTrackingNumber(string $courier): string
    {
        $config = self::COURIERS[$courier];
        do {
            $number = $config['prefix'];
            for ($i = 0; $i < $config['digits']; $i++) {
                $number .= random_int(0, 9);
            }
        } while (self::where('tracking_number', $number)->exists());

        return $number;
    }

    public function addShipmentEvent(string $stage, ?string $description = null, ?string $location = null, ?Carbon $at = null): ShipmentEvent
    {
        return $this->shipmentEvents()->create([
            'stage' => $stage,
            'description' => $description ?: ShipmentEvent::STAGES[$stage]['text'],
            'location' => $location,
            'happened_at' => $at ?? now(),
        ]);
    }

    /**
     * Tahap terakhir yang sudah dicapai (untuk progress bar).
     * Tahap "dibuat", "dibayar", dan "dikemas" dihitung dari data pesanan;
     * tahap pengiriman (dikirim s.d. diterima) dari catatan pelacakan.
     */
    public function currentStage(): string
    {
        $last = $this->relationLoaded('shipmentEvents')
            ? $this->shipmentEvents->last()
            : $this->shipmentEvents()->reorder()->latest('happened_at')->latest('id')->first();
        if ($last) {
            return $last->stage;
        }

        return match (true) {
            $this->status === 'selesai' => 'diterima',
            $this->status === 'diproses' && $this->paid_at !== null => 'dikemas',
            $this->paid_at !== null => 'dibayar',
            default => 'dibuat',
        };
    }

    /**
     * Langkah-langkah untuk progress bar pelacakan.
     *
     * @return array<int, array{key: string, label: string, icon: string, done: bool, current: bool}>
     */
    public function trackingSteps(): array
    {
        $keys = array_keys(ShipmentEvent::STAGES);
        $currentIndex = array_search($this->currentStage(), $keys, true);

        return collect($keys)->map(fn (string $key, int $index): array => [
            'key' => $key,
            'label' => ShipmentEvent::STAGES[$key]['label'],
            'icon' => ShipmentEvent::STAGES[$key]['icon'],
            'done' => $index <= $currentIndex,
            'current' => $index === $currentIndex,
        ])->all();
    }

    /**
     * Riwayat untuk ditampilkan (terbaru di atas): catatan pelacakan + tahap dibayar & dibuat dari data pesanan.
     *
     * @return \Illuminate\Support\Collection<int, object{stage: string, description: string, location: ?string, happened_at: Carbon}>
     */
    public function trackingHistory(): \Illuminate\Support\Collection
    {
        $events = $this->shipmentEvents->map(fn (ShipmentEvent $e): object => (object) $e->only(['stage', 'description', 'location', 'happened_at']));
        if ($this->paid_at) {
            $events->prepend((object) ['stage' => 'dibayar', 'description' => 'Pembayaran Rp '.number_format($this->total, 0, ',', '.').' berhasil (simulasi QR).', 'location' => null, 'happened_at' => $this->paid_at]);
        }
        $events->prepend((object) ['stage' => 'dibuat', 'description' => 'Pesanan '.$this->reference.' dibuat.', 'location' => null, 'happened_at' => $this->created_at]);

        return $events->sortBy(fn (object $e): string => $e->happened_at->format('YmdHisu'))->values()->reverse()->values();
    }

    /** Ringkasan status gabungan untuk ditampilkan ke pembeli. */
    public function journeyLabel(): string
    {
        if ($this->status === 'dibatalkan') {
            return 'Dibatalkan';
        }
        if ($this->isPayable()) {
            return 'Menunggu Pembayaran';
        }

        return ShipmentEvent::STAGES[$this->currentStage()]['label'];
    }
}
