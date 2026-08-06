@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
  <h3 class="mb-0">Inventory Logs</h3>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-5">
    <select name="product_id" class="form-select">
      <option value="">All Products</option>
      @foreach($products as $p)
        <option value="{{ $p->id }}" @selected(request('product_id')==$p->id)>{{ $p->name }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-3">
    <select name="action" class="form-select">
      <option value="">All Actions</option>
      @foreach(['checkout','cancel','admin_update'] as $a)
        <option value="{{ $a }}" @selected(request('action')===$a)>{{ $a }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-2">
    <button class="btn btn-dark w-100">Filter</button>
  </div>

  <div class="col-md-2">
    <a class="btn btn-outline-secondary w-100" href="{{ route('admin.inventory.logs') }}">Reset</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table align-middle">
    <thead>
      <tr>
        <th>Date</th>
        <th>Product</th>
        <th>Action</th>
        <th class="text-end">Change</th>
        <th class="text-end">Old</th>
        <th class="text-end">New</th>
        <th>User</th>
        <th>Note</th>
      </tr>
    </thead>
    <tbody>
      @forelse($logs as $log)
        <tr>
          <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
          <td>{{ $log->product?->name }}</td>
          <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
          <td class="text-end">
            <span class="badge {{ $log->change < 0 ? 'bg-danger' : 'bg-success' }}">
              {{ $log->change }}
            </span>
          </td>
          <td class="text-end">{{ $log->old_stock }}</td>
          <td class="text-end">{{ $log->new_stock }}</td>
          <td>{{ $log->user?->name ?? 'System' }}</td>
          <td class="text-muted">{{ $log->note }}</td>
        </tr>
      @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No logs yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $logs->links() }}
@endsection
