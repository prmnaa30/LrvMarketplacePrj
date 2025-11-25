<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\Admin\OrderService;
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
        $orders = $this->orderService->getAllOrders($request->only(['status']));
        return view('admin.orders.index', [
            'orders' => $orders
        ]);
    }

    public function show($id)
    {
        $order = $this->orderService->getOrderDetails($id);

        return view('admin.orders.show', [
            'order' => $order
        ]);
    }

    public function update(UpdateOrderStatusRequest $request, Order $order)
    {
        try {
            $this->orderService->updateStatus($order, $request->validated('status'));

            session()->flash('toast', [
                'type' => 'success',
                'message' => 'Order status updated successfully'
            ]);

            return redirect()->back();
        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
            return redirect()->back();
        }
    }
}
