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
  <div class="auth-blob auth-blob-1"></div>
  <div class="auth-blob auth-blob-2"></div>
  <div class="auth-blob auth-blob-3"></div>

  <div class="auth-center">
    <a href="{{ route('home') }}" class="d-inline-flex mb-4 auth-logo-link">
      <x-brand-logo />
    </a>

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
