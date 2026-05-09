<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\Driver;
use Illuminate\Support\Facades\Auth;

class EarningsController extends Controller
{
    public function index()
    {
        $driver = Driver::where('user_id', Auth::id())->firstOrFail();
        
        // Total earnings
        $totalEarnings = Ride::where('driver_id', $driver->id)
                             ->where('status', 'completed')
                             ->sum('fare');
        
        // Earnings per day for the last 7 days
        $earningsData = [];
        $labels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('D');
            $dailyTotal = Ride::where('driver_id', $driver->id)
                              ->where('status', 'completed')
                              ->whereDate('completed_at', $date)
                              ->sum('fare');
            $earningsData[] = round($dailyTotal, 2);
        }
        
        // Monthly earnings (current month)
        $monthlyEarnings = Ride::where('driver_id', $driver->id)
                               ->where('status', 'completed')
                               ->whereMonth('completed_at', now()->month)
                               ->sum('fare');
        
        // Recent completed rides for the table
        $recentRides = Ride::where('driver_id', $driver->id)
                           ->where('status', 'completed')
                           ->orderBy('completed_at', 'desc')
                           ->paginate(10);
        
        return view('driver.earnings', compact('totalEarnings', 'earningsData', 'labels', 'monthlyEarnings', 'recentRides'));
    }
}