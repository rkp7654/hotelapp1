<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomTypeRatePlan extends Model
{
    protected $fillable = [
        'room_type_id',
        'rate_plan_id',
        'base_price',
        'extra_person_price'
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    public function ratePlan()
    {
        return $this->belongsTo(RatePlan::class, 'rate_plan_id');
    }
}
