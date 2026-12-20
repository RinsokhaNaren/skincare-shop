@php
  $hasVariants = ($p->variants_count ?? 0) > 0;
  $avg = $p->approved_reviews_avg_rating ? round((float) $p->approved_reviews_avg_rating, 1) : null;
  $cnt = (int) ($p->approved_reviews_count ?? 0);
  $isNew = $p->created_at && $p->created_at->gt(now()->subDays(7));
@endphp

<div class="col-12 col-sm-6 col-lg-4 col-xl-3">
  <div class="card h-100">

    <a href="{{ route('products.show', $p->slug) }}" class="text-decoration-none text-dark">
      @if($p->image_path)
        <img src="{{ asset('storage/'.$p->image_path) }}" class="card-img-top product-img" alt="{{ $p->name }}">
      @else
        <div class="bg-light product-img d-flex align-items-center justify-content-center">
          <span class="text-muted">{{ __('store.product_no_image') }}</span>
        </div>
      @endif
    </a>

    <div class="card-body">
      <div class="d-flex justify-content-between align-items-start gap-2">
        <div class="fw-semibold">{{ $p->name }}</div>

        <div class="d-flex gap-1 flex-wrap justify-content-end">
          @if($isNew)
            <span class="badge bg-warning text-dark">{{ __('store.product_badge_new') }}</span>
          @endif
          <span class="badge {{ $hasVariants ? 'bg-primary' : ($p->stock > 0 ? 'bg-success' : 'bg-secondary') }}">
            {{ $hasVariants ? __('store.product_badge_options') : ($p->stock > 0 ? __('store.wishlist_in_stock') : __('store.wishlist_out')) }}
          </span>
        </div>
      </div>

      <div class="small soft-muted mt-1 mb-2">
        @if($cnt)
          {{ $avg }}/5 <span class="text-muted">({{ __('store.product_reviews_count', ['count' => $cnt]) }})</span>
        @else
          {{ __('store.product_no_reviews_short') }}
        @endif
      </div>

      <div class="d-flex justify-content-between align-items-center">
        <x-price :amount="$p->price" class="fs-5 fw-bold" />
        <a href="{{ route('products.show', $p->slug) }}" class="btn btn-outline-dark btn-sm">
          {{ __('store.product_view') }}
        </a>
      </div>
    </div>

    <div class="card-footer bg-white border-0 pt-0 pb-3 px-3">
      @if($hasVariants)
        <a href="{{ route('products.show', $p->slug) }}" class="btn btn-dark btn-sm w-100">
          {{ __('store.product_choose_options') }}
        </a>
      @else
        <form method="POST" action="{{ route('cart.add', $p) }}">
          @csrf
          <input type="hidden" name="qty" value="1">
          <button class="btn btn-dark btn-sm w-100" {{ $p->stock == 0 ? 'disabled' : '' }}>
            {{ $p->stock == 0 ? __('store.product_out_of_stock') : __('store.product_add_to_cart') }}
          </button>
        </form>
      @endif
    </div>

  </div>
</div>
