@extends('layouts.passenger')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-lg font-bold text-navy">Select Plan</h1>
        <p class="text-sm text-text-muted">{{ $origin }} → {{ $destination }}</p>
        <p class="text-sm text-text-muted">{{ $company->name }} &middot; {{ $route->name }}</p>
    </div>

    {{-- Plan Options --}}
    <div class="space-y-3">
        @foreach($plans as $type => $plan)
            <form method="POST" action="{{ route('passenger.payment') }}">
                @csrf
                <input type="hidden" name="route_id" value="{{ $route->id }}">
                <input type="hidden" name="company_id" value="{{ $company->id }}">
                <input type="hidden" name="plan_type" value="{{ $type }}">
                <input type="hidden" name="origin" value="{{ $origin }}">
                <input type="hidden" name="destination" value="{{ $destination }}">
                <input type="hidden" name="price" value="{{ $plan['price'] }}">

                <button type="submit"
                        class="w-full text-left bg-white rounded-lg border border-border p-4 hover:border-accent hover:bg-accent/5 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-navy text-sm">{{ $plan['label'] }}</p>
                            <p class="text-xs text-text-muted mt-0.5">{{ $plan['desc'] }}</p>
                        </div>
                        <p class="text-lg font-bold text-accent">₱{{ number_format($plan['price'], 2) }}</p>
                    </div>
                </button>
            </form>
        @endforeach
    </div>

    <div class="text-center">
        <a href="{{ url()->previous() }}" class="text-sm text-accent hover:underline">Back to results</a>
    </div>
</div>
@endsection
