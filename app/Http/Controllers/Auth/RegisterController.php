<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showRegistrationForm(){
        return view('auth.register');
    }

    public function register(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|min:8',
            'role' => 'required|in:Buyer,Seller,Delivery Guy',
            'store_name' => 'required_if:role,Seller|nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'status' => $request->role === 'Seller' ? 'pending' : 'active',
        ]);

        $user->assignRole($request->role);

        // Auto creation of store if role is Seller
        if ($request->role === 'Seller') {
            Store::create([
                'user_id' => $user->id,
                'name' => $request->store_name,
                'slug' => Str::slug($request->store_name) . '-' . time(),
                'status' => 'pending'
            ]);
        }

        Auth::login($user);
        return $this->redirectUserBasedOnRole($user);
    }

    protected function redirectUserBasedOnRole($user)
    {
        if ($user->hasRole('Super Admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('Seller')) {
            return redirect()->route('seller.dashboard')->with('info', 'Your store application is currently pending admin approval.');
        } elseif ($user->hasRole('Delivery Guy')) {
            return redirect()->route('rider.dashboard');
        }
        return redirect()->route('home');
    }
}

