<?php

namespace App\Providers;

use App\Models\Cart;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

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
        View::composer('*', function ($view) {
            $cartCount = Auth::check()
                ? Cart::where('id_user', Auth::id())->sum('quantity_cart')
                : 0;
            $view->with('cartCount', $cartCount);
        });
    }
}
