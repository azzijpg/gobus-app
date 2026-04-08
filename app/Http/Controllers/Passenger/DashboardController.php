<?php

namespace App\Http\Controllers\Passenger;

use App\Http\Controllers\Controller;
use App\Models\ScanLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Expire old subscriptions first
        $user->subscriptions()
            ->where('status', 'active')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);

        $activeSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->with(['busRoute', 'busCompany', 'qrPass'])
            ->latest()
            ->first();

        $recentSubscriptions = $user->subscriptions()
            ->with(['busRoute', 'busCompany'])
            ->latest()
            ->take(10)
            ->get();

        // Scan history for active subscription
        $scanHistory = collect();
        $lastScanLocation = null;
        if ($activeSubscription && $activeSubscription->qrPass) {
            $scanHistory = ScanLog::where('qr_pass_id', $activeSubscription->qrPass->id)
                ->latest('scanned_at')
                ->take(15)
                ->get();
            $lastScanLocation = $scanHistory->first()?->scan_location;
        }

        return view('passenger.dashboard', compact(
            'activeSubscription',
            'recentSubscriptions',
            'scanHistory',
            'lastScanLocation'
        ));
    }
}
