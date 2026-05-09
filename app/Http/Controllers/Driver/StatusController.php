<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StatusController extends Controller
{
    public function update(Request $request)
    {
        $driver = Driver::where('user_id', Auth::id())->first();
        $driver->update(['status' => $request->status]);
        
        return back()->with('success', 'Status updated to ' . ucfirst($request->status));
    }
}