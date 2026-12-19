@extends('layouts.publik')

@section('title', 'Peta Wilayah')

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
        <span id="jumlah-wilayah" class="muted">Memuat data...</span>
    </div>
    <div id="peta" class="peta"></div>
    <div class="panel" style="bottom:20px; right:14px; width:260px;">
        <h3>Legenda Wilayah</h3>
        <div class="legend-row"><span class="legend-swatch" style="background:#dc2626"></span><span>>= 80% dari kecamatan terbanyak</span></div>
        <div class="legend-row"><span class="legend-swatch" style="background:#ea580c"></span><span>60% - 79%</span></div>
        <div class="legend-row"><span class="legend-swatch" style="background:#f59e0b"></span><span>40% - 59%</span></div>
        <div class="legend-row"><span class="legend-swatch" style="background:#3b82f6"></span><span>&lt; 40%</span></div>
        <div class="muted" style="margin-top:8px; font-size:11px;">Poligon adalah perkiraan sebaran sekolah, bukan batas administrasi resmi.</div>
    </div>
    <div id="status-peta" class="status-peta">Memuat data wilayah...</div>
@endsection

@push('scripts')
<script>
(function () {
    var map = Peta.buat('peta');
    var layer = null;
    var jenjangEl = document.getElementById('filter-jenjang');
    var jumlahEl = document.getElementById('jumlah-wilayah');
    var statusEl = document.getElementById('status-peta');

    function warna(rasio) {
        if (rasio >= 0.8) return '#dc2626';
        if (rasio >= 0.6) return '#ea580c';
        if (rasio >= 0.4) return '#f59e0b';
        return '#3b82f6';
    }

    async function muat() {
        statusEl.textContent = 'Memuat data wilayah...';
        jumlahEl.textContent = 'Memuat...';
        if (layer) { map.removeLayer(layer); layer = null; }
        try {
            var url = window.PETA_URL.wilayah + '?jenjang=' + encodeURIComponent(jenjangEl.value);
            var res = await fetch(url);
            if (!res.ok) { throw new Error('Gagal memuat data (' + res.status + ')'); }
            var data = await res.json();
            var features = data.features || [];
            var max = 0;
            features.forEach(function (f) {
                var n = (f.properties && f.properties.jumlah_sekolah) ? Number(f.properties.jumlah_sekolah) : 0;
                if (n > max) max = n;
            });
            if (max < 1) max = 1;

            layer = L.geoJSON(data, {
                style: function (feature) {
                    var n = (feature.properties && feature.properties.jumlah_sekolah) ? Number(feature.properties.jumlah_sekolah) : 0;
                    var c = warna(n / max);
                    return { color: c, weight: 3, fillColor: c, fillOpacity: 0.3 };
                },
                onEachFeature: function (feature, lyr) {
                    var p = feature.properties || {};
                    var nama = Peta.esc(p.kecamatan || '-');
                    var jumlah = Peta.esc(p.jumlah_sekolah == null ? '-' : String(p.jumlah_sekolah));
                    var siswa = Peta.esc(p.jumlah_siswa == null ? '-' : String(p.jumlah_siswa));
                    lyr.bindTooltip(nama, { sticky: true });
                    lyr.bindPopup(
                        '<div style="min-width:180px;line-height:1.5">' +
                        '<div style="font-weight:700;color:#166534;margin-bottom:4px">' + nama + '</div>' +
                        '<div><b>Jumlah sekolah:</b> ' + jumlah + '</div>' +
                        '<div><b>Jumlah siswa:</b> ' + siswa + '</div>' +
                        '<div style="margin-top:6px;color:#64748b;font-size:11px;">Perkiraan sebaran, bukan batas administrasi resmi.</div>' +
                        '</div>'
                    );
                }
            }).addTo(map);

            jumlahEl.textContent = features.length + ' wilayah';
            statusEl.textContent = 'Menampilkan ' + features.length + ' wilayah kecamatan.';
            if (features.length > 0) {
                map.fitBounds(layer.getBounds().pad(0.1));
            } else {
                map.setView(Peta.pusat, 12);
            }
        } catch (err) {
            console.error(err);
            statusEl.textContent = 'Gagal memuat data';
            jumlahEl.textContent = 'Gagal memuat data';
        }
    }

    jenjangEl.addEventListener('change', muat);
    muat();
})();
</script>
@endpush
