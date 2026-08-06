<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Coupon;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seeding a test coupon as per instruction 12
        Coupon::updateOrCreate(
            ['code' => 'SAVE10'],
            [
                'type' => 'percent',
                'value' => 10,
                'min_subtotal' => 10,
                'usage_limit' => 100,
                'used_count' => 0,
                'is_active' => true,
            ]
        );
    }
}