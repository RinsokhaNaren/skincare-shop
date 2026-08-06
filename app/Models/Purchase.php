<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = ['purchase_date', 'supplier_id', 'staff_id', 'note'];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function details()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function getTotalAttribute(): float
    {
        return (float) $this->details->sum(fn ($detail) => $detail->qty * $detail->unit_price);
    }
}
