<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\ProductStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public const SHIPPING_OPTIONS = [
        'regular' => ['label' => 'Reguler (2–4 hari)', 'cost' => 15000],
        'express' => ['label' => 'Ekspres (1–2 hari)', 'cost' => 30000],
        'instant' => ['label' => 'Instan / Same Day', 'cost' => 50000],
    ];

    public const FREE_SHIPPING_THRESHOLD = 500000;

    public function __construct(private readonly CartService $cartService) {}

    public function calculateShippingCost(string $shippingMethod, float $subtotal): float
    {
        $base = self::SHIPPING_OPTIONS[$shippingMethod]['cost'] ?? 15000;

        if ($shippingMethod === 'regular' && $subtotal >= self::FREE_SHIPPING_THRESHOLD) {
            return 0.0;
        }

        return (float) $base;
    }

    /**
     * Place an order transactionally with row-level product locks, live pricing,
     * voucher discount, shipping calculation, and stock deduction.
     */
    public function placeOrder(User $user, array $data): Order
    {
        $cartItems = $this->cartService->getItems($user);

        if ($cartItems->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang belanja Anda kosong.',
            ]);
        }

        return DB::transaction(function () use ($user, $cartItems, $data) {
            $productIds = $cartItems->pluck('product_id')->all();

            // Lock products in deterministic order to avoid deadlocks and overselling
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;
            $preparedItems = [];

            foreach ($cartItems as $cartItem) {
                /** @var Product|null $product */
                $product = $products->get($cartItem->product_id);

                if (! $product || $product->status !== ProductStatus::APPROVED->value) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di keranjang sudah tidak tersedia.',
                    ]);
                }

                if ($product->seller_id === $user->id) {
                    throw ValidationException::withMessages([
                        'cart' => "Anda tidak dapat membeli produk milik sendiri ({$product->name}).",
                    ]);
                }

                if ($cartItem->quantity < 1 || $cartItem->quantity > $product->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok produk \"{$product->name}\" tidak mencukupi (tersisa {$product->quantity}).",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $lineSubtotal = $unitPrice * $cartItem->quantity;
                $subtotal += $lineSubtotal;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            // Voucher discount calculation
            $discountAmount = 0.0;
            $voucherCode = null;

            if (! empty($data['voucher_code'])) {
                $code = strtoupper(trim($data['voucher_code']));
                $voucher = Voucher::where('code', $code)->lockForUpdate()->first();

                if (! $voucher) {
                    throw ValidationException::withMessages([
                        'voucher_code' => 'Kode voucher tidak ditemukan.',
                    ]);
                }

                if ($error = $voucher->validationError($subtotal)) {
                    throw ValidationException::withMessages([
                        'voucher_code' => $error,
                    ]);
                }

                $discountAmount = $voucher->calculateDiscount($subtotal);
                $voucherCode = $voucher->code;
                $voucher->increment('used_count');
            }

            $shippingMethod = $data['shipping_method'] ?? 'regular';
            $shippingCost = $this->calculateShippingCost($shippingMethod, $subtotal);
            $total = max(0, $subtotal - $discountAmount + $shippingCost);

            $paymentMethod = PaymentMethod::from($data['payment_method']);
            $initialStatus = $paymentMethod === PaymentMethod::COD
                ? OrderStatus::BEING_PACKED->value
                : OrderStatus::PENDING_PAYMENT->value;

            $initialItemStatus = $paymentMethod === PaymentMethod::COD
                ? OrderStatus::BEING_PACKED->value
                : OrderStatus::PENDING_PAYMENT->value;

            $order = $user->orders()->create([
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discountAmount,
                'voucher_code' => $voucherCode,
                'total' => $total,
                'status' => $initialStatus,
                'payment_method' => $paymentMethod->value,
                'payment_status' => 'unpaid',
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_postal_code' => $data['shipping_postal_code'] ?? null,
                'shipping_method' => $shippingMethod,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($preparedItems as $item) {
                /** @var Product $product */
                $product = $item['product'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'store_id' => $product->store_id,
                    'product_name' => $product->name,
                    'product_image' => $product->image,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                    'item_status' => $initialItemStatus,
                ]);

                $product->decrement('quantity', $item['quantity']);
                $product->increment('sold_count', $item['quantity']);
            }

            // Save user's default shipping info if currently empty
            $user->fill([
                'phone' => $user->phone ?: $data['recipient_phone'],
                'address' => $user->address ?: $data['shipping_address'],
                'city' => $user->city ?: $data['shipping_city'],
                'postal_code' => $user->postal_code ?: ($data['shipping_postal_code'] ?? null),
            ])->save();

            $this->cartService->clear($user);

            return $order->load('items.store', 'items.product');
        });
    }

    /**
     * Mark an order as paid and move all items to being_packed.
     */
    public function markAsPaid(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $order = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($order->payment_status === 'paid') {
                return $order;
            }

            $order->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => OrderStatus::BEING_PACKED->value,
            ]);

            $order->items()->update([
                'item_status' => OrderStatus::BEING_PACKED->value,
            ]);

            return $order->fresh('items');
        });
    }

    /**
     * Cancel an order transactionally and restore product stock + voucher usage.
     */
    public function cancelOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $order = Order::with('items')->where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($order->statusEnum() === OrderStatus::CANCELLED) {
                return $order;
            }

            foreach ($order->items as $item) {
                $product = Product::withTrashed()->where('id', $item->product_id)->lockForUpdate()->first();
                if ($product) {
                    $product->increment('quantity', $item->quantity);
                    $product->update([
                        'sold_count' => max(0, $product->sold_count - $item->quantity),
                    ]);
                }
            }

            if ($order->voucher_code) {
                $voucher = Voucher::where('code', $order->voucher_code)->lockForUpdate()->first();
                if ($voucher && $voucher->used_count > 0) {
                    $voucher->decrement('used_count');
                }
            }

            $order->update([
                'status' => OrderStatus::CANCELLED->value,
                'cancelled_at' => now(),
            ]);

            $order->items()->update([
                'item_status' => OrderStatus::CANCELLED->value,
            ]);

            return $order->fresh('items');
        });
    }
}
