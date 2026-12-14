@props(['amount', 'class' => '', 'khr' => true])

@php
  $usd = (float) $amount;
@endphp

<span {{ $attributes->merge(['class' => $class]) }}>
  ${{ number_format($usd, 2) }}
  @if($khr)
    <span class="text-muted small d-block">{{ \App\Support\Currency::formatKhr($usd) }}</span>
  @endif
</span>
