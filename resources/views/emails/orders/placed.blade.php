@component('mail::message')
# Thanks for your order, {{ $order->full_name }}! 🎉

Your order has been placed successfully.

**Order ID:** #{{ $order->id }}  
**Status:** {{ strtoupper($order->status) }}  
**Payment:** {{ $order->paymentMethod->name ?? strtoupper($order->payment_method ?? 'N/A') }} ({{ strtoupper($order->payment_status ?? 'UNPAID') }})

---

## {{ $order->pickupLocation ? 'Pickup Location' : 'Shipping Address' }}
{{ $order->full_name }}
{{ $order->phone }}
@if($order->pickupLocation)
{{ $order->pickupLocation->name }}
{{ $order->pickupLocation->address }}@if($order->pickupLocation->city), {{ $order->pickupLocation->city }}@endif
@if($order->pickupLocation->opening_hours)
Hours: {{ $order->pickupLocation->opening_hours }}
@endif
@else
{{ $order->address_line }}
{{ $order->city }} {{ $order->country }}
@endif

---

## Items
@component('mail::table')
| Product | Unit | Qty | Total |
|:--|--:|--:|--:|
@foreach($order->items as $i)
| {{ $i->product_name }} | ${{ number_format($i->unit_price,2) }} | {{ $i->quantity }} | ${{ number_format($i->line_total,2) }} |
@endforeach
@endcomponent

---

## Summary
**Subtotal:** ${{ number_format($order->subtotal,2) }}  
@if($order->discount_amount > 0)
**Discount ({{ $order->coupon_code }}):** -${{ number_format($order->discount_amount,2) }}  
@endif
**Shipping:** ${{ number_format($order->shipping_fee,2) }}@if($order->deliveryMethod) ({{ $order->deliveryMethod->name }})@endif
**Total:** **${{ number_format($order->total,2) }}** (≈ {{ \App\Support\Currency::formatKhr($order->total) }})

@component('mail::button', ['url' => route('orders.show', $order)])
View Order
@endcomponent

Thanks,  
**{{ config('app.name') }}**
@endcomponent
