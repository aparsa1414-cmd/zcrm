<?php

namespace Database\Factories;

use App\Enums\ServiceRequestStatus;
use App\Enums\ServiceRequestType;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceRequestFactory extends Factory
{
    public function definition(): array
    {
        $serviceType = fake()->randomElement(ServiceRequestType::cases());

        return [
            'trader_id'      => User::factory()->trader(),
            'product_id'     => null,
            'service_type'   => $serviceType,
            'status'         => ServiceRequestStatus::Pending,
            'request_details' => $this->makeDetails($serviceType),
            'admin_notes'    => null,
        ];
    }

    public function reviewing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ServiceRequestStatus::Reviewing,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status'      => ServiceRequestStatus::Approved,
            'admin_notes' => fake()->sentence(),
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ServiceRequestStatus::InProgress,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ServiceRequestStatus::Completed,
        ]);
    }

    public function forTrader(int $traderId): static
    {
        return $this->state(fn (array $attributes) => [
            'trader_id' => $traderId,
        ]);
    }

    public function forProduct(int $productId): static
    {
        return $this->state(fn (array $attributes) => [
            'product_id' => $productId,
        ]);
    }

    private function makeDetails(ServiceRequestType $type): array
    {
        return match ($type) {
            ServiceRequestType::Promotion => [
                'target_market'   => fake()->country(),
                'duration_days'   => fake()->numberBetween(7, 90),
                'budget'          => fake()->randomFloat(2, 100, 5000),
            ],
            ServiceRequestType::Advertising => [
                'platform'        => fake()->randomElement(['Google', 'Meta', 'LinkedIn']),
                'budget'          => fake()->randomFloat(2, 200, 10000),
                'target_audience' => fake()->sentence(4),
            ],
            ServiceRequestType::ContentCreation => [
                'content_type'    => fake()->randomElement(['product_description', 'brochure', 'social_post']),
                'languages'       => ['en', 'fa'],
                'tone'            => fake()->randomElement(['professional', 'friendly', 'technical']),
            ],
        };
    }
}
