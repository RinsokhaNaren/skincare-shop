@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Delivery Methods</h3>
    <div class="text-muted">Courier partners and shipping options for checkout.</div>
  </div>
  <a href="{{ route('admin.delivery-methods.create') }}" class="btn btn-dark">+ Add</a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Coverage</th>
            <th>Shipping Fee</th>
            <th>Type</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($methods as $method)
            <tr>
              <td class="fw-semibold">{{ $method->name }}</td>
              <td>{{ $method->coverage ?: '-' }}</td>
              <td>${{ number_format($method->shipping_fee, 2) }}</td>
              <td>
                @if($method->is_pickup)
                  <span class="badge bg-info text-dark">Pickup</span>
                @else
                  <span class="badge bg-light text-dark border">Delivery</span>
                @endif
              </td>
              <td><span class="badge {{ $method->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $method->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td class="text-end">
                <a href="{{ route('admin.delivery-methods.edit', $method) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                <form method="POST" action="{{ route('admin.delivery-methods.destroy', $method) }}" class="d-inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No delivery methods yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
