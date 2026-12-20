@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">{{ __('store.checkout_title') }}</h3>
<div class="soft-muted mb-3">{{ __('store.checkout_subtitle') }}</div>

@php
  $subtotal = $subtotal ?? 0;

  $coupon = session('coupon');
  $discount = $coupon['discount'] ?? 0;

  $total = max(0, ($subtotal - $discount) + $shipping);
@endphp

<div class="row g-4">

  {{-- LEFT --}}
  <div class="col-lg-7">

    {{-- COUPON (separate form) --}}
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <h6 class="fw-bold mb-0">Coupon</h6>
          @if($coupon)
            <span class="badge bg-success">Applied</span>
          @endif
        </div>

        <hr>

        @if(!$coupon)
          <form method="POST" action="{{ route('coupon.apply') }}" class="d-flex gap-2">
            @csrf
            <input name="code" class="form-control" placeholder="Enter coupon code (e.g. SAVE10)">
            <button type="submit" class="btn btn-outline-dark">Apply</button>
          </form>
          <div class="small text-muted mt-2">Discount will be shown in the summary.</div>
        @else
          <div class="alert alert-success d-flex justify-content-between align-items-center mb-0">
            <div>
              <strong>{{ $coupon['code'] }}</strong>
              <span class="text-muted">applied</span>
            </div>
            <form method="POST" action="{{ route('coupon.remove') }}">
              @csrf
              <button type="submit" class="btn btn-sm btn-outline-dark">Remove</button>
            </form>
          </div>
        @endif
      </div>
    </div>

    {{-- MAIN CHECKOUT FORM --}}
    <form method="POST" action="{{ route('checkout.place') }}" enctype="multipart/form-data" id="checkout-form">
      @csrf

      <div class="card mb-3">
        <div class="card-body">
          <h6 class="fw-bold mb-3">{{ __('store.checkout_delivery_info') }}</h6>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">{{ __('store.checkout_full_name') }}</label>
              <input name="full_name" class="form-control"
                     value="{{ old('full_name', $address->full_name ?? '') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">{{ __('store.checkout_phone') }}</label>
              <input name="phone" class="form-control"
                     value="{{ old('phone', $address->phone ?? '') }}" required>
            </div>

            <div class="col-12">
              <div class="d-flex justify-content-between align-items-center">
                <label class="form-label mb-0" for="address_line">{{ __('store.checkout_address') }}</label>
                <button type="button" id="use-my-location" class="btn btn-sm btn-outline-dark">
                  <i class="bi bi-geo-alt me-1"></i>Use my current location
                </button>
              </div>
              <input name="address_line" id="address_line" class="form-control mt-2"
                     value="{{ old('address_line', $address->address_line ?? '') }}" required>
              <div class="small mt-1" id="location-status"></div>
            </div>

            <div class="col-md-6">
              <label class="form-label" for="province">{{ __('store.checkout_province') }}</label>
              <select name="city" id="province" class="form-select">
                <option value="">Select province...</option>
                @foreach($provinces as $province)
                  <option value="{{ $province }}" {{ old('city', $address->city ?? '') === $province ? 'selected' : '' }}>
                    {{ $province }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">{{ __('store.checkout_country') }}</label>
              <input name="country" class="form-control"
                     value="{{ old('country', $address->country ?? 'Cambodia') }}">
            </div>
          </div>
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-body">
          <h6 class="fw-bold mb-3">{{ __('store.checkout_delivery_method') }}</h6>

          <div class="row g-3">
            @foreach($deliveryMethods as $dm)
              <div class="col-12 delivery-option" data-coverage="{{ strtolower($dm->coverage ?? '') }}">
                <div class="form-check border rounded p-3">
                  <input class="form-check-input delivery-radio" type="radio" name="delivery_method_id"
                         id="dm{{ $dm->id }}" value="{{ $dm->id }}" data-fee="{{ $dm->shipping_fee }}"
                         data-pickup="{{ $dm->is_pickup ? 1 : 0 }}"
                         {{ (string) old('delivery_method_id', $deliveryMethods->first()->id ?? '') === (string) $dm->id ? 'checked' : '' }} required>
                  <label class="form-check-label d-flex justify-content-between w-100" for="dm{{ $dm->id }}">
                    <span>
                      @php($dmNameKey = 'store.delivery_methods.'.$dm->slug)
                      <strong>{{ __($dmNameKey) !== $dmNameKey ? __($dmNameKey) : $dm->name }}</strong>
                      @if($dm->description)
                        <div class="text-muted small">{{ $dm->description }}</div>
                      @endif
                      @if($dm->coverage)
                        <div class="text-muted small">Coverage: {{ $dm->coverage }}</div>
                      @endif
                    </span>
                    <span class="fw-semibold">
                      {{ $dm->shipping_fee > 0 ? '$'.number_format($dm->shipping_fee, 2) : 'Free' }}
                    </span>
                  </label>
                </div>
              </div>
            @endforeach
          </div>

          <div id="pickup-location-block" class="mt-3 d-none">
            <label class="form-label fw-semibold">Choose a branch for pickup</label>
            <select name="pickup_location_id" id="pickup-location-select" class="form-select">
              <option value="">-- select branch --</option>
              @foreach($pickupLocations as $loc)
                <option value="{{ $loc->id }}" data-address="{{ $loc->address }}" data-city="{{ $loc->city }}"
                        data-phone="{{ $loc->phone }}" data-hours="{{ $loc->opening_hours }}"
                        {{ (string) old('pickup_location_id') === (string) $loc->id ? 'selected' : '' }}>
                  {{ $loc->name }}@if($loc->city) — {{ $loc->city }}@endif
                </option>
              @endforeach
            </select>
            <div class="text-muted small mt-2" id="pickup-location-details"></div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h6 class="fw-bold mb-3">{{ __('store.checkout_payment') }}</h6>

          <div class="row g-3">
            @foreach($paymentMethods as $pm)
              <div class="col-12">
                <div class="form-check border rounded p-3">
                  <input class="form-check-input" type="radio" name="payment_method_id"
                         id="pm{{ $pm->id }}" value="{{ $pm->id }}"
                         {{ (string) old('payment_method_id', $paymentMethods->first()->id ?? '') === (string) $pm->id ? 'checked' : '' }} required>
                  <label class="form-check-label" for="pm{{ $pm->id }}">
                    @if($pm->logo_path)
                      <img src="{{ asset('storage/'.$pm->logo_path) }}" alt="{{ $pm->name }}" height="24" class="me-1">
                    @endif
                    <strong>{{ $pm->name }}</strong>
                    @php($pmDescKey = 'store.payment_method_descriptions.'.$pm->slug)
                    @if(__($pmDescKey) !== $pmDescKey)
                      <div class="text-muted small">{{ __($pmDescKey) }}</div>
                    @elseif($pm->description)
                      <div class="text-muted small">{{ $pm->description }}</div>
                    @endif
                  </label>

                  @if($pm->account_number || $pm->qr_code_path || $pm->instructions)
                    <div class="mt-2 ms-4 small bg-light rounded p-2">
                      @if($pm->bank_name)<div><strong>Bank:</strong> {{ $pm->bank_name }}</div>@endif
                      @if($pm->account_name)<div><strong>Account Name:</strong> {{ $pm->account_name }}</div>@endif
                      @if($pm->account_number)<div><strong>Account Number:</strong> {{ $pm->account_number }}</div>@endif
                      @if($pm->qr_code_path)
                        <img src="{{ asset('storage/'.$pm->qr_code_path) }}" alt="QR" width="120" class="mt-2 d-block">
                      @endif
                      @if($pm->instructions)<div class="mt-1 text-muted">{{ $pm->instructions }}</div>@endif
                    </div>
                  @endif
                </div>
              </div>
            @endforeach

            <div class="col-md-6">
              <label class="form-label">Payment Reference (optional)</label>
              <input name="payment_reference" class="form-control" value="{{ old('payment_reference') }}"
                     placeholder="Transaction ID or note">
            </div>

            <div class="col-md-6">
              <label class="form-label">Upload Payment Slip (optional)</label>
              <input type="file" name="payment_slip" class="form-control" accept="image/*">
            </div>
          </div>

          <button class="btn btn-dark w-100 mt-3">{{ __('store.checkout_place_order') }}</button>
        </div>
      </div>
    </form>
  </div>

  {{-- RIGHT: SUMMARY --}}
  <div class="col-lg-5">
    <div class="card position-sticky" style="top: 90px;">
      <div class="card-body">
        <h6 class="fw-bold">{{ __('store.checkout_order_summary') }}</h6>
        <hr>

        <div class="d-grid gap-2">
          @foreach($cart as $item)
            <div class="d-flex justify-content-between">
              <div class="text-truncate" style="max-width: 260px;">
                {{ $item['name'] }} <span class="text-muted">× {{ $item['qty'] }}</span>
              </div>
              <div class="fw-semibold">
                ${{ number_format($item['price']*$item['qty'],2) }}
              </div>
            </div>
          @endforeach
        </div>

        <hr>

        <div class="d-flex justify-content-between">
          <span class="text-muted">{{ __('store.cart_subtotal') }}</span>
          <span class="fw-semibold" id="summary-subtotal" data-usd="{{ $subtotal }}">${{ number_format($subtotal,2) }}</span>
        </div>

        @if($discount > 0)
          <div class="d-flex justify-content-between text-success">
            <span>Discount ({{ $coupon['code'] }})</span>
            <span class="fw-semibold">- ${{ number_format($discount,2) }}</span>
          </div>
        @endif

        <div class="d-flex justify-content-between">
          <span class="text-muted">{{ __('store.checkout_shipping') }}</span>
          <span class="fw-semibold" id="summary-shipping">${{ number_format($shipping,2) }}</span>
        </div>

        <div class="d-flex justify-content-between mt-2">
          <span class="fw-bold">Total</span>
          <span class="fw-bold fs-5" id="summary-total">${{ number_format($total,2) }}</span>
        </div>

        <div class="text-muted small mt-1" id="summary-total-khr">
          ≈ {{ \App\Support\Currency::formatKhr($total) }}
        </div>

        <div class="text-muted small mt-2">
          By placing your order, you agree to our store policies.
        </div>
      </div>
    </div>
  </div>

</div>

<script>
(function () {
  var provinces = @json($provinces);
  var provinceSelect = document.getElementById('province');
  var addressInput = document.getElementById('address_line');
  var locateBtn = document.getElementById('use-my-location');
  var locationStatus = document.getElementById('location-status');
  var deliveryOptions = document.querySelectorAll('.delivery-option');
  var deliveryRadios = document.querySelectorAll('.delivery-radio');
  var subtotalUsd = parseFloat(document.getElementById('summary-subtotal').dataset.usd || '0');
  var discountUsd = {{ (float) $discount }};
  var khrRate = {{ (float) \App\Support\Currency::rate() }};

  function filterDeliveryByProvince() {
    if (!provinceSelect) return;
    var province = provinceSelect.value.toLowerCase();
    var isPhnomPenh = province.indexOf('phnom penh') !== -1;
    var anyVisible = false;

    deliveryOptions.forEach(function (opt) {
      var coverage = opt.dataset.coverage || '';
      var matches = !province || coverage.indexOf('provincial') !== -1 ||
        (isPhnomPenh && coverage.indexOf('phnom penh') !== -1) ||
        (!isPhnomPenh && coverage.indexOf('phnom penh') === -1);
      opt.style.display = matches ? '' : 'none';
      if (matches) anyVisible = true;
    });

    if (!anyVisible) {
      deliveryOptions.forEach(function (opt) { opt.style.display = ''; });
    }
  }

  function updateTotals() {
    var checked = document.querySelector('.delivery-radio:checked');
    var fee = checked ? parseFloat(checked.dataset.fee || '0') : 0;
    var total = Math.max(0, (subtotalUsd - discountUsd) + fee);

    document.getElementById('summary-shipping').textContent = '$' + fee.toFixed(2);
    document.getElementById('summary-total').textContent = '$' + total.toFixed(2);

    var khr = Math.round((total * khrRate) / 100) * 100;
    document.getElementById('summary-total-khr').textContent = '≈ ' + khr.toLocaleString() + ' ៛';
  }

  var pickupBlock = document.getElementById('pickup-location-block');
  var pickupSelect = document.getElementById('pickup-location-select');
  var pickupDetails = document.getElementById('pickup-location-details');

  function togglePickupBlock() {
    var checked = document.querySelector('.delivery-radio:checked');
    var isPickup = checked && checked.dataset.pickup === '1';

    if (!pickupBlock || !pickupSelect) return;

    pickupBlock.classList.toggle('d-none', !isPickup);
    pickupSelect.required = !!isPickup;
    if (!isPickup) {
      pickupSelect.value = '';
      if (pickupDetails) pickupDetails.textContent = '';
    } else {
      renderPickupDetails();
    }
  }

  function renderPickupDetails() {
    if (!pickupSelect || !pickupDetails) return;
    var opt = pickupSelect.options[pickupSelect.selectedIndex];
    if (!opt || !opt.value) { pickupDetails.textContent = ''; return; }

    var parts = [];
    if (opt.dataset.address) parts.push(opt.dataset.address);
    if (opt.dataset.phone) parts.push('Tel: ' + opt.dataset.phone);
    if (opt.dataset.hours) parts.push(opt.dataset.hours);
    pickupDetails.textContent = parts.join(' · ');
  }

  if (pickupSelect) {
    pickupSelect.addEventListener('change', renderPickupDetails);
  }

  if (provinceSelect) {
    provinceSelect.addEventListener('change', filterDeliveryByProvince);
    filterDeliveryByProvince();
  }

  function matchProvince(text) {
    if (!text) return null;
    var normalized = text.toLowerCase();
    for (var i = 0; i < provinces.length; i++) {
      if (normalized.indexOf(provinces[i].toLowerCase()) !== -1) {
        return provinces[i];
      }
    }
    return null;
  }

  if (locateBtn) {
    locateBtn.addEventListener('click', function () {
      if (!navigator.geolocation) {
        locationStatus.className = 'small mt-1 text-danger';
        locationStatus.textContent = 'Your browser does not support location detection. Please fill the address manually.';
        return;
      }

      locateBtn.disabled = true;
      locationStatus.className = 'small mt-1 text-muted';
      locationStatus.textContent = 'Detecting your location...';

      navigator.geolocation.getCurrentPosition(function (pos) {
        var lat = pos.coords.latitude;
        var lon = pos.coords.longitude;

        fetch('https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=' + lat + '&lon=' + lon)
          .then(function (res) { return res.json(); })
          .then(function (data) {
            var addr = data.address || {};
            var province = matchProvince(addr.state || addr.county || addr.city || addr.region || data.display_name);

            var street = [addr.house_number, addr.road || addr.suburb || addr.village || addr.neighbourhood]
              .filter(Boolean).join(' ');

            if (street && addressInput && !addressInput.value) {
              addressInput.value = street;
            }

            if (province && provinceSelect) {
              provinceSelect.value = province;
              provinceSelect.dispatchEvent(new Event('change'));
              locationStatus.className = 'small mt-1 text-success';
              locationStatus.textContent = 'Location detected: ' + province + '. Please double-check your address above.';
            } else {
              locationStatus.className = 'small mt-1 text-warning';
              locationStatus.textContent = 'Got your location, but could not match a province automatically. Please select it manually.';
            }
          })
          .catch(function () {
            locationStatus.className = 'small mt-1 text-danger';
            locationStatus.textContent = 'Could not look up your address. Please fill the fields manually.';
          })
          .finally(function () {
            locateBtn.disabled = false;
          });
      }, function () {
        locateBtn.disabled = false;
        locationStatus.className = 'small mt-1 text-danger';
        locationStatus.textContent = 'Location permission denied. Please fill the address manually.';
      }, { timeout: 10000 });
    });
  }

  deliveryRadios.forEach(function (radio) {
    radio.addEventListener('change', function () {
      updateTotals();
      togglePickupBlock();
    });
  });

  togglePickupBlock();
})();
</script>
@endsection
