<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ride;
use App\Models\Driver;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalDrivers = User::where('role', 'driver')->count();
        $totalRides = Ride::count();
        $totalRevenue = Ride::where('status', 'completed')->sum('fare');
        
        $recentUsers = User::orderBy('created_at', 'desc')->limit(5)->get();
        $recentRides = Ride::with(['customer', 'driver'])->orderBy('created_at', 'desc')->limit(10)->get();
        
        // Chart data: last 7 days ride counts
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartLabels[] = $date->format('D');
            $chartData[] = Ride::whereDate('created_at', $date)->count();
        }
        
        return view('admin.dashboard', compact(
            'totalUsers', 'totalDrivers', 'totalRides', 'totalRevenue',
            'recentUsers', 'recentRides', 'chartLabels', 'chartData'
        ));
    }
}