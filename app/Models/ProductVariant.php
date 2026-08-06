<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id','name','sku','price','stock','is_active'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function logStockChange(
        int $change,
        string $action,
        ?int $userId = null,
        ?string $note = null,
        ?int $oldStock = null,
        ?int $newStock = null
    ): void {
        $old = $oldStock ?? ($this->stock - $change);
        $new = $newStock ?? $this->stock;

        \App\Models\InventoryLog::create([
            'product_id' => $this->product_id,
            'product_variant_id' => $this->id,
            'user_id' => $userId,
            'action' => $action,
            'change' => $change,
            'old_stock' => $old,
            'new_stock' => $new,
            'note' => $note,
        ]);
    }

}
