<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $table = 'discounts';

    public function ratePlan()
    {
        return $this->belongsTo(RatePlan::class, 'rate_plan_id');
    }

    public function type()
    {
        return $this->belongsTo(DiscountType::class, 'discount_type_id');
    }

    // Scopes
    public function scopeLongStay($query)
    {
        return $query->whereHas('type', function ($q) {
            $q->where('name', 'long_stay');
        });
    }

    public function scopeLastMinute($query)
    {
        return $query->whereHas('type', function ($q) {
            $q->where('name', 'last_minute');
        });
    }
}
