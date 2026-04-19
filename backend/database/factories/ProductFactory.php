<?php

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $basePrice = fake()->randomFloat(2, 10, 5000);
        $margin    = fake()->randomFloat(2, 5, 40);
        $finalPrice = round($basePrice + ($basePrice * $margin / 100), 2);

        return [
            'trader_id'         => User::factory()->trader(),
            'category_id'       => null,
            'title'             => [
                'en' => fake()->words(3, true),
                'fa' => fake()->words(3, true),
                'ar' => fake()->words(3, true),
            ],
            'description'       => [
                'en' => fake()->paragraph(),
                'fa' => fake()->paragraph(),
                'ar' => fake()->paragraph(),
            ],
            'base_price'        => $basePrice,
            'margin_percentage' => $margin,
            'final_price'       => $finalPrice,
            'currency'          => fake()->randomElement(['USD', 'EUR', 'AED']),
            'moq'               => fake()->numberBetween(1, 100),
            'unit'              => ['en' => 'piece', 'fa' => 'عدد', 'ar' => 'قطعة'],
            'specifications'    => [
                'weight'   => fake()->randomFloat(2, 0.1, 100) . ' kg',
                'material' => fake()->word(),
            ],
            'origin_country'    => fake()->countryCode(),
            'status'            => ProductStatus::Approved,
            'admin_notes'       => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'            => ProductStatus::Pending,
            'margin_percentage' => 0,
            'final_price'       => $attributes['base_price'],
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'      => ProductStatus::Rejected,
            'admin_notes' => fake()->sentence(),
        ]);
    }

    public function forTrader(int $traderId): static
    {
        return $this->state(fn (array $attributes) => [
            'trader_id' => $traderId,
        ]);
    }

    public function inCategory(int $categoryId): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => $categoryId,
        ]);
    }
}
