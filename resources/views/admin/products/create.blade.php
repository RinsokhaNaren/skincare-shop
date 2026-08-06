@extends('admin.layout')

@section('content')
<h3>Add Product</h3>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
      @csrf
      @include('admin.products._form', ['categories' => $categories, 'brands' => $brands])
      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-dark">Save</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.products.index') }}">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
