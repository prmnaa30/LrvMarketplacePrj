<?php

namespace App\Services\Customer;

use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Cart;

class DashboardService
{
    public function getCustomerStats()
    {
        $userId = Auth::id();

        return [
            'active_orders' => Order::where('user_id', $userId)
                ->whereIn('status', ['Pending', 'Paid', 'Shipped'])
                ->count(),

            'total_spend' => Order::where('user_id', $userId)
                ->where('status', 'Completed')
                ->sum('total_price'),

            'wishlist_count' => Auth::user()->favorites()->count(),

            'cart_count' => Cart::where('user_id', $userId)
                ->withCount('cartItems')
                ->first()
                ->cartItems_count ?? 0,
        ];
    }

    public function getRecentOrders(int $limit = 5)
    {
        return Order::where('user_id', Auth::id())
            ->with(['orderItems.product.vendor'])
            ->latest()
            ->take($limit)
            ->get();
    }
}