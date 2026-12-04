<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole('seller')
            && $user->is_active
            && $user->store !== null
            && $user->store->isVerified();
    }

    public function update(User $user, Product $product): bool
    {
        return $user->hasRole('seller')
            && $user->store !== null
            && (int) $product->store_id === (int) $user->store->id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }
}
