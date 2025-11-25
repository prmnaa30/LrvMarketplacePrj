<?php

namespace App\Services\Customer;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    public function getMyOrders(int $perPage = 10)
    {
        return Order::where('user_id', Auth::id())
            ->with(['orderItems.product.vendor'])
            ->latest()
            ->paginate($perPage);
    }

    public function getOrderDetails($orderId)
    {
        $order = Order::where('id', $orderId)
            ->where('user_id', Auth::id())
            ->with(['orderItems.product.vendor'])
            ->firstOrFail();

        return $order;
    }

    public function markAsCompleted(Order $order)
    {
        if ($order->status !== 'Shipped') {
            throw new \Exception("Only shipped order can be completed.");
        }

        $order->update(['status' => 'Completed']);
    }
}