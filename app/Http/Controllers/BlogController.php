<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $q = BlogPost::query()
            ->where('is_published', 1) // ✅ ONLY THIS (no published_at check)
            ->with(['category','author'])
            ->latest('published_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $q->where(function($qq) use ($s){
                $qq->where('title', 'like', "%$s%")
                   ->orWhere('excerpt', 'like', "%$s%");
            });
        }

        if ($request->filled('category')) {
            $slug = $request->category;
            $q->whereHas('category', fn($c) => $c->where('slug', $slug));
        }

        $posts = $q->paginate(9)->withQueryString();
        $categories = BlogCategory::orderBy('name')->get();

        return view('store.blog.index', compact('posts','categories'));
    }

    public function show(BlogPost $post)
    {
        // ✅ Only allow viewing if published
        abort_if(!$post->is_published, 404);

        $post->increment('views');
        $post->load(['category','author']);

        return view('store.blog.show', compact('post'));
    }
}