<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id')->all();
        $traderIds = User::query()->where('role', 'trader')->pluck('id')->all();

        if (empty($categoryIds) || empty($traderIds)) {
            return;
        }

        foreach ($traderIds as $traderId) {
            Product::factory()
                ->count(4)
                ->forTrader($traderId)
                ->inCategory(fake()->randomElement($categoryIds))
                ->create();

            Product::factory()
                ->count(1)
                ->pending()
                ->forTrader($traderId)
                ->inCategory(fake()->randomElement($categoryIds))
                ->create();
        }
    }
}
