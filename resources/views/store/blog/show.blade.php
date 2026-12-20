@extends('layouts.app')

@section('content')
@php
  $date = optional($post->published_at)->format('Y-m-d') ?? $post->created_at->format('Y-m-d');
  $words = str_word_count(strip_tags($post->content ?? ''));
  $minutes = max(1, (int) ceil($words / 200)); // ~200 wpm
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('blog.index') }}" class="text-decoration-none fw-semibold">
    ← {{ __('store.blog_back') }}
  </a>

  <div class="d-flex gap-2">
    <a class="btn btn-outline-dark btn-sm" href="{{ route('products.index') }}">{{ __('store.blog_shop') }}</a>
    <a class="btn btn-dark btn-sm" href="{{ route('home') }}">{{ __('store.blog_home') }}</a>
  </div>
</div>

{{-- HERO CARD --}}
<div class="card overflow-hidden mb-4">
  @if($post->cover_image)
    <div style="position:relative;">
      <img src="{{ asset('storage/'.$post->cover_image) }}"
           class="img-fluid w-100"
           style="max-height:420px;object-fit:cover;"
           alt="{{ $post->title }}">

      {{-- overlay --}}
      <div style="position:absolute; inset:0; background:linear-gradient(to top, rgba(0,0,0,.65), rgba(0,0,0,0));"></div>

      <div class="p-4 p-md-5 text-white" style="position:absolute; left:0; right:0; bottom:0;">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
          <span class="badge bg-primary">{{ $post->category->name ?? __('store.blog_general') }}</span>
          <span class="small text-white-50">{{ $date }}</span>
          <span class="small text-white-50">• 👁 {{ $post->views }}</span>
          <span class="small text-white-50">• ⏱ {{ __('store.blog_min_read', ['minutes' => $minutes]) }}</span>
        </div>

        <h1 class="fw-bold mb-1" style="max-width: 900px;">
          {{ $post->title }}
        </h1>

        <div class="text-white-50">
          {{ __('store.blog_by') }} <span class="fw-semibold text-white">{{ $post->author->name ?? 'BN Cosmetic' }}</span>
        </div>
      </div>
    </div>
  @else
    <div class="card-body p-4 p-md-5">
      <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
        <span class="badge bg-primary">{{ $post->category->name ?? __('store.blog_general') }}</span>
        <span class="small text-muted">{{ $date }}</span>
        <span class="small text-muted">• 👁 {{ $post->views }}</span>
        <span class="small text-muted">• ⏱ {{ __('store.blog_min_read', ['minutes' => $minutes]) }}</span>
      </div>

      <h1 class="fw-bold mb-2">{{ $post->title }}</h1>
      <div class="text-muted">
        {{ __('store.blog_by') }} <strong>{{ $post->author->name ?? 'BN Cosmetic' }}</strong>
      </div>
    </div>
  @endif
</div>

<div class="row g-4">
  {{-- CONTENT --}}
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body p-4 p-md-5">

        @if($post->excerpt)
          <div class="alert alert-light border mb-4">
            <div class="fw-semibold mb-1">{{ __('store.blog_summary') }}</div>
            <div class="text-muted">{{ $post->excerpt }}</div>
          </div>
        @endif

        <div class="blog-content" style="line-height:1.8; font-size: 16px;">
          {!! nl2br(e($post->content)) !!}
        </div>

      </div>
    </div>
  </div>

  {{-- SIDEBAR --}}
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-2">{{ __('store.blog_quick_actions') }}</h6>
        <div class="d-grid gap-2">
          <a class="btn btn-dark" href="{{ route('products.index') }}">{{ __('store.blog_shop_skincare') }}</a>
          <a class="btn btn-outline-dark" href="{{ route('products.index', ['in_stock' => 1]) }}">{{ __('store.blog_in_stock_only') }}</a>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h6 class="fw-bold mb-2">{{ __('store.blog_share') }}</h6>
        @php
          $url = url()->current();
        @endphp
        <div class="d-grid gap-2">
          <button class="btn btn-outline-secondary" type="button"
                  onclick="navigator.clipboard.writeText('{{ $url }}'); alert('{{ __('store.blog_link_copied') }}')">
            {{ __('store.blog_copy_link') }}
          </button>

          <a class="btn btn-outline-primary"
             target="_blank"
             href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}">
            {{ __('store.blog_share_facebook') }}
          </a>

          <a class="btn btn-outline-success"
             target="_blank"
             href="https://wa.me/?text={{ urlencode($post->title.' - '.$url) }}">
            {{ __('store.blog_share_whatsapp') }}
          </a>
        </div>

        <hr>

        <div class="small text-muted">
          <div><strong>{{ __('store.blog_category') }}:</strong> {{ $post->category->name ?? __('store.blog_general') }}</div>
          <div><strong>{{ __('store.blog_date_label') }}:</strong> {{ $date }}</div>
          <div><strong>{{ __('store.blog_views_label') }}:</strong> {{ $post->views }}</div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection