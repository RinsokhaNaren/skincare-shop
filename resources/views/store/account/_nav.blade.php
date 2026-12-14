{{-- Shared sidebar for the My Account section --}}
<div class="card mb-3 mb-lg-0">
  <div class="card-body">
    <div class="d-flex align-items-center gap-3 mb-3">
      @if(auth()->user()->avatar_path)
        <img src="{{ asset('storage/'.auth()->user()->avatar_path) }}" alt="{{ auth()->user()->name }}"
             class="rounded-circle" style="width:56px;height:56px;object-fit:cover;">
      @else
        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
             style="width:56px;height:56px;background:var(--brand,#101418);color:#fff;font-size:1.1rem;">
          {{ auth()->user()->initials() }}
        </div>
      @endif
      <div class="text-truncate">
        <div class="fw-semibold text-truncate">{{ auth()->user()->name }}</div>
        <div class="small soft-muted text-truncate">{{ auth()->user()->email }}</div>
      </div>
    </div>

    <div class="list-group list-group-flush">
      <a href="{{ route('account.profile') }}"
         class="list-group-item list-group-item-action border-0 px-0 {{ request()->routeIs('account.profile') ? 'fw-semibold text-dark' : 'text-muted' }}">
        <i class="bi bi-person me-2"></i>{{ __('store.account_nav_profile') }}
      </a>
      <a href="{{ route('account.address') }}"
         class="list-group-item list-group-item-action border-0 px-0 {{ request()->routeIs('account.address') ? 'fw-semibold text-dark' : 'text-muted' }}">
        <i class="bi bi-geo-alt me-2"></i>{{ __('store.account_nav_address') }}
      </a>
      <a href="{{ route('account.password') }}"
         class="list-group-item list-group-item-action border-0 px-0 {{ request()->routeIs('account.password') ? 'fw-semibold text-dark' : 'text-muted' }}">
        <i class="bi bi-shield-lock me-2"></i>{{ __('store.account_nav_password') }}
      </a>
      <a href="{{ route('orders.mine') }}" class="list-group-item list-group-item-action border-0 px-0 text-muted">
        <i class="bi bi-receipt me-2"></i>{{ __('store.nav_my_orders') }}
      </a>
      <a href="{{ route('wishlist.index') }}" class="list-group-item list-group-item-action border-0 px-0 text-muted">
        <i class="bi bi-heart me-2"></i>{{ __('store.nav_wishlist') }}
      </a>
    </div>
  </div>
</div>
