<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\AuditLogger;
use App\Support\Csv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = Order::query()->with('user');

        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(function ($qq) use ($s) {
                $qq->where('id', $s)
                   ->orWhere('full_name', 'like', "%{$s}%")
                   ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $orders = $q->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'user', 'paymentMethod', 'deliveryMethod', 'pickupLocation');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update status + notify customer + audit log
     */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,shipped,completed,cancelled'],
        ]);

        $old = $order->status;
        $new = $data['status'];

        if ($old === $new) {
            return back()->with('success', 'No changes made.');
        }

        $order->update(['status' => $new]);

        // ✅ Audit log
        AuditLogger::log(
            action: 'order.status_updated',
            entityType: 'Order',
            entityId: $order->id,
            meta: [
                'old' => $old,
                'new' => $new,
                'by' => auth()->user()?->email,
            ]
        );

        // ✅ email customer
        if ($order->user && $order->user->email) {
            $order->load('items');
            Mail::to($order->user->email)->queue(
                new OrderStatusUpdated($order, $old, $new)
            );
        }

        return back()->with('success', 'Order status updated and customer notified.');
    }

    /**
     * Cancel order + restore stock (product + variant) + notify + audit
     */
    public function cancel(Order $order)
    {
        if ($order->status === 'cancelled') {
            return back()->with('success', 'Order already cancelled.');
        }

        if (in_array($order->status, ['completed'])) {
            return back()->with('error', 'Cannot cancel a completed order.');
        }

        return DB::transaction(function () use ($order) {
            $order->load('items', 'user');

            $oldStatus = $order->status;

            // Prepare IDs
            $productIds = $order->items->pluck('product_id')->filter()->unique()->values()->all();

            // Support both keys: variant_id or product_variant_id
            $variantIds = $order->items->pluck('variant_id')->filter()->all();
            if (empty($variantIds)) {
                $variantIds = $order->items->pluck('product_variant_id')->filter()->all();
            }
            $variantIds = collect($variantIds)->unique()->values()->all();

            // Lock rows
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            $variants = collect();
            if (!empty($variantIds)) {
                $variants = ProductVariant::whereIn('id', $variantIds)->lockForUpdate()->get()->keyBy('id');
            }

            $restored = [];

            foreach ($order->items as $item) {

                $vid = $item->variant_id ?? $item->product_variant_id ?? null;

                // ✅ Restore variant stock if exists
                if ($vid && isset($variants[$vid])) {
                    $v = $variants[$vid];
                    $old = $v->stock;

                    $v->increment('stock', $item->quantity);
                    $v->refresh();

                    // If you have stock log on variants:
                    if (method_exists($v, 'logStockChange')) {
                        $v->logStockChange(
                            change: +$item->quantity,
                            action: 'cancel',
                            userId: auth()->id(),
                            note: "Cancel Order #{$order->id}",
                            oldStock: $old,
                            newStock: $v->stock
                        );
                    }

                    $restored[] = [
                        'type' => 'variant',
                        'variant_id' => $v->id,
                        'product_id' => $item->product_id,
                        'qty' => $item->quantity,
                        'old_stock' => $old,
                        'new_stock' => $v->stock,
                    ];

                    continue;
                }

                // ✅ Otherwise restore product stock
                if (isset($products[$item->product_id])) {
                    $p = $products[$item->product_id];
                    $old = $p->stock;

                    $p->increment('stock', $item->quantity);
                    $p->refresh();

                    if (method_exists($p, 'logStockChange')) {
                        $p->logStockChange(
                            change: +$item->quantity,
                            action: 'cancel',
                            userId: auth()->id(),
                            note: "Cancel Order #{$order->id}",
                            oldStock: $old,
                            newStock: $p->stock
                        );
                    }

                    $restored[] = [
                        'type' => 'product',
                        'product_id' => $p->id,
                        'qty' => $item->quantity,
                        'old_stock' => $old,
                        'new_stock' => $p->stock,
                    ];
                }
            }

            // update status
            $order->update(['status' => 'cancelled']);

            // ✅ Audit log
            AuditLogger::log(
                action: 'order.cancelled',
                entityType: 'Order',
                entityId: $order->id,
                meta: [
                    'old' => $oldStatus,
                    'new' => 'cancelled',
                    'stock_restored' => $restored,
                    'by' => auth()->user()?->email,
                ]
            );

            // ✅ email customer (queued)
            if ($order->user && $order->user->email) {
                $order->load('items');
                Mail::to($order->user->email)->queue(
                    new OrderStatusUpdated($order, $oldStatus, 'cancelled')
                );
            }

            return back()->with('success', 'Order cancelled, stock restored, customer notified.');
        });
    }

    /**
     * Mark paid + optional status update + audit log + email
     */
    public function markPaid(Order $order)
    {
        $oldStatus = $order->status;
        $oldPayment = $order->payment_status;

        $order->update([
            'payment_status' => 'paid',
            'status' => $order->status === 'pending' ? 'paid' : $order->status,
        ]);

        $newStatus = $order->status;
        $newPayment = $order->payment_status;

        // ✅ Audit log
        AuditLogger::log(
            action: 'order.mark_paid',
            entityType: 'Order',
            entityId: $order->id,
            meta: [
                'payment_old' => $oldPayment,
                'payment_new' => $newPayment,
                'status_old' => $oldStatus,
                'status_new' => $newStatus,
                'by' => auth()->user()?->email,
            ]
        );

        // ✅ email customer if status changed
        if ($order->user && $order->user->email) {
            if ($oldStatus !== $newStatus) {
                $order->load('items');
                Mail::to($order->user->email)->queue(
                    new OrderStatusUpdated($order, $oldStatus, $newStatus)
                );
            }
        }

        return back()->with('success', 'Marked as paid.');
    }

    /**
     * Export CSV + audit log
     */
    public function exportCsv(Request $request)
    {
        $q = Order::query()->with('user', 'deliveryMethod', 'pickupLocation');

        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(function ($qq) use ($s) {
                $qq->where('id', $s)
                  ->orWhere('full_name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        $orders = $q->latest()->get();

        // ✅ Audit log export
        AuditLogger::log(
            action: 'orders.export_csv',
            entityType: 'Order',
            entityId: null,
            meta: [
                'filters' => [
                    'search' => $request->search,
                    'status' => $request->status,
                ],
                'count' => $orders->count(),
                'by' => auth()->user()?->email,
            ]
        );

        $filename = 'orders_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($orders) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Order ID','Date','Customer Name','Email','Phone',
                'Status','Payment Method','Payment Status',
                'Subtotal','Discount','Coupon','Delivery Method','Pickup Location','Shipping','Total',
            ], escape: '\\');

            foreach ($orders as $o) {
                // full_name/phone/coupon_code are customer-supplied at checkout —
                // sanitize every exported cell so a value like "=HYPERLINK(...)"
                // can't execute as a formula when a spreadsheet opens this file.
                fputcsv($out, Csv::sanitizeRow([
                    $o->id,
                    optional($o->created_at)->format('Y-m-d H:i:s'),
                    $o->full_name,
                    optional($o->user)->email,
                    $o->phone,
                    $o->status,
                    $o->payment_method,
                    $o->payment_status,
                    $o->subtotal,
                    $o->discount_amount,
                    $o->coupon_code,
                    optional($o->deliveryMethod)->name,
                    optional($o->pickupLocation)->name,
                    $o->shipping_fee,
                    $o->total,
                ]), escape: '\\');
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}