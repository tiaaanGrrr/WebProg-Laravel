<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderLifecycle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['page' => ['nullable', 'integer', 'min:1']]);

        return view('orders.index', [
            'orders' => $request->user('customer')->orders()
                ->withCount(['items', 'reviews'])->with('shipmentEvents')->latest('id')->paginate(10),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless((int) $order->user_id === (int) $request->user('customer')->id, 404);

        return view('orders.show', ['order' => $order->load('items.product', 'shipmentEvents', 'reviews')]);
    }

    /** Pembeli menekan "Pesanan Diterima" → pesanan selesai dan form penilaian muncul. */
    public function complete(Request $request, Order $order, OrderLifecycle $lifecycle): RedirectResponse
    {
        abort_unless((int) $order->user_id === (int) $request->user('customer')->id, 404);
        $lifecycle->addUpdate($order, 'diterima', null, 'Pesanan dikonfirmasi diterima oleh pembeli.');

        return redirect()->to(route('orders.show', $order->reference).'#penilaian')
            ->with('status', 'Pesanan selesai. Yuk beri penilaian untuk produk yang Anda terima!');
    }
}
