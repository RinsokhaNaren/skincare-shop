@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
  <div>
    <h3 class="fw-bold mb-0">Edit Banner</h3>
    <div class="text-muted">Update banner content & images</div>
  </div>
  <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.banners.index') }}">Back</a>
</div>

<form method="POST" action="{{ route('admin.banners.update', $banner) }}" enctype="multipart/form-data">
  @csrf
  @method('PUT')

  <div class="row g-4">
    {{-- LEFT --}}
    <div class="col-lg-8">
      <div class="card">
        <div class="card-body">

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Placement</label>
              <select class="form-select" name="placement" required>
                <option value="home_hero" @selected(old('placement',$banner->placement)==='home_hero')>Home Hero</option>
                <option value="top_strip" @selected(old('placement',$banner->placement)==='top_strip')>Top Strip</option>
                <option value="home_promo" @selected(old('placement',$banner->placement)==='home_promo')>Home Promo</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Sort Order</label>
              <input type="number" name="sort_order" min="0" class="form-control"
                     value="{{ old('sort_order', $banner->sort_order) }}">
            </div>

            <div class="col-md-4">
              <label class="form-label">Status</label>
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="is_active" value="1"
                       id="isActive" @checked(old('is_active', $banner->is_active))>
                <label class="form-check-label" for="isActive">Active</label>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label">Title (optional)</label>
              <input name="title" class="form-control"
                     value="{{ old('title', $banner->title) }}">
            </div>

            <div class="col-12">
              <label class="form-label">Subtitle (optional)</label>
              <input name="subtitle" class="form-control"
                     value="{{ old('subtitle', $banner->subtitle) }}">
            </div>

            <div class="col-md-4">
              <label class="form-label">Button Text (optional)</label>
              <input name="button_text" class="form-control"
                     value="{{ old('button_text', $banner->button_text) }}">
            </div>

            <div class="col-md-8">
              <label class="form-label">Button URL (optional)</label>
              <input name="button_url" class="form-control"
                     value="{{ old('button_url', $banner->button_url) }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Starts At (optional)</label>
              <input type="datetime-local" name="starts_at" class="form-control"
                     value="{{ old('starts_at', optional($banner->starts_at)->format('Y-m-d\TH:i')) }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Ends At (optional)</label>
              <input type="datetime-local" name="ends_at" class="form-control"
                     value="{{ old('ends_at', optional($banner->ends_at)->format('Y-m-d\TH:i')) }}">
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

          @if($banner->image_path)
            <img src="{{ asset('storage/'.$banner->image_path) }}" class="rounded w-100 mb-2"
                 style="max-height:180px;object-fit:cover;">
          @endif

          <input type="file" name="image" class="form-control" accept="image/*"
                 data-preview="#previewDesktop">

          <img id="previewDesktop" class="mt-3 rounded d-none w-100"
               style="max-height:180px;object-fit:cover;">
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Mobile Image (optional)</h6>

          @if($banner->image_mobile_path)
            <img src="{{ asset('storage/'.$banner->image_mobile_path) }}" class="rounded w-100 mb-2"
                 style="max-height:180px;object-fit:cover;">
          @endif

          <input type="file" name="image_mobile" class="form-control" accept="image/*"
                 data-preview="#previewMobile">

          <img id="previewMobile" class="mt-3 rounded d-none w-100"
               style="max-height:180px;object-fit:cover;">
        </div>
      </div>

      <button class="btn btn-dark w-100 mt-3">Save Changes</button>
    </div>
  </div>
</form>
@endsection