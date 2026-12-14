<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Invoice #{{ $order->id }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
    .header { display:flex; justify-content:space-between; }
    .box { border:1px solid #ddd; padding:10px; margin-top:10px; }
    table { width:100%; border-collapse:collapse; margin-top:10px; }
    th, td { border:1px solid #ddd; padding:8px; }
    th { background:#f5f5f5; text-align:left; }
    .right { text-align:right; }
  </style>
</head>
<body>
  <div class="header">
    <div>
      <h2 style="margin:0;">BN Cosmetic</h2>
      <div>Invoice</div>
    </div>
    <div class="right">
      <div><strong>Invoice:</strong> #{{ $order->id }}</div>
      <div><strong>Date:</strong> {{ $order->created_at->format('Y-m-d') }}</div>
      <div><strong>Status:</strong> {{ strtoupper($order->status) }}</div>
    </div>
  </div>

  <div class="box">
    <strong>{{ $order->pickupLocation ? 'Pickup At' : 'Ship To' }}</strong><br>
    {{ $order->full_name }}<br>
    {{ $order->phone }}<br>
    @if($order->pickupLocation)
      {{ $order->pickupLocation->name }}<br>
      {{ $order->pickupLocation->address }}@if($order->pickupLocation->city), {{ $order->pickupLocation->city }}@endif<br>
    @else
      {{ $order->address_line }}<br>
      {{ $order->city }} {{ $order->country }}<br>
    @endif
  </div>

  <div class="box">
    <strong>Payment</strong><br>
    Method: {{ $order->paymentMethod->name ?? strtoupper($order->payment_method ?? 'N/A') }}<br>
    Status: {{ strtoupper($order->payment_status ?? 'UNPAID') }}<br>
    @if($order->payment_reference)
      Ref: {{ $order->payment_reference }}<br>
    @endif
  </div>

  <table>
    <thead>
      <tr>
        <th>Product</th>
        <th class="right">Unit</th>
        <th class="right">Qty</th>
        <th class="right">Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->items as $i)
      <tr>
        <td>{{ $i->product_name }}</td>
        <td class="right">${{ number_format($i->unit_price,2) }}</td>
        <td class="right">{{ $i->quantity }}</td>
        <td class="right">${{ number_format($i->line_total,2) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="box right">
    <div>Subtotal: ${{ number_format($order->subtotal,2) }}</div>
    @if($order->discount_amount > 0)
      <div>Discount ({{ $order->coupon_code }}): -${{ number_format($order->discount_amount,2) }}</div>
    @endif
    <div>Shipping: ${{ number_format($order->shipping_fee,2) }}@if($order->deliveryMethod) ({{ $order->deliveryMethod->name }})@endif</div>
    <div style="font-size:14px;"><strong>Total: ${{ number_format($order->total,2) }}</strong></div>
    <div style="color:#777;">≈ {{ \App\Support\Currency::formatKhr($order->total) }}</div>
  </div>

  <div style="margin-top:10px; color:#777;">
    Thank you for shopping with us!
  </div>
</body>
</html>
