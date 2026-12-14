<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Campus;
use App\Models\FloorPlan;
use App\Services\FloorPlanImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class IndoorController extends Controller
{
    public function __construct(private readonly FloorPlanImageService $floorPlanImages)
    {
    }

    /**
     * Siapkan data halaman Indoor Explorer.
     *
     * Sumber data adalah database. Daftar gedung hanya berisi gedung pada
     * kampus awal yang memiliki minimal satu denah.
     */
    public function index(Request $request): View|JsonResponse
    {
        // Urutan kampus disamakan dengan BuildingService::campuses() agar
        // kampus awal konsisten dengan mekanisme pemilihan kampus Maps.
        $campuses = Campus::query()
            ->orderBy('name')
            ->get(['id', 'slug', 'name']);

        // Parameter campus dipakai oleh link pemilihan kampus di halaman
        // Indoor. Nilai yang tidak dikenal kembali ke kampus pertama.
        $requestedCampus = $request->query('campus');

        $activeCampus = $campuses->firstWhere(
            'slug',
            is_string($requestedCampus) ? $requestedCampus : ''
        ) ?? $campuses->first();

        /** @var Collection<int, array<string, mixed>> $buildings */
        $buildings = collect();

        if ($activeCampus !== null) {
            // whereHas memastikan gedung tanpa denah tidak ikut terkirim.
            // Eager loading mencegah query berulang untuk kampus dan lantai.
            $buildings = $activeCampus->buildings()
                ->whereHas('floorPlans')
                ->with([
                    'campus:id,slug',
                    'floorPlans' => fn ($query) => $query->orderBy('floor_number'),
                ])
                ->orderBy('name')
                ->get()
                ->map(fn (Building $building) => $this->presentBuilding($building))
                ->values();
        }

        $selectedSlug = $request->query('building');
        $selectedBuilding = null;

        if (is_string($selectedSlug) && $selectedSlug !== '') {
            // Daftar gedung sudah difilter berdasarkan kampus aktif dan
            // kepemilikan denah, sehingga pencarian ini sekaligus menolak
            // gedung dari kampus lain atau gedung tanpa denah.
            $selectedBuilding = $buildings->firstWhere('slug', $selectedSlug);
        }

        // Bedakan tiga kondisi tampilan agar pesan di area denah tepat:
        // kampus tanpa denah, gedung tanpa denah, dan belum memilih gedung.
        $buildingState = 'no_selection';

        if ($buildings->isEmpty()) {
            $buildingState = 'campus_empty';
        } elseif ($selectedBuilding !== null) {
            $buildingState = 'selected';
        } elseif (
            is_string($selectedSlug)
            && $selectedSlug !== ''
            && $activeCampus !== null
            && $activeCampus->buildings()->where('slug', $selectedSlug)->exists()
        ) {
            // Gedung ada di kampus aktif, tetapi tidak lolos filter denah.
            $buildingState = 'no_floor_plan';
        }

        $selectedFloor = null;

        if ($selectedBuilding !== null) {
            $floors = collect($selectedBuilding['floors']);
            $requestedFloor = $request->query('floor');

            $floor = is_numeric($requestedFloor)
                ? $floors->firstWhere('floor_number', (int) $requestedFloor)
                : null;

            // Lantai yang tidak valid kembali ke lantai pertama.
            $floor ??= $floors->first();
            $selectedFloor = $floor['floor_number'] ?? null;
        }

        $payload = [
            'campuses' => $campuses
                ->map(fn (Campus $campus) => [
                    'id' => $campus->id,
                    'slug' => $campus->slug,
                    'name' => $campus->name,
                ])
                ->values()
                ->all(),
            'selected_campus' => $activeCampus === null ? null : [
                'id' => $activeCampus->id,
                'slug' => $activeCampus->slug,
                'name' => $activeCampus->name,
            ],
            'buildings' => $buildings->all(),
            'building_state' => $buildingState,
            'selected_id' => $selectedBuilding['slug'] ?? null,
            'selected_building' => $selectedBuilding,
            'selected_floor' => $selectedFloor,
        ];

        // Permintaan JSON tetap didukung untuk pengujian dan integrasi
        // frontend tahap berikutnya.
        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return view('pages.indoor.index', $payload);
    }

    /**
     * Ubah model gedung menjadi data yang siap dipakai frontend.
     *
     * @return array<string, mixed>
     */
    private function presentBuilding(Building $building): array
    {
        return [
            'id' => $building->id,
            'slug' => $building->slug,
            'name' => $building->name,
            'campus_id' => $building->campus_id,
            'campus_slug' => $building->campus?->slug,
            'floors' => $building->floorPlans
                ->map(fn (FloorPlan $floor) => [
                    'id' => $floor->id,
                    'floor_number' => $floor->floor_number,
                    'name' => $floor->name,
                    'image_path' => $floor->image_path,
                    'image_url' => $this->floorPlanImages->url($floor->image_path),
                ])
                ->values()
                ->all(),
        ];
    }
}
