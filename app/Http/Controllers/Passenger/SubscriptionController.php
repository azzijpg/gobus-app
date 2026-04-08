<?php

namespace App\Http\Controllers\Passenger;

use App\Http\Controllers\Controller;
use App\Models\BusRoute;
use App\Models\BusCompany;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\QrPass;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function selectPlan(BusRoute $route, BusCompany $company, Request $request)
    {
        $origin = $request->query('origin');
        $destination = $request->query('destination');
        $basePrice = $route->base_price;

        $plans = [
            'one_time' => ['label' => 'One Time Pass', 'price' => $basePrice, 'desc' => 'Single ride only'],
            'one_day' => ['label' => 'One Day Unlimited', 'price' => $basePrice * 2, 'desc' => 'Unlimited rides for 24 hours'],
            'three_day' => ['label' => 'Three Day Unlimited', 'price' => $basePrice * 5, 'desc' => 'Unlimited rides for 3 days'],
        ];

        return view('passenger.select-plan', compact('route', 'company', 'plans', 'origin', 'destination'));
    }

    public function payment(Request $request)
    {
        $validated = $request->validate([
            'route_id' => ['required', 'exists:bus_routes,id'],
            'company_id' => ['required', 'exists:bus_companies,id'],
            'plan_type' => ['required', 'in:one_time,one_day,three_day'],
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string'],
            'price' => ['required', 'numeric'],
        ]);

        $route = BusRoute::findOrFail($validated['route_id']);
        $company = BusCompany::findOrFail($validated['company_id']);

        return view('passenger.payment', [
            'route' => $route,
            'company' => $company,
            'planType' => $validated['plan_type'],
            'origin' => $validated['origin'],
            'destination' => $validated['destination'],
            'price' => $validated['price'],
        ]);
    }

    public function processPayment(Request $request)
    {
        $validated = $request->validate([
            'route_id' => ['required', 'exists:bus_routes,id'],
            'company_id' => ['required', 'exists:bus_companies,id'],
            'plan_type' => ['required', 'in:one_time,one_day,three_day'],
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string'],
            'price' => ['required', 'numeric'],
            'payment_method' => ['required', 'in:gcash,maya,gotyme'],
        ]);

        $user = auth()->user();

        $expiresAt = match ($validated['plan_type']) {
            'one_time' => now()->addHours(4),
            'one_day' => now()->addDay(),
            'three_day' => now()->addDays(3),
        };

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'bus_route_id' => $validated['route_id'],
            'bus_company_id' => $validated['company_id'],
            'type' => $validated['plan_type'],
            'price' => $validated['price'],
            'status' => 'active',
            'origin_stop' => $validated['origin'],
            'destination_stop' => $validated['destination'],
            'purchased_at' => now(),
            'expires_at' => $expiresAt,
        ]);

        Payment::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'amount' => $validated['price'],
            'payment_method' => $validated['payment_method'],
            'status' => 'completed',
            'transaction_id' => 'TXN-' . strtoupper(Str::random(12)),
        ]);

        $passCode = 'GB-' . strtoupper(Str::random(8));
        QrPass::create([
            'user_id' => $user->id,
            'subscription_id' => $subscription->id,
            'pass_code' => $passCode,
            'is_active' => true,
        ]);

        return redirect()->route('passenger.qr-pass', $subscription)->with('success', 'Payment successful!');
    }

    public function showQrPass(Subscription $subscription)
    {
        if ($subscription->user_id !== auth()->id()) {
            abort(403);
        }
        $subscription->load(['busRoute', 'busCompany', 'qrPass']);

        return view('passenger.qr-pass', compact('subscription'));
    }
}
