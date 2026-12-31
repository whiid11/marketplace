<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = auth()->user()
            ->wishlists()
            ->with(['product' => fn ($q) => $q->approved()->with(['store', 'categoryModel'])->withAvg('reviews', 'rating')->withCount('reviews')])
            ->latest()
            ->get()
            ->filter(fn (Wishlist $w) => $w->product !== null);

        return view('wishlist.index', compact('wishlists'));
    }

    public function toggle(Request $request, Product $product)
    {
        $user = auth()->user();

        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $wishlisted = false;
            $message = 'Produk dihapus dari wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);
            $wishlisted = true;
            $message = 'Produk disimpan ke wishlist!';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'wishlisted' => $wishlisted,
                'wishlist_count' => $user->wishlists()->count(),
                'message' => $message,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}
