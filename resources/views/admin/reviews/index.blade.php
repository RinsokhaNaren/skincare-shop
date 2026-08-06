@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
  <h3 class="mb-0">Reviews</h3>
</div>

<form class="row g-2 mb-3">
  <div class="col-md-4">
    <select name="status" class="form-select">
      <option value="">All</option>
      <option value="pending" @selected(request('status')==='pending')>Pending</option>
      <option value="approved" @selected(request('status')==='approved')>Approved</option>
    </select>
  </div>
  <div class="col-md-2 d-grid">
    <button class="btn btn-dark">Filter</button>
  </div>
  @if(request('status'))
    <div class="col-md-2 d-grid">
      <a class="btn btn-outline-secondary" href="{{ route('admin.reviews.index') }}">Reset</a>
    </div>
  @endif
</form>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Product</th>
            <th>User</th>
            <th width="90">Rating</th>
            <th>Comment</th>
            <th width="120">Status</th>
            <th width="260" class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
        @forelse($reviews as $r)
          <tr>
            <td>{{ $r->product->name }}</td>
            <td>{{ $r->user->name }}</td>
            <td><span class="badge bg-dark">{{ $r->rating }}/5</span></td>
            <td class="text-muted">{{ \Illuminate\Support\Str::limit($r->comment, 60) }}</td>
            <td>
              @if($r->is_approved)
                <span class="badge bg-success">Approved</span>
              @else
                <span class="badge bg-warning text-dark">Pending</span>
              @endif
            </td>
            <td class="text-end">
              @if(!$r->is_approved)
                <form method="POST" action="{{ route('admin.reviews.approve',$r) }}" class="d-inline">
                  @csrf
                  <button class="btn btn-sm btn-dark">Approve</button>
                </form>
              @else
                <form method="POST" action="{{ route('admin.reviews.hide',$r) }}" class="d-inline">
                  @csrf
                  <button class="btn btn-sm btn-outline-secondary">Hide</button>
                </form>
              @endif

              <form method="POST" action="{{ route('admin.reviews.destroy',$r) }}" class="d-inline"
                    onsubmit="return confirm('Delete this review?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-muted py-4">No reviews.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    {{ $reviews->links() }}
  </div>
</div>
@endsection
