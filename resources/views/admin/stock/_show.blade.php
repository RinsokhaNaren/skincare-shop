<div class="d-flex justify-content-between align-items-end gap-2 mb-3">
  <div>
    <h3 class="fw-bold mb-0">{{ $title }}</h3>
    <div class="text-muted">{{ $date }} • {{ $partyLabel }}: {{ $party ?? '-' }} • Staff: {{ $staff ?? '-' }}</div>
  </div>
  <a class="btn btn-outline-secondary btn-sm" href="{{ $backRoute }}">Back</a>
</div>

<div class="card">
  <div class="card-body">
    @if($note)
      <div class="alert alert-light border">{{ $note }}</div>
    @endif

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Product</th>
            <th class="text-end">Qty</th>
            @if($withPrice ?? false)
              <th class="text-end">Unit Price</th>
              <th class="text-end">Subtotal</th>
            @endif
          </tr>
        </thead>
        <tbody>
        @foreach($details as $detail)
          <tr>
            <td>{{ $detail->product?->name ?? '-' }}</td>
            <td class="text-end">{{ $detail->qty }}</td>
            @if($withPrice ?? false)
              <td class="text-end">${{ number_format($detail->unit_price, 2) }}</td>
              <td class="text-end">${{ number_format($detail->qty * $detail->unit_price, 2) }}</td>
            @endif
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
