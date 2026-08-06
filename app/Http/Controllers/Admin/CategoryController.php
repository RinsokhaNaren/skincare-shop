<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->paginate(10)->withQueryString();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120','unique:categories,name'],
            'description' => ['nullable','string'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'seo_title' => ['nullable','string','max:160'],
            'seo_description' => ['nullable','string','max:255'],
            'canonical_url' => ['nullable','string','max:255'],
        ]);

        $slug = Str::slug($data['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $category = Category::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'image_path' => $imagePath,
            'seo_title' => $data['seo_title'] ?? null,
            'seo_description' => $data['seo_description'] ?? null,
            'canonical_url' => $data['canonical_url'] ?? null,
        ]);

        // ✅ Audit log: category created
        AuditLogger::log('category.created', 'Category', $category->id, [
            'name' => $category->name,
            'slug' => $category->slug,
            'by' => Auth::user()?->email,
        ]);

        return redirect()->route('admin.categories.index')->with('success','Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $old = $category->only(['name','slug']);

        $data = $request->validate([
            'name' => ['required','string','max:120','unique:categories,name,'.$category->id],
            'description' => ['nullable','string'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'seo_title' => ['nullable','string','max:160'],
            'seo_description' => ['nullable','string','max:255'],
            'canonical_url' => ['nullable','string','max:255'],
        ]);

        $slug = Str::slug($data['name']);
        if ($slug !== $category->slug && Category::where('slug', $slug)->where('id','!=',$category->id)->exists()) {
            $slug .= '-' . time();
        }

        $imagePath = $category->image_path;
        if ($request->hasFile('image')) {
            if ($category->image_path) {
                Storage::disk('public')->delete($category->image_path);
            }
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'image_path' => $imagePath,
            'seo_title' => $data['seo_title'] ?? null,
            'seo_description' => $data['seo_description'] ?? null,
            'canonical_url' => $data['canonical_url'] ?? null,
        ]);

        $new = $category->only(['name','slug']);

        // ✅ Audit log: category updated
        AuditLogger::log('category.updated', 'Category', $category->id, [
            'old' => $old,
            'new' => $new,
            'by' => Auth::user()?->email,
        ]);

        return redirect()->route('admin.categories.index')->with('success','Category updated.');
    }

    public function destroy(Category $category)
    {
        $snapshot = $category->only(['id','name','slug']);

        if ($category->image_path) {
            Storage::disk('public')->delete($category->image_path);
        }

        $category->delete();

        // ✅ Audit log: category deleted
        AuditLogger::log('category.deleted', 'Category', $snapshot['id'], [
            'deleted' => $snapshot,
            'by' => Auth::user()?->email,
        ]);

        return back()->with('success','Category deleted.');
    }
}
