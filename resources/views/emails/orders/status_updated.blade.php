@component('mail::message')
# Order Status Updated ✅

Hi {{ $order->full_name }},

Your order **#{{ $order->id }}** status changed:

- **From:** {{ strtoupper($oldStatus) }}
- **To:** **{{ strtoupper($newStatus) }}**

@component('mail::panel')
**Payment:** {{ $order->paymentMethod->name ?? strtoupper($order->payment_method ?? 'N/A') }} ({{ strtoupper($order->payment_status ?? 'UNPAID') }})
**Total:** ${{ number_format($order->total,2) }}
@endcomponent

@component('mail::button', ['url' => route('orders.show', $order)])
View Order
@endcomponent

Thanks,  
**{{ config('app.name') }}**
@endcomponent
