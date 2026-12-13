<?php

namespace App\Providers;

use App\Models\User;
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
    }
}
