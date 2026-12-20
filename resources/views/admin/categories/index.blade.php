@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center">
  <h3>Categories</h3>
  <a class="btn btn-sm btn-dark" href="{{ route('admin.categories.create') }}">+ Add</a>
</div>

<div class="table-responsive">
<table class="table mt-2 align-middle">
  <thead><tr><th width="60"></th><th>Name</th><th>Slug</th><th width="160"></th></tr></thead>
  <tbody>
  @foreach($categories as $c)
    <tr>
      <td>
        @if($c->image_path)
          <img src="{{ asset('storage/'.$c->image_path) }}" alt="{{ $c->name }}" width="40" height="40" class="rounded" style="object-fit:cover;">
        @else
          <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width:40px;height:40px;font-size:.7rem;">—</div>
        @endif
      </td>
      <td>{{ $c->name }}</td>
      <td>{{ $c->slug }}</td>
      <td class="d-flex gap-2">
        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.categories.edit',$c) }}">Edit</a>
        <form method="POST" action="{{ route('admin.categories.destroy',$c) }}">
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
@endsection
