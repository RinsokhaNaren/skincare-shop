@php $withAmount = $withAmount ?? true; @endphp

<div class="card mb-3">
  <div class="card-body">
    <h6 class="fw-semibold mb-3">Daily Trend</h6>
    @if($chart->isEmpty())
      <div class="text-muted small">No records in this period.</div>
    @else
      <canvas id="{{ $chartId }}" height="80"></canvas>
    @endif
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
  @if($chart->isNotEmpty())
  new Chart(document.getElementById('{{ $chartId }}'), {
    type: 'line',
    data: {
      labels: @json($chart->pluck('d')),
      datasets: [
        {
          label: '{{ $label }}',
          data: @json($withAmount ? $chart->pluck('total') : $chart->pluck('qty')),
          borderColor: '{{ $color }}',
          backgroundColor: '{{ $color }}22',
          fill: true,
          tension: 0.25,
          yAxisID: 'y',
        },
        @if($withAmount)
        {
          label: 'Qty',
          data: @json($chart->pluck('qty')),
          borderColor: '#9AA3AF',
          borderDash: [4, 4],
          fill: false,
          tension: 0.25,
          yAxisID: 'y1',
        },
        @endif
      ]
    },
    options: {
      interaction: { mode: 'index', intersect: false },
      scales: {
        y: { beginAtZero: true, position: 'left' },
        @if($withAmount)
        y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } },
        @endif
      }
    }
  });
  @endif
</script>
@endpush
