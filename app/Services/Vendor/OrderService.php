<?php

namespace App\Services\Vendor;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class OrderService
{
    protected $vendorId;

    public function __construct()
    {
        $this->vendorId = Auth::user()->userable_id;
    }

    public function getMyOrders(array $filters, int $perPage = 10)
    {
        return Order::query()
            ->whereHas('orderItems.product', function (Builder $query) {
                $query->where('vendor_id', $this->vendorId);
            })
            ->with([
                'user.userable',
                'orderItems' => function ($query) {
                    $query->whereHas('product', function ($q) {
                        $q->where('vendor_id', $this->vendorId);
                    });
                }
            ])
            ->when($filters['search'] ?? false, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%$search%")
                        ->orWhereHas('user', function (Builder $userQuery) use ($search) {
                        $userQuery->whereHasMorph(
                            'userable',
                            [Customer::class],
                            function (Builder $morphQuery) use ($search) {
                                $morphQuery->where('name', 'like', "%$search%");
                            }
                        );
                    });
                });
            })
            ->when($filters['status'] ?? false, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function getOrderDetails($orderId)
    {
        return Order::where('id', $orderId)
            ->whereHas('orderItems.product', function ($q) {
                $q->where('vendor_id', $this->vendorId);
            })
            ->with([
                'user.userable',
                'orderItems' => function ($query) {
                    $query->whereHas('product', function ($q) {
                        $q->where('vendor_id', $this->vendorId);
                    })->with('product');
                }
            ])
            ->firstOrFail();
    }

    public function updateOrderStatus(Order $order, string $status)
    {
        if ($order->status === 'Completed' && $status === 'Cancelled') {
            throw new \Exception("Can't cancels completed orders.");
        }

        $order->update(['status' => $status]);
    }
}