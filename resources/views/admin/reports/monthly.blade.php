@extends('admin.layout')

@section('content')
@php
  $prevMonthStr = $month->copy()->subMonth()->format('Y-m');
  $nextMonthStr = $month->copy()->addMonth()->format('Y-m');
  $isCurrentMonth = $month->isSameMonth(now());
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h3 class="fw-bold mb-0">Monthly Report</h3>
  <a href="{{ route('admin.reports.monthly.export-pdf', ['month' => $month->format('Y-m')]) }}" class="btn btn-outline-dark btn-sm">
    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
  </a>
</div>

<div class="card mb-3">
  <div class="card-body d-flex flex-wrap align-items-end gap-2">
    <a href="{{ route('admin.reports.monthly', ['month' => $prevMonthStr]) }}" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-chevron-left"></i>
    </a>
    <form method="GET">
      <label class="form-label small text-muted mb-1">Month</label>
      <input type="month" name="month" value="{{ $month->format('Y-m') }}" class="form-control form-control-sm" onchange="this.form.submit()">
    </form>
    @unless($isCurrentMonth)
      <a href="{{ route('admin.reports.monthly', ['month' => $nextMonthStr]) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-chevron-right"></i>
      </a>
    @endunless
    <div class="ms-auto text-muted small">{{ $month->format('F Y') }} vs {{ $month->copy()->subMonth()->format('F Y') }}</div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-6 col-lg-3">
    <div class="card h-100"><div class="card-body">
      <div class="text-muted small mb-1">Revenue</div>
      <div class="fs-4 fw-bold">${{ number_format($current['revenue'], 2) }}</div>
      @include('admin.reports._growth-badge', ['change' => $changes['revenue']])
    </div></div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card h-100"><div class="card-body">
      <div class="text-muted small mb-1">Orders</div>
      <div class="fs-4 fw-bold">{{ $current['orderCount'] }}</div>
      @include('admin.reports._growth-badge', ['change' => $changes['orderCount']])
    </div></div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card h-100"><div class="card-body">
      <div class="text-muted small mb-1">Avg. Order Value</div>
      <div class="fs-4 fw-bold">${{ number_format($current['aov'], 2) }}</div>
      @include('admin.reports._growth-badge', ['change' => $changes['aov']])
    </div></div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card h-100"><div class="card-body">
      <div class="text-muted small mb-1">Items Sold</div>
      <div class="fs-4 fw-bold">{{ $current['itemsSold'] }}</div>
      @include('admin.reports._growth-badge', ['change' => $changes['itemsSold']])
    </div></div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Revenue Trend</h6>
        @if($current['dailySeries']->isEmpty())
          <div class="text-muted small">No orders this month.</div>
        @else
          <canvas id="monthlyRevenueChart" height="90"></canvas>
        @endif
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Order Status</h6>
        @if($current['statusBreakdown']->isEmpty())
          <div class="text-muted small">No orders this month.</div>
        @else
          <canvas id="monthlyStatusChart" height="160"></canvas>
          <div class="d-flex flex-wrap gap-2 mt-2 small">
            @foreach($current['statusBreakdown'] as $s)
              <span class="badge bg-light text-dark border">{{ ucfirst($s->status) }}: {{ $s->count }}</span>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3">Customers</h6>
      <div class="d-flex justify-content-between small mb-2"><span>New</span><strong>{{ $current['newCustomers'] }}</strong></div>
      <div class="d-flex justify-content-between small mb-2"><span>Returning</span><strong>{{ $current['returningCustomers'] }}</strong></div>
      <div class="d-flex justify-content-between small"><span>Guest checkouts</span><strong>{{ $current['guestOrders'] }}</strong></div>
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3">Payment Methods</h6>
      @forelse($current['paymentBreakdown'] as $pm)
        <div class="d-flex justify-content-between small mb-2"><span>{{ $pm->name }}</span><strong>{{ $pm->orders_count }}</strong></div>
      @empty
        <div class="text-muted small">No orders this month.</div>
      @endforelse
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3">Delivery Methods</h6>
      @forelse($current['deliveryBreakdown'] as $dm)
        <div class="d-flex justify-content-between small mb-2"><span>{{ $dm->name }}</span><strong>{{ $dm->orders_count }}</strong></div>
      @empty
        <div class="text-muted small">No orders this month.</div>
      @endforelse
    </div></div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card h-100" style="background:#121212;">
      <div class="card-body">
        <h6 class="fw-semibold mb-3" style="color:#fff;">Product Sales Breakdown</h6>
        @php $monthlyTotalQty = $current['productBreakdown']->sum('qty_sold'); @endphp
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0" style="color:#eee;">
            <thead>
              <tr style="background:#c6ff00;">
                <th style="color:#111;">Product Name</th>
                <th style="color:#111;">Product ID</th>
                <th class="text-end" style="color:#111;">Stock</th>
                <th class="text-end" style="color:#111;">Qty Sold</th>
                <th class="text-end" style="color:#111;">Qty %</th>
                <th class="text-end" style="color:#111;">Avg Sale</th>
                <th class="text-end" style="color:#111;">Cost Price</th>
                <th class="text-end" style="color:#111;">Gross Value</th>
              </tr>
            </thead>
            <tbody>
            @forelse($current['productBreakdown'] as $p)
              <tr style="border-color:#2a2a2a;">
                <td>{{ $p->product_name }}</td>
                <td>{{ $p->product_id ? 'P-' . str_pad($p->product_id, 3, '0', STR_PAD_LEFT) : '-' }}</td>
                <td class="text-end">{{ $p->stock ?? '-' }}</td>
                <td class="text-end">{{ number_format($p->qty_sold, 2) }}</td>
                <td class="text-end">{{ $monthlyTotalQty > 0 ? number_format(($p->qty_sold / $monthlyTotalQty) * 100, 0) . '%' : '-' }}</td>
                <td class="text-end">{{ number_format($p->avg_sale, 2) }}</td>
                <td class="text-end">{{ $p->cost_price !== null ? number_format($p->cost_price, 2) : 'N/A' }}</td>
                <td class="text-end">{{ number_format($p->gross_value, 2) }}</td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center py-3" style="color:#999;">No sales this month.</td></tr>
            @endforelse
            </tbody>
            @if($current['productBreakdown']->isNotEmpty())
            <tfoot>
              <tr style="border-top:2px solid #c6ff00; font-weight:bold; color:#fff;">
                <td>Total</td>
                <td></td>
                <td class="text-end">{{ $current['productBreakdown']->sum('stock') }}</td>
                <td class="text-end">{{ number_format($monthlyTotalQty, 2) }}</td>
                <td></td>
                <td></td>
                <td class="text-end">{{ number_format($current['productBreakdown']->sum('cost_price'), 2) }}</td>
                <td class="text-end">{{ number_format($current['productBreakdown']->sum('gross_value'), 2) }}</td>
              </tr>
            </tfoot>
            @endif
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h6 class="fw-semibold mb-3">Other</h6>
      <div class="d-flex justify-content-between small mb-2"><span>Coupons used</span><strong>{{ $current['couponUsage'] }}</strong></div>
      <div class="d-flex justify-content-between small mb-2"><span>Discount given</span><strong>${{ number_format($current['couponDiscount'], 2) }}</strong></div>
      <div class="d-flex justify-content-between small"><span>Low stock products</span><strong>{{ $current['lowStockCount'] }}</strong></div>
    </div></div>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
  @if($current['dailySeries']->isNotEmpty())
  new Chart(document.getElementById('monthlyRevenueChart'), {
    type: 'bar',
    data: {
      labels: @json($current['dailySeries']->pluck('d')),
      datasets: [{ label: 'Revenue ($)', data: @json($current['dailySeries']->pluck('total')), backgroundColor: '#2563eb', borderRadius: 4 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });
  @endif

  @if($current['statusBreakdown']->isNotEmpty())
  new Chart(document.getElementById('monthlyStatusChart'), {
    type: 'doughnut',
    data: {
      labels: @json($current['statusBreakdown']->pluck('status')->map(fn($s) => ucfirst($s))),
      datasets: [{ data: @json($current['statusBreakdown']->pluck('count')), backgroundColor: ['#16a34a','#2563eb','#dc2626','#0d9488','#d97706','#7c3aed'] }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
  });
  @endif
</script>
@endpush
@endsection
