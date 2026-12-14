@extends('admin.layout')
@section('content')
<h3>Add Category</h3>
<form method="POST" action="{{ route('admin.categories.store') }}">
  @csrf
  <div class="mb-2">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name') }}" required>
  </div>
  <button class="btn btn-dark">Save</button>
</form>
@endsection
