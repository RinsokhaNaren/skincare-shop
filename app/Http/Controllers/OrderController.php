<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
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
        $order->load('items');
        return view('store.order_show', compact('order'));
    }

    public function invoice(Request $request, Order $order)
    {
        abort_if($order->user_id !== $request->user()->id, 403);
        $order->load('items');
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

        return DB::transaction(function () use ($order) {
            $order->load('items');

            // lock products and restore stock
            $productIds = $order->items->pluck('product_id')->all();
            $products = Product::whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id');

            foreach ($order->items as $item) {
                if (isset($products[$item->product_id])) {
                    $products[$item->product_id]->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);

            return back()->with('success', 'Order cancelled and stock restored.');
        });
    }
}

