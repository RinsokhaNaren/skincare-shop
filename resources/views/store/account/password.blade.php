@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">{{ __('store.account_my_account') }}</h3>
<div class="soft-muted mb-4">{{ __('store.account_password_subtitle') }}</div>

<div class="row g-4">
  <div class="col-lg-3">
    @include('store.account._nav')
  </div>

  <div class="col-lg-9">
    <div class="card">
      <div class="card-body">
        <h6 class="fw-bold mb-3">{{ __('store.account_nav_password') }}</h6>

        <form method="POST" action="{{ route('account.password.update') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label">{{ __('store.account_current_password') }}</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">{{ __('store.account_new_password') }}</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">{{ __('store.account_confirm_password') }}</label>
            <input type="password" name="password_confirmation" class="form-control" required>
          </div>

          <button class="btn btn-dark">{{ __('store.account_update_password') }}</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
