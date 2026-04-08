@extends('layouts.passenger')
@section('title', 'Payment - GoBus')

@section('content')
<div class="space-y-5">
    <div>
        <h1 class="text-lg font-bold text-navy">Payment</h1>
        <p class="text-sm text-text-muted">Complete your purchase</p>
    </div>

    {{-- Order Summary --}}
    <div class="bg-white rounded-xl border border-border p-4 space-y-3 shadow-sm">
        <h2 class="font-bold text-navy text-sm">Order Summary</h2>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-text-muted">Route</span>
                <span class="font-semibold text-navy">{{ $origin }} → {{ $destination }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-text-muted">Bus Company</span>
                <span class="font-semibold text-navy">{{ $company->name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-text-muted">Plan</span>
                <span class="font-semibold text-navy">
                    {{ match($planType) { 'one_time' => 'One Time Pass', 'one_day' => 'One Day Unlimited', 'three_day' => 'Three Day Unlimited' } }}
                </span>
            </div>
            <div class="border-t border-border pt-3 flex justify-between items-center">
                <span class="font-bold text-navy">Total Amount</span>
                <span class="text-xl font-extrabold text-accent">₱{{ number_format($price, 2) }}</span>
            </div>
        </div>
    </div>

    {{-- Payment Method Selection --}}
    <form id="payment-form" method="POST" action="{{ route('passenger.process-payment') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="route_id" value="{{ $route->id }}">
        <input type="hidden" name="company_id" value="{{ $company->id }}">
        <input type="hidden" name="plan_type" value="{{ $planType }}">
        <input type="hidden" name="origin" value="{{ $origin }}">
        <input type="hidden" name="destination" value="{{ $destination }}">
        <input type="hidden" name="price" value="{{ $price }}">

        <p class="text-sm font-bold text-navy">Select Payment Method</p>

        <div class="space-y-2">
            {{-- GCash --}}
            <label id="label-gcash" class="flex items-center gap-3 bg-white border-2 border-border rounded-xl p-4 cursor-pointer transition-all">
                <input type="radio" name="payment_method" value="gcash" required class="hidden peer" onchange="selectMethod('gcash')">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 font-black text-white text-xs" style="background:#007DC5;">GCash</div>
                <div class="flex-1">
                    <p class="font-bold text-navy text-sm">GCash</p>
                    <p class="text-xs text-text-muted">Send money via GCash e-wallet</p>
                </div>
                <div id="check-gcash" class="w-5 h-5 rounded-full border-2 border-border hidden items-center justify-center bg-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-white" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                </div>
            </label>

            {{-- Maya --}}
            <label id="label-maya" class="flex items-center gap-3 bg-white border-2 border-border rounded-xl p-4 cursor-pointer transition-all">
                <input type="radio" name="payment_method" value="maya" class="hidden peer" onchange="selectMethod('maya')">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 font-black text-white text-xs" style="background:#41C44B;">Maya</div>
                <div class="flex-1">
                    <p class="font-bold text-navy text-sm">Maya</p>
                    <p class="text-xs text-text-muted">Pay via Maya digital wallet</p>
                </div>
                <div id="check-maya" class="w-5 h-5 rounded-full border-2 border-border hidden items-center justify-center bg-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-white" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                </div>
            </label>

            {{-- GoTyme --}}
            <label id="label-gotyme" class="flex items-center gap-3 bg-white border-2 border-border rounded-xl p-4 cursor-pointer transition-all">
                <input type="radio" name="payment_method" value="gotyme" class="hidden peer" onchange="selectMethod('gotyme')">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 font-black text-white text-xs leading-tight text-center" style="background:#EF5A28;">GoTyme</div>
                <div class="flex-1">
                    <p class="font-bold text-navy text-sm">GoTyme Bank</p>
                    <p class="text-xs text-text-muted">Pay via GoTyme digital bank</p>
                </div>
                <div id="check-gotyme" class="w-5 h-5 rounded-full border-2 border-border hidden items-center justify-center bg-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-white" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                </div>
            </label>
        </div>

        @if($errors->any())
            <div class="px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Dummy payment modal overlay --}}
        <div id="pay-modal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-end justify-center sm:items-center">
            <div class="bg-white rounded-t-2xl sm:rounded-2xl w-full max-w-sm p-6 space-y-5">
                <div class="text-center">
                    <div id="modal-logo" class="w-14 h-14 rounded-2xl mx-auto flex items-center justify-center font-black text-white text-sm mb-3"></div>
                    <h3 id="modal-title" class="text-lg font-bold text-navy"></h3>
                    <p class="text-xs text-text-muted mt-1">Demo payment — no real transaction</p>
                </div>

                <div class="bg-surface-alt rounded-xl p-4 text-center">
                    <p class="text-xs text-text-muted">Amount to Pay</p>
                    <p class="text-2xl font-extrabold text-accent mt-1">₱{{ number_format($price, 2) }}</p>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-semibold text-text mb-1">Mobile Number</label>
                        <input type="text" placeholder="09XXXXXXXXX" maxlength="11"
                               class="w-full px-3 py-2.5 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-text mb-1">MPIN / PIN</label>
                        <input type="password" placeholder="••••••" maxlength="6"
                               class="w-full px-3 py-2.5 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-accent">
                    </div>
                </div>

                <button type="button" id="confirm-pay-btn"
                        class="w-full py-3 bg-accent text-white font-bold rounded-xl text-sm">
                    Confirm Payment
                </button>
                <button type="button" onclick="closeModal()"
                        class="w-full py-2 text-sm text-text-muted">
                    Cancel
                </button>
            </div>
        </div>

        {{-- Processing overlay --}}
        <div id="processing-overlay" class="hidden fixed inset-0 bg-white z-50 flex flex-col items-center justify-center gap-4">
            <div class="w-12 h-12 border-4 border-accent border-t-transparent rounded-full animate-spin"></div>
            <p class="text-navy font-semibold text-sm">Processing payment...</p>
        </div>

        <button type="button" id="pay-btn" onclick="openModal()"
                disabled
                class="w-full py-3 bg-accent text-white font-bold rounded-xl text-sm opacity-50 cursor-not-allowed transition-all">
            Pay ₱{{ number_format($price, 2) }}
        </button>
    </form>

    <div class="text-center">
        <a href="{{ url()->previous() }}" class="text-sm text-accent font-medium hover:underline">← Back</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
const methods = ['gcash', 'maya', 'gotyme'];
const methodNames = { gcash: 'GCash', maya: 'Maya', gotyme: 'GoTyme Bank' };
const methodColors = { gcash: '#007DC5', maya: '#41C44B', gotyme: '#EF5A28' };
let selectedMethod = null;

function selectMethod(method) {
    selectedMethod = method;
    methods.forEach(m => {
        const label = document.getElementById('label-' + m);
        const check = document.getElementById('check-' + m);
        if (m === method) {
            label.style.borderColor = '#5BA4D9';
            label.style.background = 'rgba(91,164,217,0.05)';
            check.classList.remove('hidden');
            check.classList.add('flex');
        } else {
            label.style.borderColor = '';
            label.style.background = '';
            check.classList.add('hidden');
            check.classList.remove('flex');
        }
    });
    const btn = document.getElementById('pay-btn');
    btn.disabled = false;
    btn.classList.remove('opacity-50', 'cursor-not-allowed');
}

function openModal() {
    if (!selectedMethod) return;
    document.getElementById('modal-title').textContent = methodNames[selectedMethod];
    const logo = document.getElementById('modal-logo');
    logo.style.background = methodColors[selectedMethod];
    logo.textContent = methodNames[selectedMethod];
    document.getElementById('pay-modal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('pay-modal').classList.add('hidden');
}

document.getElementById('confirm-pay-btn').addEventListener('click', function() {
    closeModal();
    document.getElementById('processing-overlay').classList.remove('hidden');
    // Submit real form after 2s "processing" animation
    setTimeout(() => {
        document.getElementById('payment-form').submit();
    }, 2000);
});
</script>
@endpush

