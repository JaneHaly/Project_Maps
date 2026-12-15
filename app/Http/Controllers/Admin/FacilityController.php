<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    /**
     * Kelola fasilitas gedung. Daftar jenis fasilitas hanya dibaca.
     */
    public function index(Request $request): View
    {
        $buildings = Building::query()
            ->with('campus')
            ->orderBy('name')
            ->get();

        $selectedBuilding = null;

        if ($buildings->isNotEmpty()) {
            $requested = $request->query('building');

            $selectedBuilding = is_numeric($requested)
                ? $buildings->firstWhere('id', (int) $requested)
                : null;

            $selectedBuilding ??= $buildings->first();
        }

        $attached = $selectedBuilding !== null
            ? $selectedBuilding->facilities()->orderBy('name')->get()
            : collect();

        $available = $selectedBuilding !== null
            ? Facility::query()
                ->whereNotIn('id', $attached->pluck('id'))
                ->orderBy('name')
                ->get()
            : collect();

        return view('pages.admin.facilities', [
            'buildings' => $buildings,
            'selectedBuilding' => $selectedBuilding,
            'attached' => $attached,
            'available' => $available,
            // Jumlah gedung per jenis fasilitas (read-only).
            'facilityUsage' => Facility::query()->withCount('buildings')->orderBy('name')->get(),
        ]);
    }

    /**
     * Tambahkan satu jenis fasilitas ke gedung.
     */
    public function store(Request $request, Building $building): RedirectResponse
    {
        $data = $request->validate([
            'facility_id' => ['required', 'integer', 'exists:facilities,id'],
        ], [
            'facility_id.required' => 'Fasilitas wajib dipilih.',
            'facility_id.exists' => 'Fasilitas tidak ditemukan.',
        ]);

        $facility = Facility::findOrFail($data['facility_id']);

        if ($building->facilities()->where('facilities.id', $facility->id)->exists()) {
            return $this->backToBuilding($building, 'error', 'Fasilitas "' . $facility->name . '" sudah terpasang pada gedung ini.');
        }

        // PK gabungan mencegah duplikasi; syncWithoutDetaching aman diulang.
        // Dua request bersamaan masih bisa lolos pemeriksaan di atas, sehingga
        // pelanggaran unique ditangani sebagai "sudah terpasang".
        try {
            $building->facilities()->syncWithoutDetaching([$facility->id]);
        } catch (UniqueConstraintViolationException) {
            return $this->backToBuilding($building, 'error', 'Fasilitas "' . $facility->name . '" sudah terpasang pada gedung ini.');
        }

        return $this->backToBuilding($building, 'status', 'Fasilitas "' . $facility->name . '" berhasil ditambahkan.');
    }

    /**
     * Lepaskan satu jenis fasilitas dari gedung (master tidak dihapus).
     */
    public function destroy(Building $building, Facility $facility): RedirectResponse
    {
        $detached = $building->facilities()->detach($facility->id);

        if ($detached === 0) {
            return $this->backToBuilding($building, 'error', 'Fasilitas "' . $facility->name . '" tidak terpasang pada gedung ini.');
        }

        return $this->backToBuilding($building, 'status', 'Fasilitas "' . $facility->name . '" berhasil dihapus dari gedung.');
    }

    private function backToBuilding(Building $building, string $key, string $message): RedirectResponse
    {
        return redirect()
            ->route('admin.facilities.index', ['building' => $building->id])
            ->with($key, $message);
    }
}
