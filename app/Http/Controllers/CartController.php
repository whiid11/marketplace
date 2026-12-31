<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use App\Support\Money;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function index()
    {
        $summary = $this->cartService->getSummary(auth()->user());

        return view('cart.index', $summary);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        $this->cartService->addItem(auth()->user(), $product, $quantity);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang.',
                'cart_count' => $this->cartService->count(auth()->user()),
            ]);
        }

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $updated = $this->cartService->updateQuantity(
            auth()->user(),
            $cartItem,
            (int) $validated['quantity']
        );

        $summary = $this->cartService->getSummary(auth()->user());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'quantity' => $updated->quantity,
                'item_subtotal' => Money::format($updated->subtotal),
                'cart_subtotal' => Money::format($summary['subtotal']),
                'cart_count' => $summary['total_quantity'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Jumlah produk diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem)
    {
        $this->cartService->removeItem(auth()->user(), $cartItem);

        $summary = $this->cartService->getSummary(auth()->user());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart_subtotal' => Money::format($summary['subtotal']),
                'cart_count' => $summary['total_quantity'],
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
