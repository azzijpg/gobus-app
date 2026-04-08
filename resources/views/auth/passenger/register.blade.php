@extends('layouts.app')
@section('title', 'Create Account - GoBus')

@section('body')
<div class="min-h-screen flex items-center justify-center bg-surface px-4">
    <div class="w-full max-w-sm">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('role.select') }}" class="inline-block">
                <div class="logo-container mb-3">
                    <img src="{{ asset('images/gobus_logo.png') }}" alt="GoBus" class="h-12">
                </div>
            </a>
            <h1 class="text-xl font-bold text-navy">Create Passenger Account</h1>
        </div>

        {{-- Errors --}}
        @if($errors->any())
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Register Form --}}
        <form method="POST" action="{{ route('passenger.register') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-text mb-1">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-text mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-text mb-1">Phone (optional)</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-text mb-1">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-text mb-1">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            </div>
            <button type="submit"
                    class="w-full py-2.5 bg-navy text-white font-semibold rounded-lg hover:bg-navy-light transition-colors text-sm">
                Create Account
            </button>
        </form>

        {{-- Login Link --}}
        <div class="mt-6 text-center">
            <p class="text-sm text-text-muted">
                Already have an account?
                <a href="{{ route('passenger.login') }}" class="text-accent font-medium hover:underline">Login</a>
            </p>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('role.select') }}" class="text-xs text-text-muted hover:text-accent">Back to role selection</a>
        </div>
    </div>
</div>
@endsection
