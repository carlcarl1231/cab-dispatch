@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-xl font-bold">Ride #{{ ?ride->id }}</h2>
                <p><strong>Pickup:</strong> {{ ?ride->pickup_address }}</p>
                <p><strong>Dropoff:</strong> {{ ?ride->dropoff_address }}</p>
                <p><strong>Distance:</strong> {{ ?ride->distance_km }} km</p>
                <p><strong>Fare:</strong> ₱{{ ?ride->fare }}</p>
                <p><strong>Status:</strong> {{ ucfirst(?ride->status) }}</p>
                @if(?ride->status == 'pending')
                <form method="POST" action="{{ route('rides.cancel', ?ride) }}">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Cancel Ride</button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection