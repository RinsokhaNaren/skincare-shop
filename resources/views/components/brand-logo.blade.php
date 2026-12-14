@props(['suffix' => null, 'size' => 'md'])

<span class="brand-mark brand-mark-{{ $size }}">
  <span class="brand-badge">BN</span>
  <span class="brand-word">Cosmetic{{ $suffix ? ' ' : '' }}@if($suffix)<span class="brand-suffix">{{ $suffix }}</span>@endif</span>
</span>
