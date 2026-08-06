@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h3 class="fw-bold mb-0">Returns</h3>
    <div class="text-muted">Restore stock from customer returns</div>
  </div>
  <a class="btn btn-dark btn-sm" href="{{ route('admin.returns.create') }}">Add Return</a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Date</th><th>Invoice Ref</th><th>Customer</th><th>Staff</th><th>Items</th><th></th></tr></thead>
        <tbody>
        @forelse($returns as $return)
          <tr>
            <td>{{ $return->return_date?->format('Y-m-d') }}</td>
            <td>{{ $return->invoice_no ?? $return->sale?->invoice_no ?? '-' }}</td>
            <td>{{ $return->customer?->name ?? '-' }}</td>
            <td>{{ $return->staff?->name ?? '-' }}</td>
            <td>{{ $return->details->sum('qty') }}</td>
            <td class="text-end">
              <div class="d-inline-flex gap-2">
                <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.returns.show', $return) }}">View</a>
                <form method="POST" action="{{ route('admin.returns.destroy', $return) }}">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete return and reverse restored stock?')">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">No returns yet.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $returns->links() }}
  </div>
</div>
@endsection
