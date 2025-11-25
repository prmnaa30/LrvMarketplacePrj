<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistProducts = auth()->user()->favorites()
            ->with(['vendor', 'category', 'productImage'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withExists(['onWishlistBy as is_favorited' => function ($q) {
                $q->where('user_id', auth()->id());
            }])
            ->latest('favorites.created_at')
            ->paginate(12);

        return view('customer.wishlist.index', compact('wishlistProducts'));
    }

    public function toggle(Product $product)
    {
        $user = auth()->user();
        $attached = $user->favorites()->toggle($product->id);

        return response()->json([
            'status' => 'success',
            'is_favorited' => count($attached['attached']) > 0
        ]);
    }
}