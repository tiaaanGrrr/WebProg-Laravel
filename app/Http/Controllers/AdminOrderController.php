<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\ShipmentEvent;
use App\Services\OrderLifecycle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Order::STATUS_LABELS))],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $query = Order::withCount('items');
        if (($filters['q'] ?? '') !== '') {
            $keyword = '%'.$filters['q'].'%';
            $query->where(fn (Builder $search): Builder => $search->where('reference', 'like', $keyword)->orWhere('customer_name', 'like', $keyword)->orWhere('phone', 'like', $keyword));
        }
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return view('admin.orders.index', ['orders' => $query->latest('id')->paginate(10)->withQueryString(), 'filters' => $filters]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items', 'shipmentEvents')]);
    }

    public function update(UpdateOrderStatusRequest $request, Order $order, OrderLifecycle $lifecycle): RedirectResponse
    {
        DB::transaction(function () use ($request, $order, $lifecycle): void {
            $current = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $target = $request->validated('status');
            if ($current->status === $target) {
                return;
            }
            if ($current->status !== $request->validated('current_status')) {
                throw ValidationException::withMessages(['status' => 'Status sudah berubah. Muat ulang halaman sebelum melanjutkan.']);
            }
            if (! array_key_exists($target, $current->nextStatuses())) {
                throw ValidationException::withMessages(['status' => 'Perubahan status ini tidak diperbolehkan.']);
            }
            $updated = Order::whereKey($current->id)->where('status', $current->status)->update(['status' => $target]);
            if ($updated !== 1) {
                throw ValidationException::withMessages(['status' => 'Status sudah berubah. Muat ulang halaman sebelum melanjutkan.']);
            }
            if ($target === 'dibatalkan') {
                foreach ($current->items()->whereNotNull('product_id')->orderBy('product_id')->get() as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }
            $lifecycle->afterStatusChange($current, $current->status, $target);
        }, 3);

        return redirect()->route('admin.orders.show', $order)->with('status', 'Status pesanan berhasil diperbarui.');
    }

    /** Serahkan paket ke kurir dan buat nomor resi. */
    public function ship(Request $request, Order $order, OrderLifecycle $lifecycle): RedirectResponse
    {
        $data = $request->validate([
            'courier' => ['required', Rule::in(array_keys(Order::COURIERS))],
            'tracking_number' => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9-]+$/', Rule::unique('orders', 'tracking_number')],
        ], ['courier.required' => 'Pilih kurir pengiriman.', 'tracking_number.unique' => 'Nomor resi sudah dipakai pesanan lain.', 'tracking_number.regex' => 'Nomor resi hanya boleh huruf, angka, dan tanda hubung.']);
        $lifecycle->ship($order, $data['courier'], isset($data['tracking_number']) ? strtoupper($data['tracking_number']) : null);

        return redirect()->route('admin.orders.show', $order)->with('status', 'Pesanan dikirim. Nomor resi sudah dibuat.');
    }

    /** Tambah update pelacakan manual. */
    public function track(Request $request, Order $order, OrderLifecycle $lifecycle): RedirectResponse
    {
        $data = $request->validate([
            'stage' => ['required', Rule::in(ShipmentEvent::ADMIN_STAGES)],
            'location' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:200'],
        ], ['stage.required' => 'Pilih tahap pengiriman.']);
        $lifecycle->addUpdate($order, $data['stage'], $data['location'] ?? null, $data['description'] ?? null);

        return redirect()->route('admin.orders.show', $order)->with('status', 'Update pelacakan ditambahkan.');
    }

    /** Simulasi: majukan pelacakan satu langkah dengan teks otomatis. */
    public function advance(Order $order, OrderLifecycle $lifecycle): RedirectResponse
    {
        $lifecycle->advance($order);

        return redirect()->route('admin.orders.show', $order)->with('status', 'Simulasi pelacakan maju satu langkah.');
    }

    /**
     * Hapus satu pesanan. Stok dikembalikan kalau pesanan belum dibatalkan
     * (pesanan yang dibatalkan sudah mengembalikan stok saat pembatalan).
     */
    public function destroy(Order $order): RedirectResponse
    {
        $returned = DB::transaction(function () use ($order): int {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $units = 0;
            if ($order->status !== 'dibatalkan') {
                foreach ($order->items()->whereNotNull('product_id')->get() as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    $units += $item->quantity;
                }
            }
            $order->shipmentEvents()->delete();
            $order->items()->delete();
            $order->delete();

            return $units;
        });

        $message = "Pesanan {$order->reference} dihapus.".($returned ? " Stok {$returned} barang dikembalikan." : '');
        $back = url()->previous();
        $fromList = str_starts_with($back, route('admin.orders.index')) && ! str_starts_with($back, route('admin.orders.show', $order));

        return ($fromList ? redirect()->to($back) : redirect()->route('admin.orders.index'))->with('status', $message);
    }
}
