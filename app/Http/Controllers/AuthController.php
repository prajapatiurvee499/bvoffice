<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return Auth::check() ? redirect()->route('dashboard') : view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($cred + ['active' => 1], $request->boolean('remember'))) {
            $request->session()->regenerate();
            AuditLog::log('login', 'auth', Auth::id(), 'Signed in');
            return redirect()->intended(route('dashboard'));
        }
        return back()->withErrors(['email' => 'These credentials do not match an active account.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        AuditLog::log('logout', 'auth', Auth::id(), 'Signed out');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
