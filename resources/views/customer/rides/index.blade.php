@extends('layouts.app')

@section('title', 'My Rides')

@section('content')
<div class="py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">My Rides</h1>

            @if($rides->count())
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pickup</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dropoff</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fare</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($rides as $ride)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm">{{ Str::limit($ride->pickup_address, 30) }}</td>
                            <td class="px-6 py-4 text-sm">{{ Str::limit($ride->dropoff_address, 30) }}</td>
                            <td class="px-6 py-4 text-sm font-semibold">₱{{ number_format($ride->fare, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full font-medium 
                                    @if($ride->status == 'completed') bg-green-100 text-green-800
                                    @elseif($ride->status == 'cancelled') bg-red-100 text-red-800
                                    @elseif($ride->status == 'accepted') bg-blue-100 text-blue-800
                                    @elseif($ride->status == 'started') bg-purple-100 text-purple-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($ride->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $ride->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4">
                                @if(in_array($ride->status, ['pending','accepted']))
                                <button onclick="cancelRide({{ $ride->id }})" class="text-red-600 text-sm hover:underline">Cancel</button>
                                @endif
                                @if($ride->status == 'completed' && is_null($ride->driver_rating))
                                <button onclick="openRatingModal({{ $ride->id }})" class="text-yellow-600 text-sm hover:underline">Rate</button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $rides->links() }}
            @else
            <div class="text-center py-8 text-gray-400">
                <i class="fas fa-car-side text-4xl mb-2"></i>
                <p>No rides yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Rating Modal -->
<div id="ratingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Rate Your Ride</h3>
            <button onclick="closeRatingModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <form id="ratingForm" method="POST">
            @csrf
            <div class="mb-4 text-center">
                <p class="text-gray-600 mb-2">How was your trip?</p>
                <div class="flex justify-center gap-2 text-3xl">
                    <span class="cursor-pointer star" data-value="1">☆</span>
                    <span class="cursor-pointer star" data-value="2">☆</span>
                    <span class="cursor-pointer star" data-value="3">☆</span>
                    <span class="cursor-pointer star" data-value="4">☆</span>
                    <span class="cursor-pointer star" data-value="5">☆</span>
                </div>
                <input type="hidden" name="rating" id="ratingValue" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Review (optional)</label>
                <textarea name="review" rows="3" class="w-full rounded-xl border-gray-300"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeRatingModal()" class="px-4 py-2 bg-gray-200 rounded-xl">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-xl">Submit Rating</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function cancelRide(rideId) {
        if (confirm('Cancel this ride?')) {
            fetch(`/ride/${rideId}/cancel`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                body: JSON.stringify({ reason: 'Cancelled by customer' })
            }).then(res => res.json()).then(data => {
                if (data.success) location.reload();
                else alert('Cancellation failed');
            });
        }
    }

    let currentRideId = null;
    const modal = document.getElementById('ratingModal');
    const ratingForm = document.getElementById('ratingForm');

    function openRatingModal(rideId) {
        currentRideId = rideId;
        ratingForm.action = `/ride/${rideId}/rate`;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        // reset stars
        document.querySelectorAll('.star').forEach(s => s.innerHTML = '☆');
        document.getElementById('ratingValue').value = '';
    }

    function closeRatingModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.querySelectorAll('.star').forEach(star => {
        star.addEventListener('click', function() {
            const val = this.dataset.value;
            document.getElementById('ratingValue').value = val;
            document.querySelectorAll('.star').forEach((s, idx) => {
                s.innerHTML = (idx < val) ? '★' : '☆';
            });
        });
    });

    window.onclick = function(event) {
        if (event.target === modal) closeRatingModal();
    }
</script>
@endpush
@endsection