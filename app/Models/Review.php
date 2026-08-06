<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'product_id','user_id','rating','comment','is_approved'
    ];

    public function user() {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function product() {
        return $this->belongsTo(\App\Models\Product::class);
    }
}

