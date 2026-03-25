<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiscountSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ Disable foreign key checks (IMPORTANT)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // ✅ Truncate table
        DB::table('discounts')->truncate();

        // ✅ Enable back
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 🔥 Fetch Rate Plan IDs dynamically
        $ratePlans = DB::table('rate_plans')->pluck('id', 'name');

        // 🔥 Fetch Discount Type IDs dynamically
        $discountTypes = DB::table('discount_types')->pluck('id', 'name');

        $data = [

            // ===============================
            // 🔥 EARLY BIRD
            // ===============================

            [
                'rate_plan_id' => $ratePlans['EP'] ?? null,
                'discount_type_id' => $discountTypes['early_bird'] ?? null,
                'value' => 5.00,
                'min_days_before_checkin' => 3,
                'min_stay_days' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $ratePlans['CP'] ?? null,
                'discount_type_id' => $discountTypes['early_bird'] ?? null,
                'value' => 10.00,
                'min_days_before_checkin' => 3,
                'min_stay_days' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $ratePlans['MAP'] ?? null,
                'discount_type_id' => $discountTypes['early_bird'] ?? null,
                'value' => 10.00,
                'min_days_before_checkin' => 3,
                'min_stay_days' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ===============================
            // 🔥 LONG STAY
            // ===============================

            [
                'rate_plan_id' => $ratePlans['EP'] ?? null,
                'discount_type_id' => $discountTypes['long_stay'] ?? null,
                'value' => 10.00,
                'min_days_before_checkin' => null,
                'min_stay_days' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $ratePlans['EP'] ?? null,
                'discount_type_id' => $discountTypes['long_stay'] ?? null,
                'value' => 15.00,
                'min_days_before_checkin' => null,
                'min_stay_days' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $ratePlans['EP'] ?? null,
                'discount_type_id' => $discountTypes['long_stay'] ?? null,
                'value' => 20.00,
                'min_days_before_checkin' => null,
                'min_stay_days' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ===============================
            // 🔥 LAST MINUTE
            // ===============================

            [
                'rate_plan_id' => $ratePlans['EP'] ?? null,
                'discount_type_id' => $discountTypes['last_minute'] ?? null,
                'value' => 20.00,
                'min_days_before_checkin' => 1,
                'min_stay_days' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $ratePlans['EP'] ?? null,
                'discount_type_id' => $discountTypes['last_minute'] ?? null,
                'value' => 15.00,
                'min_days_before_checkin' => 2,
                'min_stay_days' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'rate_plan_id' => $ratePlans['EP'] ?? null,
                'discount_type_id' => $discountTypes['last_minute'] ?? null,
                'value' => 10.00,
                'min_days_before_checkin' => 3,
                'min_stay_days' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // ✅ Filter invalid rows
        $data = array_filter($data, function ($row) {
            return $row['rate_plan_id'] && $row['discount_type_id'];
        });

        // ✅ Insert fresh data
        DB::table('discounts')->insert($data);
    }
}