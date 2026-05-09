@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-4">Add Driver</h1>
                <form method="POST" action="{{ route('admin.drivers.store') }}">
                    @csrf
                    <div class="mb-4"><label class="block">Name</label><input type="text" name="name" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">Email</label><input type="email" name="email" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">Password</label><input type="password" name="password" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">Phone</label><input type="text" name="phone" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">Vehicle Model</label><input type="text" name="vehicle_model" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">License Plate</label><input type="text" name="license_plate" class="w-full border rounded" required></div>
                    <div class="mb-4"><label class="block">Color</label><input type="text" name="color" class="w-full border rounded"></div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save Driver</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection