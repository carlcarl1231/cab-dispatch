@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-4">My Rides</h2>
                @if(?rides->count())
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pickup</th>
                            <th>Dropoff</th>
                            <th>Fare</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(?rides as ?ride)
                        <tr>
                            <td>#{{ ?ride->id }}</td>
                            <td>{{ ?ride->pickup_address }}</td>
                            <td>{{ ?ride->dropoff_address }}</td>
                            <td>?{{ ?ride->fare }}</td>
                            <td>{{ ucfirst(?ride->status) }}</td>
                            <td>{{ ?ride->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ ?rides->links() }}
                @else
                <p>No rides found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection