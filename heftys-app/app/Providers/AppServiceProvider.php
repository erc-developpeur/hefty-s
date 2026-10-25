<?php

namespace App\Providers;

use App\Services\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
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
        // Pagination en HTML simple (sans Tailwind), stylée dans app.css
        Paginator::defaultView('pagination::default');
        Paginator::defaultSimpleView('pagination::simple-default');

        // Le nombre d'articles du panier est affiché dans le header de chaque page
        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', app(Cart::class)->count());
        });
    }
}
