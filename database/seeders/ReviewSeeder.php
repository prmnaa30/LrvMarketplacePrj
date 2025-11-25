<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $purchases = Order::join('order_items', 'order_id', '=', 'order_items.order_id')
                        ->select('orders.user_id', 'order_items.product_id')
                        ->inRandomOrder()
                        ->distinct()
                        ->limit(1000)
                        ->get();
        $existingReview = Review::selectRaw('CONCAT(user_id, "-", product_id) as composite_key')
                        ->get()
                        ->pluck('composite_key');

        $reviewsToSeed = [];
        foreach ($purchases as $purchase) {
            $compositeKey = $purchase->user_id . '-' . $purchase->product_id;

            if (!$existingReview->contains($compositeKey)) {
                $reviewsToSeed[] = [
                    'user_id' => $purchase->user_id,
                    'product_id' => $purchase->product_id,
                    'rating' => fake()->numberBetween(1, 5),
                    'comment' => fake()->paragraph(),
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        foreach (array_chunk($reviewsToSeed, 200) as $chunk) {
            Review::insert($chunk);
        }
    }
}
