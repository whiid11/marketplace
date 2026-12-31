<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Buyer who placed the order, admin, or seller with items in the order can view it.
     */
    public function view(User $user, Order $order): bool
    {
        if ($user->role === 'admin' || $user->id === $order->user_id) {
            return true;
        }

        if ($user->role === 'seller' && $user->store) {
            return $order->items()->where('store_id', $user->store->id)->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->is_active ?? true;
    }

    public function cancel(User $user, Order $order): bool
    {
        $status = OrderStatus::fromLegacy($order->status);

        if ($user->role === 'admin') {
            return ! in_array($status, [OrderStatus::COMPLETED, OrderStatus::CANCELLED], true);
        }

        return $user->id === $order->user_id
            && in_array($status, [OrderStatus::PENDING_PAYMENT, OrderStatus::PAID, OrderStatus::BEING_PACKED], true);
    }

    public function confirmDelivery(User $user, Order $order): bool
    {
        $status = OrderStatus::fromLegacy($order->status);

        return $user->id === $order->user_id && $status === OrderStatus::SHIPPED;
    }

    public function pay(User $user, Order $order): bool
    {
        $status = OrderStatus::fromLegacy($order->status);

        return $user->id === $order->user_id && $status === OrderStatus::PENDING_PAYMENT;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->role === 'admin';
    }
}
