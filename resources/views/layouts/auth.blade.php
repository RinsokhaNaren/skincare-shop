<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name','BN Cosmetic') }}</title>

  @vite(['resources/css/app.css','resources/js/app.js'])

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

  @if(app()->getLocale() === 'km')
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
  @endif

  <style>
    :lang(km) { font-family: 'Kantumruy Pro', sans-serif; }
  </style>
</head>
<body>

<div class="auth-shell">

  {{-- Brand / editorial panel — desktop & tablet only --}}
  <aside class="auth-aside">
    <div class="auth-aside-bokeh auth-aside-bokeh-1"></div>
    <div class="auth-aside-bokeh auth-aside-bokeh-2"></div>
    <div class="auth-aside-bokeh auth-aside-bokeh-3"></div>

    <div class="auth-aside-scene">
      <span class="auth-bottle auth-bottle-1"><span class="auth-bottle-cap"></span></span>
      <span class="auth-bottle auth-bottle-2"><span class="auth-bottle-cap"></span></span>
      <span class="auth-bottle auth-bottle-3"><span class="auth-bottle-dropper"></span></span>
    </div>

    <div class="auth-aside-leaf auth-aside-leaf-1"><i class="bi bi-flower2"></i></div>
    <div class="auth-aside-vignette"></div>

    <div class="auth-aside-content">
      <a href="{{ route('home') }}" class="auth-logo-link">
        <x-brand-logo />
      </a>

      <h1 class="auth-aside-title">Skincare that fits<br>your routine.</h1>
      <p class="auth-aside-text">Shop trusted brands, track orders, and unlock personalized skincare recommendations.</p>

      <div class="auth-feature-chips">
        <span class="auth-chip"><i class="bi bi-truck"></i> Fast, reliable delivery</span>
        <span class="auth-chip"><i class="bi bi-shield-check"></i> Secure checkout</span>
        <span class="auth-chip"><i class="bi bi-heart"></i> Save items to wishlist</span>
      </div>
    </div>

    <div class="auth-rating-badge">
      <i class="bi bi-star-fill"></i> 4.9 rated by 10,000+ customers
    </div>
  </aside>

  {{-- Form panel --}}
  <div class="auth-form-panel">
    <a href="{{ route('home') }}" class="d-inline-flex d-lg-none mb-4 auth-logo-link">
      <x-brand-logo />
    </a>

    <div class="auth-card">
      <div class="auth-tabs">
        <a href="{{ route('login') }}" class="auth-tab {{ request()->routeIs('login') ? 'active' : '' }}">Sign In</a>
        <a href="{{ route('register') }}" class="auth-tab {{ request()->routeIs('register') ? 'active' : '' }}">Create Account</a>
      </div>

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

  const pwInput = document.getElementById('regPassword');
  const track = document.getElementById('pwStrengthTrack');
  const fill = document.getElementById('pwStrengthFill');
  const label = document.getElementById('pwStrengthLabel');
  if (pwInput && track && fill && label) {
    pwInput.addEventListener('input', function () {
      const v = pwInput.value;
      let score = 0;
      if (v.length >= 8) score++;
      if (/[A-Z]/.test(v)) score++;
      if (/[0-9]/.test(v)) score++;
      if (/[^A-Za-z0-9]/.test(v)) score++;

      track.classList.toggle('d-none', v.length === 0);
      const levels = [
        { pct: 25, cls: 'bg-danger', text: 'Weak' },
        { pct: 50, cls: 'bg-warning', text: 'Fair' },
        { pct: 75, cls: 'bg-info', text: 'Good' },
        { pct: 100, cls: 'bg-success', text: 'Strong' },
      ];
      const lvl = levels[Math.max(score - 1, 0)];
      fill.style.width = lvl.pct + '%';
      fill.className = 'pw-strength-fill ' + lvl.cls;
      label.textContent = lvl.text;
    });
  }
});
</script>

</body>
</html>
