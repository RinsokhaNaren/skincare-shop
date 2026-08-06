@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Add Sale / Stock Out</h3>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.sales.store') }}">
      @csrf
      <div class="row g-3 mb-3">
        <div class="col-md-4">
          <label class="form-label">Sale Date</label>
          <input type="date" name="sale_date" class="form-control" required value="{{ old('sale_date', now()->toDateString()) }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">Customer</label>
          <select name="customer_id" class="form-select">
            <option value="">Select customer</option>
            @foreach($customers as $customer)
              <option value="{{ $customer->id }}">{{ $customer->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Staff</label>
          <select name="staff_id" class="form-select">
            <option value="">Select staff</option>
            @foreach($staff as $person)
              <option value="{{ $person->id }}">{{ $person->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Note</label>
          <textarea name="note" class="form-control" rows="2">{{ old('note') }}</textarea>
        </div>
      </div>

      @include('admin.stock._lines', ['products' => $products, 'withPrice' => true])

      <div class="mt-4 d-flex gap-2">
        <button class="btn btn-dark">Save Sale</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.sales.index') }}">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
