<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Invoice #{{ $order->id }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <style>
    @media print { .no-print { display:none !important; } }
  </style>
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center">
    <div>
      <h3 class="mb-0">Skincare Shop</h3>
      <div class="text-muted">Invoice</div>
    </div>
    <div class="text-end">
      <div><strong>Invoice:</strong> #{{ $order->id }}</div>
      <div><strong>Date:</strong> {{ $order->created_at->format('Y-m-d') }}</div>
      <div class="mt-1"><x-status-badge :status="$order->status" /></div>
    </div>
  </div>

  <div class="card mt-3">
    <div class="card-body">
      <div class="row">
        <div class="col-md-6">
          <h6>Billed / Shipped To</h6>
          <div>{{ $order->full_name }}</div>
          <div>{{ $order->phone }}</div>
          <div>{{ $order->address_line }}</div>
          <div>{{ $order->city }}, {{ $order->country }}</div>
        </div>
        <div class="col-md-6 text-md-end">
          <h6>Totals</h6>
          <div>Subtotal: ${{ number_format($order->subtotal,2) }}</div>
          <div>Shipping: ${{ number_format($order->shipping_fee,2) }}</div>
          <div class="fs-5"><strong>Total: ${{ number_format($order->total,2) }}</strong></div>
        </div>
      </div>

      <hr>

      <table class="table">
        <thead><tr><th>Product</th><th class="text-end">Unit</th><th class="text-end">Qty</th><th class="text-end">Total</th></tr></thead>
        <tbody>
          @foreach($order->items as $i)
          <tr>
            <td>{{ $i->product_name }}</td>
            <td class="text-end">${{ number_format($i->unit_price,2) }}</td>
            <td class="text-end">{{ $i->quantity }}</td>
            <td class="text-end">${{ number_format($i->line_total,2) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div class="no-print d-flex gap-2">
        <button class="btn btn-dark" onclick="window.print()">Print</button>
        <button class="btn btn-outline-secondary" onclick="window.close()">Close</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>
