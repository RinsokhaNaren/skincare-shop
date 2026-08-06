<div class="row">

    <div class="col-md-6 mb-3">
        <label class="form-label">Brand Name</label>
        <input type="text"
               id="brandNameInput"
               name="name"
               class="form-control"
               value="{{ old('name', $brand->name ?? '') }}"
               required>

        @error('name')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Slug</label>
        <input type="text"
               id="brandSlugInput"
               name="slug"
               class="form-control"
               value="{{ old('slug', $brand->slug ?? '') }}"
               required>

        @error('slug')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<div class="mb-3">
    <label class="form-label">Logo</label>

    <input type="file"
           name="logo"
           class="form-control">

    @if(isset($brand) && $brand->logo)
        <img src="{{ asset('storage/'.$brand->logo) }}"
             width="100"
             class="mt-2 border rounded">
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Description</label>

    <textarea name="description"
              rows="4"
              class="form-control">{{ old('description', $brand->description ?? '') }}</textarea>
</div>

<div class="form-check mb-3">

    <input type="checkbox"
           name="is_active"
           value="1"
           class="form-check-input"
           {{ old('is_active', $brand->is_active ?? true) ? 'checked' : '' }}>

    <label class="form-check-label">
        Active
    </label>

</div>

{{-- Auto Slug Generation Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('brandNameInput');
    const slugInput = document.getElementById('brandSlugInput');

    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function() {
            // Converts to lowercase, swaps spaces/special characters for hyphens, removes trailing hyphens
            let slug = this.value
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')   // Remove all non-word chars (except spaces and hyphens)
                .replace(/[\s_]+/g, '-')    // Replace spaces and underscores with a single hyphen
                .replace(/^-+|-+$/g, '');   // Trim hyphens from outer edges

            slugInput.value = slug;
        });
    }
});
</script>

<div class="mt-4">
    <button type="submit" class="btn btn-primary">
        Save Brand
    </button>

    <a href="{{ route('admin.brands.index') }}"
       class="btn btn-secondary">
       Cancel
    </a>
</div>