<?php

namespace App\Policies;

use App\Models\Checkout;
use App\Models\User;

class CheckoutPolicy
{
    public function view(User $user, Checkout $checkout): bool
    {
        return $user->hasRole('buyer') && (int) $checkout->user_id === (int) $user->id;
    }

    public function pay(User $user, Checkout $checkout): bool
    {
        return $this->view($user, $checkout);
    }
}
