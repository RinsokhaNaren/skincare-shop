@extends('admin.layout')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
  <div>
    <h3 class="fw-bold mb-0">Products</h3>
    <div class="text-muted">Manage products, stock, images, and visibility</div>
  </div>

  <div class="d-flex gap-2">
    <a class="btn btn-outline-dark btn-sm" href="{{ route('products.index') }}" target="_blank">
      View Store
    </a>
    <a class="btn btn-dark btn-sm" href="{{ route('admin.products.create') }}">
      + Add Product
    </a>
  </div>
</div>

<form class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">

      <div class="col-12 col-md-4">
        <label class="form-label">Search</label>
        <input name="search" class="form-control" placeholder="Search name or slug..."
               value="{{ request('search') }}">
      </div>

      <div class="col-12 col-md-2">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select">
          <option value="">All Categories</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>
              {{ $c->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label">Brand</label>
        <select name="brand_id" class="form-select">
          <option value="">All Brands</option>
          @foreach($brands as $brand)
            <option value="{{ $brand->id }}" @selected(request('brand_id')==$brand->id)>
              {{ $brand->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label">Stock</label>
        <select name="stock" class="form-select">
          <option value="">All</option>
          <option value="in" @selected(request('stock')==='in')>In stock</option>
          <option value="low" @selected(request('stock')==='low')>Low (1-5)</option>
          <option value="out" @selected(request('stock')==='out')>Out</option>
        </select>
      </div>

      <div class="col-6 col-md-2">
        <label class="form-label">Active</label>
        <select name="active" class="form-select">
          <option value="">All</option>
          <option value="1" @selected(request('active')==='1')>Active</option>
          <option value="0" @selected(request('active')==='0')>Inactive</option>
        </select>
      </div>

      <div class="col-12 col-md-1 d-grid">
        <button class="btn btn-dark">Go</button>
      </div>

      @if(request()->hasAny(['search','category_id','brand_id','stock','active']))
        <div class="col-12">
          <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.products.index') }}">
            Reset filters
          </a>
        </div>
      @endif

    </div>
  </div>
</form>

<div class="card">
  <div class="card-body">

    <div class="d-flex justify-content-between align-items-center mb-2">
      <div class="small text-muted">
        Showing <strong>{{ $products->count() }}</strong> of <strong>{{ $products->total() }}</strong>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th style="width:80px;">Image</th>
            <th>Product</th>
            <th>Category</th>
            <th>Brand</th>
            <th class="text-end" style="width:120px;">Price</th>
            <th class="text-end" style="width:120px;">Cost</th>
            <th style="width:130px;">Stock</th>
            <th style="width:110px;">Active</th>
            <th class="text-end" style="width:240px;">Actions</th>
          </tr>
        </thead>

        <tbody>
        @forelse($products as $p)
          @php
            $badge = 'bg-success';
            if ($p->stock == 0) $badge = 'bg-secondary';
            elseif ($p->stock <= 5) $badge = 'bg-warning text-dark';
          @endphp

          <tr>
            <td>
              @if($p->image_path)
                <img src="{{ asset('storage/'.$p->image_path) }}"
                     class="rounded"
                     width="60" height="60"
                     style="object-fit:cover;">
              @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                     style="width:60px;height:60px;">
                  <span class="text-muted small">N/A</span>
                </div>
              @endif
            </td>

            <td>
              <div class="fw-semibold">{{ $p->name }}</div>
              <div class="text-muted small">{{ $p->slug }}</div>
            </td>

            <td class="text-muted">{{ $p->category?->name ?? '—' }}</td>
            <td class="text-muted">{{ $p->brand?->name ?? '—' }}</td>

            <td class="text-end fw-semibold">${{ number_format($p->price, 2) }}</td>
            <td class="text-end text-muted">${{ number_format($p->cost ?? 0, 2) }}</td>

            <td>
              <span class="badge {{ $badge }}">{{ $p->stock }}</span>
              @if($p->stock > 0 && $p->stock <= 5)
                <div class="small text-muted">Low stock</div>
              @endif
            </td>

            <td>
              <span class="badge {{ $p->is_active ? 'bg-success' : 'bg-secondary' }}">
                {{ $p->is_active ? 'Yes' : 'No' }}
              </span>
            </td>

            <td class="text-end">
              <div class="d-inline-flex gap-2">
                <a class="btn btn-sm btn-outline-dark"
                   href="{{ route('admin.products.edit', $p) }}">
                  Edit
                </a>

                <a class="btn btn-sm btn-outline-secondary"
                   href="{{ route('products.show', $p->slug) }}"
                   target="_blank">
                  View
                </a>

                <form method="POST"
                      action="{{ route('admin.products.destroy', $p) }}"
                      class="d-inline"
                      data-confirm="Delete this product?">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="text-center text-muted py-4">No products yet.</td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $products->links() }}
    </div>

  </div>
</div>
@endsection
