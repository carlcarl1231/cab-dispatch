@extends('layouts.app')

@section('title', 'Driver Dashboard')

@section('content')
<div class="animate-fade-in">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Driver Panel</h1>
        <p class="text-gray-500">Manage your rides and availability</p>
    </div>

    <!-- Status Card -->
    <div class="bg-gradient-to-r from-blue-600 to-teal-500 rounded-2xl shadow-lg p-6 mb-8 text-white">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div>
                <p class="text-sm opacity-90">Your current status</p>
                <p class="text-2xl font-bold">{{ ucfirst($driver->status ?? 'offline') }}</p>
            </div>
            <form method="POST" action="{{ route('driver.status.update') }}" class="mt-3 md:mt-0">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="{{ ($driver->status ?? 'offline') === 'online' ? 'offline' : 'online' }}">
                <button type="submit" class="px-6 py-2 rounded-full font-semibold shadow-md transition transform hover:scale-105 
                    {{ ($driver->status ?? 'offline') === 'online' ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }}">
                    <i class="fas fa-power-off mr-2"></i>
                    {{ ($driver->status ?? 'offline') === 'online' ? 'Go Offline' : 'Go Online' }}
                </button>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm p-5 text-center border">
            <div class="w-12 h-12 mx-auto rounded-full bg-blue-100 flex items-center justify-center mb-2"><i class="fas fa-chart-line text-blue-600 text-xl"></i></div>
            <p class="text-2xl font-bold">{{ $stats['total_rides'] ?? 0 }}</p>
            <p class="text-xs text-gray-500">Total Rides</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 text-center border">
            <div class="w-12 h-12 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-2"><i class="fas fa-check-circle text-green-600 text-xl"></i></div>
            <p class="text-2xl font-bold">{{ $stats['completed_rides'] ?? 0 }}</p>
            <p class="text-xs text-gray-500">Completed</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 text-center border">
            <div class="w-12 h-12 mx-auto rounded-full bg-yellow-100 flex items-center justify-center mb-2"><i class="fas fa-dollar-sign text-yellow-600 text-xl"></i></div>
            <p class="text-2xl font-bold">₱{{ number_format($stats['total_earnings'] ?? 0, 2) }}</p>
            <p class="text-xs text-gray-500">Earnings</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-5 text-center border">
            <div class="w-12 h-12 mx-auto rounded-full bg-purple-100 flex items-center justify-center mb-2"><i class="fas fa-star text-purple-600 text-xl"></i></div>
            <p class="text-2xl font-bold">{{ number_format($stats['rating'] ?? 4.5, 1) }}</p>
            <p class="text-xs text-gray-500">Rating</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Pending Requests -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-100"><h2 class="font-semibold"><i class="fas fa-hourglass-half text-yellow-600 mr-2"></i> Pending Requests</h2></div>
            <div class="p-5 space-y-4 max-h-96 overflow-y-auto">
                @forelse($pendingRides ?? [] as $ride)
                <div class="border rounded-xl p-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold">{{ $ride->customer->name ?? 'Customer' }}</p>
                            <p class="text-sm text-gray-600"><i class="fas fa-map-marker-alt text-red-400 mr-1"></i> {{ Str::limit($ride->pickup_address, 40) }}</p>
                            <p class="text-sm text-gray-600"><i class="fas fa-flag-checkered text-green-400 mr-1"></i> {{ Str::limit($ride->dropoff_address, 40) }}</p>
                            <p class="text-md font-bold mt-2 text-blue-600">₱{{ number_format($ride->fare, 2) }}</p>
                        </div>
                        <form method="POST" action="{{ route('driver.rides.accept', $ride) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm"><i class="fas fa-check mr-1"></i> Accept</button>
                        </form>
                    </div>
                </div>
                @empty <div class="text-center py-8 text-gray-400"><i class="fas fa-inbox text-4xl mb-2"></i><p>No pending requests</p></div>
                @endforelse
            </div>
        </div>

        <!-- Active Rides -->
        <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 bg-blue-50 border-b border-blue-100"><h2 class="font-semibold"><i class="fas fa-rocket text-blue-600 mr-2"></i> Active Rides</h2></div>
            <div class="p-5 space-y-4 max-h-96 overflow-y-auto">
                @forelse($recentRides ?? [] as $ride)
                <div class="border rounded-xl p-4">
                    <div class="flex justify-between items-center flex-wrap gap-2">
                        <div>
                            <p class="font-semibold">{{ $ride->customer->name ?? 'Customer' }}</p>
                            <p class="text-xs text-gray-500">{{ Str::limit($ride->pickup_address, 30) }} → {{ Str::limit($ride->dropoff_address, 30) }}</p>
                            <p class="text-xs mt-1"><span class="px-2 py-0.5 rounded-full text-xs font-medium 
                                @if($ride->status == 'accepted') bg-blue-100 text-blue-700
                                @elseif($ride->status == 'started') bg-purple-100 text-purple-700
                                @elseif($ride->status == 'completed') bg-green-100 text-green-700 @endif">
                                {{ ucfirst($ride->status) }}</span></p>
                        </div>
                        <div class="flex space-x-2">
                            @if($ride->status == 'accepted')
                                <form method="POST" action="{{ route('driver.rides.start', $ride) }}">@csrf<button class="px-3 py-1 bg-purple-600 text-white rounded-lg text-sm">Start</button></form>
                            @elseif($ride->status == 'started')
                                <form method="POST" action="{{ route('driver.rides.complete', $ride) }}">@csrf<button class="px-3 py-1 bg-green-600 text-white rounded-lg text-sm">Complete</button></form>
                            @endif
                        </div>
                    </div>
                </div>
                @empty <div class="text-center py-8 text-gray-400"><i class="fas fa-car-side text-4xl mb-2"></i><p>No active rides</p></div>
                @endforelse
            </div>
            <div class="px-5 py-3 bg-gray-50 text-right border-t"><a href="{{ route('driver.rides') }}" class="text-blue-600 text-sm">View all rides →</a></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    if ({{ ($driver->status ?? 'offline') === 'online' ? 'true' : 'false' }} && navigator.geolocation) {
        setInterval(() => {
            navigator.geolocation.getCurrentPosition(pos => {
                fetch('{{ route("driver.location.update") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude })
                });
            }, err => console.warn('Location error:', err.message));
        }, 5000);
    }
</script>
@endpush
@endsection