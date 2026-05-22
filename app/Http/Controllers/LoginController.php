<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{
    public function getLoginPage()
    {
        return Inertia::render('Auth/LoginPage', []);
    }

    public function verifyLoginForm(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ], [
            'username.required' => 'Username là bắt buộc',
            'password.required' => 'Password là bắt buộc',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended()->with('');
        }

        return back()->withErrors([
            'username' => 'Thông tin đăng nhập không đúng',
        ])->onlyInput('username');
    }
}
