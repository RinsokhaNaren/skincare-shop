@extends('admin.layout')
@section('content')
<h3>Edit Category</h3>
<form method="POST" action="{{ route('admin.categories.update',$category) }}" enctype="multipart/form-data" class="card">
  @csrf @method('PUT')
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="{{ old('name',$category->name) }}" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Image</label>
      <input type="file" name="image" class="form-control" accept="image/*">
      <div class="form-text">Square image works best (shown in a 1:1 tile on the homepage). JPG/PNG/WEBP, max 2MB.</div>
    </div>

    @if($category->image_path)
      <div class="col-12">
        <div class="small text-muted mb-1">Current image:</div>
        <img src="{{ asset('storage/'.$category->image_path) }}" alt="{{ $category->name }}" class="rounded" width="120" style="aspect-ratio:1;object-fit:cover;">
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="removeImage">
          <label class="form-check-label" for="removeImage">Remove current image</label>
        </div>
      </div>
    @endif

    <div class="col-12">
      <button class="btn btn-dark">Update</button>
      <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </div>
</form>
@endsection
