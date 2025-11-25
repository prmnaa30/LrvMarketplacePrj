<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;

class DashboardService
{
    public function getDashboardData()
    {
        $totalVendors = Vendor::count();
        $totalCustomers = Customer::count();

        $totalOrdersByStatus = Order::selectRaw("status, COUNT(*) as total")
            ->whereIn('status', Order::STATUSES)
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalOrders = Order::count();

        return [
            'totalVendors' => $totalVendors,
            'totalCustomers' => $totalCustomers,
            'totalOrders' => $totalOrders,
            'totalOrdersByStatus' => $totalOrdersByStatus
        ];
    }
}
