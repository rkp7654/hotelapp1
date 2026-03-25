<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatePlan extends Model
{
    protected $fillable = [
        'name',
        'meal_type'
    ];

    public function roomTypeRatePlans()
    {
        return $this->hasMany(RoomTypeRatePlan::class);
    }

    // 🔥 Direct relation (BEST)
    public function roomTypes()
    {
        return $this->belongsToMany(
            RoomType::class,
            'room_type_rate_plans',
            'rate_plan_id',
            'room_type_id'
        )->withPivot(['base_price', 'extra_person_price'])->withTimestamps();
    }

    public function discounts()
    {
        return $this->hasMany(Discount::class, 'rate_plan_id');
    }

    public function earlyBirdDiscounts()
    {
        return $this->hasMany(Discount::class, 'rate_plan_id')
            ->whereHas('type', function ($q) {
                $q->where('name', 'early_bird');
            });
    }
    

    public function getMealTypeFormattedAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->meal_type));
    }
}
