<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Services\Customer\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getUserCart();
        $total = $this->cartService->getCartTotal();

        return view('customer.cart.index', compact('cart', 'total'));
    }

    public function store(StoreCartRequest $request)
    {
        $validated[] = $request->validated();

        try {
            $this->cartService->addToCart($validated['product_id'], $validated['quantity']);

            session()->flash('toast', [
                'type' => 'success',
                'message' => "Product added to cart."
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

    public function update(UpdateCartRequest $request, $itemId)
    {
        try {
            $this->cartService->updateQuantity($itemId, $request->validated()['quantity']);

            session()->flash('toast', [
                'type' => 'success',
                'message' => "Cart updated."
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

    public function destroy($itemId)
    {
        try {
            $this->cartService->removeItem($itemId);

            session()->flash('toast', [
                'type' => 'success',
                'message' => "Product removed from chart."
            ]);

            return back();
        } catch (\Exception $e ){
            session()->flash('toast', [
                'type' => 'error',
                'message' => $e->getMessage()
            ]);

            return back();
        }
    }
}