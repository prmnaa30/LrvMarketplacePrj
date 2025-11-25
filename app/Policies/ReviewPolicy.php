<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user, Product $product): bool
    {
        if ($user->profileable_type !== 'App\Models\Customer') {
            return false;
        }

        $hasPurchased = Order::where('user_id', $user->id)
            ->where('status', 'Completed')
            ->whereHas('orderItems', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        if (!$hasPurchased) {
            return false;
        }

        $alreadyReviewed = Review::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->exists();

        return !$alreadyReviewed;
    }

    public function delete(User $user, Review $review): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return $user->id === $review->user_id;
    }
}