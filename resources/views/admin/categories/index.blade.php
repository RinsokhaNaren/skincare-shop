@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Categories</h3>
    <div class="text-muted">Organize storefront collections with thumbnails and SEO.</div>
  </div>
  <a class="btn btn-dark" href="{{ route('admin.categories.create') }}">+ Add</a>
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead><tr><th>Image</th><th>Name</th><th>Slug</th><th></th></tr></thead>
        <tbody>
        @foreach($categories as $c)
          <tr>
            <td>
              @if($c->image_path)
                <img src="{{ asset('storage/'.$c->image_path) }}" alt="{{ $c->name }}" style="width:56px;height:56px;object-fit:cover;border-radius:8px;">
              @else
                <span class="text-muted">No image</span>
              @endif
            </td>
            <td class="fw-semibold">{{ $c->name }}</td>
            <td class="text-muted">{{ $c->slug }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.categories.edit',$c) }}">Edit</a>
              <form method="POST" action="{{ route('admin.categories.destroy',$c) }}" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Del</button>
              </form>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
    {{ $categories->links() }}
  </div>
</div>
@endsection
