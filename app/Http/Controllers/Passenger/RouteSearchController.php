<?php

namespace App\Http\Controllers\Passenger;

use App\Http\Controllers\Controller;
use App\Models\BusRoute;
use App\Models\RouteStop;
use Illuminate\Http\Request;

class RouteSearchController extends Controller
{
    public function index()
    {
        $stops = RouteStop::select('stop_name')->distinct()->orderBy('stop_name')->pluck('stop_name');
        return view('passenger.search', compact('stops'));
    }

    public function stops(Request $request)
    {
        $q = $request->query('q', '');
        $stops = RouteStop::select('stop_name')
            ->distinct()
            ->when($q, fn($query) => $query->where('stop_name', 'like', '%' . $q . '%'))
            ->orderBy('stop_name')
            ->pluck('stop_name');
        return response()->json($stops);
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string'],
        ]);

        $origin = $validated['origin'];
        $destination = $validated['destination'];

        // Case-insensitive stop matching
        $routes = BusRoute::whereHas('stops', function ($q) use ($origin) {
            $q->whereRaw('LOWER(stop_name) = ?', [strtolower($origin)]);
        })->whereHas('stops', function ($q) use ($destination) {
            $q->whereRaw('LOWER(stop_name) = ?', [strtolower($destination)]);
        })->with(['companies', 'stops'])->get();

        // Bidirectional: swap origin/destination if route goes the other way
        $swapped = false;
        $routes = $routes->filter(function ($route) use (&$origin, &$destination, &$swapped) {
            $originStop = $route->stops->first(fn($s) => strtolower($s->stop_name) === strtolower($origin));
            $destStop   = $route->stops->first(fn($s) => strtolower($s->stop_name) === strtolower($destination));
            if (!$originStop || !$destStop) return false;
            // If backwards, swap so display is correct
            if ($originStop->stop_order > $destStop->stop_order) {
                [$origin, $destination] = [$destination, $origin];
                $swapped = true;
            }
            return true;
        });

        return view('passenger.search-results', compact('routes', 'origin', 'destination', 'swapped'));
    }
}
