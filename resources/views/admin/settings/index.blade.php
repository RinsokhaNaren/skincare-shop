@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">Store Settings</h3>
    <div class="text-muted">Site-wide configuration.</div>
  </div>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" class="card">
  @csrf
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label for="usdToKhrRate" class="form-label">USD &rarr; KHR Exchange Rate</label>
      <input id="usdToKhrRate" name="usd_to_khr_rate" type="number" step="0.01" min="0" class="form-control" value="{{ old('usd_to_khr_rate', $setting->usd_to_khr_rate) }}">
      <div class="form-text">Used to show Khmer Riel (&#6107;) prices alongside USD on the storefront. Update periodically to match the market rate.</div>
    </div>
    <div class="col-12">
      <button class="btn btn-dark">Save settings</button>
    </div>
  </div>
</form>
@endsection
