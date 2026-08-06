@extends('layouts.app')

@section('content')
<h3>Shipping Address</h3>

<form method="POST" action="{{ route('account.address.update') }}" class="card p-3">
  @csrf

  <div class="mb-2">
    <label class="form-label">Full Name</label>
    <input name="full_name" class="form-control" value="{{ old('full_name', $address->full_name ?? '') }}" required>
  </div>

  <div class="mb-2">
    <label class="form-label">Phone</label>
    <input name="phone" class="form-control" value="{{ old('phone', $address->phone ?? '') }}" required>
  </div>

  <div class="mb-2">
    <label class="form-label">Address</label>
    <input name="address_line" class="form-control" value="{{ old('address_line', $address->address_line ?? '') }}" required>
  </div>

  <div class="mb-2">
    <label class="form-label">City</label>
    <input name="city" class="form-control" value="{{ old('city', $address->city ?? '') }}">
  </div>

  <div class="mb-3">
    <label class="form-label">Country</label>
    <input name="country" class="form-control" value="{{ old('country', $address->country ?? 'Cambodia') }}">
  </div>

  <button class="btn btn-dark">Save Address</button>
</form>
@endsection