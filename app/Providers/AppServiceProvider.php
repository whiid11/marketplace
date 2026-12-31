<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer(['layouts.navigation', 'layouts.app'], function ($view) {
            $cartCount = 0;
            $wishlistCount = 0;
            $categories = collect();

            if (Schema::hasTable('categories')) {
                $categories = Category::active()->orderBy('name')->get();
            }

            if (Auth::check()) {
                $user = Auth::user();
                if (Schema::hasTable('cart_items')) {
                    $cartCount = (int) $user->cartItems()->sum('quantity');
                }
                if (Schema::hasTable('wishlists')) {
                    $wishlistCount = (int) $user->wishlists()->count();
                }
            }

            $view->with([
                'navbarCategories' => $categories,
                'navbarCartCount' => $cartCount,
                'navbarWishlistCount' => $wishlistCount,
            ]);
        });
    }
}
