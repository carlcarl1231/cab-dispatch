@extends('layouts.app')

@section('title', 'My Rides')

@section('content')
<div class="py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-list-alt text-indigo-600 mr-2"></i> My Rides
    </h1>

    @if($rides->isEmpty())
        <div class="bg-white rounded-xl shadow p-8 text-center">
            <i class="fas fa-taxi text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">No rides found.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pickup</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dropoff</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fare</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($rides as $ride)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $ride->customer->name ?? 'N/A' }}</td>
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
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $rides->links() }}
        </div>
    @endif
</div>
@endsection