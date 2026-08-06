@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
  <div>
    <h3 class="mb-0 fw-bold">Shop</h3>
    <div class="soft-muted">Search, filter and discover products</div>
  </div>

  {{-- Quick summary --}}
  <div class="small text-muted">
    Showing <strong>{{ $products->count() }}</strong> of <strong>{{ $products->total() }}</strong> products
  </div>
</div>

<form class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">

      <div class="col-12 col-md-4">
        <label class="form-label">Search</label>
        <input class="form-control" name="search" value="{{ request('search') }}"
               placeholder="Cleanser, serum, SPF...">
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label">Category</label>
        <select class="form-select" name="category">
          <option value="">All</option>
          @foreach($categories as $c)
            <option value="{{ $c->slug }}" @selected(request('category')==$c->slug)>
              {{ $c->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-12 col-md-2">
        <label class="form-label">Sort</label>
        <select class="form-select" name="sort">
          <option value="newest" @selected(request('sort')==='' || request('sort')==='newest')>Newest</option>
          <option value="price_asc" @selected(request('sort')==='price_asc')>Price low to high</option>
          <option value="price_desc" @selected(request('sort')==='price_desc')>Price high to low</option>
        </select>
      </div>

      <div class="col-12 col-md-2">
        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="inStock"
                 @checked(request()->boolean('in_stock'))>
          <label class="form-check-label" for="inStock">In stock</label>
        </div>
      </div>

      <div class="col-12 col-md-1 d-grid">
        <button class="btn btn-dark">Go</button>
      </div>

      {{-- Clear filters (only show if any filter is active) --}}
      @if(request('search') || request('category') || request('sort') || request()->boolean('in_stock'))
        <div class="col-12 d-flex justify-content-end">
          <a class="btn btn-outline-secondary btn-sm"
             href="{{ route('products.index') }}">
            Clear filters
          </a>
        </div>
      @endif

    </div>
  </div>
</form>

@if($products->count() === 0)
  <div class="card">
    <div class="card-body text-center py-5">
      <h5 class="fw-bold mb-1">No products found</h5>
      <div class="text-muted mb-3">Try changing filters or search keyword.</div>
      <a href="{{ route('products.index') }}" class="btn btn-dark btn-sm">Reset filters</a>
    </div>
  </div>
@else
  <div class="row g-3 g-md-4">
    @foreach($products as $p)
      @php
        $hasVariants = ($p->variants_count ?? 0) > 0;
        $avg = $p->approved_reviews_avg_rating ? round((float)$p->approved_reviews_avg_rating, 1) : null;
        $cnt = (int)($p->approved_reviews_count ?? 0);
      @endphp

      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="card h-100">

          <a href="{{ route('products.show',$p->slug) }}" class="text-decoration-none text-dark">
            @if($p->image_path)
              <img src="{{ asset('storage/'.$p->image_path) }}" class="product-img" alt="{{ $p->name }}">
            @else
              <div class="bg-light product-img d-flex align-items-center justify-content-center">
                <span class="text-muted">No Image</span>
              </div>
            @endif
          </a>

          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div class="fw-semibold">{{ $p->name }}</div>
              <span class="badge {{ $hasVariants ? 'bg-primary' : ($p->stock>0?'bg-success':'bg-secondary') }}">
                {{ $hasVariants ? 'Options' : ($p->stock>0?'In stock':'Out') }}
              </span>
            </div>

            <div class="small soft-muted mt-1 mb-2">
              @if($cnt)
                {{ $avg }}/5 <span class="text-muted">({{ $cnt }} reviews)</span>
              @else
                No reviews
              @endif
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <div class="fs-5 fw-bold">${{ number_format($p->price,2) }}</div>
              <a href="{{ route('products.show',$p->slug) }}" class="btn btn-outline-dark btn-sm">
                View
              </a>
            </div>
          </div>

          <div class="card-footer bg-white border-0 pt-0 pb-3 px-3">
            @if($hasVariants)
              <a href="{{ route('products.show',$p->slug) }}" class="btn btn-dark btn-sm w-100">
                Choose options
              </a>
            @else
              <form method="POST" action="{{ route('cart.add',$p) }}">
                @csrf
                <input type="hidden" name="qty" value="1">
                <button class="btn btn-dark btn-sm w-100" {{ $p->stock==0?'disabled':'' }}>
                  {{ $p->stock==0?'Out of stock':'Add to cart' }}
                </button>
              </form>
            @endif
          </div>

        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-4">
    {{ $products->links() }}
  </div>
@endif
@endsection
