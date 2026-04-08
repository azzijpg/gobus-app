@extends('layouts.passenger')
@section('title', 'Route Results - GoBus')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-lg font-bold text-navy">Available Routes</h1>
        <p class="text-sm text-text-muted font-medium">
            <span class="text-navy">{{ $origin }}</span>
            <span class="text-accent mx-1">→</span>
            <span class="text-navy">{{ $destination }}</span>
        </p>
    </div>

    @if($swapped ?? false)
        <div class="px-4 py-3 bg-blue-50 border border-blue-200 text-blue-800 rounded-xl text-sm">
            Route direction swapped: showing <strong>{{ $origin }} → {{ $destination }}</strong> (the bus travels this direction on this route).
        </div>
    @endif

    @if($routes->count() > 0)

        {{-- MAP (Leaflet + OpenStreetMap — free & open source) --}}
        <div class="bg-white rounded-xl border border-border overflow-hidden shadow-sm">
            <div class="bg-navy px-4 py-2 flex items-center justify-between">
                <span class="text-white text-xs font-semibold">Route Map</span>
                <span class="text-white/60 text-xs">OpenStreetMap</span>
            </div>
            <div id="route-map" style="height:240px;"></div>
        </div>

        {{-- Route Cards --}}
        <div class="space-y-4">
            @foreach($routes as $route)
            <div class="bg-white rounded-xl border border-border overflow-hidden shadow-sm" data-route-id="{{ $loop->index }}">
                {{-- Route Header --}}
                <div class="px-4 py-3 border-b border-border">
                    <p class="font-bold text-navy text-sm">{{ $route->name }}</p>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-xs text-text-muted">Base fare:</span>
                        <span class="text-xs font-bold text-accent">₱{{ number_format($route->base_price, 2) }}</span>
                        <span class="text-xs text-text-muted">{{ $route->stops->count() }} stops</span>
                    </div>
                </div>

                {{-- Stop Progress Line --}}
                <div class="px-4 py-3 border-b border-border overflow-x-auto">
                    <div class="flex items-center gap-0 min-w-max">
                        @foreach($route->stops as $i => $stop)
                            <div class="flex flex-col items-center">
                                <div class="w-2.5 h-2.5 rounded-full border-2
                                    {{ $stop->stop_name === $origin ? 'bg-green-500 border-green-500' : '' }}
                                    {{ $stop->stop_name === $destination ? 'bg-accent border-accent' : '' }}
                                    {{ $stop->stop_name !== $origin && $stop->stop_name !== $destination ? 'bg-border border-border' : '' }}">
                                </div>
                                <p class="text-xs mt-1 text-center whitespace-nowrap
                                    {{ $stop->stop_name === $origin ? 'text-green-600 font-bold' : '' }}
                                    {{ $stop->stop_name === $destination ? 'text-accent font-bold' : '' }}
                                    {{ $stop->stop_name !== $origin && $stop->stop_name !== $destination ? 'text-text-muted' : '' }}">
                                    {{ $stop->stop_name }}
                                </p>
                            </div>
                            @if(!$loop->last)
                                <div class="w-6 h-0.5 bg-border -mt-3.5 shrink-0"></div>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Bus Companies --}}
                <div class="px-4 py-3">
                    <p class="text-xs font-semibold text-text-muted mb-2">Choose bus company:</p>
                    <div class="space-y-2">
                        @foreach($route->companies as $company)
                        <a href="{{ route('passenger.select-plan', [$route, $company]) }}?origin={{ urlencode($origin) }}&destination={{ urlencode($destination) }}"
                           class="flex items-center justify-between w-full py-3 px-4 bg-surface-alt border border-border rounded-xl hover:border-accent hover:bg-accent/5 transition-colors">
                            <div>
                                <p class="font-bold text-navy text-sm">{{ $company->name }}</p>
                                <p class="text-xs text-text-muted">{{ $company->description }}</p>
                            </div>
                            <span class="text-accent font-bold text-sm shrink-0 ml-2">→</span>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    @else
        <div class="bg-white rounded-xl border border-border p-8 text-center shadow-sm">
            <p class="text-3xl mb-3">🔍</p>
            <p class="text-navy font-bold mb-1">No routes found</p>
            <p class="text-text-muted text-sm mb-4">No available routes for this origin and destination.</p>
            <a href="{{ route('passenger.search') }}"
               class="inline-block py-2.5 px-6 bg-navy text-white font-bold rounded-xl hover:bg-navy-light transition-colors text-sm">
                Try Another Search
            </a>
        </div>
    @endif

    <div class="text-center">
        <a href="{{ route('passenger.search') }}" class="text-sm text-accent font-medium hover:underline">← Back to Search</a>
    </div>
