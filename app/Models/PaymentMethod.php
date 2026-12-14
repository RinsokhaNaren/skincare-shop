<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo_path',
        'qr_code_path',
        'account_name',
        'account_number',
        'bank_name',
        'instructions',
        'is_active',
        'sort_order',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
