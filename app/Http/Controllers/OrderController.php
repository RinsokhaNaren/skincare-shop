<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function mine(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items')
            ->latest()
            ->paginate(10);

        return view('store.my_orders', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        abort_if($order->user_id !== $request->user()->id, 403);
        $order->load('items', 'paymentMethod', 'deliveryMethod', 'pickupLocation');
        return view('store.order_show', compact('order'));
    }

    public function invoice(Request $request, Order $order)
    {
        abort_if($order->user_id !== $request->user()->id, 403);
        $order->load('items', 'paymentMethod', 'deliveryMethod', 'pickupLocation');
        return view('store.invoice', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        // only allow cancel if not shipped/completed
        if (in_array($order->status, ['shipped','completed'])) {
            return back()->with('error', 'Cannot cancel after shipping/completion.');
        }
        if ($order->status === 'cancelled') {
            return back()->with('success', 'Order already cancelled.');
        }

        return DB::transaction(function () use ($order, $request) {
            $order->load('items');

            // Variant-sold items restore to the variant's own stock; everything
            // else restores to the parent product — mirrors how checkout decrements.
            $variantIds = $order->items->pluck('product_variant_id')->filter()->unique()->values()->all();
            $productIds = $order->items->whereNull('product_variant_id')->pluck('product_id')->filter()->unique()->values()->all();

            $variants = $variantIds ? ProductVariant::whereIn('id', $variantIds)->lockForUpdate()->get()->keyBy('id') : collect();
            $products = $productIds ? Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id') : collect();

            foreach ($order->items as $item) {
                if ($item->product_variant_id && isset($variants[$item->product_variant_id])) {
                    $variant = $variants[$item->product_variant_id];
                    $old = $variant->stock;
                    $variant->increment('stock', $item->quantity);
                    $variant->refresh();
                    $variant->logStockChange($item->quantity, 'cancel', $request->user()->id, "Order #{$order->id} cancelled", $old, $variant->stock);
                } elseif (isset($products[$item->product_id])) {
                    $product = $products[$item->product_id];
                    $old = $product->stock;
                    $product->increment('stock', $item->quantity);
                    $product->refresh();
                    $product->logStockChange($item->quantity, 'cancel', $request->user()->id, "Order #{$order->id} cancelled", $old, $product->stock);
                }
            }

            $order->update(['status' => 'cancelled']);

            return back()->with('success', 'Order cancelled and stock restored.');
        });
    }
}

