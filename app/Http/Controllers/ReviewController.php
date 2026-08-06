<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        abort_if(!$product->is_active, 404);

        $data = $request->validate([
            'rating' => ['required','integer','min:1','max:5'],
            'comment' => ['nullable','string','max:1000'],
        ]);

        $userId = $request->user()->id;

        // standard rule: only buyers can review
        $bought = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.user_id', $userId)
            ->whereNotIn('orders.status', ['cancelled'])
            ->where('order_items.product_id', $product->id)
            ->exists();

        if (!$bought) {
            return back()->with('error', 'You can only review products you purchased.');
        }

        // 1 review per user per product
        $existing = Review::where('product_id', $product->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            return back()->with('error', 'You already reviewed this product.');
        }

        Review::create([
            'product_id' => $product->id,
            'user_id' => $userId,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_approved' => false, // pending admin approval
        ]);

        return back()->with('success', 'Review submitted. Waiting for admin approval.');
    }
}
