<?php

namespace App\Http\Controllers\Seller;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $store = $user->store;
        $status = $request->input('status', 'all');

        $query = OrderItem::with(['order.user', 'product'])
            ->when(
                $store,
                fn ($q) => $q->where('store_id', $store->id),
                fn ($q) => $q->whereHas('product', fn ($pq) => $pq->withTrashed()->where('seller_id', $user->id))
            )
            ->latest();

        if ($status !== 'all' && in_array($status, OrderStatus::values(), true)) {
            $query->where('item_status', $status);
        }

        $orderItems = $query->paginate(12)->withQueryString();

        return view('seller.orders.index', compact('orderItems', 'status', 'store'));
    }

    public function updateStatus(Request $request, OrderItem $orderItem)
    {
        $user = auth()->user();
        $ownsItem = ($user->store && $orderItem->store_id === $user->store->id)
            || ($orderItem->product && $orderItem->product->seller_id === $user->id);

        if (! $ownsItem && ! $user->isAdmin()) {
            abort(403, 'Anda tidak berwenang mengelola item pesanan ini.');
        }

        if (in_array($orderItem->item_status, [OrderStatus::COMPLETED->value, OrderStatus::CANCELLED->value], true)) {
            return redirect()->back()->with('error', 'Status pesanan yang sudah selesai atau dibatalkan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'item_status' => ['required', 'in:being_packed,shipped'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        if ($validated['item_status'] === OrderStatus::SHIPPED->value && empty($validated['tracking_number']) && empty($orderItem->tracking_number)) {
            return redirect()->back()->with('error', 'Mohon masukkan nomor resi sebelum menandai pesanan sedang dikirim.');
        }

        $tracking = $validated['tracking_number'] ?: $orderItem->tracking_number;

        $orderItem->update([
            'item_status' => $validated['item_status'],
            'tracking_number' => $tracking,
        ]);

        if ($tracking && empty($orderItem->order->tracking_number)) {
            $orderItem->order->update(['tracking_number' => $tracking]);
        }

        $orderItem->order->syncStatusFromItems();

        return redirect()->back()->with('success', 'Status pengiriman item berhasil diperbarui.');
    }
}
