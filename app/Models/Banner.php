<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'placement','title','subtitle','button_text','button_url',
        'image_path','image_mobile_path',
        'sort_order','is_active','starts_at','ends_at'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public function scopeActiveNow($q, $placement = null)
    {
        $q->where('is_active', 1)
          ->where(function($qq){
              $qq->whereNull('starts_at')->orWhere('starts_at','<=', now());
          })
          ->where(function($qq){
              $qq->whereNull('ends_at')->orWhere('ends_at','>=', now());
          });

        if ($placement) $q->where('placement', $placement);

        return $q->orderBy('sort_order')->orderByDesc('id');
    }
}