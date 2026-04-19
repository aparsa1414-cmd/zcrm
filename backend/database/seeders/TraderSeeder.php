<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class TraderSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()
            ->count(8)
            ->trader()
            ->create();
    }
}
