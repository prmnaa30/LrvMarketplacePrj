<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user_id = User::where('userable_type', Customer::class)
            ->inRandomOrder()
            ->first()
            ->id;

        return [
            'user_id' => $user_id,
            'total_price' => 0,
            'status' => $this->faker->randomElement(['Pending', 'Paid', 'Shipped', 'Completed', 'Cancelled'])
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Order $order) {
            $items = OrderItem::factory()
                ->count($this->faker->numberBetween(1, 5))
                ->make();

            $totalPrice = 0;

            foreach ($items as $item) {
                $item->order_id = $order->id;
                $item->save();
                $totalPrice += ($item->price * $item->quantity);
            }

            $order->total_price = $totalPrice;
            $order->save();
        });
    }

}
