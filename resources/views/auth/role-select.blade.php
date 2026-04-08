@extends('layouts.app')
@section('title', 'Welcome to GoBus')

@section('body')
<div class="min-h-screen flex items-center justify-center bg-surface px-4">
    <div class="w-full max-w-sm text-center">
        {{-- Logo --}}
        <div class="mb-8">
            <div class="logo-container mx-auto mb-4">
                <img src="{{ asset('images/gobus_logo.png') }}" alt="GoBus" class="h-16">
            </div>
            <h1 class="text-2xl font-bold text-navy">Welcome to GoBus</h1>
            <p class="text-sm text-text-muted mt-1">Your smart transport companion</p>
        </div>

        {{-- Role Selection --}}
        <div class="space-y-3">
            <a href="{{ route('passenger.login') }}"
               class="block w-full py-3 px-4 bg-navy text-white text-center font-semibold rounded-lg hover:bg-navy-light transition-colors">
                Login as Passenger
            </a>
            <a href="{{ route('conductor.login') }}"
               class="block w-full py-3 px-4 bg-accent text-white text-center font-semibold rounded-lg hover:bg-accent-light transition-colors">
                Login as Conductor
            </a>
        </div>

        <p class="mt-6 text-xs text-text-muted">Ride safe. Ride smart.</p>
    </div>
</div>
@endsection
