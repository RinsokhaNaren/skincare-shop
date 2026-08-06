@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Edit Blog Category</h3>

<form method="POST" action="{{ route('admin.blog.categories.update', $category) }}" class="card">
  @csrf
  @method('PUT')

  <div class="card-body">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name',$category->name) }}" required>

    <div class="text-muted small mt-2">Slug: {{ $category->slug }}</div>
  </div>

  <div class="card-footer bg-white d-flex justify-content-end gap-2">
    <a href="{{ route('admin.blog.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button class="btn btn-dark">Save</button>
  </div>
</form>
@endsection