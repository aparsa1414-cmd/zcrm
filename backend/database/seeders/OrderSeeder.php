<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $traders = User::query()->where('role', 'trader')->get();

        foreach ($traders as $trader) {
            $products = Product::query()
                ->where('trader_id', '!=', $trader->id)
                ->where('status', 'approved')
                ->inRandomOrder()
                ->take(2)
                ->get();

            if ($products->isEmpty()) {
                continue;
            }

            $order = Order::factory()
                ->forTrader($trader->id)
                ->purchase()
                ->create([
                    'status' => fake()->randomElement([
                        OrderStatus::Pending,
                        OrderStatus::Processing,
                        OrderStatus::Paid,
                    ]),
                ]);

            foreach ($products as $product) {
                $quantity = max($product->moq, fake()->numberBetween(1, 10));

                $order->items()->create([
                    'product_id'       => $product->id,
                    'product_name'     => $product->title['en'] ?? 'Product',
                    'product_snapshot' => [
                        'title'       => $product->title,
                        'final_price' => $product->final_price,
                        'currency'    => $product->currency,
                        'unit'        => $product->unit,
                    ],
                    'quantity'   => $quantity,
                    'unit_price' => $product->final_price,
                    'total_price'=> $product->final_price * $quantity,
                    'currency'   => $product->currency,
                ]);
            }
        }
    }
}
