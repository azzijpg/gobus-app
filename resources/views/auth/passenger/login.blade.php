@extends('layouts.app')
@section('title', 'Passenger Login - GoBus')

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
            <h1 class="text-xl font-bold text-navy">Passenger Login</h1>
        </div>

        {{-- Errors --}}
        @if($errors->any())
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('message'))
            <div class="mb-4 px-4 py-3 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg text-sm">
                {{ session('message') }}
            </div>
        @endif

        {{-- Login Form --}}
        <form method="POST" action="{{ route('passenger.login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-text mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-text mb-1">Password</label>
                <input type="password" id="password" name="password" required
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember" class="rounded border-border text-accent focus:ring-accent">
                <label for="remember" class="text-sm text-text-muted">Remember me</label>
            </div>
            <button type="submit"
                    class="w-full py-2.5 bg-navy text-white font-semibold rounded-lg hover:bg-navy-light transition-colors text-sm">
                Login
            </button>
        </form>

        {{-- Register Link --}}
        <div class="mt-6 text-center">
            <p class="text-sm text-text-muted">
                Don't have an account?
                <a href="{{ route('passenger.register') }}" class="text-accent font-medium hover:underline">Create New Account</a>
            </p>
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('role.select') }}" class="text-xs text-text-muted hover:text-accent">Back to role selection</a>
        </div>
    </div>
</div>
@endsection
