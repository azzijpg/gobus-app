@extends('layouts.passenger')
@section('title', 'Dashboard - GoBus')

@section('content')
<div class="space-y-5">

    @if($activeSubscription)
        {{-- ===== ACTIVE SUBSCRIPTION ===== --}}
        <div class="bg-white rounded-xl border border-border overflow-hidden shadow-sm">
            <div class="bg-navy px-4 py-2.5 flex items-center justify-between">
                <span class="text-white font-semibold text-sm">Active Pass</span>
                <span class="text-xs bg-green-400 text-green-900 font-bold px-2 py-0.5 rounded-full">ACTIVE</span>
            </div>

            <div class="p-4 space-y-4">
                {{-- Route Highlight --}}
                <div class="border-2 border-accent rounded-xl p-4 text-center bg-accent/5">
                    <p class="text-xs text-accent font-bold uppercase tracking-widest mb-2">Route</p>
                    <p class="text-2xl font-extrabold text-navy leading-tight">{{ $activeSubscription->origin_stop }}</p>
                    <p class="text-accent font-bold text-xl my-1">↓</p>
                    <p class="text-2xl font-extrabold text-navy leading-tight">{{ $activeSubscription->destination_stop }}</p>
                    <p class="text-xs text-text-muted mt-2">{{ $activeSubscription->busRoute->name }}</p>
                </div>

                {{-- Details Grid --}}
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div class="bg-surface-alt rounded-lg p-3">
                        <p class="text-text-muted text-xs mb-0.5">Bus Company</p>
                        <p class="font-bold text-navy text-sm">{{ $activeSubscription->busCompany->name }}</p>
                    </div>
                    <div class="bg-surface-alt rounded-lg p-3">
                        <p class="text-text-muted text-xs mb-0.5">Pass Type</p>
                        <p class="font-bold text-navy text-sm">{{ $activeSubscription->type_label }}</p>
                    </div>
                    <div class="bg-surface-alt rounded-lg p-3">
                        <p class="text-text-muted text-xs mb-0.5">Price Paid</p>
                        <p class="font-bold text-accent text-sm">₱{{ number_format($activeSubscription->price, 2) }}</p>
                    </div>
                    <div class="bg-surface-alt rounded-lg p-3">
                        <p class="text-text-muted text-xs mb-0.5">Last Used At</p>
                        <p class="font-bold text-navy text-sm">{{ $lastScanLocation ?? '—' }}</p>
                    </div>
                    <div class="bg-surface-alt rounded-lg p-3">
                        <p class="text-text-muted text-xs mb-0.5">Purchased</p>
                        <p class="font-semibold text-navy text-xs">{{ $activeSubscription->purchased_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="bg-surface-alt rounded-lg p-3">
                        <p class="text-text-muted text-xs mb-0.5">Expires</p>
                        <p class="font-semibold text-navy text-xs">{{ $activeSubscription->expires_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>

                {{-- Countdown Timer --}}
                <div class="bg-navy/5 border border-navy/20 rounded-lg p-3 text-center">
                    <p class="text-xs text-text-muted mb-1">Time Remaining</p>
                    <p id="countdown" class="text-lg font-bold text-navy font-mono tracking-widest">--:--:--</p>
                </div>

                @if($activeSubscription->qrPass)
                    <a href="{{ route('passenger.qr-pass', $activeSubscription) }}"
                       class="block w-full py-3 bg-accent text-white text-center font-bold rounded-xl hover:bg-accent-light transition-colors text-sm">
                        View QR Pass
                    </a>
                @endif
            </div>
        </div>

        {{-- ===== USAGE / SCAN HISTORY ===== --}}
        @if($scanHistory->count() > 0)
        <div class="bg-white rounded-xl border border-border overflow-hidden shadow-sm">
            <div class="px-4 py-3 border-b border-border">
                <h2 class="font-bold text-navy text-sm">Route Usage History</h2>
                <p class="text-xs text-text-muted">Scan events for current pass</p>
            </div>
            <div class="divide-y divide-border">
                @foreach($scanHistory as $scan)
                <div class="px-4 py-3 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-navy text-sm">{{ $scan->scan_location }}</p>
                        <p class="text-xs text-text-muted">{{ $scan->scanned_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <span class="text-xs bg-accent/10 text-accent font-semibold px-2 py-0.5 rounded-full">Scanned</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    @else
        {{-- No active subscription --}}
        <div class="bg-white rounded-xl border border-border p-8 text-center shadow-sm">
            <p class="text-5xl mb-4">🚌</p>
            <h2 class="text-xl font-bold text-navy mb-1">Where are you headed?</h2>
            <p class="text-sm text-text-muted mb-5">Search for routes and book your ride</p>
            <a href="{{ route('passenger.search') }}"
               class="inline-block py-3 px-8 bg-navy text-white font-bold rounded-xl hover:bg-navy-light transition-colors text-sm">
                Search Routes
            </a>
        </div>
    @endif

    {{-- ===== PAST RIDES ===== --}}
    @if($recentSubscriptions->count() > 0)
    <div class="bg-white rounded-xl border border-border overflow-hidden shadow-sm">
        <div class="px-4 py-3 border-b border-border">
            <h2 class="font-bold text-navy text-sm">Past Rides</h2>
        </div>
        <div class="divide-y divide-border">
            @foreach($recentSubscriptions as $sub)
            <div class="px-4 py-3 flex items-center justify-between">
                <div>
                    <p class="font-semibold text-sm text-navy">{{ $sub->origin_stop }} → {{ $sub->destination_stop }}</p>
                    <p class="text-xs text-text-muted">{{ $sub->busCompany->name }} &middot; {{ $sub->type_label }}</p>
                    <p class="text-xs text-text-muted">{{ $sub->purchased_at->format('M d, Y') }}</p>
                </div>
                <div class="text-right shrink-0 ml-2">
                    <p class="text-sm font-bold text-navy">₱{{ number_format($sub->price, 2) }}</p>
                    <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-full
                        {{ $sub->status === 'active' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $sub->status === 'expired' ? 'bg-gray-100 text-gray-500' : '' }}
                        {{ $sub->status === 'used' ? 'bg-blue-100 text-blue-600' : '' }}">
                        {{ ucfirst($sub->status) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
@if($activeSubscription)
<script>
    const expiresAt = new Date('{{ $activeSubscription->expires_at->toIso8601String() }}');
    function updateCountdown() {
        const now = new Date();
        const diff = expiresAt - now;
        const el = document.getElementById('countdown');
        if (!el) return;
        if (diff <= 0) {
            el.textContent = 'Expired';
            el.style.color = '#DC3545';
            return;
        }
        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        el.textContent = `${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
        if (diff < 3600000) el.style.color = '#DC3545';
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
</script>
@endif
@endpush
