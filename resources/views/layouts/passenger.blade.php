@extends('layouts.app')
@section('title', 'GoBus - Passenger')

@section('body')
<div class="min-h-screen flex flex-col">
    {{-- Top Nav --}}
    <header class="bg-navy text-white">
        <div class="max-w-5xl mx-auto px-4 py-2 flex items-center justify-between">
            <a href="{{ route('passenger.dashboard') }}" class="flex items-center gap-2">
                <div class="logo-container" style="padding: 0.375rem;">
                    <img src="{{ asset('images/gobus_logo.png') }}" alt="GoBus" class="h-6">
                </div>
                <span class="font-bold text-lg">GoBus</span>
            </a>
            <nav class="flex items-center gap-4 text-sm">
                {{-- Desktop: show text links --}}
                <a href="{{ route('passenger.dashboard') }}" class="hidden sm:inline hover:text-accent-light {{ request()->routeIs('passenger.dashboard') ? 'text-accent-light font-semibold' : '' }}">Home</a>
                <a href="{{ route('passenger.search') }}" class="hidden sm:inline hover:text-accent-light {{ request()->routeIs('passenger.search*') ? 'text-accent-light font-semibold' : '' }}">Routes</a>
                <a href="{{ route('passenger.profile') }}" class="hidden sm:inline hover:text-accent-light {{ request()->routeIs('passenger.profile') ? 'text-accent-light font-semibold' : '' }}">Profile</a>
                {{-- Logout: icon on mobile, text on desktop --}}
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" title="Logout" class="hover:text-accent-light flex items-center">
                        {{-- Icon (all sizes) --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                        </svg>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </nav>
        </div>
    </header>

    {{-- Content --}}
    <main class="flex-1 max-w-5xl mx-auto w-full px-4 py-6">
        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

    {{-- Bottom Nav (Mobile) --}}
    <nav class="sm:hidden fixed bottom-0 inset-x-0 bg-white border-t border-border flex justify-around py-2 text-xs text-text-muted z-50">
        <a href="{{ route('passenger.dashboard') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('passenger.dashboard') ? 'text-accent font-semibold' : '' }}">
            <span class="text-base">⌂</span>
            <span>Home</span>
        </a>
        <a href="{{ route('passenger.search') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('passenger.search*') ? 'text-accent font-semibold' : '' }}">
            <span class="text-base">⤻</span>
            <span>Routes</span>
        </a>
        <a href="{{ route('passenger.profile') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('passenger.profile') ? 'text-accent font-semibold' : '' }}">
            <span class="text-base">☺</span>
            <span>Profile</span>
        </a>
    </nav>
    <div class="sm:hidden h-14"></div>
</div>
@endsection
