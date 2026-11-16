<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->name(),
            'phone' => '+993 6' . fake()->numberBetween(1000000, 9999999),
            'delivery_address' => fake()->address(),
            'notes' => fake()->optional()->sentence(),
            'status' => fake()->randomElement(['pending', 'processing', 'completed']),
            'total_amount' => fake()->randomFloat(2, 20, 500),
            'payment_method' => fake()->randomElement(['cash', 'card']),
        ];
    }
}

