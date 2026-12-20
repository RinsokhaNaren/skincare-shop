{{-- Small vs-previous-month % change indicator. $change is null when there's no prior-month baseline. --}}
@if($change === null)
  <span class="badge bg-success-subtle text-success">New</span>
@else
  <span class="small fw-semibold {{ $change >= 0 ? 'text-success' : 'text-danger' }}">
    <i class="bi bi-arrow-{{ $change >= 0 ? 'up' : 'down' }}-short"></i>{{ number_format(abs($change), 1) }}%
  </span>
@endif
