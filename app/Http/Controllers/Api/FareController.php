<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FareController extends Controller
{
    public function estimate(Request $request)
    {
        $validated = $request->validate([
            'origin' => 'required|string',
            'destination' => 'required|string',
        ]);

        $apiKey = env('ORS_API_KEY');
        // Geocode addresses to coordinates
        $originCoords = $this->geocode($validated['origin'], $apiKey);
        $destCoords = $this->geocode($validated['destination'], $apiKey);
        
        if (!$originCoords || !$destCoords) {
            return response()->json(['success' => false, 'message' => 'Could not geocode addresses'], 400);
        }
        
        // ORS distance matrix endpoint
        $url = "https://api.openrouteservice.org/v2/matrix/driving-car";
        $response = Http::withHeaders([
            'Authorization' => $apiKey,
            'Content-Type' => 'application/json'
        ])->post($url, [
            'locations' => [$originCoords, $destCoords],
            'metrics' => ['distance', 'duration'],
            'units' => 'km'
        ]);
        
        if ($response->successful()) {
            $data = $response->json();
            $distanceKm = $data['distances'][0][1] ?? 0;
            $durationMin = ($data['durations'][0][1] ?? 0) / 60;
            $fare = 2 + ($distanceKm * 1.5); // $2 base + $1.5/km
            return response()->json([
                'success' => true,
                'distance_km' => round($distanceKm, 1),
                'duration_min' => round($durationMin),
                'fare' => round($fare, 2),
            ]);
        }
        
        return response()->json(['success' => false, 'message' => 'Distance calculation failed'], 400);
    }
    
    private function geocode($address, $apiKey)
    {
        $geoUrl = "https://api.openrouteservice.org/geocode/search?api_key={$apiKey}&text=".urlencode($address);
        $geoResponse = Http::get($geoUrl);
        if ($geoResponse->successful() && isset($geoResponse['features'][0]['geometry']['coordinates'])) {
            $coords = $geoResponse['features'][0]['geometry']['coordinates'];
            return [$coords[1], $coords[0]]; // ORS expects [lat, lng]
        }
        return null;
    }
}