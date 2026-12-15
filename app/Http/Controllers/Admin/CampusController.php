<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use Illuminate\Contracts\View\View;

class CampusController extends Controller
{
    /**
     * Daftar kampus (read-only).
     *
     * Koordinat pusat kampus berasal dari konfigurasi, bukan dari tabel
     * campuses, sehingga hanya ditampilkan tanpa aksi ubah.
     */
    public function index(): View
    {
        return view('pages.admin.campuses', [
            'campuses' => Campus::query()->orderBy('name')->paginate(10),
            'campusCenters' => config('campusmap.map.campus_centers', []),
        ]);
    }
}
