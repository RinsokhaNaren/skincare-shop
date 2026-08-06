<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function profile()
    {
        return view('store.account.profile');
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
        ]);

        $request->user()->update($data);

        return back()->with('success', 'Profile updated.');
    }

    public function password()
    {
        return view('store.account.password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required','min:8','confirmed'],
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
        return view('store.account.address', compact('address'));
    }

    public function updateAddress(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required','string','max:120'],
            'phone' => ['required','string','max:30'],
            'address_line' => ['required','string','max:255'],
            'city' => ['nullable','string','max:120'],
            'country' => ['nullable','string','max:120'],
        ]);

        $user = $request->user();

        Address::updateOrCreate(
            ['user_id' => $user->id],
            array_merge($data, ['is_default' => true])
        );

        return back()->with('success', 'Address saved.');
    }
}