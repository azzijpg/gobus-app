@extends('layouts.passenger')
@section('title', 'Search Routes - GoBus')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-lg font-bold text-navy">Find Your Route</h1>
        <p class="text-sm text-text-muted">Type your origin and destination</p>
    </div>

    {{-- Datalists from DB --}}
    <datalist id="stops-list">
        @foreach($stops as $stop)
            <option value="{{ $stop }}">
        @endforeach
    </datalist>

    {{-- Search Form --}}
    <form method="POST" action="{{ route('passenger.search.results') }}" class="bg-white rounded-xl border border-border p-4 space-y-4 shadow-sm">
        @csrf

        <div>
            <label for="origin" class="block text-sm font-semibold text-text mb-1">Where are you?</label>
            <input type="text" id="origin" name="origin" value="{{ old('origin') }}"
                   list="stops-list"
                   placeholder="e.g. Cubao"
                   required autocomplete="off"
                   class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
        </div>

        <div class="flex items-center gap-2">
            <div class="flex-1 border-t border-border"></div>
            <span class="text-xs text-text-muted">TO</span>
            <div class="flex-1 border-t border-border"></div>
        </div>

        <div>
            <label for="destination" class="block text-sm font-semibold text-text mb-1">Where are you going?</label>
            <input type="text" id="destination" name="destination" value="{{ old('destination') }}"
                   list="stops-list"
                   placeholder="e.g. Los Baños"
                   required autocomplete="off"
                   class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
        </div>

        @if($errors->any())
            <div class="px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit"
                class="w-full py-3 bg-navy text-white font-bold rounded-xl hover:bg-navy-light transition-colors text-sm">
            Search Routes
        </button>
    </form>

    {{-- Quick suggestions --}}
    <div>
        <p class="text-xs font-semibold text-text-muted uppercase tracking-wide mb-2">Popular Routes</p>
        <div class="space-y-2">
            @foreach([['Cubao','Los Baños'],['Monumento','Baclaran'],['Manila','Baguio'],['Cubao','Batangas']] as [$from, $to])
            <button type="button"
                    onclick="document.getElementById('origin').value='{{ $from }}'; document.getElementById('destination').value='{{ $to }}';"
                    class="w-full text-left bg-white border border-border rounded-lg px-4 py-2.5 hover:border-accent transition-colors text-sm">
                <span class="font-semibold text-navy">{{ $from }}</span>
                <span class="text-text-muted mx-2">→</span>
                <span class="font-semibold text-navy">{{ $to }}</span>
            </button>
            @endforeach
        </div>
    </div>
</div>
@endsection
