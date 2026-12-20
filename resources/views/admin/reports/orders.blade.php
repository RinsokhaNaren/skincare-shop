@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Orders Report</h3>

@include('admin.reports._report-toolbar', ['csvRoute' => 'admin.reports.orders.export-csv', 'pdfRoute' => 'admin.reports.orders.export-pdf'])
@include('admin.reports._report-chart', ['chart' => $chart, 'chartId' => 'ordersChart', 'label' => 'Revenue ($)', 'color' => '#2563eb'])

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Date</th>
            <th>Order #</th>
            <th>Customer</th>
            <th>Status</th>
            <th>Products</th>
            <th class="text-end">Qty</th>
            <th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
        @forelse($orders as $order)
          @php
            $products = $order->items->map(fn ($item) => $item->product_name)->filter()->join(', ');
          @endphp
          <tr>
            <td>{{ $order->created_at?->format('Y-m-d') }}</td>
            <td class="fw-semibold">#{{ $order->id }}</td>
            <td>{{ $order->user?->name ?? $order->full_name ?? '-' }}</td>
            <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span></td>
            <td>{{ $products ?: '-' }}</td>
            <td class="text-end">{{ $order->items->sum('quantity') }}</td>
            <td class="text-end">${{ number_format($order->total, 2) }}</td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">No orders yet.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $orders->links() }}
  </div>
</div>
@endsection
