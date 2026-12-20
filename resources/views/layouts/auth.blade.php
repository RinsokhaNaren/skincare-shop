<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name','BN Cosmetic') }}</title>

  @vite(['resources/css/app.css','resources/js/app.js'])

  @if(app()->getLocale() === 'km')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
  @endif

  <style>
    :lang(km) { font-family: 'Kantumruy Pro', sans-serif; }
  </style>
</head>
<body>

<div class="auth-shell">

  {{-- Brand / feature panel — desktop & tablet only --}}
  <aside class="auth-aside">
    <div class="auth-grid-pattern"></div>
    <div class="auth-aside-blob auth-aside-blob-1"></div>
    <div class="auth-aside-blob auth-aside-blob-2"></div>

    <div class="auth-aside-content">
      <a href="{{ route('home') }}" class="auth-logo-link">
        <x-brand-logo />
      </a>

      <h1 class="auth-aside-title">Skincare that fits <em>your routine.</em></h1>
      <p class="auth-aside-text">Shop trusted brands, track every order, and keep your favorites saved for next time.</p>

      <ul class="auth-aside-points">
        <li><i class="bi bi-truck"></i> Fast, reliable delivery</li>
        <li><i class="bi bi-shield-check"></i> Secure checkout, every time</li>
        <li><i class="bi bi-heart"></i> Save items to your wishlist</li>
      </ul>

      <div class="auth-stat-card">
        <div class="auth-stat-avatars">
          <span style="background:#f472b6">S</span>
          <span style="background:#34d399">M</span>
          <span style="background:#fb923c">D</span>
        </div>
        <div>
          <div class="auth-stat-rating"><i class="bi bi-star-fill"></i> 4.9 <span class="fw-normal">rated</span></div>
          <div class="auth-stat-sub">By 10,000+ skincare shoppers</div>
        </div>
      </div>
    </div>
  </aside>

  {{-- Form panel --}}
  <div class="auth-form-panel">
    <a href="{{ route('home') }}" class="d-inline-flex d-lg-none mb-4 auth-logo-link">
      <x-brand-logo />
    </a>

    <div class="auth-card">
      @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </div>

    <div class="text-center mt-4">
      <a href="{{ route('home') }}" class="small auth-link-muted text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Back to store
      </a>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const input = document.querySelector(btn.dataset.togglePassword);
      const icon = btn.querySelector('i');
      const isHidden = input.type === 'password';
      input.type = isHidden ? 'text' : 'password';
      icon.classList.toggle('bi-eye', !isHidden);
      icon.classList.toggle('bi-eye-slash', isHidden);
    });
  });
});
</script>

</body>
</html>
