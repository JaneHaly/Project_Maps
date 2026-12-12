<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RoutingController extends Controller
{
    /**
     * Terima permintaan rute jalan kaki, panggil GraphHopper,
     * lalu kembalikan hasilnya sebagai GeoJSON.
     *
     * Frontend tetap menerima format yang sama seperti sebelumnya,
     * jadi cukup membaca routeData.features[0].geometry.
     */
    public function getWalkingRoute(Request $request)
    {
        // 1. Validasi koordinat awal dan tujuan.
        $validated = $request->validate([
            'start_lat' => ['required', 'numeric', 'between:-90,90'],
            'start_lng' => ['required', 'numeric', 'between:-180,180'],
            'end_lat' => ['required', 'numeric', 'between:-90,90'],
            'end_lng' => ['required', 'numeric', 'between:-180,180'],
        ]);

        // 2. Ambil API key dan base URL GraphHopper dari konfigurasi.
        $apiKey = config('services.graphhopper.api_key');

        if (! $apiKey) {
            return response()->json([
                'message' => 'API key GraphHopper belum dikonfigurasi.',
            ], 500);
        }

        $baseUrl = rtrim(
            config('services.graphhopper.base_url', 'https://graphhopper.com/api/1'),
            '/'
        );

        // 3. Kirim permintaan rute pejalan kaki ke GraphHopper.
        //    GraphHopper memakai urutan koordinat [longitude, latitude].
        $response = Http::acceptJson()
            ->timeout(20)
            ->withQueryParameters(['key' => $apiKey])
            ->post("{$baseUrl}/route", [
                'profile' => 'foot',
                'points' => [
                    [(float) $validated['start_lng'], (float) $validated['start_lat']],
                    [(float) $validated['end_lng'], (float) $validated['end_lat']],
                ],
                'points_encoded' => false,
                'instructions' => true,
                'locale' => 'id',
            ]);

        // 4. Tangani jika GraphHopper mengembalikan error.
        if ($response->failed()) {
            return response()->json([
                'message' => 'Gagal mendapatkan rute dari GraphHopper.',
                'provider_status' => $response->status(),
                'provider_error' => $response->json(),
            ], 502);
        }

        $path = $response->json('paths.0');

        // 5. Pastikan GraphHopper benar-benar mengirim geometri rute.
        if (! $path || empty($path['points']['coordinates'])) {
            return response()->json([
                'message' => 'GraphHopper tidak mengembalikan jalur rute.',
            ], 502);
        }

        // 6. Kembalikan ke frontend dalam format GeoJSON.
        return response()->json($this->toGeoJson($path));
    }

    /**
     * Ubah satu path GraphHopper menjadi GeoJSON FeatureCollection.
     */
    protected function toGeoJson(array $path): array
    {
        return [
            'type' => 'FeatureCollection',
            'features' => [[
                'type' => 'Feature',
                'properties' => [
                    'provider' => 'graphhopper',
                    'distance' => $path['distance'] ?? null, // meter
                    'duration' => isset($path['time'])
                        ? (int) round($path['time'] / 1000)       // detik
                        : null,
                    'ascend' => $path['ascend'] ?? null,
                    'descend' => $path['descend'] ?? null,
                    'instructions' => $path['instructions'] ?? [],
                ],
                'geometry' => [
                    'type' => 'LineString',
                    'coordinates' => $path['points']['coordinates'],
                ],
            ]],
            'bbox' => $path['bbox'] ?? null,
        ];
    }
}
