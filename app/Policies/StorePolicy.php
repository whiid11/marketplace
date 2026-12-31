<?php

namespace App\Policies;

use App\Models\Store;
use App\Models\User;

class StorePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['seller', 'admin'], true);
    }

    public function create(User $user): bool
    {
        return $user->role === 'seller' && ! $user->store()->exists();
    }

    public function update(User $user, Store $store): bool
    {
        return $user->role === 'admin' || $store->user_id === $user->id;
    }

    public function delete(User $user, Store $store): bool
    {
        return $user->role === 'admin' || $store->user_id === $user->id;
    }
}
