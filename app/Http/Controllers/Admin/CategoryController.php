<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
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
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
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
            'image_path' => $imagePath,
        ]);

        // ✅ Audit log: category created
        AuditLogger::log('category.created', 'Category', $category->id, [
            'name' => $category->name,
            'slug' => $category->slug,
            'image_path' => $category->image_path,
            'by' => auth()->user()?->email,
        ]);

        return redirect()->route('admin.categories.index')->with('success','Category created.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $old = $category->only(['name','slug','image_path']);

        $data = $request->validate([
            'name' => ['required','string','max:120','unique:categories,name,'.$category->id],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_image' => ['nullable','boolean'],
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
        } elseif ($request->boolean('remove_image') && $category->image_path) {
            Storage::disk('public')->delete($category->image_path);
            $imagePath = null;
        }

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
            'image_path' => $imagePath,
        ]);

        $new = $category->only(['name','slug','image_path']);

        // ✅ Audit log: category updated
        AuditLogger::log('category.updated', 'Category', $category->id, [
            'old' => $old,
            'new' => $new,
            'by' => auth()->user()?->email,
        ]);

        return redirect()->route('admin.categories.index')->with('success','Category updated.');
    }

    public function destroy(Category $category)
    {
        $snapshot = $category->only(['id','name','slug','image_path']);

        if ($category->image_path) {
            Storage::disk('public')->delete($category->image_path);
        }

        $category->delete();

        // ✅ Audit log: category deleted
        AuditLogger::log('category.deleted', 'Category', $snapshot['id'], [
            'deleted' => $snapshot,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success','Category deleted.');
    }
}