@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Dashboard</h3>
    <div class="text-muted">Welcome, {{ auth()->user()->name }} • Role: {{ auth()->user()->getRoleNames()->first() ?? 'user' }}</div>
  </div>
</div>

{{-- KPI Cards --}}
<div class="row g-3 mb-3">

  @if($canViewOrders ?? false)
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Orders Today</div>
          <div class="fs-3 fw-bold">{{ $ordersToday }}</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Pending Orders</div>
          <div class="fs-3 fw-bold">{{ $pendingOrders }}</div>
        </div>
      </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Revenue (7d)</div>
          <div class="fs-3 fw-bold">${{ number_format($revenue7d ?? 0, 2) }}</div>
        </div>
      </div>
    </div>
  @endif

  @if($canViewProducts ?? false)
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Total Products</div>
          <div class="fs-3 fw-bold">{{ $totalProducts }}</div>
        </div>
      </div>
    </div>
  @endif

  @if($canViewReviews ?? false)
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Pending Reviews</div>
          <div class="fs-3 fw-bold">{{ $pendingReviews }}</div>
        </div>
      </div>
    </div>
  @endif

  @if($canViewUsers ?? false)
    <div class="col-12 col-md-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="text-muted small">Total Users</div>
          <div class="fs-3 fw-bold">{{ $totalUsers }}</div>
        </div>
      </div>
    </div>
  @endif

</div>

<div class="row g-3">
  {{-- Recent Orders --}}
  @if($canViewOrders ?? false)
    <div class="col-lg-7">
      <div class="card">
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
                  <th>Status</th>
                  <th class="text-end">Total</th>
                </tr>
              </thead>
              <tbody>
                @forelse($recentOrders as $o)
                  <tr>
                    <td class="fw-semibold">#{{ $o->id }}</td>
                    <td>{{ $o->full_name }}</td>
                    <td>
                      <span class="badge {{ $o->statusBadgeClass() }}">{{ $o->statusLabel() }}</span>
                    </td>
                    <td class="text-end">${{ number_format($o->total,2) }}</td>
                  </tr>
                @empty
                  <tr><td colspan="4" class="text-muted text-center py-3">No orders yet.</td></tr>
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
      <div class="card">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-semibold mb-0">Low Stock (≤ 5)</h6>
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

        </div>
      </div>
    </div>
  @endif
</div>
@endsection