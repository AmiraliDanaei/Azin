<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // نمایش فرم لاگین
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    // پردازش لاگین
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
        
        $user = User::where('username', $request->username)
            ->where('is_active', true)
            ->first();
        
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return redirect()->route('admin.dashboard');
        }
        
        return back()->withErrors([
            'username' => 'یوزرنیم یا رمز عبور اشتباه است.',
        ])->onlyInput('username');
    }
    
    // خروج از سیستم
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}