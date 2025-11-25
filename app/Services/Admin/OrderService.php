<?php

namespace App\Services\Admin;

use App\Models\Order;

class OrderService
{
    public function getAllOrders(array $filters = [])
    {
        return Order::query()
            ->with(['user.userable', 'orderItems'])
            ->when($filters['status'] ?? false, function ($q, $status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10);
    }

    public function getOrderDetails($orderId)
    {
        return Order::with([
            'user', 'orderItems.product.vendor'
        ])->findOrFail($orderId);
    }

    public function updateStatus(Order $order, string $status)
    {
        if (!in_array($status, Order::STATUSES)) {
            throw new \Exception('Invalid status');
        }

        $order->update(['status' => $status]);
    }
}

?>
