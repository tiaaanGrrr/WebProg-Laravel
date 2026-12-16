<?php

namespace App\Providers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Nama hari/bulan dalam Bahasa Indonesia (mis. "01 Des 2026")
        Carbon::setLocale('id');
        Gate::define('manage-products', fn (User $user): bool => (bool) $user->is_admin);
        Gate::define('shop', fn (User $user): bool => ! (bool) $user->is_admin);

        // Jumlah pesan chat yang belum dibaca (badge di header pembeli & menu admin)
        View::composer('partials.header', function ($view): void {
            $user = auth('customer')->user();
            $view->with('chatUnread', $user ? $this->safeCount(fn () => Conversation::where('user_id', $user->id)->value('customer_unread')) : 0);
        });
        View::composer('admin.navigation', function ($view): void {
            $view->with('adminChatUnread', $this->safeCount(fn () => Conversation::sum('admin_unread')));
        });
    }

    /** Hitung tanpa membuat halaman error kalau tabel chat belum dimigrasi. */
    private function safeCount(callable $query): int
    {
        try {
            return (int) $query();
        } catch (QueryException) {
            return 0;
        }
    }
}
