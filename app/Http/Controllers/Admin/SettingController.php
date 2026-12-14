<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::query()->firstOrCreate([], ['usd_to_khr_rate' => 4100]);

        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'usd_to_khr_rate' => ['required', 'numeric', 'min:0'],
        ]);

        $setting = Setting::query()->firstOrCreate([], ['usd_to_khr_rate' => 4100]);
        $setting->update($data);

        Cache::forget('settings.usd_to_khr_rate');

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated.');
    }
}
