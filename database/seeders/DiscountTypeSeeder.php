<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiscountTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('discount_types')->insert([
            [
                'name' => 'early_bird',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'long_stay',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'last_minute',
                'created_at' => now(),
                'updated_at' => now(),
            ]
            
        ]);
    }
}