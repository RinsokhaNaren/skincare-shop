@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Blog Posts</h3>
    <div class="text-muted">Create and manage skincare articles</div>
  </div>

  @can('blog.create')
    <a href="{{ route('admin.blog.posts.create') }}" class="btn btn-dark">+ New Post</a>
  @endcan
</div>

<form class="card mb-3">
  <div class="card-body">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label">Search</label>
        <input name="search" class="form-control" value="{{ request('search') }}" placeholder="Search title...">
      </div>

      <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="published" @selected(request('status')==='published')>Published</option>
          <option value="draft" @selected(request('status')==='draft')>Draft</option>
        </select>
      </div>

      <div class="col-md-3 d-grid">
        <button class="btn btn-outline-dark">Filter</button>
      </div>
    </div>
  </div>
</form>

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Title</th>
            <th>Category</th>
            <th>Status</th>
            <th class="text-end">Views</th>
            <th class="text-end">Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($posts as $p)
            <tr>
              <td class="fw-semibold">
                {{ $p->title }}
                <div class="text-muted small">{{ $p->slug }}</div>
              </td>
              <td>{{ $p->category->name ?? 'General' }}</td>
              <td>
                <span class="badge {{ $p->is_published ? 'bg-success' : 'bg-secondary' }}">
                  {{ $p->is_published ? 'Published' : 'Draft' }}
                </span>
              </td>
              <td class="text-end">{{ $p->views }}</td>
              <td class="text-end text-muted">
                {{ optional($p->published_at)->format('Y-m-d') ?? $p->created_at->format('Y-m-d') }}
              </td>
              <td class="text-end">
                @can('blog.edit')
                  <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.blog.posts.edit', $p) }}">Edit</a>
                @endcan

                @can('blog.delete')
                  <form method="POST" action="{{ route('admin.blog.posts.destroy', $p) }}"
                        class="d-inline" onsubmit="return confirm('Delete this post?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                @endcan
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No posts found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $posts->links() }}
  </div>
</div>
@endsection