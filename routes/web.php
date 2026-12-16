<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminOrderReportController;
use App\Http\Controllers\AdminOrderResetController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\AdminChatController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminSessionController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomPackageController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerRegistrationController;
use App\Http\Controllers\CustomerSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ProductController;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', HomeController::class)->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');
Route::get('/lacak', TrackingController::class)->middleware('throttle:30,1')->name('tracking.show');
Route::get('/paket-custom', [CustomPackageController::class, 'index'])->name('custom-package.index');
Route::post('/paket-custom', [CustomPackageController::class, 'checkout'])->middleware('throttle:30,1')->name('custom-package.checkout');
Route::get('/simulasi-altar', [CustomPackageController::class, 'altar'])->name('altar.show');
Route::post('/checkout/preview', [CheckoutController::class, 'preview'])->name('checkout.preview');
Route::get('/login', [CustomerSessionController::class, 'create'])->name('customer.login');
Route::post('/login', [CustomerSessionController::class, 'store'])->middleware('throttle:5,1')->name('customer.login.store');
Route::get('/register', [CustomerRegistrationController::class, 'create'])->name('customer.register');
Route::post('/register', [CustomerRegistrationController::class, 'store'])->middleware('throttle:5,1')->name('customer.register.store');
Route::middleware(['auth:customer', 'can:shop'])->group(function (): void {
    Route::post('/logout', [CustomerSessionController::class, 'destroy'])->name('customer.logout');
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:20,1')->name('checkout.store');
    Route::get('/orders/{order:reference}/payment', [PaymentController::class, 'show'])->name('payment.show');
    Route::get('/orders/{order:reference}/payment/status', [PaymentController::class, 'status'])->name('payment.status');
    Route::get('/orders/{order:reference}/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order:reference}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order:reference}/complete', [CustomerOrderController::class, 'complete'])->middleware('throttle:20,1')->name('orders.complete');
    Route::post('/orders/{order:reference}/reviews', [ReviewController::class, 'store'])->middleware('throttle:20,1')->name('reviews.store');
    Route::get('/chat', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/pesan', [ChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat', [ChatController::class, 'store'])->middleware('throttle:30,1')->name('chat.store');
    Route::delete('/chat', [ChatController::class, 'destroy'])->name('chat.destroy');
});

// Dibuka dari HP lewat QR, jadi tanpa login; hanya link bertanda tangan dari halaman pembayaran yang diterima.
Route::middleware('signed:relative')->group(function (): void {
    Route::get('/pay/{order:reference}', [PaymentController::class, 'wallet'])->name('payment.wallet');
    Route::post('/pay/{order:reference}', [PaymentController::class, 'pay'])->middleware('throttle:20,1')->name('payment.pay');
});

Route::get('/uploads/products/{filename}', function (string $filename) {
    $image = ProductImage::where('filename', $filename)->first();
    if ($image) {
        // Nama file acak dan tidak pernah berubah, jadi aman di-cache lama oleh browser/CDN.
        return response(base64_decode($image->data), 200, [
            'Content-Type' => $image->mime_type,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // Upload lama (sebelum pindah ke database) masih dilayani dari disk lokal.
    abort_unless(Storage::disk('local')->exists('products/'.$filename), 404);

    return Storage::disk('local')->response('products/'.$filename, null, ['X-Content-Type-Options' => 'nosniff']);
})->where('filename', '[a-zA-Z0-9]+\.(jpg|jpeg|png|webp)')->name('products.image');

Route::prefix('admin')->group(function (): void {
    Route::get('/login', [AdminSessionController::class, 'create'])->name('login');
    Route::post('/login', [AdminSessionController::class, 'store'])->middleware('throttle:5,1')->name('admin.login');
    Route::middleware(['auth:web', 'can:manage-products'])->name('admin.')->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
        Route::get('/chat/{conversation}', [AdminChatController::class, 'show'])->name('chat.show');
        Route::get('/chat/{conversation}/pesan', [AdminChatController::class, 'messages'])->name('chat.messages');
        Route::post('/chat/{conversation}', [AdminChatController::class, 'store'])->middleware('throttle:60,1')->name('chat.store');
        Route::delete('/chat/{conversation}', [AdminChatController::class, 'destroy'])->name('chat.destroy');
        Route::get('/reports/orders', [AdminOrderReportController::class, 'index'])->name('reports.orders');
        Route::get('/reports/orders/export', [AdminOrderReportController::class, 'export'])->name('reports.orders.export');
        Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::post('/orders/reset', AdminOrderResetController::class)->name('orders.reset');
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
        Route::post('/orders/{order}/ship', [AdminOrderController::class, 'ship'])->name('orders.ship');
        Route::post('/orders/{order}/tracking', [AdminOrderController::class, 'track'])->name('orders.track');
        Route::post('/orders/{order}/tracking/advance', [AdminOrderController::class, 'advance'])->name('orders.advance');
    });
});
