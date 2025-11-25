<?php

namespace App\Services\Customer;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function processCheckout(array $data)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->with(['cartItems.product'])
            ->firstOrFail();

        if ($cart->cartItems->isEmpty()) {
            throw new \Exception("Cart is empty.");
        }

        foreach ($cart->cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                throw new \Exception("'{$item->product->product_name}' product stock is insufficient. Remaining stock: {$item->product->stock}");
            }
        }

        return DB::transaction(function () use ($cart, $data) {
            $itemsByVendor = $cart->items->groupBy(fn($item) => $item->product->vendor_id);

            $createdOrders = [];

            foreach ($itemsByVendor as $vendorId => $items) {

                $orderTotal = $items->sum(fn($item) => $item->product->price * $item->quantity);

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'total_price' => $orderTotal,
                    'status' => 'Pending',
                ]);

                foreach ($items as $cartItem) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $cartItem->product_id,
                        'quantity' => $cartItem->quantity,
                        'price' => $cartItem->product->price,
                    ]);

                    $cartItem->product->decrement('stock', $cartItem->quantity);

                    if ($cartItem->product->stock == 0) {
                        $cartItem->product->update(['status' => 'out_of_stock']);
                    }
                }

                $createdOrders[] = $order;
            }

            $cart->cartItems()->delete();

            return $createdOrders;
        });
    }
}