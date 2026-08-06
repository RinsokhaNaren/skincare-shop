<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SeoController extends Controller
{
    public function index()
    {
        $setting = SeoSetting::query()->firstOrCreate([], [
            'site_name' => config('app.name'),
            'meta_title' => config('app.name'),
            'meta_description' => 'Cosmetic ecommerce management system',
            'robots_content' => "User-agent: *\nDisallow: /admin\nSitemap: /sitemap.xml",
        ]);

        return view('admin.seo.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['nullable', 'string', 'max:120'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:255'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'og_title' => ['nullable', 'string', 'max:160'],
            'og_description' => ['nullable', 'string', 'max:255'],
            'twitter_title' => ['nullable', 'string', 'max:160'],
            'twitter_description' => ['nullable', 'string', 'max:255'],
            'robots_content' => ['nullable', 'string'],
            'schema_json' => ['nullable', 'string'],
            'sitemap_enabled' => ['nullable', 'boolean'],
        ]);

        $setting = SeoSetting::query()->firstOrCreate([], [
            'site_name' => config('app.name'),
        ]);

        $setting->fill($data)->save();

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings updated.');
    }
}
