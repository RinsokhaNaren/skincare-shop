@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
  <h3 class="mb-0">Coupons</h3>
  <a class="btn btn-sm btn-dark" href="{{ route('admin.coupons.create') }}">+ Add Coupon</a>
</div>

<div class="card">
  <div class="card-body table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Code</th><th>Type</th><th>Value</th><th>Min</th>
          <th>Uses</th><th>Active</th><th class="text-end">Action</th>
        </tr>
      </thead>
      <tbody>
      @forelse($coupons as $c)
        <tr>
          <td class="fw-semibold">{{ $c->code }}</td>
          <td>{{ $c->type }}</td>
          <td>{{ $c->type==='percent' ? $c->value.'%' : '$'.number_format($c->value,2) }}</td>
          <td>${{ number_format($c->min_subtotal,2) }}</td>
          <td>
            {{ $c->used_count }}
            @if($c->usage_limit) / {{ $c->usage_limit }} @endif
          </td>
          <td>
            <span class="badge {{ $c->is_active?'bg-success':'bg-secondary' }}">
              {{ $c->is_active?'Yes':'No' }}
            </span>
          </td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.coupons.edit',$c) }}">Edit</a>
            <form method="POST" action="{{ route('admin.coupons.destroy',$c) }}" class="d-inline"
                  onsubmit="return confirm('Delete coupon?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center text-muted py-4">No coupons.</td></tr>
      @endforelse
      </tbody>
    </table>

    {{ $coupons->links() }}
  </div>
</div>
@endsection
