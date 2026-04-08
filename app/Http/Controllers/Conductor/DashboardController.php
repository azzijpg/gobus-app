<?php

namespace App\Http\Controllers\Conductor;

use App\Http\Controllers\Controller;
use App\Models\QrPass;
use App\Models\ScanLog;
use App\Models\RouteStop;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $conductor = auth()->user();
        $route = $conductor->assignedRoute;

        $stops = $route ? $route->stops()->orderBy('stop_order')->get() : collect();

        $todayScans = ScanLog::where('conductor_id', $conductor->id)
            ->whereDate('scanned_at', today())
            ->with(['qrPass.subscription.busRoute', 'qrPass.user'])
            ->latest('scanned_at')
            ->get();

        return view('conductor.dashboard', compact('conductor', 'route', 'stops', 'todayScans'));
    }

    public function scan(Request $request)
    {
        $validated = $request->validate([
            'pass_code' => ['required', 'string'],
            'current_stop' => ['required', 'string'],
        ]);

        $conductor = auth()->user();
        $qrPass = QrPass::where('pass_code', $validated['pass_code'])
            ->where('is_active', true)
            ->with(['subscription.busRoute.stops', 'user'])
            ->first();

        if (!$qrPass) {
            return back()->withErrors(['pass_code' => 'Invalid or inactive pass code.']);
        }

        $subscription = $qrPass->subscription;

        if ($subscription->status !== 'active' || ($subscription->expires_at && $subscription->expires_at->isPast())) {
            $subscription->update(['status' => 'expired']);
            $qrPass->update(['is_active' => false]);
            return back()->withErrors(['pass_code' => 'This pass has expired.']);
        }

        ScanLog::create([
            'qr_pass_id' => $qrPass->id,
            'conductor_id' => $conductor->id,
            'scan_location' => $validated['current_stop'],
            'scanned_at' => now(),
        ]);

        // For one-time pass, mark as used after scan
        if ($subscription->type === 'one_time') {
            $existingScans = ScanLog::where('qr_pass_id', $qrPass->id)->count();
            if ($existingScans >= 2) {
                $subscription->update(['status' => 'used']);
                $qrPass->update(['is_active' => false]);
            }
        }

        return back()->with('success', 'Passenger scanned successfully!');
    }

    public function getPassengers(Request $request)
    {
        $conductor = auth()->user();
        $currentStop = $request->query('current_stop', '');
        $route = $conductor->assignedRoute;

        if (!$route) {
            return response()->json([]);
        }

        $stops = $route->stops()->orderBy('stop_order')->get();
        $currentStopOrder = $stops->where('stop_name', $currentStop)->first()?->stop_order ?? 0;

        $todayScans = ScanLog::where('conductor_id', $conductor->id)
            ->whereDate('scanned_at', today())
            ->with(['qrPass.subscription', 'qrPass.user'])
            ->latest('scanned_at')
            ->get()
            ->unique('qr_pass_id');

        $passengers = $todayScans->map(function ($scan) use ($stops, $currentStopOrder) {
            $subscription = $scan->qrPass->subscription;
            $destStopOrder = $stops->where('stop_name', $subscription->destination_stop)->first()?->stop_order ?? 999;
            $exceeded = $currentStopOrder > $destStopOrder;

            return [
                'id' => $scan->id,
                'name' => $scan->qrPass->user->name,
                'origin' => $subscription->origin_stop,
                'destination' => $subscription->destination_stop,
                'scan_location' => $scan->scan_location,
                'scanned_at' => $scan->scanned_at->format('h:i A'),
                'exceeded' => $exceeded,
                'pass_type' => $subscription->type_label,
            ];
        });

        return response()->json($passengers->values());
    }
}
