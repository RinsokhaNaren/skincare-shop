@extends('admin.layout')

@section('content')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h3 class="fw-bold mb-0">Dashboard</h3>
    <div class="text-muted">Welcome, {{ auth()->user()->name }} &bull; Role: <span class="text-capitalize">{{ auth()->user()->getRoleNames()->first() ?? 'user' }}</span></div>
  </div>

  <div class="d-flex align-items-center gap-2">
    <span class="rate-chip">
      <i class="bi bi-currency-exchange"></i>
      1 USD &asymp; {{ number_format($exchangeRate, 0) }} &#6107;
    </span>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-dark btn-sm">
      <i class="bi bi-gear me-1"></i> Store Settings
    </a>
  </div>
</div>

{{-- Quick links to admin-managed checkout features --}}
<div class="quick-links mb-3">
  <a href="{{ route('admin.payment-methods.index') }}" class="quick-link">
    <i class="bi bi-credit-card"></i> Payment Methods
  </a>
  <a href="{{ route('admin.delivery-methods.index') }}" class="quick-link">
    <i class="bi bi-truck"></i> Delivery Methods
  </a>
  @if($canViewCoupons ?? false)
    <a href="{{ route('admin.coupons.index') }}" class="quick-link">
      <i class="bi bi-ticket-perforated"></i> Coupons
    </a>
  @endif
  <a href="{{ route('admin.reports.stock') }}" class="quick-link">
    <i class="bi bi-graph-up"></i> Reports
  </a>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-3">

  @if($canViewOrders ?? false)
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card kpi-card">
        <div class="card-body">
          <div class="kpi-icon kpi-icon-brand"><i class="bi bi-bag-check"></i></div>
          <div class="kpi-value">{{ $ordersToday }}</div>
          <div class="kpi-label">Orders Today</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card kpi-card">
        <div class="card-body">
          <div class="kpi-icon kpi-icon-amber"><i class="bi bi-hourglass-split"></i></div>
          <div class="kpi-value">{{ $pendingOrders }}</div>
          <div class="kpi-label">Pending Orders</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card kpi-card">
        <div class="card-body">
          <div class="kpi-icon kpi-icon-mint"><i class="bi bi-cash-coin"></i></div>
          <div class="kpi-value">${{ number_format($revenue7d ?? 0, 2) }}</div>
          <div class="kpi-label">Revenue (7d)</div>
          <div class="kpi-sub">&asymp; {{ \App\Support\Currency::formatKhr($revenue7d ?? 0) }}</div>
        </div>
      </div>
    </div>
  @endif

  @if($canViewProducts ?? false)
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card kpi-card">
        <div class="card-body">
          <div class="kpi-icon kpi-icon-blue"><i class="bi bi-box-seam"></i></div>
          <div class="kpi-value">{{ $totalProducts }}</div>
          <div class="kpi-label">Total Products</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card kpi-card">
        <div class="card-body">
          <div class="kpi-icon kpi-icon-danger"><i class="bi bi-exclamation-triangle"></i></div>
          <div class="kpi-value">{{ $lowStockCount }}</div>
          <div class="kpi-label">Low Stock (&le; 5)</div>
        </div>
      </div>
    </div>
  @endif

  @if($canViewReviews ?? false)
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card kpi-card">
        <div class="card-body">
          <div class="kpi-icon kpi-icon-accent"><i class="bi bi-star"></i></div>
          <div class="kpi-value">{{ $pendingReviews }}</div>
          <div class="kpi-label">Pending Reviews</div>
        </div>
      </div>
    </div>
  @endif

  @if($canViewUsers ?? false)
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card kpi-card">
        <div class="card-body">
          <div class="kpi-icon kpi-icon-brand"><i class="bi bi-people"></i></div>
          <div class="kpi-value">{{ $totalUsers }}</div>
          <div class="kpi-label">Total Users</div>
        </div>
      </div>
    </div>
  @endif

</div>

{{-- Revenue trend + order status --}}
@if($canViewOrders ?? false)
  <div class="row g-3 mb-3">
    <div class="col-lg-8">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">Revenue Trend <span class="text-muted small fw-normal">&middot; last 14 days</span></h6>
          <canvas id="revenueTrendChart" height="90"></canvas>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">Order Status <span class="text-muted small fw-normal">&middot; all time</span></h6>
          @if($statusBreakdown->isEmpty())
            <div class="text-muted small">No orders yet.</div>
          @else
            <canvas id="statusChart" height="180"></canvas>
          @endif
        </div>
      </div>
    </div>
  </div>
@endif

