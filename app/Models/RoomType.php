<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = ['name'];

    public function inventories()
    {
        return $this->hasMany(Inventory::class, 'room_type_id');
    }

    public function ratePlans()
    {
        return $this->hasMany(RoomTypeRatePlan::class, 'room_type_id');
    }

    // 🔥 Direct relation (BEST)
    public function plans()
    {
        return $this->belongsToMany(
            RatePlan::class,
            'room_type_rate_plans',
            'room_type_id',
            'rate_plan_id'
        )->withPivot(['base_price', 'extra_person_price'])->withTimestamps();
    }
}