</div>
@endsection

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// Free open-source stop coordinates (OpenStreetMap / Nominatim verified positions)
const STOP_COORDS = {
    'Cubao':       [14.6200, 121.0534],
    'Ortigas':     [14.5871, 121.0614],
    'Magallanes':  [14.5508, 120.9929],
    'Alabang':     [14.4249, 121.0450],
    'Santa Rosa':  [14.3122, 121.1125],
    'Calamba':     [14.2111, 121.1599],
    'Los Baños':   [14.1700, 121.2400],
    'Monumento':   [14.6574, 120.9833],
    'Balintawak':  [14.6665, 121.0085],
    'Quezon Ave':  [14.6390, 121.0113],
    'Guadalupe':   [14.5644, 121.0454],
    'Ayala':       [14.5571, 121.0201],
    'Taft Ave':    [14.5500, 120.9946],
    'Baclaran':    [14.5357, 120.9985],
    'Manila':      [14.5995, 120.9842],
    'Meycauayan':  [14.7262, 120.9617],
    'Malolos':     [14.8527, 120.8121],
    'San Fernando':[15.0286, 120.6899],
    'Dau':         [15.1543, 120.7279],
    'Tarlac':      [15.4755, 120.5960],
    'Rosario':     [16.2000, 120.4840],
    'Baguio':      [16.4023, 120.5960],
    'Lucena':      [13.9373, 121.6172],
    'San Pablo':   [14.0647, 121.3245],
    'Lipa':        [13.9411, 121.1631],
    'Batangas':    [13.7565, 121.0583],
};

const origin = @json($origin);
const destination = @json($destination);

// Collect all stops from all found routes
const allRoutes = @json($routes->map(fn($r) => $r->stops->map(fn($s) => $s->stop_name)->values()));

// Init Leaflet map with OpenStreetMap tiles (free, open source)
const map = L.map('route-map', { zoomControl: true, attributionControl: true });
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors',
    maxZoom: 18,
}).addTo(map);

const bounds = [];

allRoutes.forEach((stops, routeIndex) => {
    const lineCoords = [];
    stops.forEach((stop, i) => {
        const coords = STOP_COORDS[stop];
        if (!coords) return;
        lineCoords.push(coords);
        bounds.push(coords);

        // Choose marker color
        let color = '#5A6A7E';  // default gray
        if (stop === origin) color = '#28A745';
        else if (stop === destination) color = '#5BA4D9';

        const marker = L.circleMarker(coords, {
            radius: stop === origin || stop === destination ? 9 : 5,
            fillColor: color,
            color: '#fff',
            weight: 2,
            opacity: 1,
            fillOpacity: 1,
        }).addTo(map);

        marker.bindPopup(`<strong>${stop}</strong>${stop === origin ? '<br><span style="color:#28A745">Your Origin</span>' : ''}${stop === destination ? '<br><span style="color:#5BA4D9">Your Destination</span>' : ''}`);
    });

    if (lineCoords.length > 1) {
        L.polyline(lineCoords, { color: '#1E3A5F', weight: 3, opacity: 0.7 }).addTo(map);
    }
});

if (bounds.length > 0) {
    map.fitBounds(bounds, { padding: [20, 20] });
}
</script>
@endpush
