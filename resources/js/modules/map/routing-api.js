/**
 * Meminta rute pejalan kaki dari backend Laravel.
 */
export async function requestWalkingRoute(startLocation, destination) {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!csrfToken) {
        throw new Error('CSRF token tidak ditemukan.');
    }

    const response = await fetch('/routing/walking', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({
            start_lat: startLocation.lat,
            start_lng: startLocation.lng,
            end_lat: Number(destination.lat),
            end_lng: Number(destination.lng),
        }),
    });

    const result = await response.json();

    if (!response.ok) {
        throw new Error(
            result.message || 'Gagal mendapatkan rute pejalan kaki.'
        );
    }

    return result;
}
