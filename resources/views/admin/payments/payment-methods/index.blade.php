@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Payment Methods</h3>
    <div class="text-muted">Manual/offline payment options shown at checkout (bank transfer, QR, cash on delivery).</div>
  </div>
  <a href="{{ route('admin.payment-methods.create') }}" class="btn btn-dark">+ Add</a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Bank</th>
            <th>Account Number</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($methods as $method)
            <tr>
              <td class="fw-semibold">
                @if($method->logo_path)
                  <img src="{{ asset('storage/'.$method->logo_path) }}" alt="{{ $method->name }}" height="20" class="me-1">
                @endif
                {{ $method->name }}
              </td>
              <td>{{ $method->bank_name ?: '-' }}</td>
              <td>{{ $method->account_number ?: '-' }}</td>
              <td><span class="badge {{ $method->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $method->is_active ? 'Active' : 'Inactive' }}</span></td>
              <td class="text-end">
                <a href="{{ route('admin.payment-methods.edit', $method) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                <form method="POST" action="{{ route('admin.payment-methods.destroy', $method) }}" class="d-inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No payment methods yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
