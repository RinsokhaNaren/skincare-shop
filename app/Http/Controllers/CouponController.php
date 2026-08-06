<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function apply(Request $request)
    {
        $data = $request->validate([
            'code' => ['required','string','max:30'],
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Cart is empty.');
        }

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);

        $code = strtoupper(trim($data['code']));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon || !$coupon->isValidNow((float)$subtotal)) {
            return back()->with('error', 'Invalid or expired coupon (or minimum not met).');
        }

        $discount = $coupon->calculateDiscount((float)$subtotal);

        session([
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'type' => $coupon->type,
                'value' => (float)$coupon->value,
                'discount' => (float)$discount,
                'min_subtotal' => (float)$coupon->min_subtotal,
            ]
        ]);

        return back()->with('success', "Coupon applied: {$coupon->code}");
    }

    public function remove()
    {
        session()->forget('coupon');
        return back()->with('success', 'Coupon removed.');
    }
}

