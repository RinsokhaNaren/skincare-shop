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
@endphp

<span class="badge {{ $class }} text-uppercase">{{ $s }}</span>
