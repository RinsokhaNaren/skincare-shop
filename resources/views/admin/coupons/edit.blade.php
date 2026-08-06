@extends('admin.layout')

@section('content')
<h3>Edit Coupon</h3>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('admin.coupons.update',$coupon) }}">
    @csrf @method('PUT')
    @include('admin.coupons._form', ['coupon'=>$coupon])
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-dark">Update</button>
      <a class="btn btn-outline-secondary" href="{{ route('admin.coupons.index') }}">Back</a>
    </div>
  </form>
</div></div>
@endsection
