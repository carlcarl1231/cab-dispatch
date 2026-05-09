<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ride;
use App\Models\Driver;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $driver = Driver::where('user_id', Auth::id())->first();
        
        if (!$driver) {
            // Create driver record if missing
            $driver = Driver::create([
                'user_id' => Auth::id(),
                'phone' => 'N/A',
                'vehicle_model' => 'Unknown',
                'license_plate' => 'Unknown',
                'status' => 'offline'
            ]);
        }

        $stats = [
            'total_rides' => Ride::where('driver_id', $driver->id)->count(),
            'completed_rides' => Ride::where('driver_id', $driver->id)->where('status', 'completed')->count(),
            'total_earnings' => Ride::where('driver_id', $driver->id)->where('status', 'completed')->sum('fare'),
            'completed_today' => Ride::where('driver_id', $driver->id)->whereDate('completed_at', today())->count(),
            'rating' => 4.8, // placeholder
        ];

        $pendingRides = Ride::where('status', 'pending')->whereNull('driver_id')->orderBy('created_at', 'desc')->get();
        $recentRides = Ride::where('driver_id', $driver->id)
                          ->whereIn('status', ['accepted', 'started', 'completed'])
                          ->orderBy('created_at', 'desc')
                          ->limit(10)
                          ->get();

        return view('driver.dashboard', compact('driver', 'stats', 'pendingRides', 'recentRides'));
    }
}