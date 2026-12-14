@extends('layouts.app')

@section('content')
<h3>My Orders</h3>

@if($orders->count() == 0)
  <div class="alert alert-info">No orders yet.</div>
@else

  @foreach($orders as $order)
    <div class="card mb-3">
      <div class="card-body">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <strong>Order #{{ $order->id }}</strong>
            <div class="text-muted small">
              {{ $order->created_at->format('Y-m-d H:i') }}
            </div>
          </div>

          {{-- ✅ STATUS BADGE --}}
          <span class="badge {{ $order->statusBadgeClass() }}">
            {{ $order->statusLabel() }}
          </span>
        </div>

        <hr>

        {{-- ITEMS --}}
        @foreach($order->items as $item)
          <div class="d-flex justify-content-between">
            <div>
              {{ $item->product_name }} × {{ $item->quantity }}
            </div>
            <div>
              ${{ number_format($item->line_total, 2) }}
            </div>
          </div>
        @endforeach

        <hr>

        {{-- TOTAL --}}
        <div class="d-flex justify-content-between align-items-center">
          <strong>Total</strong>
          <div class="text-end">
            <strong>${{ number_format($order->total, 2) }}</strong>
            <div class="text-muted small">≈ {{ \App\Support\Currency::formatKhr($order->total) }}</div>
          </div>
        </div>

        {{-- ACTIONS --}}
        <div class="d-flex gap-2 mt-3">
          <a href="{{ route('orders.show', $order) }}"
             class="btn btn-sm btn-outline-dark">
            View
          </a>

          <a href="{{ route('orders.invoice', $order) }}"
             target="_blank"
             class="btn btn-sm btn-outline-secondary">
            Invoice
          </a>
        </div>

      </div>
    </div>
  @endforeach

  {{-- PAGINATION --}}
  {{ $orders->links() }}

@endif
@endsection