@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="fw-bold mb-0">{{ isset($paymentMethod) ? 'Edit' : 'Create' }} Payment Method</h3>
    <div class="text-muted">Add online and offline payment options for checkout.</div>
  </div>
</div>

<form method="POST" action="{{ isset($paymentMethod) ? route('admin.payment-methods.update', $paymentMethod) : route('admin.payment-methods.store') }}" enctype="multipart/form-data" class="card">
  @csrf
  @if(isset($paymentMethod)) @method('PUT') @endif
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label for="paymentName" class="form-label">Name</label>
      <input id="paymentName" name="name" class="form-control" value="{{ old('name', $paymentMethod->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
      <label for="accountName" class="form-label">Account Name</label>
      <input id="accountName" name="account_name" class="form-control" value="{{ old('account_name', $paymentMethod->account_name ?? '') }}">
    </div>
    <div class="col-md-6">
      <label for="accountNumber" class="form-label">Account Number</label>
      <input id="accountNumber" name="account_number" class="form-control" value="{{ old('account_number', $paymentMethod->account_number ?? '') }}">
    </div>
    <div class="col-md-6">
      <label for="bankName" class="form-label">Bank / Wallet</label>
      <input id="bankName" name="bank_name" class="form-control" value="{{ old('bank_name', $paymentMethod->bank_name ?? '') }}">
    </div>
    <div class="col-md-6">
      <label for="sortOrder" class="form-label">Sort Order</label>
      <input id="sortOrder" type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $paymentMethod->sort_order ?? 0) }}">
    </div>
    <div class="col-12">
      <label for="paymentDescription" class="form-label">Description</label>
      <textarea id="paymentDescription" name="description" class="form-control" rows="3">{{ old('description', $paymentMethod->description ?? '') }}</textarea>
    </div>
    <div class="col-12">
      <label for="paymentInstructions" class="form-label">Instructions</label>
      <textarea id="paymentInstructions" name="instructions" class="form-control" rows="3">{{ old('instructions', $paymentMethod->instructions ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
      <label for="paymentLogo" class="form-label">Logo</label>
      <input id="paymentLogo" type="file" name="logo" class="form-control" accept="image/*">
    </div>
    <div class="col-md-6">
      <label for="paymentQr" class="form-label">QR Code</label>
      <input id="paymentQr" type="file" name="qr_code" class="form-control" accept="image/*">
    </div>
    <div class="col-12">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" @checked(old('is_active', $paymentMethod->is_active ?? true))>
        <label class="form-check-label" for="isActive">Active</label>
      </div>
    </div>
    <div class="col-12">
      <button class="btn btn-dark">Save</button>
      <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>
  </div>
</form>
@endsection
