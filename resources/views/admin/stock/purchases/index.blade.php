@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h3 class="fw-bold mb-0">Purchases / Stock In</h3>
    <div class="text-muted">Record imported stock and supplier purchases</div>
  </div>
  <a class="btn btn-dark btn-sm" href="{{ route('admin.purchases.create') }}">Add Purchase</a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Date</th><th>Supplier</th><th>Staff</th><th>Items</th><th class="text-end">Total</th><th></th></tr></thead>
        <tbody>
        @forelse($purchases as $purchase)
          <tr>
            <td>{{ $purchase->purchase_date?->format('Y-m-d') }}</td>
            <td>{{ $purchase->supplier?->name ?? '-' }}</td>
            <td>{{ $purchase->staff?->name ?? '-' }}</td>
            <td>{{ $purchase->details->sum('qty') }}</td>
            <td class="text-end">${{ number_format($purchase->total, 2) }}</td>
            <td class="text-end">
              <div class="d-inline-flex gap-2">
                <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.purchases.show', $purchase) }}">View</a>
                <form method="POST" action="{{ route('admin.purchases.destroy', $purchase) }}">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete purchase and reverse stock?')">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">No purchases yet.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $purchases->links() }}
  </div>
</div>
@endsection
