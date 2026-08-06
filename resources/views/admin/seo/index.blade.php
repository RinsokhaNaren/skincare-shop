@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">SEO Management</h3>
    <div class="text-muted">Global metadata for the storefront and product pages.</div>
  </div>
</div>

<form method="POST" action="{{ route('admin.seo.update') }}" class="card">
  @csrf
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label for="siteName" class="form-label">Site Name</label>
      <input id="siteName" name="site_name" class="form-control" value="{{ old('site_name', $setting->site_name) }}">
    </div>
    <div class="col-md-6">
      <label for="canonicalUrl" class="form-label">Canonical URL</label>
      <input id="canonicalUrl" name="canonical_url" class="form-control" value="{{ old('canonical_url', $setting->canonical_url) }}">
    </div>
    <div class="col-md-6">
      <label for="metaTitle" class="form-label">Meta Title</label>
      <input id="metaTitle" name="meta_title" class="form-control" value="{{ old('meta_title', $setting->meta_title) }}">
    </div>
    <div class="col-md-6">
      <label for="metaDescription" class="form-label">Meta Description</label>
      <textarea id="metaDescription" name="meta_description" class="form-control" rows="3">{{ old('meta_description', $setting->meta_description) }}</textarea>
    </div>
    <div class="col-md-6">
      <label for="metaKeywords" class="form-label">Meta Keywords</label>
      <input id="metaKeywords" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $setting->meta_keywords) }}">
    </div>
    <div class="col-md-6">
      <label for="ogTitle" class="form-label">Open Graph Title</label>
      <input id="ogTitle" name="og_title" class="form-control" value="{{ old('og_title', $setting->og_title) }}">
    </div>
    <div class="col-md-6">
      <label for="ogDescription" class="form-label">Open Graph Description</label>
      <textarea id="ogDescription" name="og_description" class="form-control" rows="3">{{ old('og_description', $setting->og_description) }}</textarea>
    </div>
    <div class="col-md-6">
      <label for="twitterTitle" class="form-label">Twitter Title</label>
      <input id="twitterTitle" name="twitter_title" class="form-control" value="{{ old('twitter_title', $setting->twitter_title) }}">
    </div>
    <div class="col-md-6">
      <label for="twitterDescription" class="form-label">Twitter Description</label>
      <textarea id="twitterDescription" name="twitter_description" class="form-control" rows="3">{{ old('twitter_description', $setting->twitter_description) }}</textarea>
    </div>
    <div class="col-12">
      <label for="robotsContent" class="form-label">Robots.txt Content</label>
      <textarea id="robotsContent" name="robots_content" class="form-control" rows="5">{{ old('robots_content', $setting->robots_content) }}</textarea>
    </div>
    <div class="col-12">
      <label for="schemaJson" class="form-label">JSON-LD / Schema</label>
      <textarea id="schemaJson" name="schema_json" class="form-control" rows="5">{{ old('schema_json', $setting->schema_json) }}</textarea>
    </div>
    <div class="col-12">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="sitemap_enabled" value="1" id="sitemapEnabled" @checked(old('sitemap_enabled', $setting->sitemap_enabled))>
        <label class="form-check-label" for="sitemapEnabled">Enable sitemap</label>
      </div>
    </div>
    <div class="col-12">
      <button class="btn btn-dark">Save SEO settings</button>
    </div>
  </div>
</form>
@endsection
