<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Monthly Report - {{ $month->format('F Y') }}</title>
<style>
  @page { margin: 28px; }
  body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #eee; background: #121212; }
  .header { display:flex; justify-content:space-between; margin-bottom: 16px; border-bottom: 2px solid #c6ff00; padding-bottom:10px; }
  .brand { font-size: 20px; font-weight: bold; color: #fff; margin: 0; }
  .subtitle { color: #c6ff00; font-size: 12px; margin-top: 2px; }
  .muted { color: #999; }

  .stats { width:100%; border-collapse:collapse; margin-bottom:18px; }
  .stats td { width:25%; border:1px solid #333; padding:10px; text-align:center; vertical-align:top; background:#1b1b1b; }
  .stat-label { color:#999; font-size:9px; text-transform:uppercase; letter-spacing:.5px; }
  .stat-value { font-size:18px; font-weight:bold; margin-top:4px; color:#fff; }
  .stat-change { font-size:10px; margin-top:4px; }
  .up { color:#c6ff00; }
  .down { color:#ff6b6b; }

  h3 { font-size:13px; margin:18px 0 8px; color:#fff; border-bottom:1px solid #333; padding-bottom:4px; }

  table.product { width:100%; border-collapse:collapse; margin-bottom:6px; }
  table.product th { background:#c6ff00; color:#111; text-align:left; padding:7px 8px; font-size:10px; }
  table.product td { border-bottom:1px solid #2a2a2a; padding:6px 8px; font-size:10px; background:#1b1b1b; }
  table.product tr:nth-child(even) td { background:#1f1f1f; }
  table.product tr.total td { background:#111; border-top:2px solid #c6ff00; border-bottom:none; font-weight:bold; color:#fff; }
  .num { text-align:right; }

  table.data { width:100%; border-collapse:collapse; }
  table.data th, table.data td { border:1px solid #333; padding:5px 7px; font-size:10px; background:#1b1b1b; }
  table.data th { background:#262626; text-align:left; color:#c6ff00; }

  table.cols { width:100%; }
  table.cols td { vertical-align:top; padding-right:12px; width:50%; }
</style>
</head>
<body>

<div class="header">
  <div>
    <p class="brand">BN Cosmetic</p>
    <div class="subtitle">Monthly Report &mdash; {{ $month->format('F Y') }}</div>
  </div>
  <div class="muted" style="text-align:right;">
    <div><strong style="color:#ccc;">Generated:</strong> {{ now()->format('Y-m-d H:i') }}</div>
    <div><strong style="color:#ccc;">Compared to:</strong> {{ $month->copy()->subMonth()->format('F Y') }}</div>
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

<h3>Product Sales Breakdown</h3>
@php $totalQty = $current['productBreakdown']->sum('qty_sold'); @endphp
<table class="product">
  <thead>
    <tr>
      <th>Product Name</th>
      <th>Product ID</th>
      <th class="num">Stock</th>
      <th class="num">Qty Sold</th>
      <th class="num">Qty %</th>
      <th class="num">Avg Sale</th>
      <th class="num">Cost Price</th>
      <th class="num">Gross Value</th>
    </tr>
  </thead>
  <tbody>
  @forelse($current['productBreakdown'] as $p)
    <tr>
      <td>{{ $p->product_name }}</td>
      <td>{{ $p->product_id ? 'P-' . str_pad($p->product_id, 3, '0', STR_PAD_LEFT) : '-' }}</td>
      <td class="num">{{ $p->stock ?? '-' }}</td>
      <td class="num">{{ number_format($p->qty_sold, 2) }}</td>
      <td class="num">{{ $totalQty > 0 ? number_format(($p->qty_sold / $totalQty) * 100, 0) . '%' : '-' }}</td>
      <td class="num">{{ number_format($p->avg_sale, 2) }}</td>
      <td class="num">{{ $p->cost_price !== null ? number_format($p->cost_price, 2) : 'N/A' }}</td>
      <td class="num">{{ number_format($p->gross_value, 2) }}</td>
    </tr>
  @empty
    <tr><td colspan="8" style="text-align:center;color:#999;">No sales this month.</td></tr>
  @endforelse
  @if($current['productBreakdown']->isNotEmpty())
    <tr class="total">
      <td>Total</td>
      <td></td>
      <td class="num">{{ $current['productBreakdown']->sum('stock') }}</td>
      <td class="num">{{ number_format($totalQty, 2) }}</td>
      <td></td>
      <td></td>
      <td class="num">{{ number_format($current['productBreakdown']->sum('cost_price'), 2) }}</td>
      <td class="num">{{ number_format($current['productBreakdown']->sum('gross_value'), 2) }}</td>
    </tr>
  @endif
  </tbody>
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

<h3>Other</h3>
<table class="data">
  <tr><td>Coupons used</td><td class="num">{{ $current['couponUsage'] }}</td></tr>
  <tr><td>Discount given</td><td class="num">${{ number_format($current['couponDiscount'], 2) }}</td></tr>
  <tr><td>Low stock products (&le;5)</td><td class="num">{{ $current['lowStockCount'] }}</td></tr>
</table>

</body>
</html>
