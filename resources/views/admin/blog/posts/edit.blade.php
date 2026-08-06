@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Edit Blog Post</h3>

<form method="POST" action="{{ route('admin.blog.posts.update', $post) }}" enctype="multipart/form-data" class="card">
  @csrf
  @method('PUT')

  <div class="card-body">
    <div class="row g-3">
      <div class="col-md-8">
        <label class="form-label">Title</label>
        <input name="title" class="form-control" value="{{ old('title',$post->title) }}" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Category</label>
        <select name="blog_category_id" class="form-select">
          <option value="">General</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('blog_category_id',$post->blog_category_id)==$c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-12">
        <label class="form-label">Excerpt</label>
        <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt',$post->excerpt) }}</textarea>
      </div>

      <div class="col-12">
        <label class="form-label">Content</label>
        <textarea name="content" class="form-control" rows="10" required>{{ old('content',$post->content) }}</textarea>
      </div>

      <div class="col-md-6">
        <label class="form-label">Cover Image</label>
        <input type="file" name="cover_image" class="form-control" accept="image/*">

        @if($post->cover_image)
          <div class="mt-2">
            <div class="text-muted small">Current:</div>
            <img src="{{ asset('storage/'.$post->cover_image) }}" width="200" class="rounded">
          </div>
        @endif
      </div>

      <div class="col-md-3">
        <label class="form-label">Publish?</label>
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub"
                 @checked(old('is_published',$post->is_published))>
          <label class="form-check-label" for="pub">Yes</label>
        </div>
      </div>

      <div class="col-md-3">
        <label class="form-label">Publish Date</label>
        <input type="datetime-local" name="published_at" class="form-control"
               value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}">
      </div>
    </div>
  </div>

  <div class="card-footer bg-white d-flex justify-content-end gap-2">
    <a href="{{ route('admin.blog.posts.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button class="btn btn-dark">Save</button>
  </div>
</form>
@endsection