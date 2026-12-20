<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Monthly Report - {{ $month->format('F Y') }}</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
  .header { display:flex; justify-content:space-between; margin-bottom: 14px; border-bottom: 2px solid #111; padding-bottom:8px; }
  .muted { color: #666; }
  .stats { width:100%; border-collapse:collapse; margin-bottom:16px; }
  .stats td { width:25%; border:1px solid #ddd; padding:10px; text-align:center; vertical-align:top; }
  .stat-label { color:#666; font-size:10px; text-transform:uppercase; letter-spacing:.5px; }
  .stat-value { font-size:18px; font-weight:bold; margin-top:4px; }
  .stat-change { font-size:10px; margin-top:4px; }
  .up { color:#16a34a; }
  .down { color:#dc2626; }
  h3 { font-size:13px; margin:18px 0 8px; border-bottom:1px solid #ddd; padding-bottom:4px; }
  table.data { width:100%; border-collapse:collapse; }
  table.data th, table.data td { border:1px solid #ddd; padding:5px 7px; font-size:10px; }
  table.data th { background:#f5f5f5; text-align:left; }
  .num { text-align:right; }
  table.cols { width:100%; }
  table.cols td { vertical-align:top; padding-right:12px; width:50%; }
</style>
</head>
<body>

<div class="header">
  <div>
    <h2 style="margin:0;">BN Cosmetic</h2>
    <div class="muted">Monthly Report &mdash; {{ $month->format('F Y') }}</div>
  </div>
  <div class="muted" style="text-align:right;">
    <div><strong>Generated:</strong> {{ now()->format('Y-m-d H:i') }}</div>
    <div><strong>Compared to:</strong> {{ $month->copy()->subMonth()->format('F Y') }}</div>
  </div>
</div>

<table class="stats">
  <tr>
    @foreach([
      ['Revenue', '$' . number_format($current['revenue'], 2), $changes['revenue']],
      ['Orders', $current['orderCount'], $changes['orderCount']],
      ['Avg. Order Value', '$' . number_format($current['aov'], 2), $changes['aov']],
      ['Items Sold', $current['itemsSold'], $changes['itemsSold']],
    ] as [$label, $value, $change])
      <td>
        <div class="stat-label">{{ $label }}</div>
        <div class="stat-value">{{ $value }}</div>
        <div class="stat-change">
          @if($change === null)
            <span class="up">New</span>
          @else
            <span class="{{ $change >= 0 ? 'up' : 'down' }}">{{ $change >= 0 ? '+' : '' }}{{ number_format($change, 1) }}%</span>
          @endif
        </div>
      </td>
    @endforeach
  </tr>
</table>

<table class="cols">
  <tr>
    <td>
      <h3>Customers</h3>
      <table class="data">
        <tr><td>New</td><td class="num">{{ $current['newCustomers'] }}</td></tr>
        <tr><td>Returning</td><td class="num">{{ $current['returningCustomers'] }}</td></tr>
        <tr><td>Guest checkouts</td><td class="num">{{ $current['guestOrders'] }}</td></tr>
      </table>
    </td>
    <td>
      <h3>Order Status</h3>
      <table class="data">
        @forelse($current['statusBreakdown'] as $s)
          <tr><td>{{ ucfirst($s->status) }}</td><td class="num">{{ $s->count }}</td></tr>
        @empty
          <tr><td colspan="2">No orders this month.</td></tr>
        @endforelse
      </table>
    </td>
  </tr>
</table>

<table class="cols">
  <tr>
    <td>
      <h3>Payment Methods</h3>
      <table class="data">
        @forelse($current['paymentBreakdown'] as $pm)
          <tr><td>{{ $pm->name }}</td><td class="num">{{ $pm->orders_count }}</td></tr>
        @empty
          <tr><td colspan="2">No orders this month.</td></tr>
        @endforelse
      </table>
    </td>
    <td>
      <h3>Delivery Methods</h3>
      <table class="data">
        @forelse($current['deliveryBreakdown'] as $dm)
          <tr><td>{{ $dm->name }}</td><td class="num">{{ $dm->orders_count }}</td></tr>
        @empty
          <tr><td colspan="2">No orders this month.</td></tr>
        @endforelse
      </table>
    </td>
  </tr>
</table>

<h3>Top 5 Products</h3>
<table class="data">
  <thead><tr><th>#</th><th>Product</th><th class="num">Qty</th><th class="num">Revenue</th></tr></thead>
  <tbody>
  @forelse($current['topProducts'] as $i => $p)
    <tr><td>{{ $i + 1 }}</td><td>{{ $p->label }}</td><td class="num">{{ (int) $p->qty }}</td><td class="num">${{ number_format($p->revenue, 2) }}</td></tr>
  @empty
    <tr><td colspan="4">No sales this month.</td></tr>
  @endforelse
  </tbody>
</table>

<h3>Other</h3>
<table class="data">
  <tr><td>Coupons used</td><td class="num">{{ $current['couponUsage'] }}</td></tr>
  <tr><td>Discount given</td><td class="num">${{ number_format($current['couponDiscount'], 2) }}</td></tr>
  <tr><td>Low stock products (&le;5)</td><td class="num">{{ $current['lowStockCount'] }}</td></tr>
</table>

</body>
</html>
