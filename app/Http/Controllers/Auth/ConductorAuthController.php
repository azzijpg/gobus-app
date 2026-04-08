<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConductorAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.conductor.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(array_merge($credentials, ['role' => 'conductor']), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('conductor.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid credentials or this account is not a conductor account.',
        ])->onlyInput('email');
    }
}
