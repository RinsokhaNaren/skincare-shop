@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
  <div>
    <h3 class="fw-bold mb-0">Order #{{ $order->id }}</h3>
    <div class="soft-muted">Created: {{ $order->created_at->format('Y-m-d H:i') }}</div>
  </div>
  <span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
</div>

{{-- Tracking --}}
<div class="card mb-3">
  <div class="card-body">
    <div class="progress" style="height:10px;">
      <div class="progress-bar" style="width: {{ $order->statusProgressPercent() }}%;"></div>
    </div>
    <div class="d-flex justify-content-between mt-2 small soft-muted">
      @foreach($order->statusSteps() as $step)
        @php
          $active = $order->status === $step || $order->statusStepIndex() >= array_search($step, $order->statusSteps(), true);
        @endphp
        <span class="{{ $active ? 'text-dark fw-semibold' : '' }}">{{ ucfirst($step) }}</span>
      @endforeach
    </div>

    @if($order->status === 'cancelled')
      <div class="alert alert-danger mt-3 mb-0">This order is cancelled.</div>
    @endif
  </div>
</div>

{{-- Actions --}}
<div class="card mb-3">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.orders.status',$order) }}" class="row g-2 align-items-end">
      @csrf
      <div class="col-md-4">
        <label class="form-label">Update status</label>
        <select name="status" class="form-select">
          @foreach(['pending','paid','shipped','completed','cancelled'] as $s)
            <option value="{{ $s }}" @selected($order->status===$s)>{{ ucfirst($s) }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn btn-dark">Save</button>
      </div>

      <div class="col-md-3 d-grid">
        <form method="POST" action="{{ route('admin.orders.paid',$order) }}">
          @csrf
          <button class="btn btn-outline-success">Mark Paid</button>
        </form>
      </div>

      <div class="col-md-3 d-grid">
        <form method="POST" action="{{ route('admin.orders.cancel',$order) }}">
          @csrf
          <button class="btn btn-outline-danger" onclick="return confirm('Cancel this order?')">Cancel Order</button>
        </form>
      </div>
    </form>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-7">
    <div class="card">
      <div class="card-body">
        <h6 class="fw-semibold mb-2">Items</h6>
        <hr>
        @foreach($order->items as $i)
          <div class="d-flex justify-content-between">
            <div>
              <div class="fw-semibold">{{ $i->product_name }}</div>
              <div class="soft-muted small">${{ number_format($i->unit_price,2) }} × {{ $i->quantity }}</div>
            </div>
            <div class="fw-semibold">${{ number_format($i->line_total,2) }}</div>
          </div>
          <hr>
        @endforeach

        <div class="d-flex justify-content-between"><span>Subtotal</span><span>${{ number_format($order->subtotal,2) }}</span></div>
        @if(($order->discount_amount ?? 0) > 0)
          <div class="d-flex justify-content-between text-success">
            <span>Discount ({{ $order->coupon_code }})</span>
            <span>- ${{ number_format($order->discount_amount,2) }}</span>
          </div>
        @endif
        <div class="d-flex justify-content-between">
          <span>Shipping @if($order->deliveryMethod)<span class="text-muted">({{ $order->deliveryMethod->name }})</span>@endif</span>
          <span>${{ number_format($order->shipping_fee,2) }}</span>
        </div>
        <div class="d-flex justify-content-between mt-2"><strong>Total</strong><strong>${{ number_format($order->total,2) }}</strong></div>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-semibold mb-2">{{ $order->pickupLocation ? 'Pickup' : 'Shipping' }}</h6>
        <div><strong>{{ $order->full_name }}</strong></div>
        <div class="soft-muted">{{ $order->phone }}</div>

        @if($order->pickupLocation)
          <div class="alert alert-info mt-2 mb-0 py-2 px-3">
            <div class="fw-semibold">{{ $order->pickupLocation->name }}</div>
            <div class="small">{{ $order->pickupLocation->address }}@if($order->pickupLocation->city), {{ $order->pickupLocation->city }}@endif</div>
            @if($order->pickupLocation->opening_hours)
              <div class="small text-muted">{{ $order->pickupLocation->opening_hours }}</div>
            @endif
            @if($order->pickupLocation->phone)
              <div class="small text-muted">Tel: {{ $order->pickupLocation->phone }}</div>
            @endif
          </div>
        @else
          <div class="mt-2">{{ $order->address_line }}</div>
          @if($order->city) <div>{{ $order->city }}</div> @endif
          <div>{{ $order->country }}</div>
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h6 class="fw-semibold mb-2">Payment</h6>
        <div><strong>Method:</strong> {{ $order->paymentMethod->name ?? strtoupper($order->payment_method ?? 'N/A') }}</div>
        <div>
          <strong>Status:</strong>
          <span class="badge {{ ($order->payment_status ?? '')==='paid' ? 'bg-success' : 'bg-warning text-dark' }}">
            {{ ucfirst($order->payment_status ?? 'unpaid') }}
          </span>
        </div>

        @if($order->payment_reference)
          <div class="mt-1"><strong>Reference:</strong> {{ $order->payment_reference }}</div>
        @endif

        @if($order->payment_slip)
          <div class="mt-2">
            <div class="soft-muted small">Slip:</div>
            <a target="_blank" href="{{ asset('storage/'.$order->payment_slip) }}">
              <img src="{{ asset('storage/'.$order->payment_slip) }}" width="140" class="rounded-3">
            </a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection