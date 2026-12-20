<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin • {{ config('app.name','BN Cosmetic') }}</title>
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

      <a class="navbar-brand d-flex align-items-center mb-0" href="{{ route('admin.dashboard') }}">
        <x-brand-logo suffix="Admin" />
      </a>
    </div>

    <div class="d-flex align-items-center gap-2">
      @auth
        <span class="badge bg-light text-dark text-capitalize d-none d-sm-inline-block">{{ $roleName }}</span>

        <div class="dropdown" id="notifBell">
          <button class="btn btn-outline-light btn-sm position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="notifBellToggle">
            <i class="bi bi-bell"></i>
            <span class="badge rounded-pill bg-danger d-none" id="notifBadge" style="position:absolute;top:-4px;right:-4px;font-size:.6rem;">0</span>
          </button>
          <div class="dropdown-menu dropdown-menu-end p-0" style="width:340px;max-height:420px;overflow-y:auto;" id="notifDropdown">
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
              <span class="fw-semibold small">Notifications</span>
              <button type="button" class="btn btn-link btn-sm p-0" id="notifMarkAll">Mark all read</button>
            </div>
            <div id="notifList">
              <div class="text-center text-muted small py-4">Loading…</div>
            </div>
          </div>
        </div>
      @endauth

      <a class="btn btn-outline-light btn-sm" href="{{ route('home') }}">
        <i class="bi bi-shop d-sm-none"></i><i class="bi bi-shop me-1 d-none d-sm-inline"></i><span class="d-none d-sm-inline">Store</span>
      </a>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">
          <i class="bi bi-box-arrow-right d-sm-none"></i><i class="bi bi-box-arrow-right me-1 d-none d-sm-inline"></i><span class="d-none d-sm-inline">Logout</span>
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

          @php
            $operationsGroupRoutes = ['admin.suppliers','admin.staff','admin.customers','admin.warehouses','admin.purchases','admin.sales','admin.returns'];
            $operationsGroupActive = collect($operationsGroupRoutes)->contains(fn($name) => str_starts_with($r ?? '', $name));
          @endphp

          <button type="button"
                  class="nav-link sidebar-group-toggle {{ $operationsGroupActive ? 'active' : '' }}"
                  data-bs-toggle="collapse" data-bs-target="#sidebarOperationsGroup"
                  aria-expanded="{{ $operationsGroupActive ? 'true' : 'false' }}">
            <i class="bi bi-gear-wide-connected"></i> Operations
            <i class="bi bi-chevron-down sidebar-group-caret ms-auto"></i>
          </button>

          <div class="collapse {{ $operationsGroupActive ? 'show' : '' }}" id="sidebarOperationsGroup">
            <div class="sidebar-subnav">
              <a class="nav-link nav-sublink {{ $is('admin.suppliers') }}" href="{{ route('admin.suppliers.index') }}">
                <i class="bi bi-truck"></i> Suppliers
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.staff') }}" href="{{ route('admin.staff.index') }}">
                <i class="bi bi-person-badge"></i> Staff
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.customers') }}" href="{{ route('admin.customers.index') }}">
                <i class="bi bi-person-lines-fill"></i> Customers
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.warehouses') }}" href="{{ route('admin.warehouses.index') }}">
                <i class="bi bi-building"></i> Warehouses
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.purchases') }}" href="{{ route('admin.purchases.index') }}">
                <i class="bi bi-box-arrow-in-down"></i> Purchases
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.sales') }}" href="{{ route('admin.sales.index') }}">
                <i class="bi bi-receipt-cutoff"></i> Sales
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.returns') }}" href="{{ route('admin.returns.index') }}">
                <i class="bi bi-arrow-counterclockwise"></i> Returns
              </a>
            </div>
          </div>
        @endcan

        @can('orders.view')
          <a class="nav-link {{ $is('admin.orders') }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-receipt"></i> Orders
          </a>
        @endcan

        @can('products.view')
          <div class="sidebar-title mt-3">Reports</div>

          @php
            $reportsGroupRoutes = ['admin.reports.stock','admin.reports.purchases','admin.reports.sales','admin.reports.returns'];
            $reportsGroupActive = collect($reportsGroupRoutes)->contains(fn($name) => str_starts_with($r ?? '', $name));
          @endphp

          <button type="button"
                  class="nav-link sidebar-group-toggle {{ $reportsGroupActive ? 'active' : '' }}"
                  data-bs-toggle="collapse" data-bs-target="#sidebarReportsGroup"
                  aria-expanded="{{ $reportsGroupActive ? 'true' : 'false' }}">
            <i class="bi bi-bar-chart"></i> Reports
            <i class="bi bi-chevron-down sidebar-group-caret ms-auto"></i>
          </button>

          <div class="collapse {{ $reportsGroupActive ? 'show' : '' }}" id="sidebarReportsGroup">
            <div class="sidebar-subnav">
              <a class="nav-link nav-sublink {{ $is('admin.reports.stock') }}" href="{{ route('admin.reports.stock') }}">
                <i class="bi bi-graph-up-arrow"></i> Stock Report
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.reports.purchases') }}" href="{{ route('admin.reports.purchases') }}">
                <i class="bi bi-clipboard-data"></i> Purchases
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.reports.sales') }}" href="{{ route('admin.reports.sales') }}">
                <i class="bi bi-cash-stack"></i> Sales
              </a>
              <a class="nav-link nav-sublink {{ $is('admin.reports.returns') }}" href="{{ route('admin.reports.returns') }}">
                <i class="bi bi-journal-arrow-up"></i> Returns
              </a>
            </div>
          </div>
        @endcan

        @if(auth()->user()->can('blog.view') || auth()->user()->can('banners.view') || auth()->user()->can('reviews.view'))
          <div class="sidebar-title mt-3">Content</div>

          @php
            $contentGroupRoutes = ['admin.blog.','admin.banners','admin.reviews'];
            $contentGroupActive = collect($contentGroupRoutes)->contains(fn($name) => str_starts_with($r ?? '', $name));
          @endphp

          <button type="button"
                  class="nav-link sidebar-group-toggle {{ $contentGroupActive ? 'active' : '' }}"
                  data-bs-toggle="collapse" data-bs-target="#sidebarContentGroup"
                  aria-expanded="{{ $contentGroupActive ? 'true' : 'false' }}">
            <i class="bi bi-folder2-open"></i> Content
            <i class="bi bi-chevron-down sidebar-group-caret ms-auto"></i>
          </button>

          <div class="collapse {{ $contentGroupActive ? 'show' : '' }}" id="sidebarContentGroup">
            <div class="sidebar-subnav">

              @can('blog.view')
                <a class="nav-link nav-sublink {{ $is('admin.blog.posts') }}" href="{{ route('admin.blog.posts.index') }}">
                  <i class="bi bi-journal-text"></i> Blog Posts
                </a>
                <a class="nav-link nav-sublink {{ $is('admin.blog.categories') }}" href="{{ route('admin.blog.categories.index') }}">
                  <i class="bi bi-folder2"></i> Blog Categories
                </a>
              @endcan

              @can('banners.view')
                <a class="nav-link nav-sublink {{ $is('admin.banners') }}" href="{{ route('admin.banners.index') }}">
                  <i class="bi bi-images"></i> Banners
                </a>
              @endcan

              @can('reviews.view')
                <a class="nav-link nav-sublink {{ $is('admin.reviews') }}" href="{{ route('admin.reviews.index') }}">
                  <i class="bi bi-star"></i> Reviews
                </a>
              @endcan

            </div>
          </div>
        @endif

        <div class="sidebar-title mt-3">System</div>

        @php
          $settingsGroupRoutes = ['admin.coupons','admin.users','admin.roles','admin.audit','admin.settings','admin.delivery-methods','admin.pickup-locations','admin.payment-methods'];
          $settingsGroupActive = collect($settingsGroupRoutes)->contains(fn($name) => str_starts_with($r ?? '', $name));
        @endphp

        <button type="button"
                class="nav-link sidebar-group-toggle {{ $settingsGroupActive ? 'active' : '' }}"
                data-bs-toggle="collapse" data-bs-target="#sidebarSettingsGroup"
                aria-expanded="{{ $settingsGroupActive ? 'true' : 'false' }}">
          <i class="bi bi-gear"></i> Settings
          <i class="bi bi-chevron-down sidebar-group-caret ms-auto"></i>
        </button>

        <div class="collapse {{ $settingsGroupActive ? 'show' : '' }}" id="sidebarSettingsGroup">
          <div class="sidebar-subnav">

            @can('coupons.view')
              <a class="nav-link nav-sublink {{ $is('admin.coupons') }}" href="{{ route('admin.coupons.index') }}">
                <i class="bi bi-ticket-perforated"></i> Coupons
              </a>
            @endcan

            @can('users.view')
              <a class="nav-link nav-sublink {{ $is('admin.users') }}" href="{{ route('admin.users.index') }}">
                <i class="bi bi-people"></i> Users
              </a>
            @endcan

            @can('users.edit_permission')
              <a class="nav-link nav-sublink {{ $is('admin.roles') }}" href="{{ route('admin.roles.index') }}">
                <i class="bi bi-shield-lock"></i> Roles & Permissions
              </a>
            @endcan

            @can('audit.view')
              <a class="nav-link nav-sublink {{ $is('admin.audit') }}" href="{{ route('admin.audit.index') }}">
                <i class="bi bi-clipboard-data"></i> Audit Logs
              </a>
            @endcan

            <a class="nav-link nav-sublink {{ $is('admin.settings') }}" href="{{ route('admin.settings.index') }}">
              <i class="bi bi-sliders"></i> General
            </a>
            <a class="nav-link nav-sublink {{ $is('admin.delivery-methods') }}" href="{{ route('admin.delivery-methods.index') }}">
              <i class="bi bi-truck"></i> Delivery Methods
            </a>
            <a class="nav-link nav-sublink {{ $is('admin.pickup-locations') }}" href="{{ route('admin.pickup-locations.index') }}">
              <i class="bi bi-shop"></i> Pickup Locations
            </a>
            <a class="nav-link nav-sublink {{ $is('admin.payment-methods') }}" href="{{ route('admin.payment-methods.index') }}">
              <i class="bi bi-wallet2"></i> Payment Methods
            </a>

          </div>
        </div>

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

