@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">

      <div class="text-center mb-3">
        <div class="fs-1"></div>
        <h3 class="fw-bold mb-1">Welcome back</h3>
        <div class="text-muted">Login to continue shopping</div>
      </div>

      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

          @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control form-control-lg"
                     value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control form-control-lg" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
              </div>

              @if (Route::has('password.request'))
                <a class="small text-decoration-none" href="{{ route('password.request') }}">
                  Forgot password?
                </a>
              @endif
            </div>

            <button class="btn btn-dark btn-lg w-100">Login</button>

            <div class="text-center mt-3">
              <span class="text-muted">New here?</span>
              <a class="text-decoration-none fw-semibold" href="{{ route('register') }}">Create account</a>
            </div>
          </form>

        </div>
      </div>

      <div class="text-center mt-3 small text-muted">
        By logging in, you agree to our Terms & Privacy Policy.
      </div>

    </div>
  </div>
</div>
@endsection