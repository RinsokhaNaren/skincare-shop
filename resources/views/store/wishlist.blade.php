@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-2">
  <h3 class="mb-0">{{ __('store.wishlist_title') }}</h3>
</div>

@if($items->count() === 0)
  <div class="alert alert-info">{{ __('store.wishlist_empty') }}</div>
@else
  <div class="row g-3">
    @foreach($items as $item)
      @php $p = $item->product; @endphp
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <div class="card h-100">
          @if($p->image_path)
            <img src="{{ asset('storage/'.$p->image_path) }}" class="card-img-top product-img" alt="{{ $p->name }}">
          @else
            <div class="bg-light product-img d-flex align-items-center justify-content-center">
              <span class="text-muted small">{{ $p->name }}</span>
            </div>
          @endif

          <div class="card-body">
            <div class="small text-muted">{{ $p->category?->name }}</div>
            <h6 class="card-title">{{ $p->name }}</h6>

            <div class="d-flex justify-content-between">
              <x-price :amount="$p->price" :khr="false" />
              <span class="badge {{ $p->stock>0?'bg-success':'bg-secondary' }}">
                {{ $p->stock>0 ? __('store.wishlist_in_stock') : __('store.wishlist_out') }}
              </span>
            </div>
          </div>

          <div class="card-footer bg-white border-0 d-grid gap-2">
            <a href="{{ route('products.show',$p->slug) }}" class="btn btn-sm btn-outline-dark">{{ __('store.orders_view') }}</a>

            <form method="POST" action="{{ route('cart.add',$p) }}">
              @csrf
              <input type="hidden" name="qty" value="1">
              <button class="btn btn-sm btn-dark" {{ $p->stock==0 ? 'disabled' : '' }}>
                {{ $p->stock==0 ? __('store.product_out_of_stock') : __('store.product_add_to_cart') }}
              </button>
            </form>

            <form method="POST" action="{{ route('wishlist.remove',$item) }}"
                  onsubmit="return confirm('{{ __('store.wishlist_remove_confirm') }}')">
              @csrf
              <button class="btn btn-sm btn-outline-danger">{{ __('store.wishlist_remove') }}</button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-3">
    {{ $items->links() }}
  </div>
@endif
@endsection
