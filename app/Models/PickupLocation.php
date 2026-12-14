<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupLocation extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'phone',
        'opening_hours',
        'is_active',
        'sort_order',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
