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
          <picture>
            @if($b->image_mobile_path)
              <source media="(max-width: 768px)" srcset="{{ asset('storage/'.$b->image_mobile_path) }}">
            @endif
            <img src="{{ asset('storage/'.$b->image_path) }}"
                 class="d-block w-100"
                 style="height: 420px; object-fit: cover;"
                 alt="{{ $b->title ?? 'Banner' }}">
          </picture>

          {{-- Overlay caption --}}
          <div class="carousel-caption text-start">
            @if($b->title)
              <h2 class="fw-bold">{{ $b->title }}</h2>
            @endif
            @if($b->subtitle)
              <p class="d-none d-md-block mb-3">{{ $b->subtitle }}</p>
            @endif

            @if($b->button_url)
              <a class="btn btn-dark"
                 href="{{ $b->button_url }}">
                 {{ $b->button_text ?? 'Shop Now' }}
              </a>
            @else
              <a class="btn btn-dark" href="{{ route('products.index') }}">Shop Now</a>
            @endif
          </div>
        </div>
      @endforeach
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
      <span class="visually-hidden">Previous</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

@else
  @php
    $heroProduct = $featured->firstWhere('image_path');
    $heroImage = $heroProduct ? asset('storage/'.$heroProduct->image_path) : 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=1600&q=80';
  @endphp
  <div class="store-hero mb-4 d-flex align-items-center p-4 p-md-5" style="background-image:url('{{ $heroImage }}')">
    <div class="store-hero-content">
      <h1 class="display-6 fw-bold mb-2">Skincare Shop</h1>
      <p class="lead mb-4">Curated cleansers, serums, moisturizers, and SPF for everyday routines.</p>
      <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-light" href="{{ route('products.index') }}">Shop Now</a>
        <a class="btn btn-outline-light" href="{{ route('products.index', ['in_stock' => 1]) }}">In Stock</a>
      </div>
    </div>
  </div>
@endif

{{-- FEATURED HEADER --}}
<div class="d-flex justify-content-between align-items-end mb-2">
  <div>
    <h4 class="mb-0 fw-bold">Featured</h4>
    <div class="soft-muted small">Popular products customers love</div>
  </div>
  <a class="text-decoration-none fw-semibold" href="{{ route('products.index') }}">View all</a>
</div>

{{-- PRODUCTS GRID --}}
<div class="row g-3 g-md-4">
  @foreach($featured as $p)
    @php
      $hasVariants = ($p->variants_count ?? 0) > 0;

      $avg = $p->approved_reviews_avg_rating !== null ? round((float)$p->approved_reviews_avg_rating, 1) : 0;
      $cnt = (int)($p->approved_reviews_count ?? 0);

      $isNew = $p->created_at && $p->created_at->gt(now()->subDays(7));
    @endphp

    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <div class="card h-100">

        {{-- IMAGE --}}
        <a href="{{ route('products.show', $p->slug) }}" class="text-decoration-none">
          @if($p->image_path)
            <img src="{{ asset('storage/'.$p->image_path) }}"
                 class="card-img-top product-img"
                 alt="{{ $p->name }}">
          @else
            <div class="bg-light d-flex align-items-center justify-content-center product-img">
              <span class="text-muted">No image</span>
            </div>
          @endif
        </a>

        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <div class="fw-semibold">{{ $p->name }}</div>

            <div class="d-flex gap-1 flex-wrap justify-content-end">
              @if($isNew)
                <span class="badge bg-warning text-dark">New</span>
              @endif

              @if($hasVariants)
                <span class="badge bg-primary">Options</span>
              @else
                <span class="badge {{ $p->stock > 0 ? 'bg-success' : 'bg-secondary' }}">
                  {{ $p->stock > 0 ? 'In stock' : 'Out' }}
                </span>
              @endif
            </div>
          </div>

          <div class="small text-muted mt-1">
            @if($cnt > 0)
              {{ $avg }}/5 <span class="soft-muted">({{ $cnt }} reviews)</span>
            @else
              No reviews
            @endif
          </div>

          <div class="mt-2 fw-bold fs-5">${{ number_format($p->price,2) }}</div>
        </div>

        <div class="card-footer bg-white border-0 pt-0 pb-3 px-3">
          <div class="d-grid gap-2">
            <a href="{{ route('products.show', $p->slug) }}" class="btn btn-outline-dark btn-sm">
              View
            </a>

            @if($hasVariants)
              <a href="{{ route('products.show', $p->slug) }}" class="btn btn-dark btn-sm">
                Choose options
              </a>
            @else
              <form method="POST" action="{{ route('cart.add', $p) }}">
                @csrf
                <input type="hidden" name="qty" value="1">
                <button class="btn btn-dark btn-sm w-100" {{ $p->stock == 0 ? 'disabled' : '' }}>
                  {{ $p->stock == 0 ? 'Out of stock' : 'Add to cart' }}
                </button>
              </form>
            @endif
          </div>
        </div>

      </div>
    </div>
  @endforeach
</div>

@endsection
