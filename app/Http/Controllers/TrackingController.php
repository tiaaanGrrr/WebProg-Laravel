<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman publik "Lacak Paket": cukup masukkan nomor resi.
 * Hanya menampilkan riwayat perjalanan, tanpa alamat atau data pribadi penerima.
 */
class TrackingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $data = $request->validate(['resi' => ['nullable', 'string', 'max:30']]);
        $resi = strtoupper(trim($data['resi'] ?? ''));
        $order = $resi !== ''
            ? Order::where('tracking_number', $resi)->with('shipmentEvents')->withCount('items')->first()
            : null;

        return view('tracking.show', ['resi' => $resi, 'order' => $order]);
    }
}
