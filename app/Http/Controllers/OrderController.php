<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService) {}

    public function index(Request $request)
    {
        $status = $request->input('status', 'all');

        $query = auth()->user()->orders()
            ->with(['items.store', 'items.product'])
            ->latest();

        if ($status !== 'all' && in_array($status, OrderStatus::values(), true)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        $statusCounts = auth()->user()->orders()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('orders.index', compact('orders', 'status', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['user', 'items.store', 'items.product']);

        return view('orders.show', compact('order'));
    }

    /**
     * Confirm simulated local payment (Virtual Account / E-Wallet QRIS).
     */
    public function pay(Order $order)
    {
        $this->authorize('pay', $order);

        $this->checkoutService->markAsPaid($order);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Pesanan Anda sedang disiapkan oleh penjual.');
    }

    /**
     * Cancel order and restore stock atomically.
     */
    public function cancel(Order $order)
    {
        $this->authorize('cancel', $order);

        $this->checkoutService->cancelOrder($order);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    /**
     * Buyer confirms package received -> completes order and unlocks verified review.
     */
    public function confirmDelivery(Order $order)
    {
        $this->authorize('confirmDelivery', $order);

        $order->update([
            'status' => OrderStatus::COMPLETED->value,
            'payment_status' => 'paid',
            'paid_at' => $order->paid_at ?? now(),
            'completed_at' => now(),
        ]);

        $order->items()->update([
            'item_status' => OrderStatus::COMPLETED->value,
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan ditandai selesai! Anda sekarang dapat memberikan ulasan pada produk yang dibeli.');
    }

    public function invoice(Order $order)
    {
        $this->authorize('view', $order);

        $order->load(['user', 'items.store', 'items.product']);

        return view('orders.invoice', compact('order'));
    }
}
