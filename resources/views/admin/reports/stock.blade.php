@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Stock Report</h3>

@include('admin.reports._report-toolbar', ['csvRoute' => 'admin.reports.stock.export-csv', 'pdfRoute' => 'admin.reports.stock.export-pdf'])

<div class="card mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Top Sellers <span class="text-muted small fw-normal">&middot; {{ $from->format('M j') }} &ndash; {{ $to->format('M j, Y') }}</span></h6>
    @if($chart->isEmpty())
      <div class="text-muted small">No sales in this period.</div>
    @else
      <canvas id="stockChart" height="90"></canvas>
    @endif
  </div>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Brand</th>
            <th class="text-end">Purchased</th>
            <th class="text-end">Sold</th>
            <th class="text-end">Returned</th>
            <th class="text-end">Current Stock</th>
          </tr>
        </thead>
        <tbody>
        @forelse($products as $product)
          <tr>
            <td class="fw-semibold">{{ $product->name }}</td>
            <td>{{ $product->category?->name ?? '-' }}</td>
            <td>{{ $product->brand?->name ?? '-' }}</td>
            <td class="text-end">{{ (int) $product->purchased_qty }}</td>
            <td class="text-end">{{ (int) $product->sold_qty }}</td>
            <td class="text-end">{{ (int) $product->returned_qty }}</td>
            <td class="text-end"><span class="badge bg-dark">{{ $product->stock }}</span></td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">No products yet.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $products->links() }}
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
  @if($chart->isNotEmpty())
  new Chart(document.getElementById('stockChart'), {
    type: 'bar',
    data: {
      labels: @json($chart->pluck('label')),
      datasets: [{
        label: 'Units sold',
        data: @json($chart->pluck('value')),
        backgroundColor: '#c2410c',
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
