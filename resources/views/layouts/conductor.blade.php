@extends('layouts.app')
@section('title', 'GoBus - Conductor')

@section('body')
<div class="min-h-screen flex flex-col">
    {{-- Top Nav --}}
    <header class="bg-navy text-white">
        <div class="max-w-5xl mx-auto px-4 py-2 flex items-center justify-between">
            <a href="{{ route('conductor.dashboard') }}" class="flex items-center gap-2">
                <div class="logo-container" style="padding: 0.375rem;">
                    <img src="{{ asset('images/gobus_logo.png') }}" alt="GoBus" class="h-6">
                </div>
                <span class="font-bold text-lg">GoBus</span>
            </a>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-accent-light">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:text-accent-light">Logout</button>
                </form>
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main class="flex-1 max-w-5xl mx-auto w-full px-4 py-6">
        @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-800 rounded-lg text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        @yield('content')
    </main>
</div>
@endsection
