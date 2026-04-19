<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trader_id'               => User::factory()->trader(),
            'type'                    => fake()->randomElement(OrderType::cases()),
            'status'                  => OrderStatus::Pending,
            'notes'                   => fake()->optional()->sentence(),
            'admin_response'          => null,
            'preferred_delivery_date' => fake()->optional()->dateTimeBetween('+1 week', '+3 months'),
        ];
    }

    public function processing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Processing,
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Paid,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'         => OrderStatus::Completed,
            'admin_response' => fake()->sentence(),
        ]);
    }

    public function forTrader(int $traderId): static
    {
        return $this->state(fn (array $attributes) => [
            'trader_id' => $traderId,
        ]);
    }

    public function purchase(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => OrderType::Purchase,
        ]);
    }

    public function freeRequest(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => OrderType::FreeRequest,
        ]);
    }
}
