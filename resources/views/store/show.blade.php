@extends('layouts.app')

@section('content')
<div class="row g-4">
  <div class="col-md-5">
    <div class="card">
      @if($product->image_path)
        <img src="{{ asset('storage/'.$product->image_path) }}" class="img-fluid rounded-4" style="object-fit:cover;">
      @else
        <div class="bg-light rounded-4 p-5 text-center">No Image</div>
      @endif
    </div>
  </div>

  <div class="col-md-7">
    <div class="mb-2 soft-muted">{{ $product->category->name ?? '' }}</div>
    <h2 class="fw-bold">{{ $product->name }}</h2>

    <div class="d-flex align-items-center gap-2 mb-2">
      <span class="badge bg-dark">{{ $avgRating > 0 ? $avgRating.'/5' : 'No rating' }}</span>
      <span class="soft-muted">({{ $reviewsCount }} reviews)</span>
    </div>

    <div class="fs-3 fw-bold mb-3">${{ number_format($product->price, 2) }}</div>

    <p class="soft-muted">{{ $product->description }}</p>

    <div class="mb-3">
      @if($product->variants->count())
        <span class="badge bg-primary">Options available</span>
      @else
        <span class="badge {{ $product->stock>0?'bg-success':'bg-secondary' }}">
          {{ $product->stock>0 ? 'In stock: '.$product->stock : 'Out of stock' }}
        </span>
      @endif
    </div>

    <div class="card">
      <div class="card-body">
        <form method="POST" action="{{ route('cart.add', $product) }}">
          @csrf

          @if($product->variants->count())
            <div class="mb-2">
              <label class="form-label fw-semibold">Choose option</label>
              <select name="variant_id" class="form-select" required>
                <option value="">-- Select --</option>
                @foreach($product->variants as $v)
                  <option value="{{ $v->id }}" @disabled($v->stock == 0)>
                    {{ $v->name }} — ${{ number_format($v->price,2) }} (Stock: {{ $v->stock }})
                  </option>
                @endforeach
              </select>
              <div class="small soft-muted mt-1">Option products must be selected before adding to cart.</div>
            </div>
          @endif

          <div class="d-flex gap-2">
            <input type="number" name="qty" value="1" min="1" class="form-control" style="max-width:140px;">
            <button class="btn btn-dark w-100">
              Add to cart
            </button>
          </div>
        </form>

        @auth
          <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="mt-2">
            @csrf
            <button class="btn btn-outline-danger w-100">❤ Wishlist</button>
          </form>
        @else
          <a class="btn btn-outline-danger w-100 mt-2" href="{{ route('login') }}">❤ Login to wishlist</a>
        @endauth
      </div>
    </div>
  </div>
</div>

<hr class="my-4">
<h4 class="fw-bold">Reviews</h4>

@auth
  <div class="card mb-3">
    <div class="card-body">
      <h6 class="mb-2 fw-semibold">Write a review</h6>
      <form method="POST" action="{{ route('reviews.store', $product->slug) }}">
        @csrf
        <div class="row g-2">
          <div class="col-md-3">
            <label class="form-label">Rating</label>
            <select name="rating" class="form-select" required>
              <option value="">Select</option>
              @for($i=5;$i>=1;$i--)
                <option value="{{ $i }}" @selected(old('rating')==$i)>{{ $i }} star</option>
              @endfor
            </select>
          </div>
          <div class="col-md-9">
            <label class="form-label">Comment (optional)</label>
            <input name="comment" class="form-control" value="{{ old('comment') }}" placeholder="Your experience...">
          </div>
        </div>
        <button class="btn btn-dark mt-2">Submit</button>
        <div class="small soft-muted mt-1">Admin approval required.</div>
      </form>
    </div>
  </div>
@else
  <div class="alert alert-info">Please <a href="{{ route('login') }}">login</a> to write a review.</div>
@endauth

@if($approvedReviews->count() === 0)
  <div class="soft-muted">No approved reviews yet.</div>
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
@endsection