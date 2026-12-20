@extends('admin.layout')

@section('content')
<h3>Edit Product</h3>

{{-- Main Product Information --}}
<div class="card mb-4">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      @include('admin.products._form', ['product' => $product, 'categories' => $categories, 'brands' => $brands])

      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-dark">Update Product</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.products.index') }}">Back</a>
      </div>
    </form>
  </div>
</div>

{{-- Gallery Images --}}
<div class="card mb-4">
  <div class="card-body">
    <h5 class="card-title">Gallery Images</h5>
    <div class="small text-muted mb-3">The cover image (above) plus any extra photos here are shown together on the product page, with thumbnails and zoom.</div>

    <form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="row g-2 mb-3">
      @csrf
      <div class="col-md-9">
        <input type="file" name="images[]" class="form-control" accept="image/*" multiple required>
      </div>
      <div class="col-md-3">
        <button class="btn btn-dark w-100">Upload</button>
      </div>
    </form>

    @if($product->image_path || $product->images->count())
      <div class="row g-3">
        @if($product->image_path)
          <div class="col-6 col-md-3 col-lg-2">
            <div class="border rounded-3 p-2 text-center h-100">
              <img src="{{ asset('storage/'.$product->image_path) }}" class="rounded mb-2" style="width:100%;aspect-ratio:1;object-fit:cover;">
              <span class="badge bg-dark">Cover</span>
            </div>
          </div>
        @endif

        @foreach($product->images as $img)
          <div class="col-6 col-md-3 col-lg-2">
            <div class="border rounded-3 p-2 text-center h-100 d-flex flex-column">
              <img src="{{ asset('storage/'.$img->path) }}" class="rounded mb-2" style="width:100%;aspect-ratio:1;object-fit:cover;">
              <div class="mt-auto d-flex flex-column gap-1">
                <form method="POST" action="{{ route('admin.products.images.cover', [$product, $img]) }}">
                  @csrf
                  <button class="btn btn-sm btn-outline-dark w-100">Set as cover</button>
                </form>
                <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $img]) }}">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Remove this image?')">Delete</button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="text-muted small">No images yet.</div>
    @endif
  </div>
</div>

{{-- 9.3 Variants Section --}}
<div class="card">
  <div class="card-body">
    <h5 class="card-title">Variants</h5>
    <hr>

    {{-- Form to Add New Variant --}}
    <form method="POST" action="{{ route('admin.products.variants.store', $product) }}" class="row g-2 mb-4">
      @csrf
      <div class="col-md-3"><input name="name" class="form-control" placeholder="e.g. 50ml" required></div>
      <div class="col-md-2"><input name="sku" class="form-control" placeholder="SKU"></div>
      <div class="col-md-2"><input name="price" type="number" step="0.01" class="form-control" placeholder="Price" required></div>
      <div class="col-md-2"><input name="stock" type="number" class="form-control" placeholder="Stock" required></div>
      <div class="col-md-2">
        <div class="form-check mt-2">
          <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
          <label class="form-check-label">Active</label>
        </div>
      </div>
      <div class="col-md-1"><button class="btn btn-dark w-100">Add</button></div>
    </form>

    {{-- Table to Manage Existing Variants --}}
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Name</th><th>SKU</th><th class="text-end">Price</th><th class="text-end">Stock</th><th class="text-center">Active</th><th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($product->variants as $v)
          <tr>
            {{-- Update Variant Form --}}
            <form method="POST" action="{{ route('admin.products.variants.update', [$product, $v]) }}">
              @csrf
              @method('PUT') {{-- Assuming update uses PUT/PATCH --}}
              <td><input name="name" class="form-control" style="min-width:110px" value="{{ $v->name }}" required></td>
              <td><input name="sku" class="form-control" style="min-width:80px" value="{{ $v->sku }}"></td>
              <td><input name="price" type="number" step="0.01" class="form-control text-end" style="min-width:70px" value="{{ $v->price }}" required></td>
              <td><input name="stock" type="number" class="form-control text-end" style="min-width:70px" value="{{ $v->stock }}" required></td>
              <td class="text-center">
                <input type="checkbox" name="is_active" value="1" {{ $v->is_active ? 'checked' : '' }}>
              </td>
              <td class="text-end">
                <div class="d-flex gap-1 justify-content-end">
                  <button class="btn btn-sm btn-outline-dark">Save</button>
            </form>

            {{-- Delete Variant Form --}}
            <form method="POST" action="{{ route('admin.products.variants.destroy', [$product, $v]) }}">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete variant?')">Delete</button>
            </form>
                </div>
              </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
