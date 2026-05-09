@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
<div class="animate-fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Welcome back, {{ Auth::user()->name }}!</h1>
        <p class="text-gray-500">Book a ride or view your history</p>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <a href="{{ route('book.create') }}" class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white hover:shadow-xl transition transform hover:scale-105">
            <i class="fas fa-plus-circle text-3xl mb-3"></i>
            <h3 class="text-xl font-bold">Book a Ride</h3>
            <p class="text-indigo-100 text-sm">Go anywhere, anytime</p>
        </a>
        <a href="{{ route('customer.rides') }}" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition">
            <i class="fas fa-history text-3xl text-gray-600 mb-3"></i>
            <h3 class="text-xl font-bold text-gray-800">My Rides</h3>
            <p class="text-gray-500 text-sm">View your ride history</p>
        </a>
    </div>

    <!-- Recent Rides -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Recent Rides</h3>
            <a href="{{ route('customer.rides') }}" class="text-indigo-600 text-sm hover:underline">View All</a>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($recentRides ?? [] as $ride)
            <div class="p-5 hover:bg-gray-50">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-medium text-gray-800">{{ $ride->pickup_address }} → {{ $ride->dropoff_address }}</p>
                        <p class="text-sm text-gray-500 mt-1">Fare: ₱{{ number_format($ride->fare, 2) }} • Status: 
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium 
                                @if($ride->status == 'completed') bg-green-100 text-green-700
                                @elseif($ride->status == 'cancelled') bg-red-100 text-red-700
                                @else bg-yellow-100 text-yellow-700 @endif">
                                {{ ucfirst($ride->status) }}
                            </span>
                        </p>
                        <p class="text-xs text-gray-400 mt-1">{{ $ride->created_at->diffForHumans() }}</p>
                    </div>
                    @if(in_array($ride->status, ['pending','accepted']))
                    <button onclick="cancelRide({{ $ride->id }})" class="text-red-600 text-sm hover:underline">
                        <i class="fas fa-times-circle mr-1"></i> Cancel
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-400">
                <i class="fas fa-car-side text-4xl mb-2"></i>
                <p>No rides yet. Book your first ride!</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
    function cancelRide(rideId) {
        if (confirm('Are you sure you want to cancel this ride?')) {
            fetch(`/ride/${rideId}/cancel`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ reason: 'Cancelled by customer' })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) location.reload();
                else alert('Cancellation failed');
            })
            .catch(() => alert('Error cancelling ride'));
        }
    }
</script>
@endpush
@endsection