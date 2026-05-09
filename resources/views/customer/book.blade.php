@extends('layouts.app')

@section('title', 'Book a Ride')

@section('content')
<div class="max-w-2xl mx-auto animate-fade-in">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5">
            <h2 class="text-2xl font-bold text-white flex items-center"><i class="fas fa-calendar-plus mr-2"></i> Book a Ride</h2>
            <p class="text-indigo-100 text-sm">Enter your trip details</p>
        </div>
        <form method="POST" action="{{ route('book.store') }}" class="p-6 space-y-5">
            @csrf

            <!-- Pickup Address with Current Location Button -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-map-marker-alt text-red-500 mr-1"></i> Pickup Address
                </label>
                <div class="flex gap-2">
                    <input type="text" name="pickup_address" id="pickup_address" required 
                           class="flex-1 rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <button type="button" id="useCurrentLocation" 
                            class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                        <i class="fas fa-location-dot"></i> Current
                    </button>
                </div>
                <div id="locationError" class="text-red-500 text-xs mt-1 hidden"></div>
                <input type="hidden" name="pickup_lat" id="pickup_lat">
                <input type="hidden" name="pickup_lng" id="pickup_lng">
            </div>

            <!-- Dropoff Address -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-flag-checkered text-green-500 mr-1"></i> Dropoff Address
                </label>
                <input type="text" name="dropoff_address" id="dropoff_address" required 
                       class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                <input type="hidden" name="dropoff_lat" id="dropoff_lat">
                <input type="hidden" name="dropoff_lng" id="dropoff_lng">
            </div>

                        <!-- Map Container -->
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-map-marked-alt text-indigo-500 mr-1"></i> Select Pickup Location on Map
                </label>
                <div id="map" style="height: 350px; width: 100%;" class="rounded-xl border border-gray-200 z-0"></div>
            </div>

            <!-- Promo Code -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-tag text-purple-500 mr-1"></i> Promo Code
                </label>
                <div class="flex gap-2">
                    <input type="text" id="promo_code" class="flex-1 rounded-xl border-gray-300" 
                           placeholder="Enter code">
                    <button type="button" id="applyPromo" 
                            class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition">
                        Apply
                    </button>
                </div>
                <div id="promoMessage" class="text-xs mt-1 hidden"></div>
            </div>

            <!-- Fare (Manual Entry) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-dollar-sign text-yellow-500 mr-1"></i> Fare (₱)
                </label>
                <input type="number" step="0.01" name="fare" id="fare" required 
                       placeholder="Enter fare amount" 
                       class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                <p class="text-xs text-gray-400 mt-1">Please enter the estimated fare manually.</p>
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Notes (optional)</label>
                <textarea name="notes" rows="2" class="w-full rounded-xl border-gray-300"></textarea>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-bold hover:shadow-lg transition transform hover:scale-105">
                <i class="fas fa-check-circle mr-1"></i> Confirm Booking
            </button>
        </form>
    </div>
</div>
@push('scripts')
<script>
    // 1. Initialize the map
    var map = L.map('map').setView([14.5995, 120.9842], 13); // Default: Manila, adjust as needed

    // Load the map tiles from OpenStreetMap (free)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20,
        minZoom: 1
    }).addTo(map);

    // 2. Add a draggable marker (so users can also adjust the pin after clicking)
    var marker = L.marker([14.5995, 120.9842], { draggable: true }).addTo(map);

    // 3. Setup the Geosearch control (search box)
    const search = new GeoSearch.OpenStreetMapProvider();
    const searchControl = new GeoSearch.GeoSearchControl({
        provider: search,
        style: 'bar',
        showMarker: false, // We'll use our own marker
        retainZoomLevel: false,
        animateZoom: true,
        autoClose: true,
        searchLabel: 'Search for a place...'
    });
    map.addControl(searchControl);

    // Function to get address from coordinates (Reverse Geocoding)
    function updateAddressFromCoords(lat, lng) {
        // Update form fields with coordinates
        document.getElementById('pickup_lat').value = lat;
        document.getElementById('pickup_lng').value = lng;

        // Call the free Nominatim API to get the human-readable address
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
            .then(response => response.json())
            .then(data => {
                const address = data.display_name || `${lat}, ${lng}`;
                document.getElementById('pickup_address').value = address;
            })
            .catch(error => {
                console.error('Reverse Geocoding Error:', error);
                document.getElementById('pickup_address').value = `${lat}, ${lng}`;
            });
    }

    // 4. Event: When user clicks on the map
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        marker.setLatLng([lat, lng]); // Move marker to clicked spot
        updateAddressFromCoords(lat, lng);
    });

    // 5. Event: When user drags the marker
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        updateAddressFromCoords(position.lat, position.lng);
    });

    // 6. Event: When user searches for a place
    map.on('geosearch/showlocation', function(e) {
        const { x, y } = e.location;
        marker.setLatLng([y, x]);
        updateAddressFromCoords(y, x);
        map.setView([y, x], 16);
    });

    document.getElementById('applyPromo').addEventListener('click', async () => {
        const code = document.getElementById('promo_code').value.trim();
        if (!code) return;

        const msgDiv = document.getElementById('promoMessage');
        try {
            const response = await fetch('{{ route("promo.apply") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ code })
            });
            const data = await response.json();
            if (data.success) {
                msgDiv.innerHTML = `✓ Promo applied: ${data.discount} off`;
                msgDiv.classList.add('text-green-600');
                msgDiv.classList.remove('text-red-600', 'hidden');
            } else {
                msgDiv.innerHTML = `✗ ${data.message}`;
                msgDiv.classList.add('text-red-600');
                msgDiv.classList.remove('text-green-600', 'hidden');
            }
        } catch (err) {
            msgDiv.innerHTML = '✗ Failed to apply promo. Please try again.';
            msgDiv.classList.add('text-red-600');
            msgDiv.classList.remove('hidden');
        }
    });
</script>
@endpush


