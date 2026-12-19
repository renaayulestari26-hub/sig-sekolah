@extends('layouts.publik')

@section('title', 'Klaster Sekolah')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" crossorigin="">
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" crossorigin="">
@endpush

@section('content')
    <div class="toolbar">
        <label for="filter-jenjang">Jenjang</label>
        <select id="filter-jenjang">
            <option value="">Semua</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
            <option value="SMA">SMA</option>
            <option value="SMK">SMK</option>
        </select>
        <span id="jumlah-sekolah" class="muted">Memuat data...</span>
    </div>
    <div id="peta" class="peta"></div>
    <div id="status-peta" class="status-peta">Memuat data lokasi sekolah...</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js" crossorigin=""></script>
<script>
(function () {
    var map = Peta.buat('peta');
    var cluster = L.markerClusterGroup({
        showCoverageOnHover: false,
        maxClusterRadius: 60,
        spiderfyOnMaxZoom: true,
        disableClusteringAtZoom: 17,
        chunkedLoading: true
    });
    map.addLayer(cluster);

    var statusEl = document.getElementById('status-peta');
    var jumlahEl = document.getElementById('jumlah-sekolah');
    var filterEl = document.getElementById('filter-jenjang');

    async function muat() {
        statusEl.textContent = 'Memuat data lokasi sekolah...';
        jumlahEl.textContent = 'Memuat...';
        cluster.clearLayers();
        try {
            var features = await Peta.ambilSekolah(filterEl.value);
            var markers = features.map(function (f) {
                return L.marker(Peta.latlng(f)).bindPopup(Peta.popup(f));
            });
            cluster.addLayers(markers);
            jumlahEl.textContent = features.length + ' sekolah';
            statusEl.textContent = 'Jumlah lokasi sekolah yang ditampilkan: ' + features.length;
            if (features.length > 0) {
                var bounds = L.latLngBounds(features.map(function (f) { return Peta.latlng(f); }));
                map.fitBounds(bounds.pad(0.1));
            } else {
                map.setView(Peta.pusat, 12);
            }
        } catch (err) {
            console.error(err);
            statusEl.textContent = 'Gagal memuat data';
            jumlahEl.textContent = 'Gagal memuat data';
        }
    }

    filterEl.addEventListener('change', muat);
    muat();
})();
</script>
@endpush
