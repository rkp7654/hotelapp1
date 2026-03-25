<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatePlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rate_plans')->updateOrInsert(
            ['name' => 'EP'],
            [
                'meal_type' => 'room_only',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        DB::table('rate_plans')->updateOrInsert(
            ['name' => 'CP'],
            [
                'meal_type' => 'breakfast',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        DB::table('rate_plans')->updateOrInsert(
            ['name' => 'MAP'],
            [
                'meal_type' => 'all_meals',
                'created_at' => now(),
                'updated_at' => now()
            ]
        );
    }
}
