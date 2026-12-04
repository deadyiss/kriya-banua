{{-- Reusable Leaflet 1.9.4 + OpenStreetMap Picker (NFR-08 Attribution Enforced) --}}
@once
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    @endpush
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @endpush
@endonce

<div id="{{ $mapId }}" class="leaflet-box" aria-label="Peta pemilihan titik koordinat"></div>
<div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-top:6px;font-size:12px;color:var(--muted)">
    <span>Klik pada peta atau geser penanda untuk memilih koordinat yang akurat.</span>
    <span>Atribusi peta: <b>© OpenStreetMap contributors</b> (Leaflet 1.9.4)</span>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const latInput = document.getElementById('{{ $latInputId }}');
    const lngInput = document.getElementById('{{ $lngInputId }}');
    const startLat = parseFloat(latInput.value) || -3.3167000;
    const startLng = parseFloat(lngInput.value) || 114.6006000;

    if (!latInput.value) latInput.value = startLat.toFixed(7);
    if (!lngInput.value) lngInput.value = startLng.toFixed(7);

    if (typeof L === 'undefined') return;

    const map = L.map('{{ $mapId }}').setView([startLat, startLng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    const marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);

    function syncInputs(latlng) {
        latInput.value = latlng.lat.toFixed(7);
        lngInput.value = latlng.lng.toFixed(7);
    }

    marker.on('dragend', function () {
        syncInputs(marker.getLatLng());
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        syncInputs(e.latlng);
    });
});
</script>
@endpush
