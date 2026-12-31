<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $totalOrders = $user->orders()->count();
        $activeOrders = $user->orders()
            ->whereIn('status', [
                OrderStatus::PENDING_PAYMENT->value,
                OrderStatus::PAID->value,
                OrderStatus::BEING_PACKED->value,
                OrderStatus::SHIPPED->value,
            ])->count();
        $completedOrders = $user->orders()->where('status', OrderStatus::COMPLETED->value)->count();
        $wishlistCount = $user->wishlists()->count();
        $totalSpent = (float) $user->orders()
            ->where('status', '!=', OrderStatus::CANCELLED->value)
            ->sum('total');

        $recentOrders = $user->orders()
            ->with(['items.store', 'items.product'])
            ->latest()
            ->take(5)
            ->get();

        return view('buyer.dashboard', compact(
            'totalOrders',
            'activeOrders',
            'completedOrders',
            'wishlistCount',
            'totalSpent',
            'recentOrders'
        ));
    }

    public function orders()
    {
        return redirect()->route('orders.index');
    }
}
