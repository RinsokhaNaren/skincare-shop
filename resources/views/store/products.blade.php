@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-3">
  <div>
    <h3 class="mb-0 fw-bold">{{ __('store.products_title') }}</h3>
    <div class="soft-muted">Search, filter and discover products</div>
  </div>

  {{-- Quick summary --}}
  <div class="small text-muted">
    {{ __('store.products_showing', ['count' => $products->count(), 'total' => $products->total()]) }}
  </div>
</div>

<form class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">

      <div class="col-12 col-md-4">
        <label class="form-label">{{ __('store.products_search') }}</label>
        <input class="form-control" name="search" value="{{ request('search') }}"
               placeholder="Cleanser, serum, SPF...">
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label">{{ __('store.products_category') }}</label>
        <select class="form-select" name="category">
          <option value="">{{ __('store.products_all_categories') }}</option>
          @foreach($categories as $c)
            <option value="{{ $c->slug }}" @selected(request('category')==$c->slug)>
              {{ $c->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-12 col-md-2">
        <label class="form-label">{{ __('store.products_sort') }}</label>
        <select class="form-select" name="sort">
          <option value="newest" @selected(request('sort')==='' || request('sort')==='newest')>{{ __('store.products_sort_newest') }}</option>
          <option value="price_asc" @selected(request('sort')==='price_asc')>{{ __('store.products_sort_price_asc') }}</option>
          <option value="price_desc" @selected(request('sort')==='price_desc')>{{ __('store.products_sort_price_desc') }}</option>
        </select>
      </div>

      <div class="col-12 col-md-2">
        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="inStock"
                 @checked(request()->boolean('in_stock'))>
          <label class="form-check-label" for="inStock">{{ __('store.products_in_stock_only') }}</label>
        </div>
      </div>

      <div class="col-12 col-md-1 d-grid">
        <button class="btn btn-dark">{{ __('store.products_go') }}</button>
      </div>

      {{-- Clear filters (only show if any filter is active) --}}
      @if(request('search') || request('category') || request('sort') || request()->boolean('in_stock'))
        <div class="col-12 d-flex justify-content-end">
          <a class="btn btn-outline-secondary btn-sm"
             href="{{ route('products.index') }}">
            {{ __('store.products_clear_filters') }}
          </a>
        </div>
      @endif

    </div>
  </div>
</form>

@if($products->count() === 0)
  <div class="card">
    <div class="card-body text-center py-5">
      <h5 class="fw-bold mb-1">{{ __('store.products_no_results') }}</h5>
      <div class="text-muted mb-3">Try changing filters or search keyword.</div>
      <a href="{{ route('products.index') }}" class="btn btn-dark btn-sm">{{ __('store.products_clear_filters') }}</a>
    </div>
  </div>
@else
  <div class="row g-3 g-md-4">
    @foreach($products as $p)
      @include('store.partials._product-card', ['p' => $p])
    @endforeach
  </div>

  <div class="mt-4">
    {{ $products->links() }}
  </div>
@endif
@endsection
