<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'address' => 'nullable|string|max:500',
            'gender'  => 'nullable|in:Male,Female,Other',
            'phone'   => 'nullable|string|max:20',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $user->name    = $request->name;
        $user->email   = $request->email;
        $user->address = $request->address;
        $user->gender  = $request->gender;
        $user->phone   = $request->phone;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile')->with('toast_success', 'Profile updated successfully!');
    }

    public function uploadPicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user     = Auth::user();
        $filename = 'profile_' . $user->id . '_' . time() . '.' . $request->file('profile_picture')->extension();
        $request->file('profile_picture')->storeAs('public/profiles', $filename);

        $user->profile_picture = $filename;
        $user->save();

        return redirect()->route('profile')->with('toast_success', 'Profile picture updated!');
    }
}
?>