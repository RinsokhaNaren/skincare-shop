<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\ProductReturn;
use App\Models\Sale;
use App\Services\AuditLogger;
use App\Support\Csv;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Resolve the [from, to] filter window from the request, defaulting to
     * the last 30 days so every report opens with something meaningful.
     */
    private function resolveRange(Request $request): array
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->from)->startOfDay()
            : now()->subDays(29)->startOfDay();

        $to = $request->filled('to')
            ? Carbon::parse($request->to)->endOfDay()
            : now()->endOfDay();

        return [$from, $to];
    }

    public function stock(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $products = Product::with(['category', 'brand'])
            ->withSum(['purchaseDetails as purchased_qty' => fn ($q) => $q->whereHas(
                'purchase', fn ($qq) => $qq->whereBetween('purchase_date', [$from, $to])
            )], 'qty')
            ->withSum(['orderItems as sold_qty' => fn ($q) => $q->whereHas(
                'order', fn ($qq) => $qq->where('status', '!=', 'cancelled')->whereBetween('created_at', [$from, $to])
            )], 'quantity')
            ->withSum(['returnDetails as returned_qty' => fn ($q) => $q->whereHas(
                'return', fn ($qq) => $qq->whereBetween('return_date', [$from, $to])
            )], 'qty')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $topSellers = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereBetween('orders.created_at', [$from, $to])
            ->selectRaw('order_items.product_name as label, SUM(order_items.quantity) as value')
            ->groupBy('order_items.product_name')
            ->orderByDesc('value')
            ->limit(10)
            ->get();

        return view('admin.reports.stock', [
            'products' => $products,
            'from' => $from,
            'to' => $to,
            'chart' => $topSellers,
        ]);
    }

    public function purchases(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $purchases = $this->purchasesQuery($from, $to)->paginate(20)->withQueryString();

        return view('admin.reports.purchases', [
            'purchases' => $purchases,
            'from' => $from,
            'to' => $to,
            'chart' => $this->dailySeries('purchases', 'purchase_date', 'purchase_details', 'purchase_id', $from, $to),
        ]);
    }

    public function orders(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $orders = $this->ordersQuery($from, $to)->paginate(20)->withQueryString();

        return view('admin.reports.orders', [
            'orders' => $orders,
            'from' => $from,
            'to' => $to,
            'chart' => $this->ordersDailySeries($from, $to),
        ]);
    }

    public function sales(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $sales = $this->salesQuery($from, $to)->paginate(20)->withQueryString();

        return view('admin.reports.sales', [
            'sales' => $sales,
            'from' => $from,
            'to' => $to,
            'chart' => $this->dailySeries('sales', 'sale_date', 'sale_details', 'sale_id', $from, $to),
        ]);
    }

    public function returns(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $returns = $this->returnsQuery($from, $to)->paginate(20)->withQueryString();

        return view('admin.reports.returns', [
            'returns' => $returns,
            'from' => $from,
            'to' => $to,
            'chart' => $this->dailySeries('returns', 'return_date', 'return_details', 'return_id', $from, $to, withAmount: false),
        ]);
    }

    public function exportStockCsv(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $products = Product::with(['category', 'brand'])
            ->withSum(['purchaseDetails as purchased_qty' => fn ($q) => $q->whereHas(
                'purchase', fn ($qq) => $qq->whereBetween('purchase_date', [$from, $to])
            )], 'qty')
            ->withSum(['orderItems as sold_qty' => fn ($q) => $q->whereHas(
                'order', fn ($qq) => $qq->where('status', '!=', 'cancelled')->whereBetween('created_at', [$from, $to])
            )], 'quantity')
            ->withSum(['returnDetails as returned_qty' => fn ($q) => $q->whereHas(
                'return', fn ($qq) => $qq->whereBetween('return_date', [$from, $to])
            )], 'qty')
            ->orderBy('name')
            ->get();

        return $this->streamCsv('stock', ['Product', 'Category', 'Brand', 'Purchased', 'Sold', 'Returned', 'Current Stock'],
            $products->map(fn ($p) => [
                $p->name, $p->category?->name ?? '-', $p->brand?->name ?? '-',
                (int) $p->purchased_qty, (int) $p->sold_qty, (int) $p->returned_qty, $p->stock,
            ]),
            $from, $to, 'Product'
        );
    }

    public function exportPurchasesCsv(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);
        $records = $this->purchasesQuery($from, $to)->get();

        return $this->streamCsv('purchases', ['Date', 'Reference', 'Supplier', 'Staff', 'Products', 'Qty', 'Total'],
            $records->map(fn ($r) => [
                $r->purchase_date?->format('Y-m-d'), '#' . $r->id, $r->supplier?->name ?? '-', $r->staff?->name ?? '-',
                $r->details->map(fn ($d) => $d->product?->name)->filter()->join(', '),
                $r->details->sum('qty'), number_format($r->total, 2),
            ]),
            $from, $to, 'Purchase'
        );
    }

    public function exportOrdersCsv(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);
        $records = $this->ordersQuery($from, $to)->get();

        return $this->streamCsv('orders', ['Date', 'Order #', 'Customer', 'Status', 'Products', 'Qty', 'Total'],
            $records->map(fn ($o) => [
                $o->created_at?->format('Y-m-d'), '#' . $o->id, $o->user?->name ?? $o->full_name ?? '-', ucfirst($o->status),
                $o->items->map(fn ($i) => $i->product_name)->filter()->join(', '),
                $o->items->sum('quantity'), number_format($o->total, 2),
            ]),
            $from, $to, 'Order'
        );
    }

    public function exportSalesCsv(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);
        $records = $this->salesQuery($from, $to)->get();

        return $this->streamCsv('sales', ['Date', 'Reference', 'Customer', 'Staff', 'Products', 'Qty', 'Total'],
            $records->map(fn ($r) => [
                $r->sale_date?->format('Y-m-d'), $r->invoice_no ?? ('#' . $r->id), $r->customer?->name ?? '-', $r->staff?->name ?? '-',
                $r->details->map(fn ($d) => $d->product?->name)->filter()->join(', '),
                $r->details->sum('qty'), number_format($r->total, 2),
            ]),
            $from, $to, 'Sale'
        );
    }

    public function exportReturnsCsv(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);
        $records = $this->returnsQuery($from, $to)->get();

        return $this->streamCsv('returns', ['Date', 'Reference', 'Customer', 'Staff', 'Sale Ref', 'Products', 'Qty'],
            $records->map(fn ($r) => [
                $r->return_date?->format('Y-m-d'), $r->invoice_no ?? ('#' . $r->id), $r->customer?->name ?? '-', $r->staff?->name ?? '-',
                $r->sale?->invoice_no ?? ($r->sale ? ('#' . $r->sale->id) : '-'),
                $r->details->map(fn ($d) => $d->product?->name)->filter()->join(', '),
                $r->details->sum('qty'),
            ]),
            $from, $to, 'ProductReturn'
        );
    }

    public function exportStockPdf(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);

        $products = Product::with(['category', 'brand'])
            ->withSum(['purchaseDetails as purchased_qty' => fn ($q) => $q->whereHas(
                'purchase', fn ($qq) => $qq->whereBetween('purchase_date', [$from, $to])
            )], 'qty')
            ->withSum(['orderItems as sold_qty' => fn ($q) => $q->whereHas(
                'order', fn ($qq) => $qq->where('status', '!=', 'cancelled')->whereBetween('created_at', [$from, $to])
            )], 'quantity')
            ->withSum(['returnDetails as returned_qty' => fn ($q) => $q->whereHas(
                'return', fn ($qq) => $qq->whereBetween('return_date', [$from, $to])
            )], 'qty')
            ->orderBy('name')
            ->get();

        return $this->streamPdf('Stock Report', ['Product', 'Category', 'Brand', 'Purchased', 'Sold', 'Returned', 'Current Stock'],
            $products->map(fn ($p) => [
                $p->name, $p->category?->name ?? '-', $p->brand?->name ?? '-',
                (int) $p->purchased_qty, (int) $p->sold_qty, (int) $p->returned_qty, $p->stock,
            ]),
            $from, $to, 'stock', 'Product'
        );
    }

    public function exportPurchasesPdf(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);
        $records = $this->purchasesQuery($from, $to)->get();

        return $this->streamPdf('Purchase Report', ['Date', 'Reference', 'Supplier', 'Staff', 'Products', 'Qty', 'Total'],
            $records->map(fn ($r) => [
                $r->purchase_date?->format('Y-m-d'), '#' . $r->id, $r->supplier?->name ?? '-', $r->staff?->name ?? '-',
                $r->details->map(fn ($d) => $d->product?->name)->filter()->join(', '),
                $r->details->sum('qty'), '$' . number_format($r->total, 2),
            ]),
            $from, $to, 'purchases', 'Purchase'
        );
    }

    public function exportOrdersPdf(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);
        $records = $this->ordersQuery($from, $to)->get();

        return $this->streamPdf('Orders Report', ['Date', 'Order #', 'Customer', 'Status', 'Products', 'Qty', 'Total'],
            $records->map(fn ($o) => [
                $o->created_at?->format('Y-m-d'), '#' . $o->id, $o->user?->name ?? $o->full_name ?? '-', ucfirst($o->status),
                $o->items->map(fn ($i) => $i->product_name)->filter()->join(', '),
                $o->items->sum('quantity'), '$' . number_format($o->total, 2),
            ]),
            $from, $to, 'orders', 'Order'
        );
    }

    public function exportSalesPdf(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);
        $records = $this->salesQuery($from, $to)->get();

        return $this->streamPdf('Sales Report', ['Date', 'Reference', 'Customer', 'Staff', 'Products', 'Qty', 'Total'],
            $records->map(fn ($r) => [
                $r->sale_date?->format('Y-m-d'), $r->invoice_no ?? ('#' . $r->id), $r->customer?->name ?? '-', $r->staff?->name ?? '-',
                $r->details->map(fn ($d) => $d->product?->name)->filter()->join(', '),
                $r->details->sum('qty'), '$' . number_format($r->total, 2),
            ]),
            $from, $to, 'sales', 'Sale'
        );
    }

    public function exportReturnsPdf(Request $request)
    {
        [$from, $to] = $this->resolveRange($request);
        $records = $this->returnsQuery($from, $to)->get();

        return $this->streamPdf('Returns Report', ['Date', 'Reference', 'Customer', 'Staff', 'Sale Ref', 'Products', 'Qty'],
            $records->map(fn ($r) => [
                $r->return_date?->format('Y-m-d'), $r->invoice_no ?? ('#' . $r->id), $r->customer?->name ?? '-', $r->staff?->name ?? '-',
                $r->sale?->invoice_no ?? ($r->sale ? ('#' . $r->sale->id) : '-'),
                $r->details->map(fn ($d) => $d->product?->name)->filter()->join(', '),
                $r->details->sum('qty'),
            ]),
            $from, $to, 'returns', 'ProductReturn'
        );
    }

    private function purchasesQuery(Carbon $from, Carbon $to)
    {
        return Purchase::with(['supplier', 'staff', 'details.product'])
            ->whereBetween('purchase_date', [$from, $to])
            ->latest('purchase_date');
    }

    /**
     * Real website orders, excluding cancelled ones — the actual sales
     * record for this store, since it doesn't sell in person.
     */
    private function ordersQuery(Carbon $from, Carbon $to)
    {
        return Order::with(['user', 'items'])
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$from, $to])
            ->latest('created_at');
    }

    private function ordersDailySeries(Carbon $from, Carbon $to)
    {
        return DB::table('orders')
            ->where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as d, COUNT(*) as qty, SUM(total) as total')
            ->groupBy('d')
            ->orderBy('d')
            ->get();
    }

    private function salesQuery(Carbon $from, Carbon $to)
    {
        return Sale::with(['customer', 'staff', 'details.product'])
            ->whereBetween('sale_date', [$from, $to])
            ->latest('sale_date');
    }

    private function returnsQuery(Carbon $from, Carbon $to)
    {
        return ProductReturn::with(['customer', 'staff', 'sale', 'details.product'])
            ->whereBetween('return_date', [$from, $to])
            ->latest('return_date');
    }

    /**
     * Daily qty (and, unless $withAmount is false, revenue) totals for the
     * given date range — feeds the Chart.js line chart on each report page.
     */
    private function dailySeries(
        string $table,
        string $dateColumn,
        string $detailsTable,
        string $fk,
        Carbon $from,
        Carbon $to,
        bool $withAmount = true
    ) {
        $query = DB::table($table)
            ->join($detailsTable, "{$detailsTable}.{$fk}", '=', "{$table}.id")
            ->whereBetween("{$table}.{$dateColumn}", [$from, $to]);

        if ($withAmount) {
            $query->selectRaw("{$table}.{$dateColumn} as d, SUM({$detailsTable}.qty) as qty, SUM({$detailsTable}.qty * {$detailsTable}.unit_price) as total");
        } else {
            $query->selectRaw("{$table}.{$dateColumn} as d, SUM({$detailsTable}.qty) as qty");
        }

        return $query->groupBy("{$table}.{$dateColumn}")
            ->orderBy("{$table}.{$dateColumn}")
            ->get();
    }

    private function streamCsv(string $slug, array $header, $rows, Carbon $from, Carbon $to, string $entityType)
    {
        AuditLogger::log(
            action: "reports.{$slug}.export_csv",
            entityType: $entityType,
            entityId: null,
            meta: ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'count' => $rows->count(), 'by' => auth()->user()?->email]
        );

        $filename = "{$slug}_{$from->format('Ymd')}_{$to->format('Ymd')}.csv";

        return response()->stream(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, Csv::sanitizeRow($header), escape: '\\');
            foreach ($rows as $row) {
                fputcsv($out, Csv::sanitizeRow((array) $row), escape: '\\');
            }
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ]);
    }

    private function streamPdf(string $title, array $header, $rows, Carbon $from, Carbon $to, string $slug, string $entityType)
    {
        AuditLogger::log(
            action: "reports.{$slug}.export_pdf",
            entityType: $entityType,
            entityId: null,
            meta: ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'count' => $rows->count(), 'by' => auth()->user()?->email]
        );

        $filename = "{$slug}_{$from->format('Ymd')}_{$to->format('Ymd')}.pdf";

        $pdf = Pdf::loadView('admin.reports.pdf.table', [
            'title' => $title,
            'header' => $header,
            'rows' => $rows,
            'from' => $from,
            'to' => $to,
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}
