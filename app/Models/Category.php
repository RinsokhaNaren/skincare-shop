<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'seo_title',
        'seo_description',
        'canonical_url',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}

