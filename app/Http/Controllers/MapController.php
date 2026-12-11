<?php

namespace App\Http\Controllers;

use App\Services\BuildingService;
use Illuminate\Contracts\View\View;

class MapController extends Controller
{
    public function index(BuildingService $buildings): View
    {
        // Ambil seluruh data gedung
        $allBuildings = $buildings->all();

        // Ambil gedung yang dipilih secara default
        $selected = $allBuildings->first();

        // Tetap null jika tidak ada gedung agar frontend menerima selected_id null.
        $selectedId = $selected['id'] ?? null;

        // Payload menentukan kampus aktif dari gedung terpilih dan
        // memvalidasinya kembali terhadap daftar kampus yang tersedia.
        $clientPayload = $buildings->clientPayload($selectedId);

        return view('pages.map.index', [
            'buildings'        => $allBuildings,
            // Seluruh gedung dikirim agar pencarian tetap menemukan gedung
            // non-sidebar; visibilitas kampus tetap difilter di frontend.
            'sidebarBuildings' => $allBuildings,
            'selected'         => $selected,
            'campuses'         => collect($clientPayload['campuses']),
            'activeCampus'     => $clientPayload['selected_campus'],

            // Kirim ID gedung default ke JavaScript
            'clientPayload'    => $clientPayload,
        ]);
    }
}
