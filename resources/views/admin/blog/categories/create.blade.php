@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Create Blog Category</h3>

<form method="POST" action="{{ route('admin.blog.categories.store') }}" class="card">
  @csrf
  <div class="card-body">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name') }}" required>
  </div>

  <div class="card-footer bg-white d-flex justify-content-end gap-2">
    <a href="{{ route('admin.blog.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button class="btn btn-dark">Create</button>
  </div>
</form>
@endsection