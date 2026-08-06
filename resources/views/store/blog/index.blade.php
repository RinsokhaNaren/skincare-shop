@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
  <div>
    <h3 class="fw-bold mb-0">Skincare Blog</h3>
    <div class="text-muted">Tips, routines, ingredients, and product guides.</div>
  </div>
</div>

<form class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label">Search</label>
        <input name="search" class="form-control" value="{{ request('search') }}" placeholder="Search articles...">
      </div>

      <div class="col-md-4">
        <label class="form-label">Category</label>
        <select name="category" class="form-select">
          <option value="">All categories</option>
          @foreach($categories as $c)
            <option value="{{ $c->slug }}" @selected(request('category')===$c->slug)>
              {{ $c->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-3 d-grid">
        <button class="btn btn-dark">Filter</button>
      </div>
    </div>
  </div>
</form>

@if($posts->count() === 0)
  <div class="alert alert-info">No blog posts found.</div>
@else
  <div class="row g-3">
    @foreach($posts as $p)
      <div class="col-12 col-sm-6 col-lg-4">
        <a href="{{ route('blog.show', $p->slug) }}" class="text-decoration-none text-dark">
          <div class="card h-100">
            @if($p->cover_image)
              <img src="{{ asset('storage/'.$p->cover_image) }}"
                   class="card-img-top"
                   style="height:220px;object-fit:cover;"
                   alt="{{ $p->title }}">
            @else
              <div class="bg-light d-flex align-items-center justify-content-center"
                   style="height:220px;">
                <span class="text-muted">No image</span>
              </div>
            @endif

            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary">
                  {{ $p->category->name ?? 'General' }}
                </span>
                <span class="text-muted small">
                  {{ optional($p->published_at)->format('Y-m-d') ?? $p->created_at->format('Y-m-d') }}
                </span>
              </div>

              <h5 class="fw-bold mb-2">{{ $p->title }}</h5>

              <p class="text-muted mb-0">
                {{ $p->excerpt ? \Illuminate\Support\Str::limit($p->excerpt, 110) : \Illuminate\Support\Str::limit(strip_tags($p->content), 110) }}
              </p>
            </div>

            <div class="card-footer bg-white border-0">
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted small">
                  By {{ $p->author->name ?? 'Skincare Shop' }}
                </span>
                <span class="text-muted small">
                  👁 {{ $p->views }}
                </span>
              </div>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>

  <div class="mt-3">
    {{ $posts->links() }}
  </div>
@endif
@endsection