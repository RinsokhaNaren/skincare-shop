@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Blog Categories</h3>
    <div class="text-muted">Organize blog posts by category</div>
  </div>

  @can('blog.create')
    <a href="{{ route('admin.blog.categories.create') }}" class="btn btn-dark">+ New Category</a>
  @endcan
</div>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Slug</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $c)
            <tr>
              <td class="fw-semibold">{{ $c->name }}</td>
              <td class="text-muted">{{ $c->slug }}</td>
              <td class="text-end">
                @can('blog.edit')
                  <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.blog.categories.edit', $c) }}">Edit</a>
                @endcan

                @can('blog.delete')
                  <form method="POST" action="{{ route('admin.blog.categories.destroy', $c) }}"
                        class="d-inline" onsubmit="return confirm('Delete this category?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                @endcan
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="text-center text-muted py-4">No categories found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $categories->links() }}
  </div>
</div>
@endsection