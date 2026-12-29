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
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_numbers' => strtoupper(fake()->unique()->bothify('LB-######-????')),
            'user_id' => User::factory(),
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'total_price' => 0,
            'pickup_date' => today(),
            'delivery_date' => today()->addDays(2),
        ];
    }

    public function weighed(int $total = 25000): static
    {
        return $this->state(['status' => 'proccessing', 'total_price' => $total]);
    }
}
