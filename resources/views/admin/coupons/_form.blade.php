@php $isEdit = isset($coupon); @endphp

<div class="row g-3">
  <div class="col-md-4">
    <label class="form-label">Code</label>
    <input name="code" class="form-control" required
      value="{{ old('code', $coupon->code ?? '') }}" placeholder="SAVE10">
  </div>

  <div class="col-md-4">
    <label class="form-label">Type</label>
    <select name="type" class="form-select" required>
      <option value="percent" @selected(old('type', $coupon->type ?? 'percent')==='percent')>Percent (%)</option>
      <option value="fixed" @selected(old('type', $coupon->type ?? '')==='fixed')>Fixed ($)</option>
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Value</label>
    <input name="value" type="number" step="0.01" min="0" class="form-control" required
      value="{{ old('value', $coupon->value ?? 0) }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Min Subtotal</label>
    <input name="min_subtotal" type="number" step="0.01" min="0" class="form-control"
      value="{{ old('min_subtotal', $coupon->min_subtotal ?? 0) }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Usage Limit (optional)</label>
    <input name="usage_limit" type="number" min="1" class="form-control"
      value="{{ old('usage_limit', $coupon->usage_limit ?? '') }}">
  </div>

  <div class="col-md-4 d-flex align-items-end">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active"
        @checked(old('is_active', $coupon->is_active ?? true))>
      <label class="form-check-label" for="active">Active</label>
    </div>
  </div>

  <div class="col-md-6">
    <label class="form-label">Starts At (optional)</label>
    <input name="starts_at" type="date" class="form-control"
      value="{{ old('starts_at', isset($coupon->starts_at) ? $coupon->starts_at->format('Y-m-d') : '') }}">
  </div>

  <div class="col-md-6">
    <label class="form-label">Expires At (optional)</label>
    <input name="expires_at" type="date" class="form-control"
      value="{{ old('expires_at', isset($coupon->expires_at) ? $coupon->expires_at->format('Y-m-d') : '') }}">
  </div>
</div>
