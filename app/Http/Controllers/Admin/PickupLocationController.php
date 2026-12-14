<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PickupLocation;
use Illuminate\Http\Request;

class PickupLocationController extends Controller
{
    public function index()
    {
        $locations = PickupLocation::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.shipping.pickup-locations.index', compact('locations'));
    }

    public function create()
    {
        return view('admin.shipping.pickup-locations.form');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        PickupLocation::create($data);

        return redirect()->route('admin.pickup-locations.index')->with('success', 'Pickup location created.');
    }

    public function edit(PickupLocation $pickupLocation)
    {
        return view('admin.shipping.pickup-locations.form', compact('pickupLocation'));
    }

    public function update(Request $request, PickupLocation $pickupLocation)
    {
        $data = $this->validated($request);

        $pickupLocation->update($data);

        return redirect()->route('admin.pickup-locations.index')->with('success', 'Pickup location updated.');
    }

    public function destroy(PickupLocation $pickupLocation)
    {
        $pickupLocation->delete();

        return redirect()->route('admin.pickup-locations.index')->with('success', 'Pickup location deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'in:'.implode(',', config('cambodia.provinces'))],
            'phone' => ['nullable', 'string', 'max:30'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
