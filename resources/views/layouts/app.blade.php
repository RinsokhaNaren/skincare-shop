<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ config('app.name','Cosmetic Store') }}</title>

  @vite(['resources/css/app.css','resources/js/app.js'])

  <style>
    body { display:flex; flex-direction:column; min-height:100vh; }
    main { flex:1; }
  </style>
</head>

<body class="bg-light">

@php
  $cartCount = collect(session('cart', []))->sum('qty');
@endphp

<nav class="navbar navbar-expand-lg store-navbar border-bottom sticky-top">
  <div class="container-xxl">

    {{-- Brand --}}
    <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('home') }}">
      <span>Skincare Shop</span>
    </a>

    {{-- Mobile toggle --}}
    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarMain"
      aria-controls="navbarMain"
      aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarMain">

      {{-- LEFT --}}
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link @if(request()->routeIs('products.*')) active @endif"
             href="{{ route('products.index') }}">Shop</a>
        </li>

        <li class="nav-item">
          <a class="nav-link @if(request()->routeIs('blog.*')) active @endif"
             href="{{ route('blog.index') }}">Blog</a>
        </li>
      </ul>

      {{-- RIGHT --}}
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">

        {{-- Cart always visible --}}
        <li class="nav-item">
          <a class="nav-link position-relative @if(request()->routeIs('cart.*')) active @endif"
             href="{{ route('cart.index') }}">
            Cart
            @if($cartCount > 0)
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $cartCount }}
              </span>
            @endif
          </a>
        </li>

        @auth
          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('wishlist.*')) active @endif"
               href="{{ route('wishlist.index') }}">Wishlist</a>
          </li>

          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('orders.*')) active @endif"
               href="{{ route('orders.mine') }}">My Orders</a>
          </li>

          {{-- Admin/Employee --}}
          @if(in_array(auth()->user()->role, ['admin','employee']))
            <li class="nav-item">
              <a class="nav-link @if(request()->routeIs('admin.*')) active @endif"
                 href="{{ route('admin.dashboard') }}">Admin</a>
            </li>
          @endif

          <li class="nav-item ms-lg-2">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-outline-dark btn-sm">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('login')) active @endif"
               href="{{ route('login') }}">Login</a>
          </li>

          <li class="nav-item ms-lg-2">
            <a class="btn btn-dark btn-sm @if(request()->routeIs('register')) active @endif"
               href="{{ route('register') }}">Register</a>
          </li>
        @endauth

      </ul>
    </div>
  </div>
</nav>

<main class="container-xxl py-4">

  {{-- Alerts --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show auto-dismiss" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show auto-dismiss" role="alert">
      {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
      </ul>
    </div>
  @endif

  @yield('content')
</main>

<footer class="py-4 mt-auto bg-white border-top">
  <div class="container-xxl d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
    <span>© {{ date('Y') }} <strong>Skincare Shop</strong>. All rights reserved.</span>
    <div class="d-flex gap-3">
      <span>Secure checkout</span>
      <span>Fresh stock</span>
      <span>Order tracking</span>
    </div>
  </div>
</footer>

</body>
</html>
