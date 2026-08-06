@component('mail::message')
# New Order Received 🛒

A new order has been placed.

**Order ID:** #{{ $order->id }}  
**Customer:** {{ $order->full_name }}  
**Phone:** {{ $order->phone }}  
**Total:** **${{ number_format($order->total,2) }}**  
**Payment:** {{ strtoupper($order->payment_method ?? 'N/A') }} ({{ strtoupper($order->payment_status ?? 'UNPAID') }})  

@component('mail::panel')
**Shipping Address**  
{{ $order->address_line }}  
{{ $order->city }} {{ $order->country }}
@endcomponent

## Items
@component('mail::table')
| Product | Unit | Qty | Total |
|:--|--:|--:|--:|
@foreach($order->items as $i)
| {{ $i->product_name }} | ${{ number_format($i->unit_price,2) }} | {{ $i->quantity }} | ${{ number_format($i->line_total,2) }} |
@endforeach
@endcomponent

@component('mail::button', ['url' => route('admin.orders.show', $order)])
View in Admin
@endcomponent

Thanks,  
**{{ config('app.name') }}**
@endcomponent
