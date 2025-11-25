<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 'active')
            ->with([
                'vendor',
                'category',
                'productImage',
                'reviews.user.userable'
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')

            ->withExists([
                'onWishlistBy as is_favorited' => function ($q) {
                    $q->where('user_id', auth()->id());
                }
            ])
            ->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->limit(4)
            ->get();

        return view('customer.products.show', compact('product', 'relatedProducts'));
    }
}