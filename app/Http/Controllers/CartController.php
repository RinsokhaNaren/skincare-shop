<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        return view('store.cart', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        // ✅ 1) Always validate qty
        $request->validate([
            'qty' => ['nullable','integer','min:1'],
            'variant_id' => ['nullable','integer'],
        ]);

        $qty = max(1, (int) $request->input('qty', 1));

        // ✅ 2) Hard check active
        if ((int) $product->is_active !== 1) {
            return back()->with('error', 'Product not available.');
        }

        $variantId = (int) $request->input('variant_id', 0);

        // ✅ 3) If product has variants -> require choosing one
        if ($product->variants()->exists()) {

            if ($variantId <= 0) {
                return back()->with('error', 'Please choose an option (variant).');
            }

            // ✅ Make sure variant belongs to this product + active
            $variant = ProductVariant::where('id', $variantId)
                ->where('product_id', $product->id)
                ->where('is_active', 1)
                ->first();

            if (!$variant) {
                return back()->with('error', 'Invalid variant selected.');
            }

            if ($variant->stock < $qty) {
                return back()->with('error', 'Variant out of stock.');
            }

            $key = $product->id . ':' . $variant->id;

            $name = $product->name . ' - ' . $variant->name;
            $price = (float) $variant->price;
            $maxStock = (int) $variant->stock;

            $cartVariantId = $variant->id;

        } else {
            // ✅ no variants -> use product stock
            if ((int) $product->stock < $qty) {
                return back()->with('error', 'Out of stock.');
            }

            $key = $product->id . ':0';

            $name = $product->name;
            $price = (float) $product->price;
            $maxStock = (int) $product->stock;

            $cartVariantId = null;
        }

        $cart = session('cart', []);
        $currentQty = (int) ($cart[$key]['qty'] ?? 0);
        $newQty = $currentQty + $qty;

        if ($newQty > $maxStock) {
            return back()->with('error', 'Not enough stock.');
        }

        // ✅ IMPORTANT: store image_path key (matches your views)
        $cart[$key] = [
            'product_id' => $product->id,
            'variant_id' => $cartVariantId,
            'name' => $name,
            'price' => $price,
            'qty' => $newQty,
            'image_path' => $product->image_path,
        ];

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Added to cart!');
    }

    public function update(Request $request, string $key)
    {
        $request->validate(['qty' => ['required','integer','min:1']]);

        $cart = session('cart', []);
        if (!isset($cart[$key])) return back();

        $qty = max(1, (int) $request->qty);
        $item = $cart[$key];

        // ✅ re-check stock from DB
        if (!empty($item['variant_id'])) {
            $variant = ProductVariant::find($item['variant_id']);
            $max = $variant ? (int)$variant->stock : 0;
        } else {
            $product = Product::find($item['product_id']);
            $max = $product ? (int)$product->stock : 0;
        }

        if ($qty > $max) {
            return back()->with('error', 'Not enough stock.');
        }

        $cart[$key]['qty'] = $qty;
        session(['cart' => $cart]);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item removed.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared.');
    }
}
