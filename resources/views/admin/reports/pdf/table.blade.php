<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>{{ $title }}</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
    .header { display:flex; justify-content:space-between; margin-bottom: 6px; }
    .muted { color: #666; }
    table { width:100%; border-collapse:collapse; margin-top:10px; }
    th, td { border:1px solid #ddd; padding:6px 8px; }
    th { background:#f5f5f5; text-align:left; }
    td.num, th.num { text-align:right; }
  </style>
</head>
<body>
  <div class="header">
    <div>
      <h2 style="margin:0;">BN Cosmetic</h2>
      <div class="muted">{{ $title }}</div>
    </div>
    <div class="muted" style="text-align:right;">
      <div><strong>Period:</strong> {{ $from->format('Y-m-d') }} &ndash; {{ $to->format('Y-m-d') }}</div>
      <div><strong>Generated:</strong> {{ now()->format('Y-m-d H:i') }}</div>
      <div><strong>Rows:</strong> {{ $rows->count() }}</div>
    </div>
  </div>

  <table>
    <thead>
      <tr>
        @foreach($header as $col)
          <th>{{ $col }}</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @forelse($rows as $row)
        <tr>
          @foreach($row as $cell)
            <td @class(['num' => is_numeric($cell)])>{{ $cell }}</td>
          @endforeach
        </tr>
      @empty
        <tr><td colspan="{{ count($header) }}" style="text-align:center;color:#999;">No records for this period.</td></tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>
