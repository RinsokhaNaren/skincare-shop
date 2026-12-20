@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Top Products Report</h3>

@include('admin.reports._report-toolbar', ['csvRoute' => 'admin.reports.top-products.export-csv', 'pdfRoute' => 'admin.reports.top-products.export-pdf'])

<div class="card mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Top 10 by Revenue <span class="text-muted small fw-normal">&middot; {{ $from->format('M j') }} &ndash; {{ $to->format('M j, Y') }}</span></h6>
    @if($chart->isEmpty())
      <div class="text-muted small">No sales in this period.</div>
    @else
      <canvas id="topProductsChart" height="90"></canvas>
    @endif
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Product</th>
            <th>Category</th>
            <th>Brand</th>
            <th class="text-end">Qty Sold</th>
            <th class="text-end">Orders</th>
            <th class="text-end">Revenue</th>
          </tr>
        </thead>
        <tbody>
        @forelse($products as $i => $p)
          <tr>
            <td class="text-muted">{{ $i + 1 }}</td>
            <td class="fw-semibold">{{ $p->product_name }}</td>
            <td>{{ $p->category_name ?? '-' }}</td>
            <td>{{ $p->brand_name ?? '-' }}</td>
            <td class="text-end">{{ (int) $p->qty_sold }}</td>
            <td class="text-end">{{ (int) $p->orders_count }}</td>
            <td class="text-end fw-semibold">${{ number_format($p->revenue, 2) }}</td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">No sales in this period.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
  @if($chart->isNotEmpty())
  new Chart(document.getElementById('topProductsChart'), {
    type: 'bar',
    data: {
      labels: @json($chart->pluck('product_name')),
      datasets: [{
        label: 'Revenue ($)',
        data: @json($chart->pluck('revenue')),
        backgroundColor: '#2563eb',
        borderRadius: 4,
      }]
    },
    options: {
      indexAxis: 'y',
      plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true } },
    }
  });
  @endif
</script>
@endpush
@endsection
