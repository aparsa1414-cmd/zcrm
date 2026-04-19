<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'               => fake()->name(),
            'email'              => fake()->unique()->safeEmail(),
            'password'           => Hash::make('password'),
            'role'               => UserRole::Trader,
            'status'             => UserStatus::Approved,
            'company_name'       => fake()->company(),
            'country'            => fake()->countryCode(),
            'tax_id'             => strtoupper(Str::random(10)),
            'phone'              => fake()->phoneNumber(),
            'preferred_language' => fake()->randomElement(['en', 'fa', 'ar']),
            'notes'              => null,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role'   => UserRole::Admin,
            'status' => UserStatus::Approved,
        ]);
    }

    public function trader(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Trader,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Pending,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Suspended,
        ]);
    }
}
