<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
     public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials))
        {
            if(auth()->user()->hasRole('Admin'))
            {
                return redirect()->route('admin.dashboard');
            }
            else
            {
                return redirect()->route('customer.dashboard');
            }
        }

        return back()->with('error','Invalid Credentials');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
