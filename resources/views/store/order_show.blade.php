@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center">
  <h3 class="mb-0">Order #{{ $order->id }}</h3>
  <x-status-badge :status="$order->status" />
</div>

<div class="card mt-3">
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <h6>Shipping Info</h6>
        <div><strong>Name:</strong> {{ $order->full_name }}</div>
        <div><strong>Phone:</strong> {{ $order->phone }}</div>
        <div><strong>Address:</strong> {{ $order->address_line }}</div>
        <div><strong>City:</strong> {{ $order->city }}</div>
        <div><strong>Country:</strong> {{ $order->country }}</div>
      </div>
      <div class="col-md-6 text-md-end">
        <h6>Order Summary</h6>
        <div><strong>Subtotal:</strong> ${{ number_format($order->subtotal,2) }}</div>
        
        @if($order->discount_amount > 0)
          <div>
            <strong>Discount ({{ $order->coupon_code }}):</strong> 
            -${{ number_format($order->discount_amount, 2) }}
          </div>
        @endif

        <div><strong>Shipping:</strong> ${{ number_format($order->shipping_fee,2) }}</div>
        <div class="fs-5"><strong>Total:</strong> ${{ number_format($order->total,2) }}</div>
      </div>
    </div>

    <hr>

    <h6>Items</h6>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Product</th><th>Unit</th><th>Qty</th><th>Total</th></tr></thead>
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
        Print Invoice
      </a>

      <a class="btn btn-outline-dark" href="{{ route('orders.invoice.pdf', $order) }}">
        Download PDF
      </a>

      @if(!in_array($order->status, ['shipped','completed','cancelled']))
        <form method="POST" action="{{ route('orders.cancel', $order) }}"
              onsubmit="return confirm('Cancel this order? Stock will be restored.')">
          @csrf
          <button class="btn btn-outline-danger">Cancel Order</button>
        </form>
      @endif

      <a class="btn btn-outline-secondary ms-auto" href="{{ route('orders.mine') }}">Back</a>
    </div>
  </div>
</div>
@endsection