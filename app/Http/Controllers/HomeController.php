<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiscountType;
use App\Models\RoomType;
use App\Models\Discount;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class HomeController extends Controller
{
    public function index(Request $request){
        return view('search');
    }

    public function discount(Request $request)
    {
        $discounts = DiscountType::with(['discounts.ratePlan'])->get();

        $result = [];

        foreach ($discounts as $type) {

            $result[$type->name] = $type->discounts->map(function ($d) {

                return [
                    'rate_plan' => $d->discount_type_id == 1 ? $d->ratePlan->name : '',
                    'discount'  => $d->value,

                    'min_days_before_checkin' => $d->min_days_before_checkin,
                    'min_stay_days'           => $d->min_stay_days,
                ];
            })->toArray();
        }

        return view('discount', compact('result'));
    }

    public function inventory(Request $request)
    {
        $roomTypeId = $request->input('room', 1);


        // Get room with plans
        $roomType = RoomType::with('plans')->findOrFail($roomTypeId);

        // Date range (next 15 days)
        $startDate = Carbon::today();
        $endDate   = Carbon::today()->addDays(15);

        $dates = CarbonPeriod::create($startDate, $endDate);

        $data = [];

        foreach ($dates as $date) {

            $prices = [];

            // 🔥 Loop for each person count
            for ($i = 1; $i <= $roomType->max_adults; $i++) {

                $plans = [];

                foreach ($roomType->plans as $plan) {

                    $basePrice = $plan->pivot->base_price;
                    $increment = $plan->pivot->extra_person_price;

                    $extraPersons = $i - 1;

                    $price = $basePrice + ($extraPersons * $increment);

                    $plans[] = [
                        'rate_plan' => $plan->name,
                        'meal_type' => $plan->meal_type,
                        'price' => $price
                    ];
                }

                $prices[$i] = $plans;
            }

            $data[] = [
                'room_number' => '101', // static or remove if not needed
                'room_type'   => $roomType->name,
                'date'        => $date->format('d M Y'),
                'day'         => $date->format('D'),
                'avail'       => 'N/A', // no inventory now
                'prices'      => $prices
            ];
        }

        return view('inventory', [
            'data' => $data,
            'roomTypeId' => $roomTypeId,
            'maxAdults' => $roomType->max_adults
        ]);
    }

    private function applyDiscounts($discounts, $nights, $daysBeforeCheckin)
    {
        $totalDiscount = 0;
        $appliedDiscounts = [];

        // 🔥 EARLY BIRD
        if (!empty($discounts['early_bird'])) {
            $earlyBird = collect($discounts['early_bird'])
                ->whereNotNull('min_days_before_checkin')
                ->where('min_days_before_checkin', '<=', $daysBeforeCheckin)
                ->sortByDesc('value')
                ->first();

            if ($earlyBird) {
                $totalDiscount += $earlyBird->value;
                $appliedDiscounts[] = [
                    'type' => 'early_bird',
                    'value' => $earlyBird->value
                ];
            }
        }

        // 🔥 LONG STAY
        if (!empty($discounts['long_stay'])) {
            $longStay = collect($discounts['long_stay'])
                ->whereNotNull('min_stay_days')
                ->where('min_stay_days', '<=', $nights)
                ->sortByDesc('value')
                ->first();

            if ($longStay) {
                $totalDiscount += $longStay->value;
                $appliedDiscounts[] = [
                    'type' => 'long_stay',
                    'value' => $longStay->value
                ];
            }
        }

        // 🔥 LAST MINUTE
        if (!empty($discounts['last_minute'])) {
            $lastMinute = collect($discounts['last_minute'])
                ->whereNotNull('min_days_before_checkin')
                ->where('min_days_before_checkin', '>=', $daysBeforeCheckin - 1)
                ->sortByDesc('value')
                ->first();

            if ($lastMinute) {
                $totalDiscount += $lastMinute->value;
                $appliedDiscounts[] = [
                    'type' => 'last_minute',
                    'value' => $lastMinute->value
                ];
            }
        }

        // 🔥 CAP
        $totalDiscount = min($totalDiscount, 50);

        return [$totalDiscount, $appliedDiscounts];
    }

    public function searchRooms(Request $request)
    {
        $checkin  = $request->checkin;
        $checkout = $request->checkout;
        $guests   = $request->guests;

        $today = Carbon::today();

        // Nights
        $dates = CarbonPeriod::create($checkin, Carbon::parse($checkout)->subDay());
        $nights = count($dates);

        // Days before checkin
       $daysBeforeCheckin = $today->diffInDays(Carbon::parse($checkin), false)+1;

        // ✅ Load rooms with plans only (no discount logic here)
        $roomTypes = RoomType::with('plans')->get();

        // ✅ Preload ALL discounts once
        $discountCollection = Discount::with('type')->get();

        // 🔥 Plan-specific
        $planWise = $discountCollection
            ->whereNotNull('rate_plan_id')
            ->groupBy(['rate_plan_id', function ($d) {
                return strtolower($d->type->name);
            }]);

        // 🔥 Global
        $global = $discountCollection
            ->groupBy(function ($d) {
                return strtolower($d->type->name);
            });

        $result = [];

        foreach ($roomTypes as $room) {

            if ($guests > $room->max_adults) continue;

            $priceOptions = [];

            foreach ($room->plans as $plan) {

                $basePrice = $plan->pivot->base_price;
                $increment = $plan->pivot->extra_person_price;

                $extraPersons = max(0, $guests - 1);

                $pricePerNight = $basePrice + ($extraPersons * $increment);
                $total = $pricePerNight * $nights;

                // ✅ Get discounts for this plan
                // ===============================
                // 🔥 BUILD PLAN DISCOUNTS (IMPORTANT)
                // ===============================
                $planDiscounts = [];

                // Early Bird (plan-specific)
                if (isset($planWise[$plan->id]) && isset($planWise[$plan->id]['early_bird'])) {
                    $planDiscounts['early_bird'] = $planWise[$plan->id]['early_bird'];
                }

                // Long Stay (global)
                if (isset($global['long_stay'])) {
                    $planDiscounts['long_stay'] = $global['long_stay'];
                }

                // Last Minute (global)
                if (isset($global['last_minute'])) {
                    $planDiscounts['last_minute'] = $global['last_minute'];
                }

                $planDiscounts = [
                    'early_bird' => data_get($planWise, "{$plan->id}.early_bird", collect()),
                    'long_stay'  => data_get($global, "long_stay", collect()),
                    'last_minute'=> data_get($global, "last_minute", collect()),
                ];

                // ✅ Apply discounts using helper
                [$totalDiscount, $appliedDiscounts] = $this->applyDiscounts(
                    $planDiscounts,
                    $nights,
                    $daysBeforeCheckin
                );

                // ✅ Final price
                $final = $total - ($total * $totalDiscount / 100);

                $priceOptions[] = [
                    'rate_plan' => $plan->name,
                    'meal_type' => $plan->meal_type_formatted,
                    'price_per_night' => $pricePerNight,
                    'original_price' => $total,
                    'final_price' => round($final),
                    'guests' => $guests,
                    'nights' => $nights,
                    'discount_total' => $totalDiscount,
                    'discounts_applied' => $appliedDiscounts
                ];
            }

            $result[] = [
                'name' => $room->name,
                'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a',
                'description' => 'Comfortable stay',
                'max_adults' => $room->max_adults,
                'prices' => $priceOptions
            ];
        }

        return response()->json([
            'rooms' => $result
        ]);
    }
}