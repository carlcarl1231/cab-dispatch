<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RideController extends Controller
{
    public function index()
    {
        $driver = Driver::where('user_id', Auth::id())->first();
        $rides = Ride::where('driver_id', $driver->id)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

        return view('driver.rides', compact('rides'));
    }

    public function accept(Ride $ride)
    {
        $driver = Driver::where('user_id', Auth::id())->first();
        
        if ($ride->status !== 'pending' || $ride->driver_id !== null) {
            return back()->with('error', 'This ride is no longer available.');
        }

        $ride->update([
            'driver_id' => $driver->id,
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);

        return back()->with('success', 'Ride accepted successfully.');
    }

    public function start(Ride $ride)
    {
        if ($ride->driver_id !== Driver::where('user_id', Auth::id())->first()->id) {
            abort(403);
        }

        $ride->update(['status' => 'started']);
        return back()->with('success', 'Ride started.');
    }

    public function complete(Ride $ride)
    {
        if ($ride->driver_id !== Driver::where('user_id', Auth::id())->first()->id) {
            abort(403);
        }

        $ride->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Ride completed!');
    }
}