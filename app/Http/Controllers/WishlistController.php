<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = WishlistItem::with('product.category')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(12);

        return view('store.wishlist', compact('items'));
    }

    public function toggle(Request $request, Product $product)
    {
        if (!$product->is_active) {
            return back()->with('error', 'Product not available.');
        }

        $userId = $request->user()->id;

        $existing = WishlistItem::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Removed from wishlist.');
        }

        WishlistItem::create([
            'user_id' => $userId,
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Added to wishlist.');
    }

    public function remove(Request $request, WishlistItem $wishlistItem)
    {
        abort_if($wishlistItem->user_id !== $request->user()->id, 403);
        $wishlistItem->delete();
        return back()->with('success', 'Removed from wishlist.');
    }
}

