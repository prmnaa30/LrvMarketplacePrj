<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCheckoutRequest;
use App\Services\Customer\CartService;
use App\Services\Customer\CheckoutService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected $cartService;
    protected $checkoutService;

    public function __construct(
        CartService $cartService,
        CheckoutService $checkoutService
    ) {
        $this->cartService = $cartService;
        $this->checkoutService = $checkoutService;
    }

    public function create()
    {
        $cart = $this->cartService->getUserCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = $this->cartService->getCartTotal();
        $user = auth()->user();

        return view('customer.checkout.create', compact('cart', 'total', 'user'));
    }

    public function store(StoreCheckoutRequest $request)
    {
        try {
            $orders = $this->checkoutService->processCheckout($request->all());

            return redirect()->route('checkout.success')
                ->with('orders', $orders);

        } catch (\Exception $e) {
            session()->flash('toast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);

            return back();
        }
    }

    public function success()
    {
        if (!session()->has('orders')) {
            return redirect()->route('dashboard');
        }

        return view('customer.checkout.success', [
            'orders' => session('orders')
        ]);
    }
}