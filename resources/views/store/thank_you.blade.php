@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body text-center">
    <h3 class="mb-2">Thank you! </h3>
    <p class="text-muted mb-1">Your order has been placed successfully.</p>

    <div class="my-3">
      <div><strong>Order ID:</strong> #{{ $order->id }}</div>
      <div><strong>Total:</strong> ${{ number_format($order->total,2) }}</div>
      <div class="text-muted small">≈ {{ \App\Support\Currency::formatKhr($order->total) }}</div>
      <div><strong>Payment:</strong> {{ $order->paymentMethod->name ?? strtoupper($order->payment_method) }} ({{ strtoupper($order->payment_status) }})</div>
    </div>

    <div class="d-flex gap-2 justify-content-center">
      <a class="btn btn-dark" href="{{ route('orders.show',$order) }}">View Order</a>
      <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Continue Shopping</a>
    </div>
  </div>
</div>
@endsection
