@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-4">Edit Driver</h1>
                <form method="POST" action="{{ route('admin.drivers.update', ?driver) }}">
                    @csrf @method('PUT')
                    <div class="mb-4"><label class="block">Phone</label><input type="text" name="phone" value="{{ ?driver->phone }}" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">Vehicle Model</label><input type="text" name="vehicle_model" value="{{ ?driver->vehicle_model }}" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">License Plate</label><input type="text" name="license_plate" value="{{ ?driver->license_plate }}" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">Color</label><input type="text" name="color" value="{{ ?driver->color }}" class="w-full border rounded"></div>
                    <div class="mb-4"><label class="block">Status</label>
                        <select name="status" class="w-full border rounded">
                            <option value="online" {{ ?driver->status == 'online' ? 'selected' : '' }}>Online</option>
                            <option value="offline" {{ ?driver->status == 'offline' ? 'selected' : '' }}>Offline</option>
                            <option value="busy" {{ ?driver->status == 'busy' ? 'selected' : '' }}>Busy</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Driver</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection