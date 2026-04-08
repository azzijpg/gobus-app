<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;

class PassengerAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.passenger.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(array_merge($credentials, ['role' => 'passenger']), $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (!Auth::user()->hasVerifiedEmail()) {
                return redirect()->route('passenger.verify-email');
            }

            return redirect()->intended(route('passenger.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records or this account is not a passenger account.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.passenger.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'phone' => $validated['phone'] ?? null,
            'role' => 'passenger',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('passenger.verify-email');
    }

    public function showVerifyEmail()
    {
        if (auth()->user()->hasVerifiedEmail()) {
            return redirect()->route('passenger.dashboard');
        }
        return view('auth.passenger.verify-email');
    }

    public function verifyEmail(Request $request)
    {
        $user = User::findOrFail($request->route('id'));

        if (!hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash'))) {
            abort(403);
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        return redirect()->route('passenger.dashboard')->with('success', 'Email verified successfully!');
    }

    public function resendVerification(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('passenger.dashboard');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('message', 'Verification link sent!');
    }
}
