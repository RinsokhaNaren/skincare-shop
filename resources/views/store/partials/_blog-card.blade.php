{{-- Expects $p (a BlogPost, with category loaded) --}}
<a href="{{ route('blog.show', $p->slug) }}" class="text-decoration-none text-dark">
  <div class="card h-100">
    @if($p->cover_image)
      <img src="{{ asset('storage/'.$p->cover_image) }}"
           class="card-img-top"
           style="height:220px;object-fit:cover;"
           alt="{{ $p->title }}">
    @else
      <div class="bg-light d-flex align-items-center justify-content-center"
           style="height:220px;">
        <span class="text-muted">{{ __('store.blog_no_image') }}</span>
      </div>
    @endif

    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="badge bg-primary">
          {{ $p->category->name ?? __('store.blog_general') }}
        </span>
        <span class="text-muted small">
          {{ optional($p->published_at)->format('Y-m-d') ?? $p->created_at->format('Y-m-d') }}
        </span>
      </div>

      <h5 class="fw-bold mb-2">{{ $p->title }}</h5>

      <p class="text-muted mb-0">
        {{ $p->excerpt ? \Illuminate\Support\Str::limit($p->excerpt, 110) : \Illuminate\Support\Str::limit(strip_tags($p->content), 110) }}
      </p>
    </div>

    <div class="card-footer bg-white border-0">
      <div class="d-flex justify-content-between align-items-center">
        <span class="text-muted small">
          {{ __('store.blog_by') }} {{ $p->author->name ?? 'BN Cosmetic' }}
        </span>
        <span class="text-muted small">
          👁 {{ $p->views }}
        </span>
      </div>
    </div>
  </div>
</a>
