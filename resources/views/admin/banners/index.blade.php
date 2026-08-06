@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
  <div>
    <h3 class="fw-bold mb-0">Banners</h3>
    <div class="text-muted">Manage homepage sliders and promotions</div>
  </div>
  <a class="btn btn-dark btn-sm" href="{{ route('admin.banners.create') }}">+ New Banner</a>
</div>

<form class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Placement</label>
        <select class="form-select" name="placement">
          <option value="">All</option>
          @foreach(['home_hero'=>'Home Hero','top_strip'=>'Top Strip','home_promo'=>'Home Promo'] as $k=>$v)
            <option value="{{ $k }}" @selected(request('placement')===$k)>{{ $v }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label">Active</label>
        <select class="form-select" name="active">
          <option value="">All</option>
          <option value="1" @selected(request('active')==='1')>Active</option>
          <option value="0" @selected(request('active')==='0')>Inactive</option>
        </select>
      </div>

      <div class="col-md-2 d-grid">
        <button class="btn btn-dark">Filter</button>
      </div>

      <div class="col-md-3 text-end">
        @if(request('placement') || request('active'))
          <a class="btn btn-outline-secondary" href="{{ route('admin.banners.index') }}">Reset</a>
        @endif
      </div>
    </div>
  </div>
</form>

<div class="card">
  <div class="card-body table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th style="width:90px;">Image</th>
          <th>Title</th>
          <th>Placement</th>
          <th>Order</th>
          <th>Status</th>
          <th>Schedule</th>
          <th class="text-end" style="width:210px;">Actions</th>
        </tr>
      </thead>
      <tbody>
      @forelse($banners as $b)
        <tr>
          <td>
            <img src="{{ asset('storage/'.$b->image_path) }}" class="rounded" width="80" height="50" style="object-fit:cover;">
          </td>
          <td>
            <div class="fw-semibold">{{ $b->title ?? '—' }}</div>
            <div class="text-muted small">{{ $b->button_url }}</div>
          </td>
          <td class="text-muted">{{ $b->placement }}</td>
          <td><span class="badge bg-secondary">{{ $b->sort_order }}</span></td>
          <td>
            <span class="badge {{ $b->is_active ? 'bg-success' : 'bg-secondary' }}">
              {{ $b->is_active ? 'Active' : 'Inactive' }}
            </span>
          </td>
          <td class="text-muted small">
            {{ $b->starts_at?->format('Y-m-d') ?? '—' }} → {{ $b->ends_at?->format('Y-m-d') ?? '—' }}
          </td>
          <td class="text-end">
            <a class="btn btn-outline-dark btn-sm" href="{{ route('admin.banners.edit',$b) }}">Edit</a>
            <form method="POST" action="{{ route('admin.banners.destroy',$b) }}"
                  class="d-inline" data-confirm="Delete this banner?">
              @csrf @method('DELETE')
              <button class="btn btn-outline-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="text-center text-muted py-4">No banners yet.</td></tr>
      @endforelse
      </tbody>
    </table>

    <div class="mt-3">{{ $banners->links() }}</div>
  </div>
</div>
@endsection