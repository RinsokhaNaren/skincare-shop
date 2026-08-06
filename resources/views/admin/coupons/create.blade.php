@extends('admin.layout')

@section('content')
<h3>Add Coupon</h3>
<div class="card"><div class="card-body">
  <form method="POST" action="{{ route('admin.coupons.store') }}">
    @csrf
    @include('admin.coupons._form')
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-dark">Save</button>
      <a class="btn btn-outline-secondary" href="{{ route('admin.coupons.index') }}">Cancel</a>
    </div>
  </form>
</div></div>
@endsection
