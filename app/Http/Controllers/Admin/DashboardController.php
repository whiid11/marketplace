<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Models\Voucher;

class DashboardController extends Controller
{
    public function index()
    {
        $gmv = (float) Order::where('status', '!=', OrderStatus::CANCELLED->value)->sum('total');
        $totalOrders = Order::count();
        $activeOrdersCount = Order::whereIn('status', [
            OrderStatus::PENDING_PAYMENT->value,
            OrderStatus::PAID->value,
            OrderStatus::BEING_PACKED->value,
            OrderStatus::SHIPPED->value,
        ])->count();

        $totalUsers = User::count();
        $sellersCount = User::where('role', 'seller')->count();
        $buyersCount = User::where('role', 'buyer')->count();
        $storesCount = Store::count();

        $pendingProductsCount = Product::where('status', ProductStatus::PENDING->value)->count();
        $approvedProductsCount = Product::where('status', ProductStatus::APPROVED->value)->count();
        $activeVouchersCount = Voucher::where('is_active', true)->count();

        $categoryStats = Category::withCount(['products' => fn ($q) => $q->approved()])
            ->orderByDesc('products_count')
            ->get();

        $orders = Order::with(['user', 'items.store'])
            ->latest()
            ->paginate(10);

        $pendingProducts = Product::with(['seller', 'store', 'categoryModel'])
            ->where('status', ProductStatus::PENDING->value)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'gmv',
            'totalOrders',
            'activeOrdersCount',
            'totalUsers',
            'sellersCount',
            'buyersCount',
            'storesCount',
            'pendingProductsCount',
            'approvedProductsCount',
            'activeVouchersCount',
            'categoryStats',
            'orders',
            'pendingProducts'
        ));
    }
}
