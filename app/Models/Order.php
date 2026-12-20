<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'user_id','status',
    'payment_method','payment_method_id','payment_status','payment_reference','payment_slip',
    'subtotal','shipping_fee','delivery_method_id','pickup_location_id','total',
    'full_name','phone','address_line','city','country',
    'coupon_id','coupon_code','discount_amount',

    ];

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function paymentMethod() { return $this->belongsTo(PaymentMethod::class); }
    public function deliveryMethod() { return $this->belongsTo(DeliveryMethod::class); }
    public function pickupLocation() { return $this->belongsTo(PickupLocation::class); }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'pending' => 'bg-warning text-dark',
            'paid' => 'bg-primary',
            'shipped' => 'bg-info text-dark',
            'completed' => 'bg-success',
            'cancelled' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function statusSteps(): array
    {
        // used for progress bar
        return ['pending', 'paid', 'shipped', 'completed'];
    }

    public function statusStepIndex(): int
    {
        $steps = $this->statusSteps();
        $idx = array_search($this->status, $steps, true);
        return $idx === false ? -1 : $idx;
    }

    public function statusProgressPercent(): int
    {
        if ($this->status === 'cancelled') return 0;

        $idx = $this->statusStepIndex();
        if ($idx < 0) return 0;

        $max = count($this->statusSteps()) - 1;
        return (int) round(($idx / max(1, $max)) * 100);
    }

    public function statusLabel(): string
    {
        $key = 'store.order_status.'.$this->status;
        $label = __($key);

        return $label !== $key ? $label : ucfirst($this->status);
    }
}

