@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Orders</h3>
    <div class="soft-muted">Manage payments, shipping and statuses</div>
  </div>
</div>

<form class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Search (ID / name / phone)</label>
        <input name="search" class="form-control" value="{{ request('search') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label">Status</label>
        <select class="form-select" name="status">
          <option value="">All</option>
          @foreach(['pending','paid','shipped','completed','cancelled'] as $s)
            <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn btn-dark">Filter</button>
      </div>
      <div class="col-md-3 text-end">
        <a class="btn btn-outline-dark" href="{{ route('admin.orders.export') }}">Export CSV</a>
      </div>
    </div>
  </div>
</form>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Status</th>
            <th class="text-end">Total</th>
            <th class="text-end">Created</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        @forelse($orders as $o)
          <tr>
            <td class="fw-semibold">#{{ $o->id }}</td>
            <td>
              <div class="fw-semibold">{{ $o->full_name }}</div>
              <div class="soft-muted small">{{ $o->phone }}</div>
            </td>
            <td>
              <span class="badge {{ $o->statusBadgeClass() }}">{{ $o->statusLabel() }}</span>
            </td>
            <td class="text-end fw-semibold">${{ number_format($o->total,2) }}</td>
            <td class="text-end soft-muted">{{ $o->created_at->format('Y-m-d H:i') }}</td>
            <td class="text-end">
              <a class="btn btn-outline-dark btn-sm" href="{{ route('admin.orders.show',$o) }}">Open</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center soft-muted py-4">No orders found.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    {{ $orders->links() }}
  </div>
</div>
@endsection