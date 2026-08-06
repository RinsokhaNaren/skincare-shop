<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $q = Banner::query()->latest();

        if ($request->filled('placement')) {
            $q->where('placement', $request->placement);
        }
        if ($request->filled('active')) {
            $q->where('is_active', $request->active === '1');
        }

        $banners = $q->paginate(15)->withQueryString();
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'placement' => ['required','in:home_hero,top_strip,home_promo'],
            'title' => ['nullable','string','max:120'],
            'subtitle' => ['nullable','string','max:200'],
            'button_text' => ['nullable','string','max:40'],
            'button_url' => ['nullable','string','max:255'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_active' => ['nullable','boolean'],
            'starts_at' => ['nullable','date'],
            'ends_at' => ['nullable','date','after_or_equal:starts_at'],
            'image' => ['required','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'image_mobile' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        $imagePath = $request->file('image')->store('banners', 'public');
        $mobilePath = $request->hasFile('image_mobile')
            ? $request->file('image_mobile')->store('banners', 'public')
            : null;

        Banner::create([
            'placement' => $data['placement'],
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'button_url' => $data['button_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => (bool)($data['is_active'] ?? true),
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'image_path' => $imagePath,
            'image_mobile_path' => $mobilePath,
        ]);

        return redirect()->route('admin.banners.index')->with('success','Banner created.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'placement' => ['required','in:home_hero,top_strip,home_promo'],
            'title' => ['nullable','string','max:120'],
            'subtitle' => ['nullable','string','max:200'],
            'button_text' => ['nullable','string','max:40'],
            'button_url' => ['nullable','string','max:255'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_active' => ['nullable','boolean'],
            'starts_at' => ['nullable','date'],
            'ends_at' => ['nullable','date','after_or_equal:starts_at'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
            'image_mobile' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($banner->image_path);
            $banner->image_path = $request->file('image')->store('banners','public');
        }

        if ($request->hasFile('image_mobile')) {
            if ($banner->image_mobile_path) Storage::disk('public')->delete($banner->image_mobile_path);
            $banner->image_mobile_path = $request->file('image_mobile')->store('banners','public');
        }

        $banner->update([
            'placement' => $data['placement'],
            'title' => $data['title'] ?? null,
            'subtitle' => $data['subtitle'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'button_url' => $data['button_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => (bool)($data['is_active'] ?? false),
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'image_path' => $banner->image_path,
            'image_mobile_path' => $banner->image_mobile_path,
        ]);

        return redirect()->route('admin.banners.index')->with('success','Banner updated.');
    }

    public function destroy(Banner $banner)
    {
        Storage::disk('public')->delete($banner->image_path);
        if ($banner->image_mobile_path) Storage::disk('public')->delete($banner->image_mobile_path);

        $banner->delete();
        return back()->with('success','Banner deleted.');
    }
}