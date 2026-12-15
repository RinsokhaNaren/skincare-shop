@extends('admin.layout')
@section('content')
<h3>Add Category</h3>
<form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="card">
  @csrf
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Image</label>
      <input type="file" name="image" class="form-control" accept="image/*">
      <div class="form-text">Square image works best (shown in a 1:1 tile on the homepage). JPG/PNG/WEBP, max 2MB.</div>
    </div>

    <div class="col-12">
      <button class="btn btn-dark">Save</button>
      <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </div>
</form>
@endsection
