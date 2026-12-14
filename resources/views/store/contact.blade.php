@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">{{ __('store.contact_title') }}</h3>
<div class="soft-muted mb-4">{{ __('store.contact_subtitle') }}</div>

<div class="row g-4">
  {{-- LEFT: Contact form --}}
  <div class="col-lg-7">
    <div class="card">
      <div class="card-body">
        <h6 class="fw-bold mb-3">{{ __('store.contact_form_title') }}</h6>

        <form method="POST" action="{{ route('contact.send') }}">
          @csrf

          {{-- Honeypot — hidden from real users, bots tend to fill every field --}}
          <input type="text" name="company" value="" class="d-none" tabindex="-1" autocomplete="off">

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">{{ __('store.contact_name') }}</label>
              <input name="name" class="form-control" value="{{ old('name', auth()->user()->name ?? '') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">{{ __('store.contact_email') }}</label>
              <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
            </div>

            <div class="col-12">
              <label class="form-label">{{ __('store.contact_subject') }}</label>
              <input name="subject" class="form-control" value="{{ old('subject') }}" required>
            </div>

            <div class="col-12">
              <label class="form-label">{{ __('store.contact_message') }}</label>
              <textarea name="message" rows="6" class="form-control" required>{{ old('message') }}</textarea>
            </div>

            <div class="col-12">
              <button class="btn btn-dark">{{ __('store.contact_send') }}</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- RIGHT: Contact info + store locations --}}
  <div class="col-lg-5">
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="fw-bold mb-3">{{ __('store.contact_info_title') }}</h6>

        <div class="d-flex align-items-start gap-2 mb-2">
          <i class="bi bi-envelope soft-muted mt-1"></i>
          <a href="mailto:{{ config('store.contact_email') }}" class="text-decoration-none">{{ config('store.contact_email') }}</a>
        </div>

        <div class="d-flex align-items-start gap-2 mb-2">
          <i class="bi bi-telephone soft-muted mt-1"></i>
          <a href="tel:{{ config('store.contact_phone') }}" class="text-decoration-none">{{ config('store.contact_phone') }}</a>
        </div>

        <div class="d-flex align-items-start gap-2">
          <i class="bi bi-clock soft-muted mt-1"></i>
          <span>{{ config('store.support_hours') }}</span>
        </div>
      </div>
    </div>

    @if($locations->count())
      <div class="card">
        <div class="card-body">
          <h6 class="fw-bold mb-3">{{ __('store.contact_our_stores') }}</h6>

          <div class="d-grid gap-3">
            @foreach($locations as $loc)
              <div class="border rounded p-3">
                <div class="fw-semibold">{{ $loc->name }}</div>
                <div class="small soft-muted">{{ $loc->address }}@if($loc->city), {{ $loc->city }}@endif</div>
                @if($loc->phone)
                  <div class="small soft-muted"><i class="bi bi-telephone me-1"></i>{{ $loc->phone }}</div>
                @endif
                @if($loc->opening_hours)
                  <div class="small soft-muted"><i class="bi bi-clock me-1"></i>{{ $loc->opening_hours }}</div>
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection
