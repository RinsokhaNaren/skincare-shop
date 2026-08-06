<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Date</th>
            <th>Reference</th>
            <th>Party</th>
            <th>Staff</th>
            <th>Products</th>
            <th class="text-end">Qty</th>
            @if($type !== 'return')
              <th class="text-end">Total</th>
            @endif
          </tr>
        </thead>
        <tbody>
        @forelse($records as $record)
          @php
            $date = $record->purchase_date ?? $record->sale_date ?? $record->return_date;
            $reference = $record->invoice_no ?? ('#'.$record->id);
            $party = $record->supplier?->name ?? $record->customer?->name ?? '-';
            $products = $record->details->map(fn($detail) => $detail->product?->name)->filter()->join(', ');
          @endphp
          <tr>
            <td>{{ $date?->format('Y-m-d') }}</td>
            <td class="fw-semibold">{{ $reference }}</td>
            <td>{{ $party }}</td>
            <td>{{ $record->staff?->name ?? '-' }}</td>
            <td>{{ $products ?: '-' }}</td>
            <td class="text-end">{{ $record->details->sum('qty') }}</td>
            @if($type !== 'return')
              <td class="text-end">${{ number_format($record->total, 2) }}</td>
            @endif
          </tr>
        @empty
          <tr><td colspan="{{ $type === 'return' ? 6 : 7 }}" class="text-center text-muted py-4">No records yet.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
    {{ $records->links() }}
  </div>
</div>
