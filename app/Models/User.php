<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasRoles, HasFactory;

    protected $fillable = ['name','email','password','role'];

    public function orders() {
        return $this->hasMany(\App\Models\Order::class);
    }

    public function isAdmin(): bool {
        return $this->hasAnyRole(['admin', 'administrator']);
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class);
    }

    public function wishlistItems()
    {
        return $this->hasMany(\App\Models\WishlistItem::class);
    }

    public function wishlistProducts()
    {
        return $this->belongsToMany(\App\Models\Product::class, 'wishlist_items')
            ->withTimestamps();
    }

    public function address()
    {
        return $this->hasOne(\App\Models\Address::class);
    }

}
