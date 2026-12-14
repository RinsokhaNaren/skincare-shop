@extends('admin.layout')
@section('content')
<div class="d-flex justify-content-between align-items-center">
  <h3>Categories</h3>
  <a class="btn btn-sm btn-dark" href="{{ route('admin.categories.create') }}">+ Add</a>
</div>

<table class="table mt-2">
  <thead><tr><th>Name</th><th>Slug</th><th width="160"></th></tr></thead>
  <tbody>
  @foreach($categories as $c)
    <tr>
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
{{ $categories->links() }}
@endsection
