@extends('layouts.auth')

@section('content')
<h2 class="auth-title">Welcome back</h2>
<p class="auth-subtitle">Login to continue your skincare routine.</p>

<form method="POST" action="{{ route('login') }}">
  @csrf

  <div class="mb-3">
    <label class="form-label">Email</label>
    <div class="input-group input-group-lg">
      <span class="input-group-text"><i class="bi bi-envelope"></i></span>
      <input type="email" name="email" class="form-control"
             value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
    </div>
  </div>

  <div class="mb-3">
    <div class="d-flex justify-content-between align-items-center">
      <label class="form-label">Password</label>
      @if (Route::has('password.request'))
        <a class="small text-decoration-none" href="{{ route('password.request') }}">Forgot password?</a>
      @endif
    </div>
    <div class="input-group input-group-lg">
      <span class="input-group-text"><i class="bi bi-lock"></i></span>
      <input type="password" name="password" id="loginPassword" class="form-control" placeholder="••••••••" required>
      <button class="input-group-text" type="button" data-toggle-password="#loginPassword" tabindex="-1">
        <i class="bi bi-eye"></i>
      </button>
    </div>
  </div>

  <div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" name="remember" id="remember">
    <label class="form-check-label small" for="remember">Remember me</label>
  </div>

  <button class="btn btn-auth btn-lg w-100">Login</button>

  <div class="text-center mt-4">
    <span class="text-muted small">New here?</span>
    <a class="text-decoration-none fw-semibold small" href="{{ route('register') }}">Create an account</a>
  </div>
</form>
@endsection
