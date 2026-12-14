<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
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
        ]);

        $slug = Str::slug($data['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $category = Category::create([
            'name' => $data['name'],
            'slug' => $slug,
        ]);

        // ✅ Audit log: category created
        AuditLogger::log('category.created', 'Category', $category->id, [
            'name' => $category->name,
            'slug' => $category->slug,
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
        $old = $category->only(['name','slug']);

        $data = $request->validate([
            'name' => ['required','string','max:120','unique:categories,name,'.$category->id],
        ]);

        $slug = Str::slug($data['name']);
        if ($slug !== $category->slug && Category::where('slug', $slug)->where('id','!=',$category->id)->exists()) {
            $slug .= '-' . time();
        }

        $category->update([
            'name' => $data['name'],
            'slug' => $slug,
        ]);

        $new = $category->only(['name','slug']);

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
        $snapshot = $category->only(['id','name','slug']);

        $category->delete();

        // ✅ Audit log: category deleted
        AuditLogger::log('category.deleted', 'Category', $snapshot['id'], [
            'deleted' => $snapshot,
            'by' => auth()->user()?->email,
        ]);

        return back()->with('success','Category deleted.');
    }
}