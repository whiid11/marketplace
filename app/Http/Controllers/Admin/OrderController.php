<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService) {}

    public function index(Request $request)
    {
        $status = $request->input('status', 'all');

        $query = Order::with(['user', 'items.store'])->latest();

        if ($status !== 'all' && in_array($status, OrderStatus::values(), true)) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(OrderStatus::values())],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        $newStatus = OrderStatus::from($validated['status']);

        if ($newStatus === OrderStatus::CANCELLED) {
            $this->checkoutService->cancelOrder($order);

            return redirect()->back()->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
        }

        $updateData = ['status' => $newStatus->value];

        if (! empty($validated['tracking_number'])) {
            $updateData['tracking_number'] = $validated['tracking_number'];
        }

        if (in_array($newStatus, [OrderStatus::PAID, OrderStatus::BEING_PACKED, OrderStatus::SHIPPED, OrderStatus::COMPLETED], true)) {
            $updateData['payment_status'] = 'paid';
            $updateData['paid_at'] = $order->paid_at ?? now();
        }

        if ($newStatus === OrderStatus::COMPLETED) {
            $updateData['completed_at'] = now();
        }

        $order->update($updateData);
        $order->items()->update(array_filter([
            'item_status' => $newStatus->value,
            'tracking_number' => $validated['tracking_number'] ?: null,
        ], fn ($v) => $v !== null));

        return redirect()->back()->with('success', "Status pesanan {$order->order_number} berhasil diubah menjadi {$newStatus->label()}.");
    }
}
