<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StorefrontController extends Controller
{
    public function show(Request $request, Store $store)
    {
        if (! $store->is_active) {
            abort(404);
        }

        $sort = $request->input('sort', 'latest');

        $productsQuery = Product::approved()
            ->where('store_id', $store->id)
            ->with(['store', 'categoryModel'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price', 'asc'),
            'price_desc' => $productsQuery->orderBy('price', 'desc'),
            'popular' => $productsQuery->orderByDesc('sold_count'),
            default => $productsQuery->latest(),
        };

        $products = $productsQuery->paginate(12)->withQueryString();

        $totalProducts = Product::approved()->where('store_id', $store->id)->count();
        $totalSold = (int) Product::approved()->where('store_id', $store->id)->sum('sold_count');
        $avgRating = round((float) Review::whereHas('product', fn ($q) => $q->where('store_id', $store->id))->avg('rating'), 1);

        $wishlistIds = Auth::check()
            ? Auth::user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('stores.show', compact(
            'store',
            'products',
            'sort',
            'totalProducts',
            'totalSold',
            'avgRating',
            'wishlistIds'
        ));
    }
}
