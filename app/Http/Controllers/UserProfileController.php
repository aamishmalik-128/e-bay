<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    public function edit(){
        return view('profile.edit',['user'=>Auth::user()]);
    }

    public function updateProfile(Request $request){
        $user=Auth::user();
        $request->validate([
            'name'=>'required|string|max:255',
            'phone'=>'required|string|max:20',
            'avatar'=>'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if($request->hasFile('avatar')){
            // Delete old avatar from storage if it exists
            if($user->avatar && Storage::disk('public')->exists($user->avatar)){
                Storage::disk('public')->delete($user->avatar);
            }

            $path=$request->file('avatar')->store('avatar','public');
            $user->avatar=$path;
        }
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->save();
        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request){
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided current password does not match our records.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }
}
