@extends('layouts.app')

@section('title', 'Book a Ride')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-5">
            <h2 class="text-2xl font-bold text-white flex items-center"><i class="fas fa-calendar-plus mr-2"></i> Book a Ride</h2>
            <p class="text-indigo-100 text-sm">Select pickup and dropoff locations on the map</p>
        </div>
        <form method="POST" action="{{ route('book.store') }}" class="p-6 space-y-5">
            @csrf

            <!-- Mode Toggle -->
            <div class="flex gap-4 mb-2">
                <button type="button" id="pickupModeBtn" class="flex-1 py-2 rounded-xl font-semibold transition bg-indigo-600 text-white">
                    📍 Set Pickup Location
                </button>
                <button type="button" id="dropoffModeBtn" class="flex-1 py-2 rounded-xl font-semibold transition bg-gray-200 text-gray-700">
                    🏁 Set Dropoff Location
                </button>
            </div>

            <!-- Map Container -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-map-marked-alt text-indigo-500 mr-1"></i> Click on map to set location
                </label>
                <div id="map" style="height: 350px; width: 100%;" class="rounded-xl border border-gray-200 z-0"></div>
            </div>

            <!-- Pickup Address -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-map-marker-alt text-red-500 mr-1"></i> Pickup Address
                </label>
                <input type="text" name="pickup_address" id="pickup_address" required 
                       class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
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

            <!-- Promo Code -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-tag text-purple-500 mr-1"></i> Promo Code
                </label>
                <div class="flex gap-2">
                    <input type="text" id="promo_code" class="flex-1 rounded-xl border-gray-300" placeholder="Enter code">
                    <button type="button" id="applyPromo" class="px-4 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700">Apply</button>
                </div>
                <div id="promoMessage" class="text-xs mt-1 hidden"></div>
            </div>

            <!-- Fare (Manual Entry) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-money-bill-wave text-yellow-500 mr-1"></i> Fare (₱)
                </label>
                <input type="number" step="0.01" name="fare" id="fare" required 
                       placeholder="Enter fare amount" 
                       class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                <p class="text-xs text-gray-400 mt-1">Enter the estimated fare manually.</p>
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
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet-geosearch@3.11.1/dist/bundle.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-geosearch@3.11.1/dist/geosearch.css" />

<script>
    // ============================================================
    // SINGLE MAP SETUP
    // ============================================================
    var map = L.map('map').setView([14.5995, 120.9842], 13);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OSM</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20,
        minZoom: 1
    }).addTo(map);

    var marker = L.marker([14.5995, 120.9842], { draggable: true }).addTo(map);

    // Search control
    const search = new GeoSearch.OpenStreetMapProvider();
    const searchControl = new GeoSearch.GeoSearchControl({
        provider: search,
        style: 'bar',
        showMarker: false,
        retainZoomLevel: false,
        animateZoom: true,
        autoClose: true,
        searchLabel: 'Search for a place...'
    });
    map.addControl(searchControl);

    // Mode state
    let currentMode = 'pickup'; // 'pickup' or 'dropoff'

    // Helper: update the correct address field and hidden inputs
    function updateLocation(lat, lng, address) {
        if (currentMode === 'pickup') {
            document.getElementById('pickup_lat').value = lat;
            document.getElementById('pickup_lng').value = lng;
            document.getElementById('pickup_address').value = address;
        } else {
            document.getElementById('dropoff_lat').value = lat;
            document.getElementById('dropoff_lng').value = lng;
            document.getElementById('dropoff_address').value = address;
        }
    }

    // Reverse geocoding (coordinates -> human address)
    function updateFromCoords(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
            .then(res => res.json())
            .then(data => {
                const address = data.display_name || `${lat}, ${lng}`;
                updateLocation(lat, lng, address);
            })
            .catch(err => {
                console.warn('Reverse geocoding failed', err);
                updateLocation(lat, lng, `${lat}, ${lng}`);
            });
    }

    // Map click event
    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;
        marker.setLatLng([lat, lng]);
        updateFromCoords(lat, lng);
    });

    // Marker drag end event
    marker.on('dragend', function(e) {
        const pos = marker.getLatLng();
        updateFromCoords(pos.lat, pos.lng);
    });

    // Search result event
    map.on('geosearch/showlocation', function(e) {
        const { x, y } = e.location;
        marker.setLatLng([y, x]);
        updateFromCoords(y, x);
        map.setView([y, x], 16);
    });

    // Mode toggle UI
    const pickupBtn = document.getElementById('pickupModeBtn');
    const dropoffBtn = document.getElementById('dropoffModeBtn');

    pickupBtn.addEventListener('click', () => {
        currentMode = 'pickup';
        pickupBtn.classList.remove('bg-gray-200', 'text-gray-700');
        pickupBtn.classList.add('bg-indigo-600', 'text-white');
        dropoffBtn.classList.remove('bg-indigo-600', 'text-white');
        dropoffBtn.classList.add('bg-gray-200', 'text-gray-700');
    });

    dropoffBtn.addEventListener('click', () => {
        currentMode = 'dropoff';
        dropoffBtn.classList.remove('bg-gray-200', 'text-gray-700');
        dropoffBtn.classList.add('bg-indigo-600', 'text-white');
        pickupBtn.classList.remove('bg-indigo-600', 'text-white');
        pickupBtn.classList.add('bg-gray-200', 'text-gray-700');
    });

    // ============================================================
    // PROMO CODE APPLICATION
    // ============================================================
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