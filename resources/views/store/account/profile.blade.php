@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">{{ __('store.account_my_account') }}</h3>
<div class="soft-muted mb-4">{{ __('store.account_profile_subtitle') }}</div>

<div class="row g-4">
  <div class="col-lg-3">
    @include('store.account._nav')
  </div>

  <div class="col-lg-9">
    {{-- Account overview stats --}}
    <div class="row g-3 mb-3">
      <div class="col-6 col-md-4">
        <div class="card h-100">
          <div class="card-body text-center">
            <div class="fs-4 fw-bold">{{ $ordersCount }}</div>
            <div class="small soft-muted">{{ __('store.nav_my_orders') }}</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <div class="card h-100">
          <div class="card-body text-center">
            <div class="fs-4 fw-bold">{{ $wishlistCount }}</div>
            <div class="small soft-muted">{{ __('store.nav_wishlist') }}</div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card h-100">
          <div class="card-body text-center">
            <div class="fs-6 fw-semibold">{{ auth()->user()->created_at->format('M Y') }}</div>
            <div class="small soft-muted">{{ __('store.account_member_since') }}</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Profile photo --}}
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">{{ __('store.account_profile_photo') }}</h6>

        <div class="d-flex align-items-center gap-3">
          @if(auth()->user()->avatar_path)
            <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}" alt="{{ auth()->user()->name }}"
                 class="rounded-circle" style="width:80px;height:80px;object-fit:cover;">
          @else
            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                 style="width:80px;height:80px;background:var(--brand,#101418);color:#fff;font-size:1.4rem;">
              {{ auth()->user()->initials() }}
            </div>
          @endif

          <form method="POST" action="{{ route('account.profile.update') }}" enctype="multipart/form-data" class="d-flex align-items-center gap-2 flex-wrap">
            @csrf
            <input type="hidden" name="name" value="{{ auth()->user()->name }}">
            <input type="file" name="avatar" accept="image/*" class="form-control form-control-sm" style="max-width:220px;">
            <button class="btn btn-outline-dark btn-sm">{{ __('store.account_upload_photo') }}</button>
          </form>

          @if(auth()->user()->avatar_path)
            <form method="POST" action="{{ route('account.profile.avatar.remove') }}">
              @csrf @method('DELETE')
              <button class="btn btn-outline-danger btn-sm">{{ __('store.account_remove_photo') }}</button>
            </form>
          @endif
        </div>
      </div>
    </div>

    {{-- Basic info --}}
    <div class="card">
      <div class="card-body">
        <h6 class="fw-bold mb-3">{{ __('store.account_basic_info') }}</h6>

        <form method="POST" action="{{ route('account.profile.update') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label">{{ __('store.contact_name') }}</label>
            <input class="form-control" name="name" value="{{ old('name', auth()->user()->name) }}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">{{ __('store.contact_email') }}</label>
            <input class="form-control" value="{{ auth()->user()->email }}" disabled>
            <div class="form-text">{{ __('store.account_email_locked') }}</div>
          </div>

          <button class="btn btn-dark">{{ __('store.account_save') }}</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
