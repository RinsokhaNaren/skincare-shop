<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['invoice_no', 'sale_date', 'customer_id', 'staff_id', 'note'];

    protected $casts = [
        'sale_date' => 'date',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function returns()
    {
        return $this->hasMany(ProductReturn::class);
    }

    public function getTotalAttribute(): float
    {
        return (float) $this->details->sum(fn ($detail) => $detail->qty * $detail->unit_price);
    }
}
