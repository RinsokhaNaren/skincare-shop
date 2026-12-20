@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="mb-0 fw-bold">{{ __('store.cart_title') }}</h3>
    <div class="soft-muted">{{ __('store.cart_subtitle') }}</div>
  </div>
  <a href="{{ route('products.index') }}" class="btn btn-outline-dark">{{ __('store.cart_continue_shopping') }}</a>
</div>

@if(empty($cart))
  <div class="alert alert-info">{{ __('store.cart_empty') }}</div>
@else
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>{{ __('store.cart_product') }}</th>
              <th class="text-end">{{ __('store.cart_price') }}</th>
              <th width="190">{{ __('store.cart_qty') }}</th>
              <th class="text-end">{{ __('store.cart_total') }}</th>
              <th></th>
            </tr>
          </thead>

          <tbody>
          @php $subtotal=0; @endphp
          @foreach($cart as $key => $item)
            @php $line = $item['price']*$item['qty']; $subtotal += $line; @endphp
            <tr>
              <td>
                <div class="d-flex align-items-center gap-3">
                  @if(!empty($item['image_path']))
                    <img src="{{ asset('storage/'.$item['image_path']) }}" width="64" height="64" class="rounded-3" style="object-fit:cover">
                  @endif
                  <div>
                    <div class="fw-semibold">{{ $item['name'] }}</div>
                    @if(!empty($item['variant_id']))
                      <span class="badge bg-primary">{{ __('store.cart_variant_badge') }}</span>
                    @endif
                  </div>
                </div>
              </td>

              <td class="text-end"><x-price :amount="$item['price']" /></td>

              <td>
                <form method="POST" action="{{ route('cart.update', $key) }}" class="d-flex gap-2">
                  @csrf
                  <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="form-control form-control-sm" style="max-width:90px">
                  <button class="btn btn-outline-dark btn-sm">{{ __('store.cart_update') }}</button>
                </form>
              </td>

              <td class="text-end fw-semibold"><x-price :amount="$line" /></td>

              <td class="text-end">
                <form method="POST" action="{{ route('cart.remove', $key) }}">
                  @csrf
                  <button class="btn btn-outline-danger btn-sm">{{ __('store.cart_remove') }}</button>
                </form>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-2">
        <form method="POST" action="{{ route('cart.clear') }}">
          @csrf
          <button class="btn btn-outline-secondary">{{ __('store.cart_clear') }}</button>
        </form>

        <div class="text-end">
          <div class="fs-5 fw-bold">{{ __('store.cart_subtotal') }}: ${{ number_format($subtotal,2) }}</div>
          <div class="text-muted small">≈ {{ \App\Support\Currency::formatKhr($subtotal) }}</div>
          <a href="{{ route('checkout.form') }}" class="btn btn-dark mt-2">{{ __('store.cart_checkout') }}</a>
        </div>
      </div>
    </div>
  </div>
@endif
@endsection