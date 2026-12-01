<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = fake()->numberBetween(50000, 2000000);

        return [
            'user_id' => null,
            'promotion_id' => null,
            'order_number' => 'ORD-'.Str::upper(Str::random(10)),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->numerify('09########'),
            'shipping_address' => fake()->address(),
            'subtotal' => $subtotal,
            'shipping_fee' => 0,
            'discount_total' => 0,
            'total' => $subtotal,
            'status' => 'waiting_confirmation',
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'customer_note' => null,
            'placed_at' => now(),
        ];
    }
}
