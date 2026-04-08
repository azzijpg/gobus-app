@extends('layouts.app')
@section('title', 'Verify Email - GoBus')

@section('body')
<div class="min-h-screen flex items-center justify-center bg-surface px-4">
    <div class="w-full max-w-sm text-center">
        {{-- Logo --}}
        <div class="mb-8">
            <div class="logo-container mx-auto mb-3">
                <img src="{{ asset('images/gobus_logo.png') }}" alt="GoBus" class="h-12">
            </div>
            <h1 class="text-xl font-bold text-navy">Verify Your Email</h1>
        </div>

        <div class="bg-white rounded-lg border border-border p-6">
            <p class="text-sm text-text-muted mb-4">
                Please verify your email first before login. We've sent a verification link to your email address.
            </p>

            @if(session('message'))
                <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                    {{ session('message') }}
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 bg-accent text-white font-semibold rounded-lg hover:bg-accent-light transition-colors text-sm">
                    Resend Verification Email
                </button>
            </form>
        </div>

        <div class="mt-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-text-muted hover:text-accent">Logout</button>
            </form>
        </div>
    </div>
</div>
@endsection
