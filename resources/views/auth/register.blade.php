@extends('layouts.auth')

@section('content')
<h2 class="auth-title">Create your account</h2>
<p class="auth-subtitle">Save your wishlist and track orders.</p>

<form method="POST" action="{{ route('register') }}">
  @csrf

  <div class="mb-3">
    <label class="form-label">Full name</label>
    <div class="input-group input-group-lg">
      <span class="input-group-text"><i class="bi bi-person"></i></span>
      <input type="text" name="name" class="form-control"
             value="{{ old('name') }}" placeholder="Your name" required autofocus>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">Email</label>
    <div class="input-group input-group-lg">
      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
      <input type="email" name="email" class="form-control"
             value="{{ old('email') }}" placeholder="you@example.com" required>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <div class="input-group input-group-lg">
      <span class="input-group-text"><i class="bi bi-lock"></i></span>
      <input type="password" name="password" id="regPassword" class="form-control" placeholder="••••••••" required>
      <button class="input-group-text" type="button" data-toggle-password="#regPassword" tabindex="-1">
        <i class="bi bi-eye"></i>
      </button>
    </div>
    <div id="pwStrengthTrack" class="pw-strength-track d-none">
      <span id="pwStrengthFill" class="pw-strength-fill"></span>
    </div>
    <span id="pwStrengthLabel" class="pw-strength-label"></span>
  </div>

  <div class="mb-3">
    <label class="form-label">Confirm password</label>
    <div class="input-group input-group-lg">
      <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
      <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" placeholder="••••••••" required>
      <button class="input-group-text" type="button" data-toggle-password="#regPasswordConfirm" tabindex="-1">
        <i class="bi bi-eye"></i>
      </button>
    </div>
  </div>

  <div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" id="agreeTerms" required>
    <label class="form-check-label small" for="agreeTerms">
      I agree to the <a href="#" class="fw-semibold">Terms &amp; Privacy Policy</a>
    </label>
  </div>

  <button class="btn btn-auth btn-lg w-100">Create account</button>
</form>
@endsection
