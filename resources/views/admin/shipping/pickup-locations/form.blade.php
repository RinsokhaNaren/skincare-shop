@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">{{ isset($pickupLocation) ? 'Edit' : 'Create' }} Pickup Location</h3>
    <div class="text-muted">Shown to customers at checkout when they choose a pickup delivery method.</div>
  </div>
</div>

<form method="POST" action="{{ isset($pickupLocation) ? route('admin.pickup-locations.update', $pickupLocation) : route('admin.pickup-locations.store') }}" class="card">
  @csrf
  @if(isset($pickupLocation)) @method('PUT') @endif
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label class="form-label">Branch Name</label>
      <input name="name" class="form-control" value="{{ old('name', $pickupLocation->name ?? '') }}" placeholder="e.g. Main Store — Phnom Penh" required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Province</label>
      <select name="city" class="form-select">
        <option value="">-- select province --</option>
        @foreach(config('cambodia.provinces') as $province)
          <option value="{{ $province }}" @selected(old('city', $pickupLocation->city ?? '') === $province)>{{ $province }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-12">
      <label class="form-label">Address</label>
      <input name="address" class="form-control" value="{{ old('address', $pickupLocation->address ?? '') }}" placeholder="Street, building, landmark..." required>
    </div>

    <div class="col-md-6">
      <label class="form-label">Phone</label>
      <input name="phone" class="form-control" value="{{ old('phone', $pickupLocation->phone ?? '') }}">
    </div>

    <div class="col-md-6">
      <label class="form-label">Opening Hours</label>
      <input name="opening_hours" class="form-control" value="{{ old('opening_hours', $pickupLocation->opening_hours ?? '') }}" placeholder="e.g. Mon–Sat, 8:00–18:00">
    </div>

    <div class="col-12">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" @checked(old('is_active', $pickupLocation->is_active ?? true))>
        <label class="form-check-label" for="isActive">Active</label>
      </div>
    </div>

    <div class="col-12">
      <button class="btn btn-dark">Save</button>
      <a href="{{ route('admin.pickup-locations.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </div>
</form>
@endsection
