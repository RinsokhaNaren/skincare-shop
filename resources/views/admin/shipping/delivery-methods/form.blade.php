@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">{{ isset($deliveryMethod) ? 'Edit' : 'Create' }} Delivery Method</h3>
    <div class="text-muted">Add courier options and shipping fees.</div>
  </div>
</div>

<form method="POST" action="{{ isset($deliveryMethod) ? route('admin.delivery-methods.update', $deliveryMethod) : route('admin.delivery-methods.store') }}" enctype="multipart/form-data" class="card">
  @csrf
  @if(isset($deliveryMethod)) @method('PUT') @endif
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="{{ old('name', $deliveryMethod->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Coverage</label>
      <input name="coverage" class="form-control" value="{{ old('coverage', $deliveryMethod->coverage ?? '') }}" placeholder="Phnom Penh, Siem Reap...">
    </div>
    <div class="col-md-6">
      <label class="form-label">Shipping Fee</label>
      <input type="number" step="0.01" name="shipping_fee" class="form-control" value="{{ old('shipping_fee', $deliveryMethod->shipping_fee ?? 0) }}">
    </div>
    <div class="col-md-6">
      <label class="form-label">Sort Order</label>
      <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $deliveryMethod->sort_order ?? 0) }}">
    </div>
    <div class="col-12">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="3">{{ old('description', $deliveryMethod->description ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label">Logo</label>
      <input type="file" name="logo" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" @checked(old('is_active', $deliveryMethod->is_active ?? true))>
        <label class="form-check-label" for="isActive">Active</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_pickup" value="1" id="isPickup" @checked(old('is_pickup', $deliveryMethod->is_pickup ?? false))>
        <label class="form-check-label" for="isPickup">This is a pickup method — customer must choose a branch at checkout</label>
      </div>
      <div class="form-text">
        Manage the list of branches customers can choose from under <a href="{{ route('admin.pickup-locations.index') }}">Pickup Locations</a>.
      </div>
    </div>
    <div class="col-12">
      <button class="btn btn-dark">Save</button>
      <a href="{{ route('admin.delivery-methods.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </div>
</form>
@endsection
