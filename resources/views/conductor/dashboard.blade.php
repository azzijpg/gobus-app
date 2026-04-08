@extends('layouts.conductor')

@section('content')
<div class="space-y-6">
    {{-- Header Info --}}
    <div>
        <h1 class="text-lg font-bold text-navy">Conductor Dashboard</h1>
        <p class="text-sm text-text-muted">
            {{ $conductor->name }}
            @if($route)
                &middot; {{ $route->name }}
            @endif
        </p>
    </div>

    {{-- Analytics Cards --}}
    <div class="grid grid-cols-2 gap-3">
        <div class="bg-white rounded-lg border border-border p-4">
            <p class="text-text-muted text-xs">Total Scanned Today</p>
            <p class="text-2xl font-bold text-navy mt-1">{{ $todayScans->count() }}</p>
        </div>
        <div class="bg-white rounded-lg border border-border p-4">
            <p class="text-text-muted text-xs">Active Passengers</p>
            <p class="text-2xl font-bold text-accent mt-1" id="active-count">{{ $todayScans->unique('qr_pass_id')->count() }}</p>
        </div>
    </div>

    {{-- Scan QR --}}
    <div class="bg-white rounded-lg border border-border overflow-hidden">
        <div class="bg-navy px-4 py-3">
            <h2 class="text-white font-semibold text-sm">Scan Passenger</h2>
        </div>
        <form method="POST" action="{{ route('conductor.scan') }}" class="p-4 space-y-3">
            @csrf
            <div>
                <label for="pass_code" class="block text-sm font-medium text-text mb-1">Pass Code</label>
                <input type="text" id="pass_code" name="pass_code" required placeholder="e.g. GB-XXXXXXXX"
                       class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm font-mono focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
            </div>
            <div>
                <label for="current_stop" class="block text-sm font-medium text-text mb-1">Current Bus Location</label>
                <select id="current_stop" name="current_stop" required
                        class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
                    <option value="">Select current stop</option>
                    @foreach($stops as $stop)
                        <option value="{{ $stop->stop_name }}">{{ $stop->stop_name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                    class="w-full py-2.5 bg-accent text-white font-semibold rounded-lg hover:bg-accent-light transition-colors text-sm">
                Scan Pass
            </button>
        </form>
    </div>

    {{-- Current Passenger Location Selector --}}
    @if($route)
    <div class="bg-white rounded-lg border border-border overflow-hidden">
        <div class="px-4 py-3 border-b border-border">
            <h2 class="font-semibold text-navy text-sm">Passenger Monitor</h2>
            <p class="text-xs text-text-muted">Select current bus position to detect exceeded passengers</p>
        </div>
        <div class="p-4">
            <div class="mb-3">
                <label for="monitor_stop" class="block text-sm font-medium text-text mb-1">Bus Current Position</label>
                <select id="monitor_stop"
                        class="w-full px-3 py-2.5 border border-border rounded-lg bg-white text-text text-sm focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent">
                    <option value="">Select stop</option>
                    @foreach($stops as $stop)
                        <option value="{{ $stop->stop_name }}">{{ $stop->stop_name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Passenger List (AJAX updated) --}}
            <div id="passenger-list" class="space-y-2">
                @if($todayScans->count() === 0)
                    <p class="text-sm text-text-muted text-center py-4">No passengers scanned yet today.</p>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const monitorStop = document.getElementById('monitor_stop');
    const passengerList = document.getElementById('passenger-list');

    if (monitorStop) {
        monitorStop.addEventListener('change', fetchPassengers);
        // Initial load
        if (monitorStop.value) {
            fetchPassengers();
        }
    }

    function fetchPassengers() {
        const stop = monitorStop.value;
        if (!stop) return;

        fetch(`{{ route('conductor.passengers') }}?current_stop=${encodeURIComponent(stop)}`)
            .then(r => r.json())
            .then(passengers => {
                if (passengers.length === 0) {
                    passengerList.innerHTML = '<p class="text-sm text-text-muted text-center py-4">No passengers scanned yet today.</p>';
                    document.getElementById('active-count').textContent = '0';
                    return;
                }

                document.getElementById('active-count').textContent = passengers.length;

                let html = '';
                passengers.forEach(p => {
                    const bgClass = p.exceeded
                        ? 'bg-red-50 border-red-300'
                        : 'bg-white border-border';
                    const textClass = p.exceeded ? 'text-red-700' : 'text-navy';
                    const badge = p.exceeded
                        ? '<span class="text-xs px-2 py-0.5 rounded-full bg-red-100 text-red-700 font-semibold">EXCEEDED</span>'
                        : '<span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">Active</span>';

                    html += `
                        <div class="border rounded-lg p-3 ${bgClass}">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="font-semibold text-sm ${textClass}">${p.name}</p>
                                    <p class="text-xs text-text-muted">${p.origin} → ${p.destination}</p>
                                    <p class="text-xs text-text-muted">${p.pass_type} &middot; Scanned at ${p.scan_location} (${p.scanned_at})</p>
                                </div>
                                <div>${badge}</div>
                            </div>
                        </div>
                    `;
                });
                passengerList.innerHTML = html;
            })
            .catch(() => {
                passengerList.innerHTML = '<p class="text-sm text-red-500 text-center py-4">Failed to load passengers.</p>';
            });
    }

    // Auto refresh every 15 seconds
    setInterval(() => {
        if (monitorStop && monitorStop.value) {
            fetchPassengers();
        }
    }, 15000);
});
</script>
@endsection
