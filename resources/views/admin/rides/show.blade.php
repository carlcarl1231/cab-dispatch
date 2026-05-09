@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-xl font-bold">Ride Details</h2>
                <p><strong>ID:</strong> {{ ?ride->id }}</p>
                <p><strong>Customer:</strong> {{ ?ride->customer->name ?? 'N/A' }}</p>
                <p><strong>Driver:</strong> {{ ?ride->driver->user->name ?? 'Not assigned' }}</p>
                <p><strong>Pickup:</strong> {{ ?ride->pickup_address }}</p>
                <p><strong>Dropoff:</strong> {{ ?ride->dropoff_address }}</p>
                <p><strong>Distance:</strong> {{ ?ride->distance_km }} km</p>
                <p><strong>Fare:</strong> ₱{{ ?ride->fare }}</p>
                <p><strong>Status:</strong> {{ ucfirst(?ride->status) }}</p>
                <p><strong>Created at:</strong> {{ ?ride->created_at }}</p>
            </div>
        </div>
    </div>
</div>
@endsection