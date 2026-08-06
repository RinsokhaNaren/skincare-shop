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
        'sort_order',
    ];
}
