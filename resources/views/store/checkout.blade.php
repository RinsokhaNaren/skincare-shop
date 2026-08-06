@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-1">Checkout</h3>
<div class="soft-muted mb-3">Complete your delivery details and payment method.</div>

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
    <form method="POST" action="{{ route('checkout.place') }}" enctype="multipart/form-data">
      @csrf

      <div class="card mb-3">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Delivery information</h6>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Full Name</label>
              <input name="full_name" class="form-control"
                     value="{{ old('full_name', $address->full_name ?? '') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input name="phone" class="form-control"
                     value="{{ old('phone', $address->phone ?? '') }}" required>
            </div>

            <div class="col-12">
              <label class="form-label">Address</label>
              <input name="address_line" class="form-control"
                     value="{{ old('address_line', $address->address_line ?? '') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">City</label>
              <input name="city" class="form-control"
                     value="{{ old('city', $address->city ?? '') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Country</label>
              <input name="country" class="form-control"
                     value="{{ old('country', $address->country ?? 'Cambodia') }}">
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Payment</h6>

          <div class="row g-3">
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod"
                       {{ old('payment_method','cod')==='cod' ? 'checked' : '' }}>
                <label class="form-check-label" for="cod">
                  Cash on Delivery (COD)
                </label>
              </div>

              <div class="form-check mt-2">
                <input class="form-check-input" type="radio" name="payment_method" id="aba" value="aba"
                       {{ old('payment_method')==='aba' ? 'checked' : '' }}>
                <label class="form-check-label" for="aba">
                  ABA Bank Transfer / QR (Mock)
                </label>
              </div>

              <div class="alert alert-info mt-3 mb-0">
                <strong>ABA Mock:</strong> Upload slip (optional). Admin can verify and mark as paid.
              </div>
            </div>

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

          <button class="btn btn-dark w-100 mt-3">Place Order</button>
        </div>
      </div>
    </form>
  </div>

  {{-- RIGHT: SUMMARY --}}
  <div class="col-lg-5">
    <div class="card position-sticky" style="top: 90px;">
      <div class="card-body">
        <h6 class="fw-bold">Order Summary</h6>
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
          <span class="text-muted">Subtotal</span>
          <span class="fw-semibold">${{ number_format($subtotal,2) }}</span>
        </div>

        @if($discount > 0)
          <div class="d-flex justify-content-between text-success">
            <span>Discount ({{ $coupon['code'] }})</span>
            <span class="fw-semibold">- ${{ number_format($discount,2) }}</span>
          </div>
        @endif

        <div class="d-flex justify-content-between">
          <span class="text-muted">Shipping</span>
          <span class="fw-semibold">${{ number_format($shipping,2) }}</span>
        </div>

        <div class="d-flex justify-content-between mt-2">
          <span class="fw-bold">Total</span>
          <span class="fw-bold fs-5">${{ number_format($total,2) }}</span>
        </div>

        <div class="text-muted small mt-2">
          By placing your order, you agree to our store policies.
        </div>
      </div>
    </div>
  </div>

</div>
@endsection