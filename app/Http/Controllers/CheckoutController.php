<?php

namespace App\Http\Controllers;

use App\Mail\AdminNewOrder;
use App\Mail\OrderPlaced;
use App\Models\Coupon;
use App\Models\DeliveryMethod;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PaymentMethod;
use App\Models\PickupLocation;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Notifications\NewOrderPlaced;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class CheckoutController extends Controller
{
    public function form()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['qty']);

        $paymentMethods = PaymentMethod::where('is_active', 1)->orderBy('sort_order')->get();
        $deliveryMethods = DeliveryMethod::where('is_active', 1)->orderBy('sort_order')->get();
        $shipping = (float) ($deliveryMethods->first()->shipping_fee ?? 0);
        $pickupLocations = PickupLocation::where('is_active', 1)->orderBy('sort_order')->orderBy('name')->get();

        $provinces = config('cambodia.provinces');

        // ✅ Auto-fill checkout from saved address
        $address = auth()->user()->address;

        return view('store.checkout', compact('cart', 'subtotal', 'shipping', 'address', 'paymentMethods', 'deliveryMethods', 'pickupLocations', 'provinces'));
    }

    public function place(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Cart is empty.');
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'in:'.implode(',', config('cambodia.provinces'))],
            'country' => ['nullable', 'string', 'max:120'],

            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'delivery_method_id' => ['required', 'exists:delivery_methods,id'],
            'pickup_location_id' => ['nullable', 'exists:pickup_locations,id'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'payment_slip' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $paymentMethod = PaymentMethod::where('is_active', 1)->find($data['payment_method_id']);
        $deliveryMethod = DeliveryMethod::where('is_active', 1)->find($data['delivery_method_id']);

        if (!$paymentMethod || !$deliveryMethod) {
            return back()->withInput()->with('error', 'Please choose a valid payment and delivery method.');
        }

        $pickupLocation = null;
        if ($deliveryMethod->is_pickup) {
            $pickupLocation = PickupLocation::where('is_active', 1)->find($data['pickup_location_id'] ?? null);
            if (!$pickupLocation) {
                return back()->withInput()->with('error', 'Please choose a pickup branch.');
            }
        }

        try {
            $order = DB::transaction(function () use ($cart, $data, $request, $paymentMethod, $deliveryMethod, $pickupLocation) {

                // ✅ Extract IDs from cart items (variant-safe)
                $productIds = collect($cart)->pluck('product_id')->unique()->values()->all();
                $variantIds = collect($cart)->pluck('variant_id')->filter()->unique()->values()->all();

                // ✅ Lock rows to prevent oversell
                $products = Product::whereIn('id', $productIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $variants = collect();
                if (!empty($variantIds)) {
                    $variants = ProductVariant::whereIn('id', $variantIds)
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');
                }

                // ✅ Re-check stock
                foreach ($cart as $it) {
                    $pid = $it['product_id'];
                    $vid = $it['variant_id'] ?? null;

                    $p = $products[$pid] ?? null;
                    if (!$p || !$p->is_active) {
                        throw new \Exception('Some items are no longer available.');
                    }

                    if (!empty($vid)) {
                        $v = $variants[$vid] ?? null;
                        if (!$v || !$v->is_active || (int)$v->product_id !== (int)$pid) {
                            throw new \Exception("Invalid variant for {$p->name}.");
                        }
                        if ($v->stock < $it['qty']) {
                            throw new \Exception("Not enough stock for {$it['name']}.");
                        }
                    } else {
                        if ($p->stock < $it['qty']) {
                            throw new \Exception("Not enough stock for {$it['name']}.");
                        }
                    }
                }

                // ✅ Totals
                $subtotal = collect($cart)->sum(fn ($i) => $i['price'] * $i['qty']);

                // ✅ Coupon
                $couponSession = session('coupon');
                $discount = 0;
                $couponId = null;
                $couponCode = null;

                if ($couponSession) {
                    $coupon = Coupon::find($couponSession['id']);
                    if ($coupon && $coupon->isValidNow((float) $subtotal)) {
                        $discount = $coupon->calculateDiscount((float) $subtotal);
                        $couponId = $coupon->id;
                        $couponCode = $coupon->code;
                    } else {
                        session()->forget('coupon');
                    }
                }

                $shipping = (float) $deliveryMethod->shipping_fee;
                $total = max(0, ($subtotal - $discount) + $shipping);

                // ✅ Upload slip
                $slipPath = null;
                if ($request->hasFile('payment_slip')) {
                    $slipPath = $request->file('payment_slip')->store('payments', 'public');
                }

                // ✅ Create order
                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'status' => 'pending',

                    'payment_method' => $paymentMethod->slug,
                    'payment_method_id' => $paymentMethod->id,
                    'payment_status' => 'unpaid',
                    'payment_reference' => $data['payment_reference'] ?? null,
                    'payment_slip' => $slipPath,

                    'subtotal' => $subtotal,
                    'shipping_fee' => $shipping,
                    'delivery_method_id' => $deliveryMethod->id,
                    'pickup_location_id' => $pickupLocation?->id,

                    'coupon_id' => $couponId,
                    'coupon_code' => $couponCode,
                    'discount_amount' => $discount,

                    'total' => $total,

                    'full_name' => $data['full_name'],
                    'phone' => $data['phone'],
                    'address_line' => $data['address_line'],
                    'city' => $data['city'] ?? null,
                    'country' => $data['country'] ?? 'Cambodia',
                ]);

                // ✅ Create order items + decrement stock + logs
                foreach ($cart as $it) {
                    $pid = $it['product_id'];
                    $vid = $it['variant_id'] ?? null;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $pid,

                        // ✅ IMPORTANT: use product_variant_id column name
                        'product_variant_id' => !empty($vid) ? $vid : null,

                        'product_name' => $it['name'],     // already includes " - 50ml"
                        'unit_price' => $it['price'],
                        'quantity' => $it['qty'],
                        'line_total' => $it['price'] * $it['qty'],
                    ]);

                    if (!empty($vid)) {
                        $v = $variants[$vid];
                        $old = $v->stock;

                        $v->decrement('stock', $it['qty']);
                        $v->refresh();

                        // log variant change
                        $v->logStockChange(
                            change: -$it['qty'],
                            action: 'checkout',
                            userId: $request->user()->id,
                            note: "Order #{$order->id}",
                            oldStock: $old,
                            newStock: $v->stock
                        );
                    } else {
                        $p = $products[$pid];
                        $old = $p->stock;

                        $p->decrement('stock', $it['qty']);
                        $p->refresh();

                        // log product change
                        $p->logStockChange(
                            change: -$it['qty'],
                            action: 'checkout',
                            userId: $request->user()->id,
                            note: "Order #{$order->id}",
                            oldStock: $old,
                            newStock: $p->stock
                        );
                    }
                }

                if ($couponId) {
                    Coupon::where('id', $couponId)->increment('used_count');
                }

                return $order;
            });

            // ✅ Email (outside transaction)
            try {
                $order->load('items', 'user', 'pickupLocation');

                Mail::to($request->user()->email)->queue(new OrderPlaced($order));

                $adminEmails = array_filter(array_map('trim', explode(',', env('ADMIN_EMAIL', ''))));
                if (!empty($adminEmails)) {
                    Mail::to($adminEmails)->queue(new AdminNewOrder($order));
                }
            } catch (\Throwable $e) {
                Log::error('Order email failed: ' . $e->getMessage());
            }

            // ✅ In-app notification bell for admins/employees
            try {
                $staff = User::permission('orders.view')->get();
                if ($staff->isNotEmpty()) {
                    Notification::send($staff, new NewOrderPlaced($order));
                }
            } catch (\Throwable $e) {
                Log::error('Order notification failed: ' . $e->getMessage());
            }

            session()->forget('cart');
            session()->forget('coupon');

            return redirect()->route('orders.thankyou', $order);

        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}