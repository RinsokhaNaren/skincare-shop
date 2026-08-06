<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DeliveryMethodController extends Controller
{
    public function index()
    {
        $methods = DeliveryMethod::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.shipping.delivery-methods.index', compact('methods'));
    }

    public function create()
    {
        return view('admin.shipping.delivery-methods.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'shipping_fee' => ['nullable', 'numeric', 'min:0'],
            'coverage' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $path = null;
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('delivery-methods', 'public');
        }

        DeliveryMethod::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'shipping_fee' => $data['shipping_fee'] ?? 0,
            'coverage' => $data['coverage'] ?? null,
            'logo_path' => $path,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.delivery-methods.index')->with('success', 'Delivery method created.');
    }

    public function edit(DeliveryMethod $deliveryMethod)
    {
        return view('admin.shipping.delivery-methods.form', compact('deliveryMethod'));
    }

    public function update(Request $request, DeliveryMethod $deliveryMethod)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'shipping_fee' => ['nullable', 'numeric', 'min:0'],
            'coverage' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $path = $deliveryMethod->logo_path;
        if ($request->hasFile('logo')) {
            if ($deliveryMethod->logo_path) {
                Storage::disk('public')->delete($deliveryMethod->logo_path);
            }
            $path = $request->file('logo')->store('delivery-methods', 'public');
        }

        $deliveryMethod->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'shipping_fee' => $data['shipping_fee'] ?? 0,
            'coverage' => $data['coverage'] ?? null,
            'logo_path' => $path,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.delivery-methods.index')->with('success', 'Delivery method updated.');
    }

    public function destroy(DeliveryMethod $deliveryMethod)
    {
        if ($deliveryMethod->logo_path) {
            Storage::disk('public')->delete($deliveryMethod->logo_path);
        }

        $deliveryMethod->delete();

        return redirect()->route('admin.delivery-methods.index')->with('success', 'Delivery method deleted.');
    }
}
