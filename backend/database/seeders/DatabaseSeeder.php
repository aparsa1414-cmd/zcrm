<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@zcrm.local'],
            [
                'name'               => 'System Admin',
                'password'           => Hash::make('Admin@12345'),
                'role'               => UserRole::Admin,
                'status'             => UserStatus::Approved,
                'preferred_language' => 'en',
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'trader@zcrm.local'],
            [
                'name'               => 'Demo Trader',
                'password'           => Hash::make('Trader@12345'),
                'role'               => UserRole::Trader,
                'status'             => UserStatus::Approved,
                'company_name'       => 'Demo Trading Co.',
                'country'            => 'AE',
                'preferred_language' => 'en',
            ]
        );

        $electronics = Category::query()->firstOrCreate(
            ['slug' => 'electronics'],
            ['name' => ['en' => 'Electronics', 'fa' => 'الکترونیک', 'ar' => 'إلكترونيات']]
        );

        Category::query()->firstOrCreate(
            ['slug' => 'mobile-phones'],
            [
                'parent_id' => $electronics->id,
                'name'      => ['en' => 'Mobile Phones', 'fa' => 'موبایل', 'ar' => 'هواتف محمولة'],
            ]
        );

        Category::query()->firstOrCreate(
            ['slug' => 'textiles'],
            ['name' => ['en' => 'Textiles', 'fa' => 'منسوجات', 'ar' => 'المنسوجات']]
        );

        Category::query()->firstOrCreate(
            ['slug' => 'food-agriculture'],
            ['name' => ['en' => 'Food & Agriculture', 'fa' => 'مواد غذایی', 'ar' => 'الغذاء والزراعة']]
        );

        Category::query()->firstOrCreate(
            ['slug' => 'chemicals'],
            ['name' => ['en' => 'Chemicals', 'fa' => 'مواد شیمیایی', 'ar' => 'مواد كيميائية']]
        );

        Category::query()->firstOrCreate(
            ['slug' => 'machinery'],
            ['name' => ['en' => 'Machinery', 'fa' => 'ماشین‌آلات', 'ar' => 'الآلات']]
        );

        $this->call([
            TraderSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
