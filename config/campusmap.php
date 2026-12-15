<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi CampusMap
|--------------------------------------------------------------------------
| Data statis sementara. Saat database sudah siap, ganti sumber data di
| App\Services\BuildingService (view & controller tidak perlu diubah).
*/

return [

    'default_campus' => 'Kampus A',

    // Slug harus konsisten dengan tabel campuses. Struktur ini juga menerima
    // string nama lama agar pemanggilan config sebelumnya tetap kompatibel.
    'campuses' => [
        ['slug' => 'kampus-a', 'name' => 'Kampus A'],
        ['slug' => 'kampus-b', 'name' => 'Kampus B'],
        ['slug' => 'kampus-c', 'name' => 'Kampus C'],
    ],

    'map' => [
    'center' => [
        'lat' =>   -7.313624,
        'lng' => 112.727149,
    ],

    // Pusat peta per kampus (slug mengikuti daftar campuses/tabel campuses).
    // Kampus A sama dengan 'center' di atas dan tidak boleh diubah.
    'campus_centers' => [
        'kampus-a' => ['lat' => -7.313624, 'lng' => 112.727149],
        'kampus-b' => ['lat' => -7.300694, 'lng' => 112.671949],
        'kampus-c' => ['lat' => -7.265895, 'lng' => 112.755718],
    ],

    'zoom' => 17,
    'max_zoom' => 19,

    'tile_url' => 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',

    'attribution' => '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    ],

    // route = nama route Laravel. null = halaman belum dibuat (link jadi "#").
    'navigation' => [
        ['label' => 'Map',             'mobile_label' => 'Map',        'icon' => 'map',      'route' => 'map'],
        ['label' => 'Indoor Explorer', 'mobile_label' => 'Indoor',     'icon' => 'layers',   'route' => 'indoor'],
        ['label' => 'Profile',         'mobile_label' => 'Profile',    'icon' => 'user',     'route' => 'profile.index', 'desktop' => false],
    ],

    // Key array = id gedung (dipakai di URL/JS). Foto ada di public/images/buildings/.
    'buildings' => [

        'fakultas-teknik' => [
            'name'         => 'Fakultas Teknik',
            'campus'       => 'Kampus A',
            'badge'        => ['label' => 'Buka', 'variant' => 'success'],
            'facilities'   => [
                ['icon' => 'bike',      'label' => 'Parkir'],
                ['icon' => 'wifi',      'label' => 'Wi-Fi'],
                ['icon' => 'moon-star', 'label' => 'Masjid'],
                ['icon' => 'bath',      'label' => 'Toilet'],
            ],
            'floors'     => 3,
            'photo'      => 'fakultas-teknik.jpg',
            'in_sidebar' => true,
            'lat' => -7.315705,
            'lng' => 112.726982,
            'marker' => [
                'icon' => 'building-2',
                'tone' => 'featured',
            ],
        ],

        'perpustakaan' => [
            'name'         => 'Danau Unesa Ketintang',
            'campus'       => 'Kampus A',
            'badge'        => ['label' => 'Indoor', 'variant' => 'accent'],
            'in_sidebar'   => true,
            'lat' =>  -7.314178,
            'lng' => 112.725980,
            'marker' => [
                'icon' => 'waves',
                'tone' => 'info',
            ],
        ],

        'gedung-a1' => [
            'name'         => 'Gedung A1 · Rektorat',
            'campus'       => 'Kampus A',
            'badge'        => ['label' => 'Indoor', 'variant' => 'accent'],
            'in_sidebar'   => true,
            'lat' => -7.317183,
            'lng' => 112.725734,
            'marker' => [
                'icon' => 'graduation-cap',
                'tone' => 'primary',
            ],
        ],

        'food-court' => [
            'name'         => 'Food Court G1',
            'campus'       => 'Kampus A',
            'badge'        => ['label' => 'Kuliner', 'variant' => 'warning'],
            'in_sidebar'   => true,
            'lat' => -7.314301,
            'lng' => 112.726751,
            'marker' => [
                'icon' => 'utensils',
                'tone' => 'warning',
            ],
        ],

        'masjid' => [
            'name'         => 'Masjid Kampus',
            'campus'       => 'Kampus A',
            'description'  => 'Tempat ibadah utama dengan area wudhu terpisah.',
            'lat' => -7.313768,
            'lng' => 112.725260,

            'marker' => [
                'icon' => 'moon-star',
                'tone' => 'success',
            ],
        ],

        'parkir' => [
            'name'         => 'Area Parkir FT',
            'campus'       => 'Kampus A',
            'description'  => 'Area parkir motor dan mobil beratap.',
            'lat' => -7.316140,
            'lng' => 112.727477,

            'marker' => [
                'icon' => 'parking-circle',
                'tone' => 'warning',
            ],
        ],
    ],
];
