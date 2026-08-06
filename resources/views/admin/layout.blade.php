<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin • {{ config('app.name','Skincare Shop') }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])

  {{-- ✅ prevents white flash on navigation --}}
  <style>body{background:#f6f7fb;}</style>
</head>

<body class="admin-shell">

@php
  $roleName = auth()->check() ? (auth()->user()->getRoleNames()->first() ?? 'user') : 'guest';
  $r = request()->route()?->getName();
  $is = fn($name) => str_starts_with($r ?? '', $name) ? 'active' : '';
@endphp

<nav class="navbar navbar-dark admin-topbar sticky-top">
  <div class="container-fluid px-3">
    <div class="d-flex align-items-center gap-2">
      {{-- Mobile sidebar toggle --}}
      <button class="btn btn-outline-light btn-sm d-lg-none" id="sidebarToggle" type="button">
        <i class="bi bi-list"></i>
      </button>

      <a class="navbar-brand fw-semibold d-flex align-items-center gap-2 mb-0" href="{{ route('admin.dashboard') }}">
        <span>COSMETIC Admin Panel</span>
      </a>
    </div>

    <div class="d-flex align-items-center gap-2">
      @auth
        <span class="badge bg-light text-dark text-capitalize">{{ $roleName }}</span>
      @endauth

      <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">
        <i class="bi bi-shop me-1"></i> Store
      </a>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">
          <i class="bi bi-box-arrow-right me-1"></i> Logout
        </button>
      </form>
    </div>
  </div>
</nav>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="container-fluid">
  {{-- ✅ Remove Bootstrap column sizing for sidebar to prevent flicker.
      Sidebar width is controlled by CSS (stable).
  --}}
  <div class="d-flex">

    {{-- SIDEBAR --}}
    <aside class="sidebar p-3" id="sidebar" style="width:280px;">
      <div class="sidebar-title mb-2">Navigation</div>

      <div class="d-grid gap-2">

        @can('dashboard.view')
          <a class="nav-link {{ $is('admin.dashboard') }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
          </a>
        @endcan

        <div class="sidebar-title mt-3">Shop</div>

        @can('categories.view')
          <a class="nav-link {{ $is('admin.categories') }}" href="{{ route('admin.categories.index') }}">
            <i class="bi bi-tags"></i> Categories
          </a>
        @endcan

        {{-- Added Brand Menu Right Under Categories --}}
        <a class="nav-link {{ $is('admin.brands') }}" href="{{ route('admin.brands.index') }}">
            <i class="bi bi-award"></i> Brands
        </a>

        @can('products.view')
          <a class="nav-link {{ $is('admin.products') }}" href="{{ route('admin.products.index') }}">
            <i class="bi bi-box-seam"></i> Products
          </a>
        @endcan

        @can('products.edit')
          <div class="sidebar-title mt-3">Operations</div>

          <a class="nav-link {{ $is('admin.suppliers') }}" href="{{ route('admin.suppliers.index') }}">
            <i class="bi bi-truck"></i> Suppliers
          </a>
          <a class="nav-link {{ $is('admin.staff') }}" href="{{ route('admin.staff.index') }}">
            <i class="bi bi-person-badge"></i> Staff
          </a>
          <a class="nav-link {{ $is('admin.customers') }}" href="{{ route('admin.customers.index') }}">
            <i class="bi bi-person-lines-fill"></i> Customers
          </a>
          <a class="nav-link {{ $is('admin.warehouses') }}" href="{{ route('admin.warehouses.index') }}">
            <i class="bi bi-building"></i> Warehouses
          </a>
          <a class="nav-link {{ $is('admin.purchases') }}" href="{{ route('admin.purchases.index') }}">
            <i class="bi bi-box-arrow-in-down"></i> Purchases
          </a>
          <a class="nav-link {{ $is('admin.sales') }}" href="{{ route('admin.sales.index') }}">
            <i class="bi bi-receipt-cutoff"></i> Sales
          </a>
          <a class="nav-link {{ $is('admin.returns') }}" href="{{ route('admin.returns.index') }}">
            <i class="bi bi-arrow-counterclockwise"></i> Returns
          </a>
        @endcan

        @can('orders.view')
          <a class="nav-link {{ $is('admin.orders') }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-receipt"></i> Orders
          </a>
        @endcan

        @can('products.view')
          <div class="sidebar-title mt-3">Reports</div>
          <a class="nav-link {{ $is('admin.reports.stock') }}" href="{{ route('admin.reports.stock') }}">
            <i class="bi bi-graph-up-arrow"></i> Stock Report
          </a>
          <a class="nav-link {{ $is('admin.reports.purchases') }}" href="{{ route('admin.reports.purchases') }}">
            <i class="bi bi-clipboard-data"></i> Purchases
          </a>
          <a class="nav-link {{ $is('admin.reports.sales') }}" href="{{ route('admin.reports.sales') }}">
            <i class="bi bi-cash-stack"></i> Sales
          </a>
          <a class="nav-link {{ $is('admin.reports.returns') }}" href="{{ route('admin.reports.returns') }}">
            <i class="bi bi-journal-arrow-up"></i> Returns
          </a>
        @endcan

        <div class="sidebar-title mt-3">Content</div>

        @can('blog.view')
          <a class="nav-link {{ $is('admin.blog.posts') }}" href="{{ route('admin.blog.posts.index') }}">
            <i class="bi bi-journal-text"></i> Blog Posts
          </a>
          <a class="nav-link {{ $is('admin.blog.categories') }}" href="{{ route('admin.blog.categories.index') }}">
            <i class="bi bi-folder2-open"></i> Blog Categories
          </a>
        @endcan

        @can('banners.view')
          <a class="nav-link {{ $is('admin.banners') }}" href="{{ route('admin.banners.index') }}">
            <i class="bi bi-images"></i> Banners
          </a>
        @endcan

        @can('reviews.view')
          <a class="nav-link {{ $is('admin.reviews') }}" href="{{ route('admin.reviews.index') }}">
            <i class="bi bi-star"></i> Reviews
          </a>
        @endcan

        <div class="sidebar-title mt-3">System</div>

        @can('coupons.view')
          <a class="nav-link {{ $is('admin.coupons') }}" href="{{ route('admin.coupons.index') }}">
            <i class="bi bi-ticket-perforated"></i> Coupons
          </a>
        @endcan

        @can('users.view')
          <a class="nav-link {{ $is('admin.users') }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people"></i> Users
          </a>
        @endcan

        @can('users.edit_permission')
          <a class="nav-link {{ $is('admin.roles') }}" href="{{ route('admin.roles.index') }}">
            <i class="bi bi-shield-lock"></i> Roles & Permissions
          </a>
        @endcan

        <a class="nav-link {{ $is('admin.seo') }}" href="{{ route('admin.seo.index') }}">
          <i class="bi bi-search"></i> SEO
        </a>
        <a class="nav-link {{ $is('admin.delivery-methods') }}" href="{{ route('admin.delivery-methods.index') }}">
          <i class="bi bi-truck"></i> Delivery Methods
        </a>
        <a class="nav-link {{ $is('admin.payment-methods') }}" href="{{ route('admin.payment-methods.index') }}">
          <i class="bi bi-wallet2"></i> Payment Methods
        </a>

        @can('audit.view')
          <a class="nav-link {{ $is('admin.audit') }}" href="{{ route('admin.audit.index') }}">
            <i class="bi bi-clipboard-data"></i> Audit Logs
          </a>
        @endcan

      </div>
    </aside>

    {{-- CONTENT --}}
    <main class="admin-main flex-grow-1 p-3 p-md-4">

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const sidebar = document.getElementById('sidebar');
  const btn = document.getElementById('sidebarToggle');
  const backdrop = document.getElementById('sidebarBackdrop');

  function openSidebar(){
    sidebar.classList.add('show');
    backdrop.classList.add('show');
  }
  function closeSidebar(){
    sidebar.classList.remove('show');
    backdrop.classList.remove('show');
  }

  if(btn){
    btn.addEventListener('click', () => {
      sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
    });
  }
  if(backdrop){
    backdrop.addEventListener('click', closeSidebar);
  }
});
</script>

</body>
</html>
