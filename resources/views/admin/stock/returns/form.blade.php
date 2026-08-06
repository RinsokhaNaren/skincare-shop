@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Add Return</h3>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.returns.store') }}">
      @csrf
      <div class="row g-3 mb-3">
        <div class="col-md-3">
          <label class="form-label">Return Date</label>
          <input type="date" name="return_date" class="form-control" required value="{{ old('return_date', now()->toDateString()) }}">
        </div>
        <div class="col-md-3">
          <label class="form-label">Invoice Ref</label>
          <input name="invoice_no" class="form-control" value="{{ old('invoice_no') }}" placeholder="1001">
        </div>
        <div class="col-md-3">
          <label class="form-label">Original Sale</label>
          <select name="sale_id" class="form-select">
            <option value="">Select sale</option>
            @foreach($sales as $sale)
              <option value="{{ $sale->id }}">{{ $sale->invoice_no }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Customer</label>
          <select name="customer_id" class="form-select">
            <option value="">Select customer</option>
            @foreach($customers as $customer)
              <option value="{{ $customer->id }}">{{ $customer->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Staff</label>
          <select name="staff_id" class="form-select">
            <option value="">Select staff</option>
            @foreach($staff as $person)
              <option value="{{ $person->id }}">{{ $person->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-9">
          <label class="form-label">Note</label>
          <input name="note" class="form-control" value="{{ old('note') }}">
        </div>
      </div>

      @include('admin.stock._lines', ['products' => $products, 'withPrice' => false])

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-dark">Save Return</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.returns.index') }}">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
