@props(['status'])

@php
  $s = strtolower($status);

  $map = [
    'pending' => 'bg-secondary',
    'paid' => 'bg-primary',
    'shipped' => 'bg-info text-dark',
    'completed' => 'bg-success',
    'cancelled' => 'bg-danger',
  ];

  $class = $map[$s] ?? 'bg-dark';

  $statusKey = 'store.order_status.'.$s;
  $label = __($statusKey) !== $statusKey ? __($statusKey) : ucfirst($s);
@endphp

<span class="badge {{ $class }} text-uppercase">{{ $label }}</span>
