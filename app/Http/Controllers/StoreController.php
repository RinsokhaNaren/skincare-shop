<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        // ✅ Load banners for homepage carousel
        $banners = Banner::activeNow('home_hero')->get();

        // ✅ Featured products
        $featured = Product::query()
            ->where('is_active', 1)
            ->withCount('variants')
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews')
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::orderBy('name')->take(6)->get();

        // ✅ Latest blog posts (brief preview, like the product grid)
        $latestPosts = BlogPost::published()
            ->with('category', 'author')
            ->latest('published_at')
            ->take(3)
            ->get();

        // ✅ Return ONCE
        return view('store.home', compact('featured', 'banners', 'categories', 'latestPosts'));
    }

    public function products(Request $request)
    {
        $q = Product::query()
            ->where('is_active', 1)
            ->with('category')
            ->withCount('variants')
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews');

        if ($request->filled('search')) {
            $search = $request->search;
            $q->where(function ($qq) use ($search) {
                $qq->where('name', 'like', "%{$search}%")
                   ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $q->whereHas('category', fn ($c) => $c->where('slug', $request->category));
        }

        // ✅ in_stock works for products with OR without variants
        if ($request->boolean('in_stock')) {
            $q->where(function ($qq) {
                $qq->where(function ($q1) {
                    $q1->whereDoesntHave('variants')
                       ->where('stock', '>', 0);
                })->orWhere(function ($q2) {
                    $q2->whereHas('variants', function ($vv) {
                        $vv->where('is_active', 1)->where('stock', '>', 0);
                    });
                });
            });
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'price_asc') $q->orderBy('price', 'asc');
            if ($request->sort === 'price_desc') $q->orderBy('price', 'desc');
            if ($request->sort === 'newest') $q->latest();
        } else {
            $q->latest();
        }

        $products = $q->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('store.products', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        abort_if((int)$product->is_active !== 1, 404);

        $product->load([
            'category',
            'variants' => fn ($q) => $q->where('is_active', 1)->orderBy('name'),
            'images',
        ]);

        $approvedReviews = $product->approvedReviews()
            ->with('user')
            ->latest()
            ->get();

        $avgRating = round((float) $product->approvedReviews()->avg('rating'), 1);
        $reviewsCount = $product->approvedReviews()->count();

        $related = Product::query()
            ->where('is_active', 1)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->withCount('variants')
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews')
            ->latest()
            ->take(4)
            ->get();

        return view('store.show', compact('product', 'approvedReviews', 'avgRating', 'reviewsCount', 'related'));
    }
}