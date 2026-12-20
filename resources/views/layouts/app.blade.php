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
    body { display:flex; flex-direction:column; min-height:100vh; }
    main { flex:1; }
    :lang(km) { font-family: 'Kantumruy Pro', sans-serif; }
  </style>
</head>

<body class="bg-light">

@php
  $cartCount = collect(session('cart', []))->sum('qty');
@endphp

<nav class="navbar navbar-expand-lg store-navbar border-bottom sticky-top">
  <div class="container-xxl">

    {{-- Brand --}}
    <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
      <x-brand-logo />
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
      <ul class="navbar-nav main-nav me-auto mb-3 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link @if(request()->routeIs('products.*')) active @endif"
             href="{{ route('products.index') }}">{{ __('store.nav_shop') }}</a>
        </li>

        <li class="nav-item">
          <a class="nav-link @if(request()->routeIs('blog.*')) active @endif"
             href="{{ route('blog.index') }}">{{ __('store.nav_blog') }}</a>
        </li>

        <li class="nav-item">
          <a class="nav-link @if(request()->routeIs('contact.*')) active @endif"
             href="{{ route('contact.show') }}">{{ __('store.nav_contact') }}</a>
        </li>
      </ul>

      {{-- SEARCH --}}
      <form method="GET" action="{{ route('products.index') }}" class="navbar-search mx-lg-3 my-2 my-lg-0">
        <i class="bi bi-search navbar-search-icon"></i>
        <input type="search" name="search" class="form-control" aria-label="{{ __('store.nav_search_placeholder') }}" placeholder="{{ __('store.nav_search_placeholder') }}" value="{{ request('search') }}">
      </form>

      {{-- RIGHT --}}
      <ul class="navbar-nav ms-auto mb-0 align-items-lg-center gap-2 gap-lg-3">

        {{-- Language switcher --}}
        <li class="nav-item">
          <div class="lang-switch">
            <a class="{{ app()->getLocale()==='en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">EN</a>
            <a class="{{ app()->getLocale()==='km' ? 'active' : '' }}" href="{{ route('lang.switch', 'km') }}">KM</a>
          </div>
        </li>

        <li class="nav-item d-none d-lg-block"><span class="nav-divider"></span></li>

        {{-- Cart always visible --}}
        <li class="nav-item">
          <a class="nav-icon-link position-relative @if(request()->routeIs('cart.*')) active @endif"
             href="{{ route('cart.index') }}" title="{{ __('store.nav_cart') }}">
            <i class="bi bi-bag"></i>
            <span class="d-lg-none ms-2">{{ __('store.nav_cart') }}</span>
            @if($cartCount > 0)
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge">
                {{ $cartCount }}
              </span>
            @endif
          </a>
        </li>

        @auth
          {{-- Admin/Employee --}}
          @if(in_array(auth()->user()->role, ['admin','employee']))
            <li class="nav-item">
              <a class="nav-link @if(request()->routeIs('admin.*')) active @endif"
                 href="{{ route('admin.dashboard') }}">{{ __('store.nav_admin') }}</a>
            </li>
          @endif

          {{-- Account dropdown --}}
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 @if(request()->routeIs('account.*','orders.*','wishlist.*')) active @endif"
               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              @if(auth()->user()->avatar_path)
                <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}" alt="{{ auth()->user()->name }}"
                     class="rounded-circle" style="width:28px;height:28px;object-fit:cover;">
              @else
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold"
                      style="width:28px;height:28px;background:var(--brand,#101418);color:#fff;font-size:.7rem;">
                  {{ auth()->user()->initials() }}
                </span>
              @endif
              <span class="d-none d-xl-inline">{{ auth()->user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('account.profile') }}"><i class="bi bi-person me-2"></i>{{ __('store.account_nav_profile') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('orders.mine') }}"><i class="bi bi-receipt me-2"></i>{{ __('store.nav_my_orders') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('wishlist.index') }}"><i class="bi bi-heart me-2"></i>{{ __('store.nav_wishlist') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('account.address') }}"><i class="bi bi-geo-alt me-2"></i>{{ __('store.account_nav_address') }}</a></li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item">{{ __('store.nav_logout') }}</button>
                </form>
              </li>
            </ul>
          </li>
        @else
          <li class="nav-item">
            <a class="nav-link @if(request()->routeIs('login')) active @endif"
               href="{{ route('login') }}">{{ __('store.nav_login') }}</a>
          </li>

          <li class="nav-item">
            <a class="btn btn-dark btn-sm px-3 @if(request()->routeIs('register')) active @endif"
               href="{{ route('register') }}">{{ __('store.nav_register') }}</a>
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

