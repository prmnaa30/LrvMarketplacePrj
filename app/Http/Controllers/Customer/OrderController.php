<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\Customer\OrderService;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        $orders = $this->orderService->getMyOrders();
        return view('customer.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = $this->orderService->getOrderDetails($id);
        return view('customer.orders.show', compact('order'));
    }

    public function complete(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            $this->orderService->markAsCompleted($order);
            session()->flash('toast', [
                'type' => 'success',
                'message' => "Order completed. Consider to write a review!"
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