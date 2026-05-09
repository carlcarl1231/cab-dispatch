@extends('layouts.app')

@section('title', 'My Earnings')

@section('content')
<div class="py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">
        <i class="fas fa-chart-line text-indigo-600 mr-2"></i> My Earnings
    </h1>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <p class="text-gray-500 text-sm">Total Earnings (All time)</p>
            <p class="text-3xl font-bold text-gray-800">₱{{ number_format($totalEarnings, 2) }}</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <p class="text-gray-500 text-sm">This Month</p>
            <p class="text-3xl font-bold text-gray-800">₱{{ number_format($monthlyEarnings, 2) }}</p>
        </div>
    </div>

    <!-- Chart -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Last 7 Days Earnings</h3>
        <canvas id="earningsChart" height="150"></canvas>
    </div>

    <!-- Recent Completed Rides Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
            <h3 class="font-semibold text-gray-800">Recent Completed Rides</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pickup</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dropoff</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fare</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentRides as $ride)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm">{{ $ride->customer->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm">{{ Str::limit($ride->pickup_address, 30) }}</td>
                        <td class="px-6 py-4 text-sm">{{ Str::limit($ride->dropoff_address, 30) }}</td>
                        <td class="px-6 py-4 text-sm font-semibold">₱{{ number_format($ride->fare, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $ride->completed_at ? date('M d, Y H:i', strtotime($ride->completed_at)) : '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">No completed rides yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-3 border-t border-gray-100">
            {{ $recentRides->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('earningsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Earnings (₱)',
                    data: @json($earningsData),
                    backgroundColor: '#10b981',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: { beginAtZero: true, grid: { drawBorder: false }, title: { display: true, text: '₱' } }
                }
            }
        });
    });
</script>
@endpush
@endsection