<footer class="site-footer mt-auto bg-white border-top">
  <div class="container-xxl py-5">
    <div class="row g-4">

      {{-- Brand --}}
      <div class="col-6 col-lg-4">
        <div class="mb-2"><x-brand-logo /></div>
        <p class="small soft-muted mb-3" style="max-width:320px;">{{ __('store.footer_tagline') }}</p>
        <div class="d-flex gap-3 small soft-muted flex-wrap">
          <span><i class="bi bi-shield-check me-1"></i>{{ __('store.footer_secure_checkout') }}</span>
          <span><i class="bi bi-box-seam me-1"></i>{{ __('store.footer_fresh_stock') }}</span>
          <span><i class="bi bi-truck me-1"></i>{{ __('store.footer_order_tracking') }}</span>
        </div>
      </div>

      {{-- Quick Links --}}
      <div class="col-6 col-lg-2">
        <div class="fw-semibold small text-uppercase soft-muted mb-2">{{ __('store.footer_quick_links') }}</div>
        <ul class="list-unstyled d-grid gap-1 small">
          <li><a href="{{ route('home') }}" class="text-decoration-none text-dark">{{ __('store.footer_home') }}</a></li>
          <li><a href="{{ route('products.index') }}" class="text-decoration-none text-dark">{{ __('store.footer_shop') }}</a></li>
          <li><a href="{{ route('blog.index') }}" class="text-decoration-none text-dark">{{ __('store.footer_blog') }}</a></li>
          <li><a href="{{ route('contact.show') }}" class="text-decoration-none text-dark">{{ __('store.footer_contact') }}</a></li>
        </ul>
      </div>

      {{-- Customer Service --}}
      <div class="col-6 col-lg-3">
        <div class="fw-semibold small text-uppercase soft-muted mb-2">{{ __('store.footer_customer_service') }}</div>
        <ul class="list-unstyled d-grid gap-1 small">
          @auth
            <li><a href="{{ route('orders.mine') }}" class="text-decoration-none text-dark">{{ __('store.footer_my_orders') }}</a></li>
            <li><a href="{{ route('wishlist.index') }}" class="text-decoration-none text-dark">{{ __('store.footer_wishlist') }}</a></li>
            <li><a href="{{ route('account.profile') }}" class="text-decoration-none text-dark">{{ __('store.footer_my_account') }}</a></li>
          @else
            <li><a href="{{ route('login') }}" class="text-decoration-none text-dark">{{ __('store.footer_login') }}</a></li>
          @endauth
          <li><a href="{{ route('contact.show') }}" class="text-decoration-none text-dark">{{ __('store.footer_contact') }}</a></li>
        </ul>
      </div>

      {{-- Contact info --}}
      <div class="col-6 col-lg-3">
        <div class="fw-semibold small text-uppercase soft-muted mb-2">{{ __('store.footer_contact_us') }}</div>
        <ul class="list-unstyled d-grid gap-1 small">
          <li><i class="bi bi-envelope me-1 soft-muted"></i><a href="mailto:{{ config('store.contact_email') }}" class="text-decoration-none text-dark">{{ config('store.contact_email') }}</a></li>
          <li><i class="bi bi-telephone me-1 soft-muted"></i><a href="tel:{{ config('store.contact_phone') }}" class="text-decoration-none text-dark">{{ config('store.contact_phone') }}</a></li>
          <li class="mt-1"><a href="{{ route('contact.show') }}" class="text-decoration-none">{{ __('store.footer_view_locations') }} &rarr;</a></li>
        </ul>
      </div>

    </div>
  </div>

  <div class="border-top py-3">
    <div class="container-xxl d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
      <span>© {{ date('Y') }} <strong>BN Cosmetic</strong>. {{ __('store.footer_rights') }}</span>
      <div class="d-flex gap-2">
        <a href="{{ route('lang.switch', 'en') }}" class="text-decoration-none {{ app()->getLocale()==='en' ? 'fw-bold text-dark' : 'text-muted' }}">EN</a>
        <span>/</span>
        <a href="{{ route('lang.switch', 'km') }}" class="text-decoration-none {{ app()->getLocale()==='km' ? 'fw-bold text-dark' : 'text-muted' }}">KM</a>
      </div>
    </div>
  </div>
</footer>

@stack('scripts')

</body>
</html>
