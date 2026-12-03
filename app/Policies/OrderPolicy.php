<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(?User $user, Order $order): bool
    {
        if ($user && ($user->hasAnyRole(['Admin', 'Editor']) || $order->user_id === $user->id)) {
            return true;
        }

        $recentOrders = session('guest_order_numbers', []);

        return in_array($order->order_number, $recentOrders, true);
    }

    public function downloadEbook(User $user, Order $order): bool
    {
        return ($order->user_id === $user->id || $user->hasAnyRole(['Admin', 'Editor']))
            && $order->payment_status === 'paid';
    }
}
