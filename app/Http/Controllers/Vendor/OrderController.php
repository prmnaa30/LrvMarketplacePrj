<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Services\Vendor\OrderService;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        $orders = $this->orderService->getMyOrders($request->all());
        return view('vendor.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = $this->orderService->getOrderDetails($id);

        $myTotal = $order->orderItems->sum(fn($item) => $item->price * $item->quantity);

        return view('vendor.orders.show', compact('order', 'myTotal'));
    }

    public function update(UpdateOrderStatusRequest $request, Order $order)
    {
        try {
            $status = $request->validated()['status'];
            $this->orderService->updateOrderStatus($order, $status);

            session()->flash('toast', [
                'type' => 'success',
                'message' => "Order status updated to $status"
            ]);

            return back();
        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);

            return back();
        }
    }
}