@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center">
  <h3 class="mb-0">{{ __('store.orders_order_prefix') }}{{ $order->id }}</h3>
  <x-status-badge :status="$order->status" />
</div>

<div class="card mt-3">
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <h6>{{ $order->pickupLocation ? __('store.order_pickup_info') : __('store.order_shipping_info') }}</h6>
        <div><strong>{{ __('store.order_name_label') }}:</strong> {{ $order->full_name }}</div>
        <div><strong>{{ __('store.order_phone_label') }}:</strong> {{ $order->phone }}</div>

        @if($order->pickupLocation)
          <div class="alert alert-info mt-2 mb-0 py-2 px-3">
            <div class="fw-semibold">{{ $order->pickupLocation->name }}</div>
            <div class="small">{{ $order->pickupLocation->address }}@if($order->pickupLocation->city), {{ $order->pickupLocation->city }}@endif</div>
            @if($order->pickupLocation->opening_hours)
              <div class="small text-muted">{{ $order->pickupLocation->opening_hours }}</div>
            @endif
            @if($order->pickupLocation->phone)
              <div class="small text-muted">{{ __('store.order_tel_label') }}: {{ $order->pickupLocation->phone }}</div>
            @endif
          </div>
        @else
          <div><strong>{{ __('store.order_address_label') }}:</strong> {{ $order->address_line }}</div>
          <div><strong>{{ __('store.order_city_label') }}:</strong> {{ $order->city }}</div>
          <div><strong>{{ __('store.order_country_label') }}:</strong> {{ $order->country }}</div>
        @endif
      </div>
      <div class="col-md-6 text-md-end">
        <h6>{{ __('store.checkout_order_summary') }}</h6>
        <div><strong>{{ __('store.order_subtotal_label') }}:</strong> ${{ number_format($order->subtotal,2) }}</div>

        @if($order->discount_amount > 0)
          <div>
            <strong>{{ __('store.order_discount_label') }} ({{ $order->coupon_code }}):</strong>
            -${{ number_format($order->discount_amount, 2) }}
          </div>
        @endif

        <div><strong>{{ __('store.checkout_shipping') }}:</strong> ${{ number_format($order->shipping_fee,2) }}@if($order->deliveryMethod) ({{ $order->deliveryMethod->name }})@endif</div>
        <div class="fs-5"><strong>{{ __('store.order_total_label') }}:</strong> ${{ number_format($order->total,2) }}</div>
        <div class="text-muted small">≈ {{ \App\Support\Currency::formatKhr($order->total) }}</div>
      </div>
    </div>

    <hr>

    <h6>{{ __('store.order_items_title') }}</h6>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>{{ __('store.order_table_product') }}</th><th>{{ __('store.order_table_unit') }}</th><th>{{ __('store.order_table_qty') }}</th><th>{{ __('store.order_total_label') }}</th></tr></thead>
        <tbody>
        @foreach($order->items as $i)
          <tr>
            <td>{{ $i->product_name }}</td>
            <td>${{ number_format($i->unit_price,2) }}</td>
            <td>{{ $i->quantity }}</td>
            <td>${{ number_format($i->line_total,2) }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>

    <div class="d-flex gap-2">
      <a class="btn btn-outline-dark" href="{{ route('orders.invoice', $order) }}" target="_blank">
        {{ __('store.order_print_invoice') }}
      </a>

      <a class="btn btn-outline-dark" href="{{ route('orders.invoice.pdf', $order) }}">
        {{ __('store.order_download_pdf') }}
      </a>

      @if(!in_array($order->status, ['shipped','completed','cancelled']))
        <form method="POST" action="{{ route('orders.cancel', $order) }}"
              onsubmit="return confirm('{{ __('store.order_cancel_confirm') }}')">
          @csrf
          <button class="btn btn-outline-danger">{{ __('store.order_cancel') }}</button>
        </form>
      @endif

      <a class="btn btn-outline-secondary ms-auto" href="{{ route('orders.mine') }}">{{ __('store.order_back') }}</a>
    </div>
  </div>
</div>
@endsection