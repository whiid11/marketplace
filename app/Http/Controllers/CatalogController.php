<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    /**
     * Marketplace landing homepage with featured products, categories, best sellers, and active promos.
     */
    public function home()
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->approved()])
            ->orderBy('name')
            ->get();

        $baseQuery = Product::approved()
            ->with(['store', 'categoryModel'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        $featuredProducts = (clone $baseQuery)
            ->where('is_featured', true)
            ->inStock()
            ->latest()
            ->take(5)
            ->get();

        $bestSellers = (clone $baseQuery)
            ->inStock()
            ->orderByDesc('sold_count')
            ->take(8)
            ->get();

        $latestProducts = (clone $baseQuery)
            ->latest()
            ->take(8)
            ->get();

        $featuredStores = Store::where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->approved()])
            ->take(4)
            ->get();

        $activeVouchers = Voucher::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->take(3)
            ->get();

        $wishlistIds = Auth::check()
            ? Auth::user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('welcome', compact(
            'categories',
            'featuredProducts',
            'bestSellers',
            'latestProducts',
            'featuredStores',
            'activeVouchers',
            'wishlistIds'
        ));
    }

    /**
     * Filterable, sortable, paginated product catalog.
     */
    public function index(Request $request)
    {
        $categories = Category::active()
            ->withCount(['products' => fn ($q) => $q->approved()])
            ->orderBy('name')
            ->get();

        $query = Product::approved()
            ->with(['store', 'categoryModel'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhereHas('store', fn ($sq) => $sq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('categoryModel', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('quantity', '>', 0);
        }

        if ($request->filled('min_rating') && is_numeric($request->input('min_rating'))) {
            $minRating = (float) $request->input('min_rating');
            $query->whereHas('reviews')
                ->having('reviews_avg_rating', '>=', $minRating);
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popular' => $query->orderByDesc('sold_count'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $wishlistIds = Auth::check()
            ? Auth::user()->wishlists()->pluck('product_id')->all()
            : [];

        return view('catalog.index', compact('products', 'categories', 'wishlistIds', 'sort'));
    }

    /**
     * Product detail page with real rating breakdown, verified review eligibility, and related products.
     */
    public function show(Product $product)
    {
        $user = Auth::user();

        if (
            ! $product->isApproved()
            && (! $user || (! $user->isAdmin() && $product->seller_id !== $user->id))
        ) {
            abort(404);
        }

        $product->load(['store', 'categoryModel', 'reviews.user']);

        $reviewsCount = $product->reviews->count();
        $averageRating = $reviewsCount > 0 ? round($product->reviews->avg('rating'), 1) : 0;

        $ratingBreakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $product->reviews->where('rating', $star)->count();
            $ratingBreakdown[$star] = [
                'count' => $count,
                'percent' => $reviewsCount > 0 ? round(($count / $reviewsCount) * 100) : 0,
            ];
        }

        $canReview = false;
        $existingReview = null;
        $isWishlisted = false;

        if ($user) {
            $isWishlisted = $user->wishlists()->where('product_id', $product->id)->exists();
            $existingReview = $product->reviews->firstWhere('user_id', $user->id);

            if ($product->seller_id !== $user->id) {
                $canReview = Order::where('user_id', $user->id)
                    ->where('status', OrderStatus::COMPLETED->value)
                    ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
                    ->exists();
            }
        }

        $relatedProducts = Product::approved()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->with(['store', 'categoryModel'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->inStock()
            ->take(4)
            ->get();

        return view('catalog.show', compact(
            'product',
            'reviewsCount',
            'averageRating',
            'ratingBreakdown',
            'canReview',
            'existingReview',
            'isWishlisted',
            'relatedProducts'
        ));
    }
}
