<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Alur pengiriman pesanan: dikemas → dikirim → dalam perjalanan → diantar → diterima.
 * Pembayaran ditangani PaymentController (QR demo, kolom paid_at).
 * Semua perubahan memakai transaksi + lock agar aman dari klik ganda.
 */
class OrderLifecycle
{
    /** Admin menyerahkan paket ke kurir → nomor resi dibuat. */
    public function ship(Order $order, string $courier, ?string $trackingNumber = null): Order
    {
        return DB::transaction(function () use ($order, $courier, $trackingNumber): Order {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! $locked->canShip()) {
                throw ValidationException::withMessages(['courier' => 'Pesanan hanya bisa dikirim setelah dibayar, berstatus Diproses, dan belum memiliki resi.']);
            }
            $locked->forceFill([
                'courier' => $courier,
                'tracking_number' => $trackingNumber ?: Order::makeTrackingNumber($courier),
                'shipped_at' => now(),
            ])->save();
            $locked->addShipmentEvent('dikirim', 'Paket diserahkan ke kurir '.Order::COURIERS[$courier]['label'].'. Nomor resi '.$locked->tracking_number.'.', 'Jakarta');

            return $locked;
        });
    }

    /** Admin menambah update pelacakan manual. */
    public function addUpdate(Order $order, string $stage, ?string $location, ?string $description): Order
    {
        return DB::transaction(function () use ($order, $stage, $location, $description): Order {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! $locked->canUpdateTracking()) {
                throw ValidationException::withMessages(['stage' => 'Pelacakan hanya bisa diperbarui untuk paket yang sedang dikirim.']);
            }
            $locked->addShipmentEvent($stage, $description, $location);
            if ($stage === 'diterima') {
                $this->finish($locked);
            }

            return $locked;
        });
    }

    /** Tombol "Simulasi update berikutnya": maju satu langkah dengan teks otomatis. */
    public function advance(Order $order): Order
    {
        $order->load('shipmentEvents');
        $transitCount = $order->shipmentEvents->where('stage', 'transit')->count();
        $city = $this->destinationCity($order->address);

        [$stage, $location, $text] = match ($order->currentStage()) {
            'dikirim' => ['transit', 'Hub Sortir Jakarta Barat', 'Paket tiba di pusat sortir dan sedang diproses.'],
            'transit' => $transitCount < 2
                ? ['transit', 'Hub '.$city, 'Paket tiba di kota tujuan.']
                : ['diantar', $city, 'Kurir sedang mengantar paket ke alamat penerima.'],
            'diantar' => ['diterima', $city, 'Paket diterima oleh '.$order->customer_name.'.'],
            default => throw ValidationException::withMessages(['stage' => 'Tidak ada langkah pelacakan berikutnya.']),
        };

        return $this->addUpdate($order, $stage, $location, $text);
    }

    /** Dipanggil saat admin mengubah status pesanan lewat formulir status. */
    public function afterStatusChange(Order $order, string $from, string $to): void
    {
        $order->refresh();
        if ($to === 'diproses' && $order->paid_at !== null) {
            $order->addShipmentEvent('dikemas', null, 'Gudang '.config('toko.nama'));
        }
        if ($to === 'selesai' && $order->delivered_at === null) {
            $order->addShipmentEvent('diterima', 'Pesanan ditandai selesai oleh admin.');
            $order->forceFill(['delivered_at' => now()])->save();
        }
    }

    private function finish(Order $order): void
    {
        $order->forceFill(['delivered_at' => now(), 'status' => 'selesai'])->save();
    }

    /** Ambil nama kota dari baris terakhir alamat (sekadar untuk teks simulasi). */
    private function destinationCity(string $address): string
    {
        $parts = preg_split('/[,\n]/', $address);
        $last = trim((string) end($parts));

        return $last !== '' && mb_strlen($last) <= 40 ? $last : 'Kota Tujuan';
    }
}
