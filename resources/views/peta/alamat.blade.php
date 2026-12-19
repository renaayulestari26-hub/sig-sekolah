@extends('layouts.publik')

@section('title', 'Cek Lokasi')

@section('content')
    <div class="toolbar">
        <span class="muted">Klik peta untuk melihat alamat dan tiga sekolah terdekat.</span>
        <span id="status-alamat" class="muted"></span>
    </div>
    <div id="peta" class="peta"></div>
    <div id="panel-alamat" class="panel" style="top:70px; right:14px; width:340px; max-height:calc(100% - 100px); overflow:auto;">
        <h3>Informasi Lokasi</h3>
        <div id="isi-alamat" class="muted">Belum ada titik dipilih. Klik pada peta.</div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var map = Peta.buat('peta');
    var semuaFitur = [];
    var markerSekolah = {};
    var sekolahLayer = L.layerGroup().addTo(map);
    var pilihLayer = L.layerGroup().addTo(map);
    var lastRequestAt = 0;

    var statusEl = document.getElementById('status-alamat');
    var isiEl = document.getElementById('isi-alamat');

    function keyFitur(f) {
        var p = f.properties || {};
        return (p.npsn || '') + '|' + (p.nama || '');
    }

    function tampilkanSekolah() {
        sekolahLayer.clearLayers();
        markerSekolah = {};
        semuaFitur.forEach(function (f) {
            var m = L.circleMarker(Peta.latlng(f), {
                radius: 5,
                color: '#166534',
                weight: 1,
                fillColor: '#22c55e',
                fillOpacity: 0.8
            }).bindPopup(Peta.popup(f));
            m.addTo(sekolahLayer);
            markerSekolah[keyFitur(f)] = m;
        });
    }

    function formatKoordinat(lat, lng) {
        return lat.toFixed(6) + ', ' + lng.toFixed(6);
    }

    function ambilDetailAlamat(addr) {
        addr = addr || {};
        var jalan = addr.road || addr.pedestrian || addr.footway || addr.path || addr.cycleway || '';
        var kelurahan = addr.suburb || addr.neighbourhood || addr.village || addr.hamlet || '';
        var kota = addr.city || addr.town || addr.municipality || addr.county || '';
        var provinsi = addr.state || '';
        var kodePos = addr.postcode || '';
        return {
            jalan: jalan,
            kelurahan: kelurahan,
            kota: kota,
            provinsi: provinsi,
            kodePos: kodePos
        };
    }

    function renderPanel(lat, lng, alamatData, alamatError, terdekat) {
        var coord = formatKoordinat(lat, lng);
        var displayName = (alamatData && alamatData.display_name) ? alamatData.display_name : '';
        var detail = ambilDetailAlamat(alamatData ? alamatData.address : null);

        var html = '';
        html += '<div style="margin-bottom:8px;"><b>Koordinat:</b> ' + Peta.esc(coord) + '</div>';

        html += '<div style="margin-bottom:8px;"><b>Alamat lengkap:</b><br>';
        if (alamatError) {
            html += '<span style="color:#b91c1c;">' + Peta.esc(alamatError) + '</span>';
        } else {
            html += Peta.esc(displayName || '-');
        }
        html += '</div>';

        html += '<div style="margin-bottom:8px;"><b>Rincian:</b>';
        html += '<div>Jalan: ' + Peta.esc(detail.jalan || '-') + '</div>';
        html += '<div>Kelurahan/Desa: ' + Peta.esc(detail.kelurahan || '-') + '</div>';
        html += '<div>Kota/Kabupaten: ' + Peta.esc(detail.kota || '-') + '</div>';
        html += '<div>Provinsi: ' + Peta.esc(detail.provinsi || '-') + '</div>';
        html += '<div>Kode pos: ' + Peta.esc(detail.kodePos || '-') + '</div>';
        html += '</div>';

        html += '<div style="margin-top:10px;"><b>Tiga sekolah terdekat:</b></div>';
        html += '<div id="daftar-terdekat">';
        terdekat.forEach(function (item) {
            var p = item.fitur.properties || {};
            var jarak = item.jarak.toFixed(2) + ' km (garis lurus)';
            html += '<button type="button" class="item-terdekat" data-key="' + Peta.esc(item.key) + '" style="display:block;width:100%;text-align:left;padding:8px 6px;margin-top:6px;border:1px solid #e5e7eb;border-radius:4px;background:#f8fafc;cursor:pointer;font-size:12px;">';
            html += '<div style="font-weight:700;color:#166534;">' + Peta.esc(p.nama || '-') + '</div>';
            html += '<div style="color:#64748b;">' + Peta.esc(p.jenjang || '-') + ' · ' + Peta.esc(jarak) + '</div>';
            html += '<div style="color:#64748b;">' + Peta.esc(p.alamat || '-') + '</div>';
            html += '</button>';
        });
        if (terdekat.length === 0) {
            html += '<div class="muted" style="margin-top:6px;">Tidak ada data sekolah.</div>';
        }
        html += '</div>';

        isiEl.innerHTML = html;
    }

    function hitungTerdekat(lat, lng) {
        var titik = [lat, lng];
        var arr = semuaFitur.map(function (f) {
            return {
                fitur: f,
                key: keyFitur(f),
                jarak: Peta.jarakKm(titik, Peta.latlng(f))
            };
        });
        arr.sort(function (a, b) { return a.jarak - b.jarak; });
        return arr.slice(0, 3);
    }

    async function cekLokasi(latlng) {
        var now = Date.now();
        if (now - lastRequestAt < 1200) {
            statusEl.textContent = 'Tunggu sebentar sebelum klik lagi.';
            return;
        }
        lastRequestAt = now;

        var lat = latlng.lat;
        var lng = latlng.lng;
        statusEl.textContent = 'Mengambil alamat...';
        pilihLayer.clearLayers();

        L.circleMarker([lat, lng], {
            radius: 8,
            color: '#dc2626',
            weight: 2,
            fillColor: '#ef4444',
            fillOpacity: 0.9
        }).addTo(pilihLayer).bindPopup('Titik dipilih').openPopup();

        var terdekat = hitungTerdekat(lat, lng);

        // gambar garis putus-putus ke 3 terdekat
        terdekat.forEach(function (item) {
            var tujuan = Peta.latlng(item.fitur);
            L.polyline([[lat, lng], tujuan], {
                color: '#2563eb',
                weight: 2,
                dashArray: '6 6',
                opacity: 0.8
            }).addTo(pilihLayer);
        });

        var alamatData = null;
        var alamatError = null;
        try {
            var url = 'https://nominatim.openstreetmap.org/reverse?format=jsonv2&addressdetails=1&accept-language=id&lat=' + encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lng);
            var res = await fetch(url);
            if (!res.ok) throw new Error('Gagal');
            alamatData = await res.json();
        } catch (err) {
            console.error(err);
            alamatError = 'Alamat tidak dapat dimuat.';
        }

        renderPanel(lat, lng, alamatData, alamatError, terdekat);
        statusEl.textContent = alamatError ? 'Alamat gagal dimuat, menampilkan sekolah terdekat.' : 'Lokasi berhasil diperiksa.';
    }

    isiEl.addEventListener('click', function (e) {
        var btn = e.target.closest('.item-terdekat');
        if (!btn) return;
        var key = btn.getAttribute('data-key');
        var marker = markerSekolah[key];
        if (marker) {
            var latlng = marker.getLatLng();
            map.flyTo(latlng, 17);
            marker.openPopup();
        }
    });

    map.on('click', function (e) {
        cekLokasi(e.latlng);
    });

    async function muat() {
        statusEl.textContent = 'Memuat data sekolah...';
        try {
            semuaFitur = await Peta.ambilSekolah('');
            tampilkanSekolah();
            statusEl.textContent = 'Data siap. Klik peta untuk cek lokasi.';
            if (semuaFitur.length > 0) {
                var bounds = L.latLngBounds(semuaFitur.map(function (f) { return Peta.latlng(f); }));
                map.fitBounds(bounds.pad(0.1));
            }
        } catch (err) {
            console.error(err);
            statusEl.textContent = 'Gagal memuat data sekolah.';
        }
    }

    muat();
})();
</script>
@endpush
