<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $user = auth()->user();

        if ($product->seller_id === $user->id) {
            return redirect()->route('catalog.show', $product)
                ->with('error', 'Penjual tidak dapat memberikan ulasan pada produknya sendiri.');
        }

        $hasPurchased = Order::where('user_id', $user->id)
            ->where('status', OrderStatus::COMPLETED->value)
            ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
            ->exists();

        if (! $hasPurchased) {
            return redirect()->route('catalog.show', $product)
                ->with('error', 'Ulasan hanya dapat ditulis setelah pesanan Anda untuk produk ini selesai.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        Review::updateOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $product->id,
            ],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
                'is_verified_purchase' => true,
            ]
        );

        return redirect()->route('catalog.show', $product)
            ->with('success', 'Terima kasih! Ulasan Anda telah disimpan.');
    }

    public function destroy(Review $review)
    {
        $this->authorize('delete', $review);

        $product = $review->product;
        $review->delete();

        return redirect()->route('catalog.show', $product)
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
