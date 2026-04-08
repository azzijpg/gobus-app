@extends('layouts.passenger')

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h1 class="text-lg font-bold text-navy">Your QR Pass</h1>
        <p class="text-sm text-text-muted">Show this to the conductor when boarding</p>
    </div>

    {{-- QR Card --}}
    <div class="bg-white rounded-lg border border-border overflow-hidden max-w-sm mx-auto">
        {{-- Header --}}
        <div class="bg-navy px-4 py-3 text-center">
            <div class="logo-container mx-auto mb-1" style="width: fit-content;">
                <img src="{{ asset('images/gobus_logo.png') }}" alt="GoBus" class="h-6">
            </div>
            <p class="text-white text-xs">Digital Bus Pass</p>
        </div>

        {{-- QR Code --}}
        <div class="p-6 text-center">
            <div id="qr-code" class="inline-block bg-white p-3 border border-border rounded-lg"></div>
            <p class="mt-3 text-sm font-mono font-bold text-navy">{{ $subscription->qrPass->pass_code }}</p>
        </div>

        {{-- Pass Details --}}
        <div class="px-4 pb-4 space-y-2 text-sm">
            <div class="bg-accent/10 border border-accent/20 rounded-lg p-3 text-center">
                <p class="text-xs text-accent font-medium uppercase tracking-wide">Route</p>
                <p class="font-bold text-navy">{{ $subscription->origin_stop }} → {{ $subscription->destination_stop }}</p>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div class="bg-surface-alt rounded-lg p-2">
                    <p class="text-text-muted text-xs">Type</p>
                    <p class="font-semibold text-navy text-xs">{{ $subscription->type_label }}</p>
                </div>
                <div class="bg-surface-alt rounded-lg p-2">
                    <p class="text-text-muted text-xs">Price</p>
                    <p class="font-semibold text-navy text-xs">₱{{ number_format($subscription->price, 2) }}</p>
                </div>
                <div class="bg-surface-alt rounded-lg p-2">
                    <p class="text-text-muted text-xs">Company</p>
                    <p class="font-semibold text-navy text-xs">{{ $subscription->busCompany->name }}</p>
                </div>
                <div class="bg-surface-alt rounded-lg p-2">
                    <p class="text-text-muted text-xs">Expires</p>
                    <p class="font-semibold text-navy text-xs">{{ $subscription->expires_at->format('M d, h:i A') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="max-w-sm mx-auto space-y-2">
        <button onclick="downloadQR()" class="w-full py-2.5 bg-navy text-white font-semibold rounded-lg hover:bg-navy-light transition-colors text-sm">
            Save QR to Gallery
        </button>
        <a href="{{ route('passenger.dashboard') }}" class="block w-full py-2.5 bg-surface-alt text-navy text-center font-semibold rounded-lg hover:bg-border transition-colors text-sm">
            Back to Dashboard
        </a>
    </div>
</div>

@push('head')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
@endpush

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new QRCode(document.getElementById('qr-code'), {
            text: '{{ $subscription->qrPass->pass_code }}',
            width: 200,
            height: 200,
            colorDark: '#1E3A5F',
            colorLight: '#ffffff',
        });
    });

    function downloadQR() {
        const canvas = document.querySelector('#qr-code canvas');
        if (canvas) {
            const link = document.createElement('a');
            link.download = 'gobus-pass-{{ $subscription->qrPass->pass_code }}.png';
            link.href = canvas.toDataURL();
            link.click();
        }
    }
</script>
@endsection
