<?php

namespace App\Http\Controllers\Seller;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $store = $user->store;
        $products = $user->products()->with('categoryModel')->latest()->get();

        $approvedCount = $products->where('status', ProductStatus::APPROVED->value)->count();
        $pendingCount = $products->where('status', ProductStatus::PENDING->value)->count();
        $lowStockProducts = $products->where('quantity', '<=', 5)->take(5);

        $storeItemsQuery = OrderItem::query()
            ->when(
                $store,
                fn ($q) => $q->where('store_id', $store->id),
                fn ($q) => $q->whereHas('product', fn ($pq) => $pq->withTrashed()->where('seller_id', $user->id))
            );

        $totalRevenue = (float) (clone $storeItemsQuery)
            ->whereHas('order', fn ($q) => $q->whereIn('status', [
                OrderStatus::PAID->value,
                OrderStatus::BEING_PACKED->value,
                OrderStatus::SHIPPED->value,
                OrderStatus::COMPLETED->value,
            ]))
            ->sum('subtotal');

        $pendingOrderItemsCount = (clone $storeItemsQuery)
            ->whereIn('item_status', [OrderStatus::PAID->value, OrderStatus::BEING_PACKED->value])
            ->count();

        $totalUnitsSold = (int) (clone $storeItemsQuery)
            ->where('item_status', '!=', OrderStatus::CANCELLED->value)
            ->sum('quantity');

        $recentOrderItems = (clone $storeItemsQuery)
            ->with(['order.user', 'product'])
            ->latest()
            ->take(8)
            ->get();

        return view('seller.dashboard', compact(
            'store',
            'products',
            'approvedCount',
            'pendingCount',
            'lowStockProducts',
            'totalRevenue',
            'pendingOrderItemsCount',
            'totalUnitsSold',
            'recentOrderItems'
        ));
    }
}
