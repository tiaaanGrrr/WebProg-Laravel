<?php

namespace App\Http\Controllers;

use App\Models\Order;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\HtmlString;
use Illuminate\View\View;

/**
 * Pembayaran QR simulasi: tidak terhubung ke bank, QRIS, atau payment gateway mana pun.
 * Isi QR adalah link bertanda tangan ke halaman "dompet demo" (wallet). Menekan "Bayar" di sana
 * menandai pesanan lunas, lalu halaman QR pembeli berubah sendiri karena terus mengecek status().
 */
class PaymentController extends Controller
{
    public function show(Request $request, Order $order): View|RedirectResponse
    {
        $this->ensureOwner($request, $order);
        if (! $order->isPayable()) {
            // Teruskan daftar barang yang baru dibeli supaya keranjang tetap dikosongkan di halaman tujuan.
            $request->session()->keep('purchased_items');

            return redirect()->to($this->nextUrl($order));
        }
        $payUrl = $this->walletUrl($order);

        return view('checkout.payment', [
            'order' => $order,
            'payUrl' => $payUrl,
            'qrCode' => $this->qrCode($payUrl),
        ]);
    }

    public function status(Request $request, Order $order): JsonResponse
    {
        $this->ensureOwner($request, $order);

        return response()->json([
            'paid' => $order->paid_at !== null,
            'redirect' => $order->isPayable() ? null : $this->nextUrl($order),
        ])->header('Cache-Control', 'no-store');
    }

    public function wallet(Order $order): View
    {
        return view('checkout.wallet', ['order' => $order, 'payUrl' => $this->walletUrl($order)]);
    }

    public function pay(Order $order): RedirectResponse
    {
        $order->markAsPaid();

        return redirect()->to($this->walletUrl($order));
    }

    private function ensureOwner(Request $request, Order $order): void
    {
        abort_unless((int) $order->user_id === (int) $request->user('customer')->id, 404);
    }

    private function nextUrl(Order $order): string
    {
        return route($order->paid_at ? 'checkout.success' : 'orders.show', $order->reference);
    }

    /** Tanda tangan relatif: tetap valid walau situs dibuka lewat localhost, IP Wi-Fi, atau domain Vercel. */
    private function walletUrl(Order $order): string
    {
        return url(URL::signedRoute('payment.wallet', ['order' => $order->reference], absolute: false));
    }

    private function qrCode(string $content): HtmlString
    {
        $svg = (new Writer(new ImageRenderer(new RendererStyle(260, 2), new SvgImageBackEnd)))->writeString($content);

        // Buang deklarasi <?xml ...> karena SVG ditanam langsung di dalam HTML.
        return new HtmlString(substr($svg, strpos($svg, '<svg')));
    }
}
