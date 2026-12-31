<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function create(User $user): bool
    {
        return in_array($user->role, ['seller', 'admin'], true);
    }

    public function update(User $user, Product $product): bool
    {
        return $user->role === 'admin'
            || $product->seller_id === $user->id
            || $product->user_id === $user->id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }
}
