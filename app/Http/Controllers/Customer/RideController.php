<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ride;

class RideController extends Controller
{
    public function index()
    {
        $rides = Ride::where('customer_id', auth()->id())->latest()->paginate(10);
        return view('customer.rides.index', compact('rides'));
    }

    public function show(Ride $ride)
    {
        if ($ride->customer_id !== auth()->id()) abort(403);
        return view('customer.rides.show', compact('ride'));
    }

    public function cancel(Ride $ride)
    {
        if ($ride->customer_id !== auth()->id() || $ride->status !== 'pending') {
            return back()->with('error', 'Cannot cancel this ride.');
        }
        $ride->update(['status' => 'cancelled']);
        return back()->with('success', 'Ride cancelled.');
    }
}