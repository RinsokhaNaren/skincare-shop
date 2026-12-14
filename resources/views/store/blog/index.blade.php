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
        @include('store.partials._blog-card', ['p' => $p])
      </div>
    @endforeach
  </div>

  <div class="mt-3">
    {{ $posts->links() }}
  </div>
@endif
@endsection