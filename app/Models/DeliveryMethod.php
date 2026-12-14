<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryMethod extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'shipping_fee',
        'coverage',
        'logo_path',
        'is_active',
        'is_pickup',
        'sort_order',
    ];

    protected $casts = [
        'is_pickup' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
