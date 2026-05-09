<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('user')->paginate(10);
        return view('admin.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'phone' => 'required',
            'vehicle_model' => 'required',
            'license_plate' => 'required',
            'color' => 'nullable|string',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'driver',
        ]);

        Driver::create([
            'user_id' => $user->id,
            'phone' => $validated['phone'],
            'vehicle_model' => $validated['vehicle_model'],
            'license_plate' => $validated['license_plate'],
            'color' => $validated['color'] ?? '',
            'status' => 'offline',
        ]);

        return redirect()->route('admin.drivers')->with('success', 'Driver added successfully.');
    }

    public function edit(Driver $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $driver->update($request->only(['phone', 'vehicle_model', 'license_plate', 'color', 'status']));
        return redirect()->route('admin.drivers')->with('success', 'Driver updated.');
    }

    public function destroy(Driver $driver)
    {
        $driver->user->delete();
        $driver->delete();
        return redirect()->route('admin.drivers')->with('success', 'Driver deleted.');
    }
    public function editJson(Driver $driver)
{
    return response()->json([
        'id' => $driver->id,
        'user' => $driver->user,
        'phone' => $driver->phone,
        'vehicle_model' => $driver->vehicle_model,
        'license_plate' => $driver->license_plate,
        'color' => $driver->color,
        'status' => $driver->status,
    ]);
}
}