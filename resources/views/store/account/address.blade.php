@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">{{ __('store.account_my_account') }}</h3>
<div class="soft-muted mb-4">{{ __('store.account_address_subtitle') }}</div>

<div class="row g-4">
  <div class="col-lg-3">
    @include('store.account._nav')
  </div>

  <div class="col-lg-9">
    <div class="card">
      <div class="card-body">
        <h6 class="fw-bold mb-3">{{ __('store.account_nav_address') }}</h6>

        <form method="POST" action="{{ route('account.address.update') }}">
          @csrf

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">{{ __('store.checkout_full_name') }}</label>
              <input name="full_name" class="form-control" value="{{ old('full_name', $address->full_name ?? '') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">{{ __('store.checkout_phone') }}</label>
              <input name="phone" class="form-control" value="{{ old('phone', $address->phone ?? '') }}" required>
            </div>

            <div class="col-12">
              <label class="form-label">{{ __('store.checkout_address') }}</label>
              <input name="address_line" class="form-control" value="{{ old('address_line', $address->address_line ?? '') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="province">{{ __('store.checkout_province') }}</label>
              <select name="city" id="province" class="form-select">
                <option value="">Select province...</option>
                @foreach($provinces as $province)
                  <option value="{{ $province }}" {{ old('city', $address->city ?? '') === $province ? 'selected' : '' }}>
                    {{ $province }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">{{ __('store.checkout_country') }}</label>
              <input name="country" class="form-control" value="{{ old('country', $address->country ?? 'Cambodia') }}">
            </div>
          </div>

          <button class="btn btn-dark mt-3">{{ __('store.account_save') }}</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
