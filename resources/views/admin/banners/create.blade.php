@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
  <div>
    <h3 class="fw-bold mb-0">New Banner</h3>
    <div class="text-muted">Create homepage slider / promo banners</div>
  </div>
  <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.banners.index') }}">Back</a>
</div>

<form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data">
  @csrf

  <div class="row g-4">
    {{-- LEFT --}}
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Placement</label>
              <select class="form-select" name="placement" required>
                <option value="home_hero" @selected(old('placement')==='home_hero')>Home Hero</option>
                <option value="top_strip" @selected(old('placement')==='top_strip')>Top Strip</option>
                <option value="home_promo" @selected(old('placement')==='home_promo')>Home Promo</option>
              </select>
              <div class="text-muted small mt-1">Choose where this banner appears.</div>
            </div>

            <div class="col-md-4">
              <label class="form-label">Sort Order</label>
              <input type="number" name="sort_order" min="0" class="form-control"
                     value="{{ old('sort_order', 0) }}">
              <div class="text-muted small mt-1">Lower number shows first.</div>
            </div>

            <div class="col-md-4">
              <label class="form-label">Status</label>
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                       id="isActive" @checked(old('is_active', true))>
                <label class="form-check-label" for="isActive">Active</label>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label">Title (optional)</label>
              <input name="title" class="form-control" value="{{ old('title') }}"
                     placeholder="e.g. Up to 50% OFF + Free Gift">
            </div>

            <div class="col-12">
              <label class="form-label">Subtitle (optional)</label>
              <input name="subtitle" class="form-control" value="{{ old('subtitle') }}"
                     placeholder="Short supporting text…">
            </div>

            <div class="col-md-4">
              <label class="form-label">Button Text (optional)</label>
              <input name="button_text" class="form-control" value="{{ old('button_text') }}"
                     placeholder="Shop Now">
            </div>

            <div class="col-md-8">
              <label class="form-label">Button URL (optional)</label>
              <input name="button_url" class="form-control" value="{{ old('button_url') }}"
                     placeholder="https://... or /products">
              <div class="text-muted small mt-1">If empty, banner button will link to Shop.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label">Starts At (optional)</label>
              <input type="datetime-local" name="starts_at" class="form-control"
                     value="{{ old('starts_at') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Ends At (optional)</label>
              <input type="datetime-local" name="ends_at" class="form-control"
                     value="{{ old('ends_at') }}">
            </div>
          </div>

        </div>
      </div>
    </div>

    {{-- RIGHT --}}
    <div class="col-lg-4">
      <div class="card mb-3">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Desktop Image</h6>

          <input type="file" name="image" class="form-control" accept="image/*"
                 data-preview="#previewDesktop" required>

          <img id="previewDesktop" class="mt-3 rounded d-none w-100"
               style="max-height:180px;object-fit:cover;">
          <div class="text-muted small mt-2">Recommended: 1920×600</div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Mobile Image (optional)</h6>

          <input type="file" name="image_mobile" class="form-control" accept="image/*"
                 data-preview="#previewMobile">

          <img id="previewMobile" class="mt-3 rounded d-none w-100"
               style="max-height:180px;object-fit:cover;">
          <div class="text-muted small mt-2">Recommended: 900×900</div>
        </div>
      </div>

      <button class="btn btn-dark w-100 mt-3">Create Banner</button>
    </div>
  </div>
</form>
@endsection