@auth
<script>
document.addEventListener('DOMContentLoaded', function () {
  const badge = document.getElementById('notifBadge');
  const list = document.getElementById('notifList');
  const dropdown = document.getElementById('notifDropdown');
  const markAllBtn = document.getElementById('notifMarkAll');
  if (!badge || !list) return;

  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

  function escapeHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  }

  function render(data) {
    const count = data.unread_count || 0;
    badge.textContent = count > 9 ? '9+' : count;
    badge.classList.toggle('d-none', count === 0);

    if (!data.notifications.length) {
      list.innerHTML = '<div class="text-center text-muted small py-4">No notifications yet.</div>';
      return;
    }

    list.innerHTML = data.notifications.map((n) => `
      <button type="button" class="notif-item d-block w-100 text-start border-0 border-bottom px-3 py-2 bg-white ${n.read ? '' : 'bg-opacity-10 bg-primary'}" data-id="${n.id}" data-order-id="${n.order_id ?? ''}" style="${n.read ? '' : 'background:#eef4ff;'}">
        <div class="d-flex justify-content-between">
          <span class="fw-semibold small">New order #${n.order_id ?? '-'}</span>
          ${n.read ? '' : '<span class="badge bg-primary" style="font-size:.55rem;">NEW</span>'}
        </div>
        <div class="small text-muted">${escapeHtml(n.customer_name)} &middot; $${Number(n.total ?? 0).toFixed(2)}</div>
        <div class="small text-muted">${escapeHtml(n.payment_method)} &middot; ${n.created_at}</div>
      </button>
    `).join('');
  }

  function fetchNotifications() {
    fetch('{{ route('admin.notifications.index') }}', { headers: { 'Accept': 'application/json' } })
      .then((r) => r.json())
      .then(render)
      .catch(() => {});
  }

  list.addEventListener('click', function (e) {
    const item = e.target.closest('[data-id]');
    if (!item) return;
    const orderId = item.dataset.orderId;
    fetch(`/admin/notifications/${item.dataset.id}/read`, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
    }).finally(() => {
      if (orderId) window.location.href = `/admin/orders/${orderId}`;
    });
  });

  markAllBtn?.addEventListener('click', function () {
    fetch('{{ route('admin.notifications.read-all') }}', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
    }).then(fetchNotifications);
  });

  dropdown?.closest('.dropdown')?.addEventListener('show.bs.dropdown', fetchNotifications);

  fetchNotifications();
  setInterval(fetchNotifications, 20000);
});
</script>
@endauth

@stack('scripts')

</body>
</html>
