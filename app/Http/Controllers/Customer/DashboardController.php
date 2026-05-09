<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ride;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $recentRides = Ride::where('customer_id', Auth::id())
                          ->orderBy('created_at', 'desc')
                          ->limit(5)
                          ->get();

        return view('customer.dashboard', compact('recentRides'));
    }
}