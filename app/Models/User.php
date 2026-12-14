<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasRoles, HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role','avatar_path'];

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

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        $letters = array_map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)), array_slice($words, 0, 2));

        return implode('', $letters) ?: '?';
    }

}
