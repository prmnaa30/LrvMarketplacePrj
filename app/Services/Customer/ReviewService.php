<?php

namespace App\Services\Customer;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReviewService
{
    public function createReview(array $data)
    {
        $existing = Review::where('user_id', Auth::id())
            ->where('product_id', $data['product_id'])
            ->exists();

        if ($existing) {
            throw new \Exception("You already reviewed this product.");
        }

        return Review::create([
            'user_id' => Auth::id(),
            'product_id' => $data['product_id'],
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);
    }
}