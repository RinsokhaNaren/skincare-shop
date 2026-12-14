<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::query()->with(['category', 'brand']);

        if ($request->filled('search')) {
            $search = $request->search;
            $q->where(function ($qq) use ($search) {
                $qq->where('name', 'like', "%{$search}%")
                   ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $q->where('category_id', $request->category_id);
        }

        if ($request->filled('brand_id')) {
            $q->where('brand_id', $request->brand_id);
        }

        if ($request->filled('stock')) {
            if ($request->stock === 'in') $q->where('stock', '>', 0);
            if ($request->stock === 'out') $q->where('stock', '=', 0);
            if ($request->stock === 'low') $q->whereBetween('stock', [1, 5]);
        }

        if ($request->filled('active')) {
            if ($request->active === '1') $q->where('is_active', true);
            if ($request->active === '0') $q->where('is_active', false);
        }

        $products = $q->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();

        return view('admin.products.index', compact('products','categories', 'brands'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required','exists:categories,id'],
            'brand_id' => ['nullable','exists:brands,id'],
            'name' => ['required','string','max:160'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'cost' => ['nullable','numeric','min:0'],
            'stock' => ['required','integer','min:0'],
            'is_active' => ['nullable','boolean'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        $slug = Str::slug($data['name']);
        $slug = Product::where('slug', $slug)->exists() ? $slug.'-'.time() : $slug;

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'category_id' => $data['category_id'],
            'brand_id' => $data['brand_id'] ?? null,
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'cost' => $data['cost'] ?? 0,
            'stock' => $data['stock'],
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        // ✅ Audit log: product created
        AuditLogger::log('product.created', 'Product', $product->id, [
            'name' => $product->name,
            'price' => $product->price,
            'stock' => $product->stock,
            'is_active' => $product->is_active,
            'category_id' => $product->category_id,
            'brand_id' => $product->brand_id,
            'image_path' => $product->image_path,
            'by' => auth()->user()?->email,
        ]);

        // ✅ Audit log: image uploaded (if any)
        if ($imagePath) {
            AuditLogger::log('product.image_uploaded', 'Product', $product->id, [
                'new_image' => $imagePath,
                'by' => auth()->user()?->email,
            ]);
        }

        return redirect()->route('admin.products.index')->with('success','Product created.');
    }

    public function edit(Product $product)
    {
        $product->load('variants', 'images');
        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        return view('admin.products.edit', compact('product','categories', 'brands'));
    }

    public function update(Request $request, Product $product)
    {
        $old = $product->only(['category_id','brand_id','name','slug','description','price','cost','stock','is_active','image_path']);

        $data = $request->validate([
            'category_id' => ['required','exists:categories,id'],
            'brand_id' => ['nullable','exists:brands,id'],
            'name' => ['required','string','max:160'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'cost' => ['nullable','numeric','min:0'],
            'stock' => ['required','integer','min:0'],
            'is_active' => ['nullable','boolean'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        $slug = Str::slug($data['name']);
        if ($slug !== $product->slug && Product::where('slug',$slug)->where('id','!=',$product->id)->exists()) {
            $slug .= '-'.time();
        }

        // Handle image change
        $newImagePath = $product->image_path;
        if ($request->hasFile('image')) {
            if ($product->image_path) Storage::disk('public')->delete($product->image_path);
            $newImagePath = $request->file('image')->store('products', 'public');
        }

        $oldStock = (int)$product->getOriginal('stock');

        $product->update([
            'category_id' => $data['category_id'],
            'brand_id' => $data['brand_id'] ?? null,
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'cost' => $data['cost'] ?? 0,
            'stock' => $data['stock'],
            'is_active' => $request->boolean('is_active', true),
            'image_path' => $newImagePath,
        ]);

        $new = $product->only(['category_id','brand_id','name','slug','description','price','cost','stock','is_active','image_path']);

        // ✅ Audit log: product updated
        AuditLogger::log('product.updated', 'Product', $product->id, [
            'old' => $old,
            'new' => $new,
            'by' => auth()->user()?->email,
        ]);

        // ✅ Audit log: stock set (if changed)
        $newStock = (int)$product->stock;
        $diff = $newStock - $oldStock;

        if ($diff !== 0) {
            // keep your stock change log
            $product->logStockChange(
                change: $diff,
                action: 'admin_update',
                userId: auth()->user()->id,
                note: "Admin updated stock",
                oldStock: $oldStock,
                newStock: $newStock
            );

            AuditLogger::log('product.stock_set', 'Product', $product->id, [
                'old_stock' => $oldStock,
                'new_stock' => $newStock,
                'diff' => $diff,
                'by' => auth()->user()?->email,
            ]);
        }

        // ✅ Audit log: image uploaded (if changed)
        if (($old['image_path'] ?? null) !== ($new['image_path'] ?? null)) {
            AuditLogger::log('product.image_uploaded', 'Product', $product->id, [
                'old_image' => $old['image_path'] ?? null,
                'new_image' => $new['image_path'] ?? null,
                'by' => auth()->user()?->email,
            ]);
        }

        return redirect()->route('admin.products.index')->with('success','Product updated.');
    }

    public function destroy(Product $product)
    {
        $snapshot = $product->only(['id','name','price','cost','stock','is_active','image_path','category_id','brand_id']);

        if ($product->image_path) Storage::disk('public')->delete($product->image_path);
        Storage::disk('public')->delete($product->images()->pluck('path')->all());

        $product->delete();

        // ✅ Audit log: product deleted
        AuditLogger::log('product.deleted', 'Product', $snapshot['id'], [
            'deleted' => $snapshot,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success','Product deleted.');
    }

    // --- Gallery Image Methods ---

    public function storeImages(Request $request, Product $product)
    {
        $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $nextOrder = (int) $product->images()->max('sort_order') + 1;
        $stored = [];

        foreach ($request->file('images', []) as $file) {
            $path = $file->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'sort_order' => $nextOrder++,
            ]);
            $stored[] = $path;
        }

        AuditLogger::log('product.gallery_images_added', 'Product', $product->id, [
            'added' => $stored,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success', count($stored).' image(s) added to gallery.');
    }

    public function destroyImage(Product $product, ProductImage $image)
    {
        abort_if($image->product_id !== $product->id, 404);

        Storage::disk('public')->delete($image->path);
        $image->delete();

        AuditLogger::log('product.gallery_image_deleted', 'Product', $product->id, [
            'deleted' => $image->path,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success', 'Image removed.');
    }

    public function makeCoverImage(Product $product, ProductImage $image)
    {
        abort_if($image->product_id !== $product->id, 404);

        $oldCover = $product->image_path;
        $product->update(['image_path' => $image->path]);

        // Keep the previous cover as a normal gallery entry instead of losing it.
        if ($oldCover && $oldCover !== $image->path && !$product->images()->where('path', $oldCover)->exists()) {
            ProductImage::create([
                'product_id' => $product->id,
                'path' => $oldCover,
                'sort_order' => (int) $product->images()->max('sort_order') + 1,
            ]);
        }

        AuditLogger::log('product.cover_image_changed', 'Product', $product->id, [
            'old_cover' => $oldCover,
            'new_cover' => $image->path,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success', 'Cover image updated.');
    }

    // --- Variant Methods ---

    public function storeVariant(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'sku' => ['nullable','string','max:120'],
            'price' => ['required','numeric','min:0'],
            'stock' => ['required','integer','min:0'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $variant = $product->variants()->create($data);

        // Your stock log
        $variant->logStockChange(
            (int)$variant->stock,
            'admin_update',
            auth()->user()->id,
            'Created variant',
            0,
            (int)$variant->stock
        );

        // ✅ Audit log: variant created
        AuditLogger::log('variant.created', 'ProductVariant', $variant->id, [
            'product_id' => $product->id,
            'name' => $variant->name,
            'sku' => $variant->sku,
            'price' => $variant->price,
            'stock' => $variant->stock,
            'is_active' => $variant->is_active,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success','Variant added.');
    }

    public function updateVariant(Request $request, Product $product, ProductVariant $variant)
    {
        abort_if($variant->product_id !== $product->id, 404);

        $old = $variant->only(['name','sku','price','stock','is_active']);

        $oldStock = (int)$variant->stock;

        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'sku' => ['nullable','string','max:120'],
            'price' => ['required','numeric','min:0'],
            'stock' => ['required','integer','min:0'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        $variant->update($data);

        $new = $variant->only(['name','sku','price','stock','is_active']);

        // ✅ Audit log: variant updated
        AuditLogger::log('variant.updated', 'ProductVariant', $variant->id, [
            'product_id' => $product->id,
            'old' => $old,
            'new' => $new,
            'by' => auth()->user()?->email,
        ]);

        // stock changes
        $diff = (int)$variant->stock - $oldStock;
        if ($diff !== 0) {
            $variant->logStockChange(
                $diff,
                'admin_update',
                auth()->user()->id,
                'Admin edited variant stock',
                $oldStock,
                (int)$variant->stock
            );

            AuditLogger::log('variant.stock_set', 'ProductVariant', $variant->id, [
                'product_id' => $product->id,
                'old_stock' => $oldStock,
                'new_stock' => (int)$variant->stock,
                'diff' => $diff,
                'by' => auth()->user()?->email,
            ]);
        }

        return back()->with('success','Variant updated.');
    }

    public function destroyVariant(Product $product, ProductVariant $variant)
    {
        abort_if($variant->product_id !== $product->id, 404);

        $snapshot = $variant->only(['id','name','sku','price','stock','is_active']);
        $variant->delete();

        // ✅ Audit log: variant deleted
        AuditLogger::log('variant.deleted', 'ProductVariant', $snapshot['id'], [
            'product_id' => $product->id,
            'deleted' => $snapshot,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success','Variant deleted.');
    }
}
