@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h3 class="fw-bold mb-0">Sales / Stock Out</h3>
    <div class="text-muted">Create invoices and deduct product stock</div>
  </div>
  <a class="btn btn-dark btn-sm" href="{{ route('admin.sales.create') }}">Add Sale</a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Invoice</th><th>Date</th><th>Customer</th><th>Staff</th><th>Items</th><th class="text-end">Total</th><th></th></tr></thead>
        <tbody>
        @forelse($sales as $sale)
          <tr>
            <td class="fw-semibold">{{ $sale->invoice_no }}</td>
            <td>{{ $sale->sale_date?->format('Y-m-d') }}</td>
            <td>{{ $sale->customer?->name ?? '-' }}</td>
            <td>{{ $sale->staff?->name ?? '-' }}</td>
            <td>{{ $sale->details->sum('qty') }}</td>
            <td class="text-end">${{ number_format($sale->total, 2) }}</td>
            <td class="text-end">
              <div class="d-inline-flex gap-2">
                <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.sales.show', $sale) }}">View</a>
                <form method="POST" action="{{ route('admin.sales.destroy', $sale) }}">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete sale and restore stock?')">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center text-muted py-4">No sales yet.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $sales->links() }}
  </div>
</div>
@endsection
