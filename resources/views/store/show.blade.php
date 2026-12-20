@extends('layouts.app')

@section('content')
<div class="row g-4">
  <div class="col-md-5">
    @php $gallery = $product->galleryPaths(); @endphp
    @if($gallery->isEmpty())
      <div class="card">
        <div class="bg-light rounded-4 p-5 text-center">{{ __('store.product_no_image') }}</div>
      </div>
    @else
      <div class="product-gallery" data-product-gallery>
        <div class="product-gallery-main" data-gallery-main>
          <img src="{{ asset('storage/'.$gallery->first()) }}" alt="{{ $product->name }}" data-gallery-image>
          <span class="product-gallery-zoom-hint"><i class="bi bi-zoom-in"></i> {{ __('store.product_tap_zoom') }}</span>
        </div>

        @if($gallery->count() > 1)
          <div class="product-gallery-thumbs">
            @foreach($gallery as $i => $path)
              <button type="button" class="product-gallery-thumb {{ $i === 0 ? 'active' : '' }}" data-gallery-thumb data-src="{{ asset('storage/'.$path) }}">
                <img src="{{ asset('storage/'.$path) }}" alt="{{ $product->name }} {{ $i + 1 }}">
              </button>
            @endforeach
          </div>
        @endif
      </div>

      {{-- Lightbox: full-size zoom on click, closes on click/Esc --}}
      <div class="product-gallery-lightbox" data-gallery-lightbox>
        <img src="" alt="" data-gallery-lightbox-image>
      </div>
    @endif
  </div>

  <div class="col-md-7">
    <div class="mb-2 soft-muted">{{ $product->category->name ?? '' }}</div>
    <h2 class="fw-bold">{{ $product->name }}</h2>

    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge bg-dark">{{ $avgRating > 0 ? $avgRating.'/5' : __('store.product_no_rating') }}</span>
      <span class="soft-muted">({{ __('store.product_reviews_count', ['count' => $reviewsCount]) }})</span>
    </div>

    <x-price :amount="$product->price" class="fs-3 fw-bold mb-3 d-block" />

    <p class="soft-muted">{{ $product->description }}</p>

    <div class="mb-3">
      @if($product->variants->count())
        <span class="badge bg-primary">{{ __('store.product_options_available') }}</span>
      @else
        <span class="badge {{ $product->stock>0?'bg-success':'bg-secondary' }}">
          {{ $product->stock>0 ? __('store.product_in_stock_prefix').': '.$product->stock : __('store.product_out_of_stock') }}
        </span>
      @endif
    </div>

    <div class="card">
      <div class="card-body">
        <form method="POST" action="{{ route('cart.add', $product) }}">
          @csrf

          @if($product->variants->count())
            <div class="mb-2">
              <label class="form-label fw-semibold">{{ __('store.product_choose_option') }}</label>
              <select name="variant_id" class="form-select" required>
                <option value="">{{ __('store.product_select_placeholder') }}</option>
                @foreach($product->variants as $v)
                  <option value="{{ $v->id }}" @disabled($v->stock == 0)>
                    {{ $v->name }} — ${{ number_format($v->price,2) }} / {{ \App\Support\Currency::formatKhr($v->price) }} ({{ __('store.product_stock_label') }}: {{ $v->stock }})
                  </option>
                @endforeach
              </select>
              <div class="small soft-muted mt-1">{{ __('store.product_variant_note') }}</div>
            </div>
          @endif

          <div class="d-flex gap-2">
            <input type="number" name="qty" value="1" min="1" class="form-control" style="max-width:140px;">
            <button class="btn btn-dark w-100">
              {{ __('store.product_add_to_cart') }}
            </button>
          </div>
        </form>

        @auth
          <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="mt-2">
            @csrf
            <button class="btn btn-outline-dark w-100">
              <i class="bi bi-heart me-1"></i> {{ __('store.product_wishlist') }}
            </button>
          </form>
        @else
          <a class="btn btn-outline-dark w-100 mt-2" href="{{ route('login') }}">
            <i class="bi bi-heart me-1"></i> {{ __('store.product_login_wishlist') }}
          </a>
        @endauth
      </div>
    </div>
  </div>
</div>

<hr class="my-4">
<h4 class="fw-bold">{{ __('store.product_reviews_title') }}</h4>

