@extends('admin.layout')

@section('content')
<h3 class="fw-bold mb-3">Add Purchase / Stock In</h3>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.purchases.store') }}">
      @csrf
      <div class="row g-3 mb-3">
        <div class="col-md-4">
          <label class="form-label">Purchase Date</label>
          <input type="date" name="purchase_date" class="form-control" required value="{{ old('purchase_date', now()->toDateString()) }}">
        </div>
        <div class="col-md-4">
          <label class="form-label">Supplier</label>
          <select name="supplier_id" class="form-select">
            <option value="">Select supplier</option>
            @foreach($suppliers as $supplier)
              <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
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
        <button class="btn btn-dark">Save Purchase</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.purchases.index') }}">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
