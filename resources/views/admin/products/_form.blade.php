@php
  $isEdit = isset($product);
@endphp

<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Product Name</label>
    <input name="name" class="form-control" required
           value="{{ old('name', $product->name ?? '') }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select" required>
      <option value="">-- select category --</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}"
          @selected(old('category_id', $product->category_id ?? '') == $c->id)>
          {{ $c->name }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Brand</label>
    <select name="brand_id" class="form-select">
      <option value="">-- no brand --</option>
      @foreach($brands as $brand)
        <option value="{{ $brand->id }}"
          @selected(old('brand_id', $product->brand_id ?? '') == $brand->id)>
          {{ $brand->name }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Price ($)</label>
    <input type="number" step="0.01" min="0" name="price" class="form-control" required
           value="{{ old('price', $product->price ?? 0) }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Cost ($)</label>
    <input type="number" step="0.01" min="0" name="cost" class="form-control"
           value="{{ old('cost', $product->cost ?? 0) }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Stock</label>
    <input type="number" min="0" name="stock" class="form-control" required
           value="{{ old('stock', $product->stock ?? 0) }}">
  </div>

  <div class="col-md-4 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active"
        @checked(old('is_active', $product->is_active ?? true))>
      <label class="form-check-label" for="active">Active</label>
    </div>
  </div>

  <div class="col-12">
    <label class="form-label">Description</label>
    <textarea name="description" rows="4" class="form-control"
              placeholder="Write product details...">{{ old('description', $product->description ?? '') }}</textarea>
  </div>

  <div class="col-md-6">
    <label class="form-label">Product Image (jpg/png/webp)</label>
    <input type="file" name="image" class="form-control" accept="image/*">

    @if($isEdit && $product->image_path)
      <div class="mt-2">
        <div class="small text-muted mb-1">Current image:</div>
        <img src="{{ asset('storage/'.$product->image_path) }}" class="rounded" width="160" style="object-fit:cover;">
      </div>
    @endif
  </div>
</div>