<div class="row g-3 mb-3">
  {{-- Recent Orders --}}
  @if($canViewOrders ?? false)
    <div class="col-lg-7">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-semibold mb-0">Recent Orders</h6>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark btn-sm">View all</a>
          </div>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Customer</th>
                  <th>Payment</th>
                  <th>Status</th>
                  <th class="text-end">Total</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentOrders as $o)
                  <tr>
                    <td class="fw-semibold">#{{ $o->id }}</td>
                    <td>{{ $o->full_name }}</td>
                    <td class="text-muted small">{{ $o->paymentMethod->name ?? strtoupper($o->payment_method ?? '—') }}</td>
                    <td>
                      <span class="badge {{ $o->statusBadgeClass() }}">{{ $o->statusLabel() }}</span>
                    </td>
                    <td class="text-end">${{ number_format($o->total,2) }}</td>
                  </tr>
                @empty
                  <tr><td colspan="5" class="text-muted text-center py-3">No orders yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  @endif

  {{-- Low Stock --}}
  @if($canViewProducts ?? false)
    <div class="col-lg-5">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-semibold mb-0">Low Stock <span class="text-muted small">(&le; 5)</span></h6>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark btn-sm">Products</a>
          </div>

          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>Product</th>
                  <th class="text-end">Stock</th>
                </tr>
              </thead>
              <tbody>
                @forelse($lowStock as $p)
                  <tr>
                    <td class="fw-semibold">{{ $p->name }}</td>
                    <td class="text-end">
                      <span class="badge {{ $p->stock==0 ? 'bg-danger' : 'bg-warning text-dark' }}">
                        {{ $p->stock }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="2" class="text-muted text-center py-3">All good.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if($lowStockCount > $lowStock->count())
            <div class="text-muted small mt-1">+{{ $lowStockCount - $lowStock->count() }} more low on stock.</div>
          @endif
        </div>
      </div>
    </div>
  @endif
</div>

{{-- Payment & Delivery method usage (last 7 days) --}}
@if(($canViewOrders ?? false) && ($paymentBreakdown->count() || $deliveryBreakdown->count()))
  <div class="row g-3">
    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">Payment Methods <span class="text-muted small fw-normal">&middot; last 7 days</span></h6>
          @forelse($paymentBreakdown as $pm)
            @php $max = $paymentBreakdown->max('orders_count') ?: 1; @endphp
            <div class="breakdown-row">
              <div class="d-flex justify-content-between small mb-1">
                <span>{{ $pm->name }}</span>
                <span class="fw-semibold">{{ $pm->orders_count }}</span>
              </div>
              <div class="breakdown-bar"><span style="width: {{ max(6, ($pm->orders_count / $max) * 100) }}%"></span></div>
            </div>
          @empty
            <div class="text-muted small">No orders placed in the last 7 days.</div>
          @endforelse
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="fw-semibold mb-3">Delivery Methods <span class="text-muted small fw-normal">&middot; last 7 days</span></h6>
          @forelse($deliveryBreakdown as $dm)
            @php $maxD = $deliveryBreakdown->max('orders_count') ?: 1; @endphp
            <div class="breakdown-row">
              <div class="d-flex justify-content-between small mb-1">
                <span>{{ $dm->name }}</span>
                <span class="fw-semibold">{{ $dm->orders_count }}</span>
              </div>
              <div class="breakdown-bar breakdown-bar-mint"><span style="width: {{ max(6, ($dm->orders_count / $maxD) * 100) }}%"></span></div>
            </div>
          @empty
            <div class="text-muted small">No orders placed in the last 7 days.</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endif

{{-- Recent Activity (audit log) --}}
@if(($canViewAudit ?? false) && $recentActivity->isNotEmpty())
  <div class="row g-3 mt-0">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-semibold mb-0">Recent Activity</h6>
            <a href="{{ route('admin.audit.index') }}" class="btn btn-outline-dark btn-sm">View all</a>
          </div>

          <div class="activity-feed">
            @foreach($recentActivity as $log)
              <div class="activity-row">
                <div class="activity-dot"></div>
                <div class="flex-grow-1">
                  <div class="small">
                    <span class="fw-semibold">{{ $log->user->name ?? 'System' }}</span>
                    <span class="text-muted">{{ str_replace('_', ' ', str_replace('.', ' ', $log->action)) }}</span>
                    @if($log->entity_type && $log->entity_id)
                      <span class="text-muted">&middot; {{ $log->entity_type }} #{{ $log->entity_id }}</span>
                    @endif
                  </div>
                  <div class="text-muted small">{{ $log->created_at->diffForHumans() }}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
@endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
  @if(($canViewOrders ?? false))
  new Chart(document.getElementById('revenueTrendChart'), {
    type: 'line',
    data: {
      labels: @json($revenueTrend->pluck('date')),
      datasets: [{
        label: 'Revenue ($)',
        data: @json($revenueTrend->pluck('total')),
        borderColor: '#c2410c',
        backgroundColor: '#c2410c22',
        fill: true,
        tension: 0.3,
        pointRadius: 2,
      }]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } },
    }
  });

  @if($statusBreakdown->isNotEmpty())
  @php
    $statusColorMap = $statusBreakdown->pluck('status')->map(fn ($s) => match ($s) {
        'pending' => '#b45309',
        'paid' => '#2563eb',
        'shipped' => '#0f766e',
        'completed' => '#16a34a',
        'cancelled' => '#dc2626',
        default => '#6b7280',
    });
  @endphp
  new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
      labels: @json($statusBreakdown->pluck('status')->map(fn($s) => ucfirst($s))),
      datasets: [{
        data: @json($statusBreakdown->pluck('count')),
        backgroundColor: @json($statusColorMap),
        borderWidth: 0,
      }]
    },
    options: {
      plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } },
    }
  });
  @endif
  @endif
</script>
@endpush

@endsection