@auth
  <div class="card mb-3">
    <div class="card-body">
      <h6 class="mb-2 fw-semibold">{{ __('store.product_write_review') }}</h6>
      <form method="POST" action="{{ route('reviews.store', $product->slug) }}">
        @csrf
        <div class="row g-2">
          <div class="col-md-3">
            <label class="form-label">{{ __('store.product_rating_label') }}</label>
            <select name="rating" class="form-select" required>
              <option value="">{{ __('store.product_select') }}</option>
              @for($i=5;$i>=1;$i--)
                <option value="{{ $i }}" @selected(old('rating')==$i)>{{ $i }} {{ __('store.product_star') }}</option>
              @endfor
            </select>
          </div>
          <div class="col-md-9">
            <label class="form-label">{{ __('store.product_comment_label') }}</label>
            <input name="comment" class="form-control" value="{{ old('comment') }}" placeholder="{{ __('store.product_comment_placeholder') }}">
          </div>
        </div>
        <button class="btn btn-dark mt-2">{{ __('store.product_submit') }}</button>
        <div class="small soft-muted mt-1">{{ __('store.product_admin_approval') }}</div>
      </form>
    </div>
  </div>
@else
  <div class="alert alert-info">{!! __('store.product_login_to_review', ['link' => '<a href="'.route('login').'">'.__('store.product_login_link_text').'</a>']) !!}</div>
@endauth

@if($approvedReviews->count() === 0)
  <div class="soft-muted">{{ __('store.product_no_reviews') }}</div>
@else
  @foreach($approvedReviews as $r)
    <div class="card mb-2">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <strong>{{ $r->user->name }}</strong>
          <span class="badge bg-dark">{{ $r->rating }}/5</span>
        </div>
        @if($r->comment)
          <div class="mt-2">{{ $r->comment }}</div>
        @endif
        <div class="small soft-muted mt-2">{{ $r->created_at->format('Y-m-d') }}</div>
      </div>
    </div>
  @endforeach
@endif

@if($related->count())
  <hr class="my-4">
  <h4 class="fw-bold mb-3">{{ __('store.product_related') }}</h4>
  <div class="row g-3 g-md-4">
    @foreach($related as $p)
      @include('store.partials._product-card', ['p' => $p])
    @endforeach
  </div>
@endif

@push('scripts')
<style>
  .product-gallery-main{
    position: relative;
    border-radius: 1rem;
    overflow: hidden;
    background: #f5f6f8;
    aspect-ratio: 1;
    cursor: zoom-in;
  }
  .product-gallery-main img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .25s ease;
  }
  /* Hover-zoom on desktop pointers only — avoids sticky zoom on touch taps */
  @media (hover:hover) and (pointer:fine){
    .product-gallery-main:hover img{ transform: scale(1.5); }
  }
  .product-gallery-zoom-hint{
    position: absolute;
    right: .75rem;
    bottom: .75rem;
    background: rgba(16,20,24,.72);
    color: #fff;
    font-size: .75rem;
    padding: .3rem .6rem;
    border-radius: 999px;
    pointer-events: none;
  }
  .product-gallery-thumbs{
    display: flex;
    gap: .5rem;
    margin-top: .75rem;
    flex-wrap: wrap;
  }
  .product-gallery-thumb{
    width: 64px;
    height: 64px;
    padding: 0;
    border-radius: .6rem;
    overflow: hidden;
    border: 2px solid transparent;
    background: none;
    flex-shrink: 0;
  }
  .product-gallery-thumb img{ width:100%; height:100%; object-fit:cover; display:block; }
  .product-gallery-thumb.active{ border-color: var(--accent, #c2410c); }

  /* Smaller thumbnails on phones so a typical 4-6 photo gallery fits one
     row instead of wrapping to a second row and pushing content down. */
  @media (max-width: 480px){
    .product-gallery-thumbs{ gap: .4rem; }
    .product-gallery-thumb{ width: 52px; height: 52px; }
  }

  .product-gallery-lightbox{
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(16,20,24,.92);
    z-index: 2000;
    align-items: center;
    justify-content: center;
    cursor: zoom-out;
    padding: 2rem;
  }
  .product-gallery-lightbox.show{ display: flex; }
  .product-gallery-lightbox img{
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    border-radius: .5rem;
  }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const gallery = document.querySelector('[data-product-gallery]');
  if (!gallery) return;

  const mainImg = gallery.querySelector('[data-gallery-image]');
  const mainWrap = gallery.querySelector('[data-gallery-main]');
  const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');
  const lightbox = document.querySelector('[data-gallery-lightbox]');
  const lightboxImg = lightbox?.querySelector('[data-gallery-lightbox-image]');

  thumbs.forEach((thumb) => {
    thumb.addEventListener('click', () => {
      thumbs.forEach((t) => t.classList.remove('active'));
      thumb.classList.add('active');
      mainImg.src = thumb.dataset.src;
    });
  });

  if (mainWrap && lightbox && lightboxImg) {
    mainWrap.addEventListener('click', () => {
      lightboxImg.src = mainImg.src;
      lightboxImg.alt = mainImg.alt;
      lightbox.classList.add('show');
    });
    lightbox.addEventListener('click', () => lightbox.classList.remove('show'));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') lightbox.classList.remove('show');
    });
  }
});
</script>
@endpush
@endsection