@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="animate-fade-in">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-500">Welcome back, {{ Auth::user()->name }}!</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Rides</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalRides ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-taxi text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Drivers</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalDrivers ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Monthly Revenue</p>
                    <p class="text-3xl font-bold text-gray-800">₱{{ number_format($monthlyRevenue ?? 0, 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Driver Earnings</p>
                    <p class="text-3xl font-bold text-gray-800">₱{{ number_format($driverEarnings ?? 0, 2) }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-simple text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Weekly Rides Trend</h3>
            <canvas id="ridesChart" height="200"></canvas>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue vs Earnings</h3>
            <canvas id="revenueChart" height="200"></canvas>
        </div>
    </div>

    <!-- Recent Rides Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Recent Rides</h3>
            <a href="{{ route('admin.rides') }}" class="text-indigo-600 text-sm hover:underline">View All →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Driver</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pickup</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fare</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentRides ?? [] as $ride)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm">#{{ $ride->id }}</td>
                        <td class="px-6 py-4 text-sm">{{ $ride->customer->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-sm">{{ $ride->driver->user->name ?? $ride->driver->name ?? 'Unassigned' }}</td>
                        <td class="px-6 py-4 text-sm">{{ Str::limit($ride->pickup_address, 30) }}</td>
                        <td class="px-6 py-4 text-sm font-semibold">₱{{ number_format($ride->fare, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full font-medium 
                                @if($ride->status == 'completed') bg-green-100 text-green-700
                                @elseif($ride->status == 'cancelled') bg-red-100 text-red-700
                                @elseif($ride->status == 'accepted') bg-blue-100 text-blue-700
                                @elseif($ride->status == 'started') bg-purple-100 text-purple-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($ride->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $ride->created_at->format('M d, H:i') }}</td>
                    </tr>
                    @empty
                    <td><td colspan="7" class="px-6 py-8 text-center text-gray-400">No rides found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="chartData" 
     data-labels='@json($chartLabels ?? [])' 
     data-rides='@json($chartData ?? [])'
     data-revenue='@json($revenueData ?? [])'
     data-earnings='@json($earningsData ?? [])'>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dataDiv = document.getElementById('chartData');
        if (!dataDiv) return;

        const labels = JSON.parse(dataDiv.dataset.labels || '[]');
        const ridesData = JSON.parse(dataDiv.dataset.rides || '[]');
        const revenueData = JSON.parse(dataDiv.dataset.revenue || '[]');
        const earningsData = JSON.parse(dataDiv.dataset.earnings || '[]');

        if (document.getElementById('ridesChart')) {
            new Chart(document.getElementById('ridesChart'), {
                type: 'line',
                data: { labels, datasets: [{ label: 'Rides', data: ridesData, borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,0.1)', fill: true, tension: 0.3 }] },
                options: { responsive: true, maintainAspectRatio: true }
            });
        }
        if (document.getElementById('revenueChart')) {
            new Chart(document.getElementById('revenueChart'), {
                type: 'bar',
                data: { labels, datasets: [
                    { label: 'Revenue', data: revenueData, backgroundColor: '#10b981' },
                    { label: 'Driver Earnings', data: earningsData, backgroundColor: '#f59e0b' }
                ] },
                options: { responsive: true, maintainAspectRatio: true }
            });
        }
    });
</script>
@endpush
@endsection