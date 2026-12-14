<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    public function profile()
    {
        $user = auth()->user();

        $ordersCount = $user->orders()->count();
        $wishlistCount = $user->wishlistItems()->count();

        return view('store.account.profile', compact('ordersCount', 'wishlistCount'));
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update([
            'name' => $data['name'],
            'avatar_path' => $data['avatar_path'] ?? $user->avatar_path,
        ]);

        return back()->with('success', 'Profile updated.');
    }

    public function removeAvatar(Request $request)
    {
        $user = $request->user();

        if ($user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }

        return back()->with('success', 'Profile photo removed.');
    }

    public function password()
    {
        return view('store.account.password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        if (!Hash::check($data['current_password'], $request->user()->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Password updated.');
    }

    public function address()
    {
        $address = auth()->user()->address;
        $provinces = config('cambodia.provinces');

        return view('store.account.address', compact('address', 'provinces'));
    }

    public function updateAddress(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'in:'.implode(',', config('cambodia.provinces'))],
            'country' => ['nullable', 'string', 'max:120'],
        ]);

        $user = $request->user();

        Address::updateOrCreate(
            ['user_id' => $user->id],
            array_merge($data, ['is_default' => true])
        );

        return back()->with('success', 'Address saved.');
    }
}
