<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim((string) $request->input('q', ''));
        $sort = $request->input('sort', 'relevance');
        $categorySlug = $request->input('category');

        $productsQuery = Product::approved()
            ->with(['store', 'categoryModel'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($query !== '') {
            $productsQuery->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('category', 'like', "%{$query}%")
                    ->orWhereHas('categoryModel', fn ($cq) => $cq->where('name', 'like', "%{$query}%"))
                    ->orWhereHas('store', fn ($sq) => $sq->where('name', 'like', "%{$query}%"));
            });
        }

        if ($categorySlug) {
            $productsQuery->whereHas('categoryModel', fn ($q) => $q->where('slug', $categorySlug));
        }

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price', 'asc'),
            'price_desc' => $productsQuery->orderBy('price', 'desc'),
            'popular' => $productsQuery->orderByDesc('sold_count'),
            'rating' => $productsQuery->orderByDesc('reviews_avg_rating'),
            default => $productsQuery->orderByDesc('sold_count')->latest(),
        };

        $products = $productsQuery->paginate(12)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();
        $wishlistIds = Auth::check()
            ? Auth::user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('search.results', compact('products', 'query', 'sort', 'categories', 'categorySlug', 'wishlistIds'));
    }
}
