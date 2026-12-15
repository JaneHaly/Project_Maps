<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFloorPlanRequest;
use App\Http\Requests\Admin\UpdateFloorPlanRequest;
use App\Models\Building;
use App\Models\FloorPlan;
use App\Services\FloorPlanImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FloorPlanController extends Controller
{
    public function __construct(private readonly FloorPlanImageService $images)
    {
    }

    /**
     * Daftar denah, diurutkan per nama gedung lalu nomor lantai.
     */
    public function index(Request $request): View
    {
        $buildings = Building::query()->orderBy('name')->get();

        $requested = $request->query('building');
        $selectedBuilding = is_numeric($requested)
            ? $buildings->firstWhere('id', (int) $requested)
            : null;

        $floorPlans = FloorPlan::query()
            ->with('building')
            ->join('buildings', 'buildings.id', '=', 'floor_plans.building_id')
            ->when($selectedBuilding !== null, fn ($query) => $query->where('floor_plans.building_id', $selectedBuilding->id))
            ->orderBy('buildings.name')
            ->orderBy('floor_plans.floor_number')
            ->select('floor_plans.*')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.floor-plans', [
            'floorPlans' => $floorPlans,
            'buildings' => $buildings,
            'selectedBuilding' => $selectedBuilding,
            'imageUrls' => $floorPlans->getCollection()
                ->mapWithKeys(fn (FloorPlan $floorPlan) => [
                    $floorPlan->id => $this->images->url($floorPlan->image_path),
                ]),
        ]);
    }

    /**
     * Form tambah denah.
     */
    public function create(): View
    {
        return view('pages.admin.floor-plan-create', [
            'buildings' => Building::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Simpan denah baru beserta gambarnya.
     */
    public function store(StoreFloorPlanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $imagePath = $request->file('image')->store(FloorPlanImageService::STORAGE_DIRECTORY, 'public');

        try {
            $floorPlan = FloorPlan::create([
                'building_id' => $data['building_id'],
                'floor_number' => $data['floor_number'],
                'name' => $data['name'] ?? null,
                'image_path' => $imagePath,
            ]);
        } catch (\Throwable $exception) {
            // Jangan tinggalkan file yang tidak dipakai database.
            Storage::disk('public')->delete($imagePath);

            throw $exception;
        }

        return redirect()
            ->route('admin.floor-plans.show', $floorPlan)
            ->with('status', 'Denah lantai berhasil ditambahkan.');
    }

    /**
     * Detail satu denah.
     */
    public function show(FloorPlan $floorPlan): View
    {
        $floorPlan->load('building.campus');

        return view('pages.admin.floor-plan-show', [
            'floorPlan' => $floorPlan,
            'imageUrl' => $this->images->url($floorPlan->image_path),
        ]);
    }

    /**
     * Form edit denah. Gedung hanya ditampilkan.
     */
    public function edit(FloorPlan $floorPlan): View
    {
        $floorPlan->load('building');

        return view('pages.admin.floor-plan-edit', [
            'floorPlan' => $floorPlan,
            'imageUrl' => $this->images->url($floorPlan->image_path),
        ]);
    }

    /**
     * Perbarui denah, termasuk mengganti gambar jika diunggah.
     */
    public function update(UpdateFloorPlanRequest $request, FloorPlan $floorPlan): RedirectResponse
    {
        $data = $request->validated();
        $oldImagePath = $floorPlan->image_path;

        $newImagePath = $request->hasFile('image')
            ? $request->file('image')->store(FloorPlanImageService::STORAGE_DIRECTORY, 'public')
            : null;

        $attributes = [
            'floor_number' => $data['floor_number'],
            'name' => $data['name'] ?? null,
        ];

        if ($newImagePath !== null) {
            $attributes['image_path'] = $newImagePath;
        }

        try {
            $floorPlan->update($attributes);
        } catch (\Throwable $exception) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        // Hapus gambar lama setelah database berhasil diperbarui.
        if ($newImagePath !== null) {
            try {
                $this->images->deleteIfUnused($oldImagePath);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()
            ->route('admin.floor-plans.show', $floorPlan)
            ->with('status', 'Denah lantai berhasil diperbarui.');
    }

    /**
     * Hapus denah; gedung tidak ikut terhapus.
     */
    public function destroy(FloorPlan $floorPlan): RedirectResponse
    {
        $imagePath = $floorPlan->image_path;

        try {
            DB::transaction(fn () => $floorPlan->delete());
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.floor-plans.index')
                ->with('error', 'Denah lantai gagal dihapus. Silakan coba lagi.');
        }

        // Database sudah berhasil; kegagalan file hanya dicatat.
        try {
            $this->images->deleteIfUnused($imagePath);
        } catch (\Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->route('admin.floor-plans.index')
            ->with('status', 'Denah lantai berhasil dihapus.');
    }
}
