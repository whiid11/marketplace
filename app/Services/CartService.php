<?php

namespace App\Services;

use App\Enums\ProductStatus;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    /**
     * Get all valid cart items for a user with live product and store data.
     *
     * @return Collection<int, CartItem>
     */
    public function getItems(User $user): Collection
    {
        $items = $user->cartItems()
            ->with(['product.store', 'product.categoryModel'])
            ->get();

        // Remove items whose products were deleted or unapproved
        $invalidIds = $items
            ->filter(fn (CartItem $item) => ! $item->product || ! $item->product->isApproved())
            ->pluck('id');

        if ($invalidIds->isNotEmpty()) {
            CartItem::whereIn('id', $invalidIds)->delete();
            $items = $items->reject(fn (CartItem $item) => $invalidIds->contains($item->id))->values();
        }

        return $items;
    }

    /**
     * Build a structured cart summary grouped by store with live DB prices.
     */
    public function getSummary(User $user): array
    {
        $items = $this->getItems($user);
        $subtotal = 0.0;
        $totalQuantity = 0;
        $hasStockIssues = false;

        foreach ($items as $item) {
            $subtotal += (float) $item->product->price * $item->quantity;
            $totalQuantity += $item->quantity;

            if ($item->quantity > $item->product->quantity || $item->product->quantity <= 0) {
                $hasStockIssues = true;
            }
        }

        $groupedByStore = $items->groupBy(fn (CartItem $item) => $item->product->store?->name ?? 'Arkana Official');

        return [
            'items' => $items,
            'grouped' => $groupedByStore,
            'subtotal' => $subtotal,
            'total_quantity' => $totalQuantity,
            'has_stock_issues' => $hasStockIssues,
        ];
    }

    public function addItem(User $user, Product $product, int $quantity = 1): CartItem
    {
        if ($product->status !== ProductStatus::APPROVED->value) {
            throw ValidationException::withMessages([
                'product_id' => 'Produk ini belum tersedia untuk dibeli.',
            ]);
        }

        if ($product->seller_id === $user->id) {
            throw ValidationException::withMessages([
                'product_id' => 'Anda tidak dapat membeli produk dari toko Anda sendiri.',
            ]);
        }

        if ($product->quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Stok produk sedang habis.',
            ]);
        }

        $existing = CartItem::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($existing?->quantity ?? 0) + max(1, $quantity);

        if ($newQty > $product->quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Stok tidak mencukupi. Maksimal pembelian saat ini adalah {$product->quantity} unit.",
            ]);
        }

        if ($existing) {
            $existing->update(['quantity' => $newQty]);

            return $existing;
        }

        return CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => $newQty,
        ]);
    }

    public function updateQuantity(User $user, CartItem $cartItem, int $quantity): CartItem
    {
        if ($cartItem->user_id !== $user->id) {
            abort(403);
        }

        $product = $cartItem->product;

        if (! $product || ! $product->isApproved()) {
            $cartItem->delete();
            throw ValidationException::withMessages([
                'quantity' => 'Produk tidak lagi tersedia dan telah dihapus dari keranjang.',
            ]);
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah minimal pembelian adalah 1.',
            ]);
        }

        if ($quantity > $product->quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Stok tersedia hanya {$product->quantity} unit.",
            ]);
        }

        $cartItem->update(['quantity' => $quantity]);

        return $cartItem->fresh('product');
    }

    public function removeItem(User $user, CartItem $cartItem): void
    {
        if ($cartItem->user_id !== $user->id) {
            abort(403);
        }

        $cartItem->delete();
    }

    public function clear(User $user): void
    {
        $user->cartItems()->delete();
    }

    public function count(User $user): int
    {
        return (int) $user->cartItems()->sum('quantity');
    }
}
