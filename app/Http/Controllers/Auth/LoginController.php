<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm(){
        return view('auth.login');
    }

    public function login(Request $request){
        $credentials=$request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ]);

        if(Auth::attempt($credentials,$request->boolean('remember'))){
            $request->session()->regenerate();
            $user=Auth::user();

            if($user->status === 'suspend'){
                Auth::logout();
                return back()->withErrors(['email'=>'Your account has been suspended by the platform administrator']);
            }
            if ($user->hasRole('Super Admin')) {
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($user->hasRole('Seller')) {
                return redirect()->intended(route('seller.dashboard'));
            } elseif ($user->hasRole('Delivery Guy')) {
                return redirect()->intended(route('rider.dashboard'));
            }
            return redirect()->intended(route('home'));
        }
         return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

     public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
