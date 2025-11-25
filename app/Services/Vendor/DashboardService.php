<?php

namespace App\Services\Vendor;

use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Builder;

class DashboardService
{
    protected $vendorId;

    public function __construct()
    {
        $this->vendorId = Auth::user()->userable_id ?? null;
    }

    public function getDashboardStats()
    {
        if (!$this->vendorId)
            return [];

        return [
            'total_products' => Product::where('vendor_id', $this->vendorId)
                ->where('status', 'active')
                ->count(),

            'total_orders' => Order::whereHas('orderItems.product', function (Builder $query) {
                $query->where('vendor_id', $this->vendorId);
            })->count(),

            'total_revenue' => OrderItem::whereHas('product', function (Builder $query) {
                $query->where('vendor_id', $this->vendorId);
            })
                ->whereHas('order', function (Builder $query) {
                    $query->whereIn('status', ['Paid', 'Shipped', 'Completed']);
                })
                ->sum(\DB::raw('price * quantity')),

            'average_rating' => Review::whereHas('product', function ($q) {
                $q->where('vendor_id', $this->vendorId);
            })->avg('rating') ?? 0,
        ];
    }

    public function getOrders()
    {
        if (!$this->vendorId)
            return [];

        return Order::whereHas('orderItems.product', function ($q) {
            $q->where('vendor_id', $this->vendorId);
        })
            ->with([
                'user',
                'orderItems' => function ($query) {
                    $query->whereHas('product', function ($q) {
                        $q->where('vendor_id', $this->vendorId);
                    })->with('product');
                }
            ])
            ->latest()
            ->paginate(10);
    }
}
