@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Add Category</h3>
    <div class="text-muted">Create a category with a thumbnail and SEO details.</div>
  </div>
</div>
<form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="card">
  @csrf
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label for="categoryName" class="form-label">Name</label>
      <input id="categoryName" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>
    <div class="col-md-6">
      <label for="categoryImage" class="form-label">Image</label>
      <input id="categoryImage" type="file" name="image" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
      <label for="categoryDescription" class="form-label">Description</label>
      <textarea id="categoryDescription" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
    </div>
    <div class="col-md-6">
      <label for="categorySeoTitle" class="form-label">SEO Title</label>
      <input id="categorySeoTitle" name="seo_title" class="form-control" value="{{ old('seo_title') }}">
    </div>
    <div class="col-md-6">
      <label for="categoryCanonicalUrl" class="form-label">Canonical URL</label>
      <input id="categoryCanonicalUrl" name="canonical_url" class="form-control" value="{{ old('canonical_url') }}">
    </div>
    <div class="col-12">
      <label for="categorySeoDescription" class="form-label">SEO Description</label>
      <textarea id="categorySeoDescription" name="seo_description" class="form-control" rows="3">{{ old('seo_description') }}</textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-dark">Save</button>
      <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </div>
</form>
@endsection
