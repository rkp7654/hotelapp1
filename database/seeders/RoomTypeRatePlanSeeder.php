<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomTypeRatePlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roomTypes = DB::table('room_types')->get();
        $ratePlans = DB::table('rate_plans')->get();

        $data = [];

        $allowedPlans = [
            1 => [1, 2],
            2 => [2, 3],
        ];

        foreach ($roomTypes as $roomType) {

            $basePrice = 1000;

            // check if mapping exists
            if (!isset($allowedPlans[$roomType->id])) {
                continue;
            }

            foreach ($ratePlans as $ratePlan) {

                // skip unwanted combinations
                if (!in_array($ratePlan->id, $allowedPlans[$roomType->id])) {
                    continue;
                }

                // pricing logic
                $price = match ($ratePlan->name) {
                    'EP' => $basePrice,
                    'CP' => $basePrice + 200,
                    'MAP' => $basePrice + 700,
                    default => $basePrice,
                };

                // custom condition
                if ($roomType->id == 2 && $ratePlan->id == 2) {
                    $price += 300;
                }

                $data[] =   [
                                'room_type_id' => $roomType->id,
                                'rate_plan_id' => $ratePlan->id,
                                'base_price' => $price,
                                'extra_person_price' => $roomType->id == 1 ? 300 : 400, // dynamic
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
            }
        }

        DB::table('room_type_rate_plans')->upsert(
            $data,
            ['room_type_id', 'rate_plan_id'],
            ['base_price', 'updated_at']
        );
    }
}
