<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;

class RideController extends Controller
{
    public function index()
    {
        $rides = Ride::with(['customer', 'driver.user'])->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.rides.index', compact('rides'));
    }
}