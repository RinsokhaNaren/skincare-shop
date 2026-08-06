<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $q = BlogPost::query()->with(['category','author'])->latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $q->where('title','like',"%$s%");
        }

        if ($request->filled('status')) {
            if ($request->status === 'published') $q->where('is_published',1);
            if ($request->status === 'draft') $q->where('is_published',0);
        }

        $posts = $q->paginate(15)->withQueryString();

        return view('admin.blog.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::orderBy('name')->get();
        return view('admin.blog.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'blog_category_id' => ['nullable','exists:blog_categories,id'],
            'title' => ['required','string','max:200'],
            'excerpt' => ['nullable','string','max:500'],
            'content' => ['required','string'],
            'cover_image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'is_published' => ['nullable','boolean'],
            'published_at' => ['nullable'], // ✅ we will parse manually
        ]);

        $slug = Str::slug($data['title']);
        if (BlogPost::where('slug',$slug)->exists()) $slug .= '-'.time();

        $cover = null;
        if ($request->hasFile('cover_image')) {
            $cover = $request->file('cover_image')->store('blog', 'public');
        }

        $isPublished = $request->boolean('is_published', false);

        // ✅ Fix: parse published_at safely with app timezone
        $publishedAt = null;
        if ($isPublished) {
            if ($request->filled('published_at')) {
                $publishedAt = Carbon::parse($request->published_at, config('app.timezone'));
            } else {
                $publishedAt = now();
            }
        }

        $post = BlogPost::create([
            'blog_category_id' => $data['blog_category_id'] ?? null,
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'cover_image' => $cover,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        AuditLogger::log('blog_post.created','BlogPost',$post->id,[
            'title'=>$post->title,
            'slug'=>$post->slug,
            'published'=>$post->is_published,
            'published_at'=>$post->published_at,
            'by'=>auth()->user()?->email
        ]);

        return redirect()->route('admin.blog.posts.index')->with('success','Blog post created.');
    }

    public function edit(BlogPost $post)
    {
        $categories = BlogCategory::orderBy('name')->get();
        return view('admin.blog.posts.edit', compact('post','categories'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $old = $post->only(['blog_category_id','title','slug','excerpt','cover_image','is_published','published_at']);

        $data = $request->validate([
            'blog_category_id' => ['nullable','exists:blog_categories,id'],
            'title' => ['required','string','max:200'],
            'excerpt' => ['nullable','string','max:500'],
            'content' => ['required','string'],
            'cover_image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'is_published' => ['nullable','boolean'],
            'published_at' => ['nullable'], // ✅ parse manually
        ]);

        $slug = Str::slug($data['title']);
        if ($slug !== $post->slug && BlogPost::where('slug',$slug)->where('id','!=',$post->id)->exists()) {
            $slug .= '-'.time();
        }

        $cover = $post->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($post->cover_image) Storage::disk('public')->delete($post->cover_image);
            $cover = $request->file('cover_image')->store('blog','public');
        }

        $isPublished = $request->boolean('is_published', false);

        // ✅ Fix: published_at logic
        $publishedAt = null;
        if ($isPublished) {
            if ($request->filled('published_at')) {
                $publishedAt = Carbon::parse($request->published_at, config('app.timezone'));
            } else {
                // keep existing publish date if already set, otherwise set now
                $publishedAt = $post->published_at ?? now();
            }
        }

        $post->update([
            'blog_category_id' => $data['blog_category_id'] ?? null,
            'title' => $data['title'],
            'slug' => $slug,
            'excerpt' => $data['excerpt'] ?? null,
            'content' => $data['content'],
            'cover_image' => $cover,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        AuditLogger::log('blog_post.updated','BlogPost',$post->id,[
            'old'=>$old,
            'new'=>$post->only(['blog_category_id','title','slug','excerpt','cover_image','is_published','published_at']),
            'by'=>auth()->user()?->email
        ]);

        return redirect()->route('admin.blog.posts.index')->with('success','Blog post updated.');
    }

    public function destroy(BlogPost $post)
    {
        $snap = $post->only(['id','title','slug','cover_image','is_published','published_at']);

        if ($post->cover_image) Storage::disk('public')->delete($post->cover_image);
        $post->delete();

        AuditLogger::log('blog_post.deleted','BlogPost',$snap['id'],[
            'deleted'=>$snap,
            'by'=>auth()->user()?->email
        ]);

        return back()->with('success','Blog post deleted.');
    }
}