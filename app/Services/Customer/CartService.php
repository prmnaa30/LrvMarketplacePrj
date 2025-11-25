<?php

namespace App\Services\Customer;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function getUserCart()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id()
        ]);

        return $cart->load(['cartItems.product.vendor']);
    }

    public function addToCart($productId, $quantity)
    {
        $cart = $this->getUserCart();
        $product = Product::findOrFail($productId);

        if ($product->stock < $quantity) {
            throw new \Exception("Insufficient stock. Remaining: {$product->stock}");
        }

        $item = $cart->cartItems()->where('product_id', $productId)->first();

        if ($item) {
            $newQuantity = $item->quantity + $quantity;

            if ($product->stock < $newQuantity) {
                throw new \Exception("Total pesanan melebihi stok yang tersedia.");
            }

            $item->update(['quantity' => $newQuantity]);
        } else {
            $cart->cartItems()->create([
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }
    }

    public function updateQuantity($itemId, $quantity)
    {
        $item = CartItem::findOrFail($itemId);

        if ($item->cart->user_id !== Auth::id()) {
            throw new \Exception("Unauthorized access.");
        }

        if ($quantity <= 0) {
            $item->delete();
            return;
        }

        if ($item->product->stock < $quantity) {
            throw new \Exception("Stok tidak mencukupi.");
        }

        $item->update(['quantity' => $quantity]);
    }

    public function removeItem($itemId)
    {
        $item = CartItem::where('id', $itemId)
            ->whereHas('cart', fn($q) => $q->where('user_id', Auth::id()))
            ->firstOrFail();

        $item->delete();
    }

    public function getCartTotal()
    {
        $cart = $this->getUserCart();
        return $cart->cartItems->sum(fn($item) => $item->product->price * $item->quantity);
    }
}