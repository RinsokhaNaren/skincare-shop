@extends('admin.layout')
@section('content')
<h3>Edit Category</h3>
<form method="POST" action="{{ route('admin.categories.update',$category) }}">
  @csrf @method('PUT')
  <div class="mb-2">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name',$category->name) }}" required>
  </div>
  <button class="btn btn-dark">Update</button>
</form>
@endsection
