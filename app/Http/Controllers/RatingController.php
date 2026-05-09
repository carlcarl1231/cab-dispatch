<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function store(Request $request, Ride $ride)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        // Ensure this ride belongs to the logged-in customer
        if ($ride->customer_id !== Auth::id()) {
            abort(403);
        }

        // Prevent re-rating
        if ($ride->driver_rating !== null) {
            return back()->with('error', 'You already rated this ride.');
        }

        $ride->update([
            'driver_rating' => $request->rating,
            'customer_review' => $request->review,
        ]);

        // Update driver's average rating
        $driver = $ride->driver;
        $avg = Ride::where('driver_id', $driver->id)
                   ->whereNotNull('driver_rating')
                   ->avg('driver_rating');
        $driver->update(['rating' => round($avg, 1)]);

        return back()->with('success', 'Thank you for your rating!');
    }
}