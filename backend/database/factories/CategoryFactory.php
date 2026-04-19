<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $en = fake()->words(2, true);

        return [
            'parent_id' => null,
            'name'      => [
                'en' => ucwords($en),
                'fa' => fake()->words(2, true),
                'ar' => fake()->words(2, true),
            ],
            'slug' => Str::slug($en) . '-' . fake()->unique()->randomNumber(4),
        ];
    }

    public function child(int $parentId): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => $parentId,
        ]);
    }
}
