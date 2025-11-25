<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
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