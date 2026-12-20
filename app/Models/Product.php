<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\InventoryLog; // Added import for the log model

class Product extends Model
{
    protected $fillable = [
        'category_id','brand_id','name','slug','description','price','cost','stock','image_path','is_active'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function brand() {
        return $this->belongsTo(Brand::class);
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(\App\Models\Review::class)->where('is_approved', true);
    }

    public function wishlistedBy()
    {
        return $this->belongsToMany(\App\Models\User::class, 'wishlist_items')
            ->withTimestamps();
    }

    public function variants()
    {
        return $this->hasMany(\App\Models\ProductVariant::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Cover image first (image_path), followed by the gallery — the full
     * ordered set of photos to show on the storefront product page.
     */
    public function galleryPaths(): \Illuminate\Support\Collection
    {
        return collect([$this->image_path])
            ->filter()
            ->merge($this->images->pluck('path'))
            ->unique()
            ->values();
    }

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function returnDetails()
    {
        return $this->hasMany(ReturnDetail::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }


    /**
     * Add helper method on Product to log stock changes
     */
    public function logStockChange(
        int $change,
        string $action,
        ?int $userId = null,
        ?string $note = null,
        ?int $oldStock = null,
        ?int $newStock = null
    ): void {
        // If not provided, compute from current stock
        $old = $oldStock ?? ($this->stock - $change);
        $new = $newStock ?? $this->stock;

        InventoryLog::create([
            'product_id' => $this->id,
            'user_id'    => $userId,
            'action'     => $action,
            'change'     => $change,
            'old_stock'  => $old,
            'new_stock'  => $new,
            'note'       => $note,
        ]);
    }
}
