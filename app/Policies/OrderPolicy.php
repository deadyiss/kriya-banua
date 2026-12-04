<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewBuyer(User $user, Order $order): bool
    {
        return $user->hasRole('buyer') && (int) $order->checkout->user_id === (int) $user->id;
    }

    public function confirmReceived(User $user, Order $order): bool
    {
        return $this->viewBuyer($user, $order);
    }

    public function viewSeller(User $user, Order $order): bool
    {
        return $user->hasRole('seller')
            && $user->store !== null
            && (int) $order->store_id === (int) $user->store->id;
    }

    public function manageSeller(User $user, Order $order): bool
    {
        return $this->viewSeller($user, $order);
    }
}
