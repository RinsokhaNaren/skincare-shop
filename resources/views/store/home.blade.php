@extends('layouts.app')

@section('content')

{{-- ✅ HERO BANNER CAROUSEL (if banners exist) --}}
@if(isset($banners) && $banners->count())
  <div id="heroCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
    <div class="carousel-indicators">
      @foreach($banners as $i => $b)
        <button type="button"
                data-bs-target="#heroCarousel"
                data-bs-slide-to="{{ $i }}"
                class="{{ $i === 0 ? 'active' : '' }}"
                aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                aria-label="Slide {{ $i+1 }}">
        </button>
      @endforeach
    </div>

    <div class="carousel-inner rounded-4 overflow-hidden">
      @foreach($banners as $i => $b)
        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
          {{-- Blurred cover backdrop fills the frame; the real image sits on
               top at object-fit:contain, so text baked into a banner image
               is never cropped — with or without a dedicated mobile crop.
               The whole slide links through (even with no visible button),
               so removing the redundant caption box doesn't cost the click. --}}
          <a href="{{ $b->button_url ?: route('products.index') }}"
             class="store-hero-slide" style="background-image:url('{{ asset('storage/'.$b->image_path) }}');">
            <picture>
              @if($b->image_mobile_path)
                <source media="(max-width: 768px)" srcset="{{ asset('storage/'.$b->image_mobile_path) }}">
              @endif
              <img src="{{ asset('storage/'.$b->image_path) }}"
                   class="store-hero-img"
                   alt="{{ $b->title ?? 'Banner' }}">
            </picture>
          </a>

          {{-- Overlay caption — only shown when the banner actually has HTML
               text/CTA set. Most banners bake their message into the image
               itself, so forcing a caption box (and an auto "Shop Now"
               button) on every slide just duplicated what's already on the
               photo. --}}
          @if($b->title || $b->subtitle || $b->button_url)
            <div class="carousel-caption text-start">
              @if($b->title)
                <h2 class="fw-bold">{{ $b->title }}</h2>
              @endif
              @if($b->subtitle)
                <p class="d-none d-md-block mb-3">{{ $b->subtitle }}</p>
              @endif
              @if($b->button_url)
                <a class="btn btn-dark" href="{{ $b->button_url }}">
                  {{ $b->button_text ?? __('store.home_shop_now') }}
                </a>
              @endif
            </div>
          @endif
        </div>
      @endforeach
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
      <span class="visually-hidden">{{ __('store.carousel_previous') }}</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
      <span class="visually-hidden">{{ __('store.carousel_next') }}</span>
    </button>
  </div>

@else
  @php
    $heroProduct = $featured->firstWhere('image_path');
    $heroImage = $heroProduct ? asset('storage/'.$heroProduct->image_path) : 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=1600&q=80';
  @endphp
  <div class="store-hero mb-4 d-flex align-items-center p-4 p-md-5" style="background-image:url('{{ $heroImage }}')">
    <div class="store-hero-content">
      <h1 class="display-6 fw-bold mb-2">BN Cosmetic</h1>
      <p class="lead mb-4">Curated cleansers, serums, moisturizers, and SPF for everyday routines.</p>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-light" href="{{ route('products.index') }}">{{ __('store.home_shop_now') }}</a>
        <a class="btn btn-outline-light" href="{{ route('products.index', ['in_stock' => 1]) }}">{{ __('store.home_in_stock') }}</a>
      </div>
    </div>
  </div>
@endif

{{-- SHOP BY CATEGORY --}}
@if(isset($categories) && $categories->count())
  <div class="mb-4">
    <h4 class="fw-bold mb-3">{{ __('store.home_shop_by_category') }}</h4>
    <div class="category-slider-wrap">
      @if($categories->count() > 3)
        <button type="button" class="category-slider-btn category-slider-prev d-none d-md-flex" data-slider-prev aria-label="Scroll left">
          <i class="bi bi-chevron-left"></i>
        </button>
        <button type="button" class="category-slider-btn category-slider-next d-none d-md-flex" data-slider-next aria-label="Scroll right">
          <i class="bi bi-chevron-right"></i>
        </button>
      @endif

      <div class="category-slider" data-category-slider>
        @foreach($categories as $c)
          <div class="category-slide">
            <a href="{{ route('products.index', ['category' => $c->slug]) }}" class="text-decoration-none text-dark">
              <div class="card h-100 text-center border-0 shadow-sm">
                @if($c->image_path)
                  <img src="{{ asset('storage/'.$c->image_path) }}" class="category-img" alt="{{ $c->name }}">
                @else
                  <div class="category-img bg-light d-flex align-items-center justify-content-center">
                    <span class="text-muted small">{{ $c->name }}</span>
                  </div>
                @endif
                <div class="card-body p-2">
                  <div class="small fw-semibold">{{ $c->name }}</div>
                </div>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@endif

{{-- FEATURED HEADER --}}
<div class="d-flex justify-content-between align-items-end mb-2">
  <div>
    <h4 class="mb-0 fw-bold">{{ __('store.home_featured') }}</h4>
    <div class="soft-muted small">{{ __('store.home_featured_subtitle') }}</div>
  </div>
  <a class="text-decoration-none fw-semibold" href="{{ route('products.index') }}">{{ __('store.home_view_all') }}</a>
</div>

{{-- PRODUCTS GRID --}}
<div class="row g-3 g-md-4">
  @foreach($featured as $p)
    @include('store.partials._product-card', ['p' => $p])
  @endforeach
</div>

{{-- LATEST FROM THE BLOG --}}
@if(isset($latestPosts) && $latestPosts->count())
  <div class="d-flex justify-content-between align-items-end mb-2 mt-5">
    <div>
      <h4 class="mb-0 fw-bold">{{ __('store.home_blog_title') }}</h4>
      <div class="soft-muted small">{{ __('store.home_blog_subtitle') }}</div>
    </div>
    <a class="text-decoration-none fw-semibold" href="{{ route('blog.index') }}">{{ __('store.home_view_all') }}</a>
  </div>

  <div class="row g-3 g-md-4">
    @foreach($latestPosts as $p)
      <div class="col-12 col-sm-6 col-lg-4">
        @include('store.partials._blog-card', ['p' => $p])
      </div>
    @endforeach
  </div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const slider = document.querySelector('[data-category-slider]');
  if (!slider) return;

  const prevBtn = document.querySelector('[data-slider-prev]');
  const nextBtn = document.querySelector('[data-slider-next]');
  const scrollByAmount = () => Math.round(slider.clientWidth * 0.8);

  prevBtn?.addEventListener('click', () => slider.scrollBy({ left: -scrollByAmount(), behavior: 'smooth' }));
  nextBtn?.addEventListener('click', () => slider.scrollBy({ left: scrollByAmount(), behavior: 'smooth' }));

  const syncOverflowState = () => {
    const fits = slider.scrollWidth <= slider.clientWidth + 1;
    slider.classList.toggle('fits-container', fits);
    prevBtn?.classList.toggle('is-unneeded', fits);
    nextBtn?.classList.toggle('is-unneeded', fits);
  };

  syncOverflowState();
  window.addEventListener('resize', syncOverflowState);
});
</script>
@endpush

@endsection
