<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CancellationController extends Controller
{
    public function cancel(Ride $ride, Request $request)
{
    $reason = $request->reason;
    if ($ride->status == 'pending') {
        $ride->update(['status' => 'cancelled']);
        // No charge
    } elseif ($ride->status == 'accepted') {
        $ride->update(['status' => 'cancelled']);
        // Apply cancellation fee
        $fee = 2;
        // Logic to deduct from customer's wallet or simulate
    }
    Cancellation::create(['ride_id' => $ride->id, 'cancelled_by' => auth()->id(), 'reason' => $reason]);
    return back()->with('success', 'Ride cancelled.');
}
    }
