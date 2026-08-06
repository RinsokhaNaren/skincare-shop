<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'blog_category_id','user_id','title','slug','excerpt','content',
        'cover_image','is_published','published_at','views'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', 1)
                 ->where(function($qq){
                    $qq->whereNull('published_at')->orWhere('published_at', '<=', now());
                 });
    }
}