@extends('layouts.app')

@section('title', 'All Rides')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">All Rides</h1>
                <p class="text-gray-500">View and manage all rides on the platform</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pickup</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dropoff</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fare</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($rides as $ride)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono">#{{ $ride->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $ride->customer->name ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $ride->driver->user->name ?? $ride->driver->name ?? 'Unassigned' }}</td>
                            <td class="px-6 py-4 text-sm">{{ Str::limit($ride->pickup_address, 30) }}</td>
                            <td class="px-6 py-4 text-sm">{{ Str::limit($ride->dropoff_address, 30) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold">₱{{ number_format($ride->fare, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs rounded-full font-medium 
                                    @if($ride->status == 'completed') bg-green-100 text-green-800
                                    @elseif($ride->status == 'cancelled') bg-red-100 text-red-800
                                    @elseif($ride->status == 'accepted') bg-blue-100 text-blue-800
                                    @elseif($ride->status == 'started') bg-purple-100 text-purple-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($ride->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ride->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-400">No rides found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(method_exists($rides, 'links'))
                <div class="mt-4">
                    {{ $rides->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection