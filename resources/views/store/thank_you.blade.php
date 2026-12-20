@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body text-center">
    <h3 class="mb-2">{{ __('store.thankyou_title') }}</h3>
    <p class="text-muted mb-1">{{ __('store.thankyou_message') }}</p>

    <div class="my-3">
      <div><strong>{{ __('store.thankyou_order_id') }}:</strong> #{{ $order->id }}</div>
      <div><strong>{{ __('store.order_total_label') }}:</strong> ${{ number_format($order->total,2) }}</div>
      <div class="text-muted small">≈ {{ \App\Support\Currency::formatKhr($order->total) }}</div>
      <div><strong>{{ __('store.thankyou_payment') }}:</strong> {{ $order->paymentMethod->name ?? strtoupper($order->payment_method) }} ({{ strtoupper($order->payment_status) }})</div>
    </div>

    <div class="d-flex gap-2 justify-content-center">
      <a class="btn btn-dark" href="{{ route('orders.show',$order) }}">{{ __('store.thankyou_view_order') }}</a>
      <a class="btn btn-outline-secondary" href="{{ route('products.index') }}">{{ __('store.thankyou_continue_shopping') }}</a>
    </div>
  </div>
</div>
@endsection
