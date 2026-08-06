<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::orderBy('name')->paginate(15);
        return view('admin.blog.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.blog.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120','unique:blog_categories,name'],
        ]);

        $slug = Str::slug($data['name']);
        if (BlogCategory::where('slug',$slug)->exists()) $slug .= '-'.time();

        $cat = BlogCategory::create(['name'=>$data['name'], 'slug'=>$slug]);

        AuditLogger::log('blog_category.created','BlogCategory',$cat->id,[
            'name'=>$cat->name,'slug'=>$cat->slug,'by'=>auth()->user()?->email
        ]);

        return redirect()->route('admin.blog.categories.index')->with('success','Blog category created.');
    }

    public function edit(BlogCategory $category)
    {
        return view('admin.blog.categories.edit', compact('category'));
    }

    public function update(Request $request, BlogCategory $category)
    {
        $old = $category->only(['name','slug']);

        $data = $request->validate([
            'name' => ['required','string','max:120','unique:blog_categories,name,'.$category->id],
        ]);

        $slug = Str::slug($data['name']);
        if ($slug !== $category->slug && BlogCategory::where('slug',$slug)->where('id','!=',$category->id)->exists()) {
            $slug .= '-'.time();
        }

        $category->update(['name'=>$data['name'], 'slug'=>$slug]);

        AuditLogger::log('blog_category.updated','BlogCategory',$category->id,[
            'old'=>$old,'new'=>$category->only(['name','slug']),'by'=>auth()->user()?->email
        ]);

        return redirect()->route('admin.blog.categories.index')->with('success','Blog category updated.');
    }

    public function destroy(BlogCategory $category)
    {
        $snap = $category->only(['id','name','slug']);
        $category->delete();

        AuditLogger::log('blog_category.deleted','BlogCategory',$snap['id'],[
            'deleted'=>$snap,'by'=>auth()->user()?->email
        ]);

        return back()->with('success','Blog category deleted.');
    }
}