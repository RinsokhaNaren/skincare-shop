@extends('layouts.app')

@section('content')
<div class="container-xxl py-5">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">

      <div class="text-center mb-3">
        <div class="fs-1"></div>
        <h3 class="fw-bold mb-1">Create your account</h3>
        <div class="text-muted">Join to save wishlist & track orders</div>
      </div>

      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
              <label class="form-label">Full name</label>
              <input type="text" name="name" class="form-control form-control-lg"
                     value="{{ old('name') }}" required autofocus>
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control form-control-lg"
                     value="{{ old('email') }}" required>
            </div>

            <div class="row g-2">
              <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Confirm password</label>
                <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
              </div>
            </div>

            <button class="btn btn-dark btn-lg w-100">Create account</button>

            <div class="text-center mt-3">
              <span class="text-muted">Already have an account?</span>
              <a class="text-decoration-none fw-semibold" href="{{ route('login') }}">Login</a>
            </div>
          </form>

        </div>
      </div>

      <div class="text-center mt-3 small text-muted">
        We’ll never share your email.
      </div>

    </div>
  </div>
</div>
@endsection