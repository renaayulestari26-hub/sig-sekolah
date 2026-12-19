@extends('layouts.publik')

@section('title', 'Peta Panas')

@section('content')
    <div class="toolbar">
        <label for="mode-bobot">Bobot</label>
        <select id="mode-bobot">
            <option value="sekolah">Jumlah sekolah</option>
            <option value="siswa">Jumlah siswa</option>
        </select>
        <label for="filter-jenjang">Jenjang</label>
        <select id="filter-jenjang">
            <option value="">Semua</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
            <option value="SMA">SMA</option>
            <option value="SMK">SMK</option>
        </select>
        <label for="radius">Radius</label>
        <input type="range" id="radius" min="10" max="60" value="30">
        <span id="radius-val" class="muted">30</span>
        <span id="jumlah-sekolah" class="muted">Memuat data...</span>
    </div>
    <div id="peta" class="peta"></div>
    <div class="panel" style="bottom:20px; right:14px; width:220px;">
        <h3>Legenda</h3>
        <div class="legend-bar"></div>
        <div class="legend-labels"><span>Rendah</span><span>Tinggi</span></div>
        <div class="muted" style="margin-top:8px; font-size:11px;">Mode siswa: bobot relatif terhadap jumlah siswa tertinggi pada data yang tampil.</div>
    </div>
    <div id="status-peta" class="status-peta">Memuat data lokasi sekolah...</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js" crossorigin=""></script>
<script>
(function () {
    var map = Peta.buat('peta');
    var heatLayer = null;
    var semuaFitur = [];

    var modeEl = document.getElementById('mode-bobot');
    var jenjangEl = document.getElementById('filter-jenjang');
    var radiusEl = document.getElementById('radius');
    var radiusValEl = document.getElementById('radius-val');
    var jumlahEl = document.getElementById('jumlah-sekolah');
    var statusEl = document.getElementById('status-peta');

    function gambarHeat() {
        var mode = modeEl.value;
        var radius = parseInt(radiusEl.value, 10);
        radiusValEl.textContent = String(radius);

        var maxSiswa = 1;
        if (mode === 'siswa') {
            semuaFitur.forEach(function (f) {
                var s = (f.properties && f.properties.jumlah_siswa) ? Number(f.properties.jumlah_siswa) : 0;
                if (s > maxSiswa) maxSiswa = s;
            });
            if (maxSiswa < 1) maxSiswa = 1;
        }

        var points = semuaFitur.map(function (f) {
            var latlng = Peta.latlng(f);
            var bobot = 0.35;
            if (mode === 'siswa') {
                var siswa = (f.properties && f.properties.jumlah_siswa) ? Number(f.properties.jumlah_siswa) : 0;
                bobot = Math.max(siswa / maxSiswa, 0.1);
            }
            return [latlng[0], latlng[1], bobot];
        });

        if (heatLayer) {
            map.removeLayer(heatLayer);
        }
        heatLayer = L.heatLayer(points, {
            radius: radius,
            blur: 25,
            maxZoom: 17,
            max: 1.0,
            gradient: {
                0.2: '#2563eb',
                0.4: '#06b6d4',
                0.6: '#84cc16',
                0.8: '#facc15',
                1.0: '#dc2626'
            }
        }).addTo(map);

        jumlahEl.textContent = semuaFitur.length + ' sekolah';
        statusEl.textContent = 'Menampilkan ' + semuaFitur.length + ' sekolah (mode bobot: ' + (mode === 'siswa' ? 'jumlah siswa' : 'jumlah sekolah') + ').';
    }

    async function muat() {
        statusEl.textContent = 'Memuat data lokasi sekolah...';
        jumlahEl.textContent = 'Memuat...';
        try {
            semuaFitur = await Peta.ambilSekolah(jenjangEl.value);
            gambarHeat();
            if (semuaFitur.length > 0) {
                var bounds = L.latLngBounds(semuaFitur.map(function (f) { return Peta.latlng(f); }));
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

    modeEl.addEventListener('change', gambarHeat);
    radiusEl.addEventListener('input', gambarHeat);
    jenjangEl.addEventListener('change', muat);

    muat();
})();
</script>
@endpush
