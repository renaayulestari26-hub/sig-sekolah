@extends('layouts.publik')

@section('title', 'Rute Sekolah')

@section('content')
    <div class="toolbar">
        <span class="muted">Pilih 2 sampai 10 sekolah, lalu buat rute.</span>
        <span id="status-rute" class="muted"></span>
    </div>
    <div id="peta" class="peta"></div>
    <div class="panel" style="top:70px; left:14px; width:320px; max-height:calc(100% - 100px); overflow:auto;">
        <h3>Rute Antar Sekolah</h3>
        <label for="cari-rute" style="font-size:12px;color:#475569;">Cari sekolah</label>
        <input type="text" id="cari-rute" placeholder="Ketik nama sekolah..." style="width:100%;padding:7px 8px;margin:4px 0 8px;border:1px solid #cbd5e1;border-radius:4px;font-size:13px;">
        <div id="daftar-pilih" style="max-height:260px; overflow:auto; border:1px solid #e5e7eb; border-radius:4px; padding:4px; margin-bottom:8px;"></div>
        <div style="display:flex; gap:8px; margin-bottom:8px;">
            <button type="button" id="btn-buat" class="btn">Buat Rute</button>
            <button type="button" id="btn-reset" class="btn btn-secondary">Reset</button>
        </div>
        <div style="font-size:12px; color:#475569; margin-bottom:6px;"><b>Urutan:</b></div>
        <div id="urutan-rute" class="muted" style="font-size:12px; margin-bottom:8px;">Belum ada sekolah dipilih.</div>
        <div id="info-rute" style="font-size:12px; line-height:1.6;"></div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet-polylinedecorator@1.6.0/dist/leaflet.polylineDecorator.js" crossorigin=""></script>
<script>
(function () {
    var map = Peta.buat('peta');
    var semuaFitur = [];
    var pilihan = []; // array fitur dalam urutan centang
    var markerLayer = L.layerGroup().addTo(map);
    var ruteLayer = L.layerGroup().addTo(map);
    var decorator = null;

    var cariEl = document.getElementById('cari-rute');
    var daftarEl = document.getElementById('daftar-pilih');
    var urutanEl = document.getElementById('urutan-rute');
    var infoEl = document.getElementById('info-rute');
    var statusEl = document.getElementById('status-rute');
    var btnBuat = document.getElementById('btn-buat');
    var btnReset = document.getElementById('btn-reset');

    function keyFitur(f) {
        var p = f.properties || {};
        return (p.npsn || '') + '|' + (p.nama || '');
    }

    function adaDiPilihan(f) {
        var k = keyFitur(f);
        return pilihan.some(function (x) { return keyFitur(x) === k; });
    }

    function renderUrutan() {
        if (pilihan.length === 0) {
            urutanEl.textContent = 'Belum ada sekolah dipilih.';
            return;
        }
        urutanEl.textContent = pilihan.map(function (f, i) {
            var p = f.properties || {};
            return (i + 1) + '. ' + (p.nama || '-');
        }).join(' → ');
    }

    function renderDaftar() {
        var q = cariEl.value.trim().toLowerCase();
        daftarEl.innerHTML = '';
        var tampil = semuaFitur.filter(function (f) {
            if (!q) return true;
            var p = f.properties || {};
            var hay = ((p.nama || '') + ' ' + (p.npsn || '')).toLowerCase();
            return hay.indexOf(q) !== -1;
        });
        tampil.forEach(function (f) {
            var p = f.properties || {};
            var row = document.createElement('label');
            row.style.display = 'flex';
            row.style.alignItems = 'flex-start';
            row.style.gap = '6px';
            row.style.padding = '4px 2px';
            row.style.fontSize = '12px';
            row.style.cursor = 'pointer';
            row.style.borderBottom = '1px solid #f1f5f9';

            var cb = document.createElement('input');
            cb.type = 'checkbox';
            cb.style.marginTop = '2px';
            cb.checked = adaDiPilihan(f);
            cb.addEventListener('change', function () {
                if (cb.checked) {
                    if (pilihan.length >= 10) {
                        cb.checked = false;
                        alert('Maksimal 10 sekolah.');
                        return;
                    }
                    if (!adaDiPilihan(f)) pilihan.push(f);
                } else {
                    var k = keyFitur(f);
                    pilihan = pilihan.filter(function (x) { return keyFitur(x) !== k; });
                }
                renderUrutan();
            });

            var text = document.createElement('div');
            var nama = document.createElement('div');
            nama.style.fontWeight = '600';
            nama.style.color = '#1e293b';
            nama.textContent = p.nama || '-';
            var meta = document.createElement('div');
            meta.style.color = '#64748b';
            meta.style.fontSize = '11px';
            meta.textContent = (p.jenjang || '-') + ' · ' + (p.npsn || '-');
            text.appendChild(nama);
            text.appendChild(meta);

            row.appendChild(cb);
            row.appendChild(text);
            daftarEl.appendChild(row);
        });
        if (tampil.length === 0) {
            var kosong = document.createElement('div');
            kosong.className = 'muted';
            kosong.style.padding = '6px';
            kosong.textContent = 'Tidak ada hasil.';
            daftarEl.appendChild(kosong);
        }
    }

    function renderMarkerDasar() {
        markerLayer.clearLayers();
        semuaFitur.forEach(function (f) {
            var p = f.properties || {};
            var cm = L.circleMarker(Peta.latlng(f), {
                radius: 5,
                color: '#64748b',
                weight: 1,
                fillColor: '#94a3b8',
                fillOpacity: 0.8
            });
            cm.bindTooltip((p.nama || '-') + ' (' + (p.jenjang || '-') + ')');
            cm.addTo(markerLayer);
        });
    }

    function bersihkanRute() {
        ruteLayer.clearLayers();
        if (decorator) { map.removeLayer(decorator); decorator = null; }
        infoEl.innerHTML = '';
        statusEl.textContent = '';
    }

    async function ambilRute(titik) {
        var coords = titik.map(function (t) { return t[1] + ',' + t[0]; }).join(';');
        var url = 'https://router.project-osrm.org/route/v1/driving/' + coords + '?overview=full&geometries=geojson';
        try {
            var res = await fetch(url);
            if (!res.ok) throw new Error('OSRM gagal');
            var json = await res.json();
            if (!json.routes || !json.routes[0]) throw new Error('Rute tidak ditemukan');
            var route = json.routes[0];
            var garis = route.geometry.coordinates.map(function (c) { return [c[1], c[0]]; });
            var legs = (route.legs || []).map(function (leg) {
                return { jarak: leg.distance / 1000, durasi: leg.duration / 60 };
            });
            return {
                garis: garis,
                jarak: route.distance / 1000,
                durasi: route.duration / 60,
                legs: legs,
                sumber: 'OSRM'
            };
        } catch (err) {
            var garisLurus = titik.slice();
            var legsLurus = [];
            var total = 0;
            for (var i = 0; i < titik.length - 1; i++) {
                var d = Peta.jarakKm(titik[i], titik[i + 1]);
                legsLurus.push({ jarak: d, durasi: null });
                total += d;
            }
            return { garis: garisLurus, jarak: total, durasi: null, legs: legsLurus, sumber: 'Garis lurus' };
        }
    }

    async function buatRute() {
        if (pilihan.length < 2) {
            alert('Pilih minimal 2 sekolah.');
            return;
        }
        if (pilihan.length > 10) {
            alert('Maksimal 10 sekolah.');
            return;
        }
        btnBuat.disabled = true;
        statusEl.textContent = 'Membuat rute...';
        bersihkanRute();
        try {
            var titik = pilihan.map(function (f) { return Peta.latlng(f); });
            var hasil = await ambilRute(titik);

            var poly = L.polyline(hasil.garis, { color: '#2563eb', weight: 4, opacity: 0.85 }).addTo(ruteLayer);
            decorator = L.polylineDecorator(poly, {
                patterns: [
                    { offset: '5%', repeat: 100, symbol: L.Symbol.arrowHead({ pixelSize: 10, polygon: false, pathOptions: { stroke: true, color: '#2563eb', weight: 2 } }) }
                ]
            }).addTo(map);

            pilihan.forEach(function (f, idx) {
                var latlng = Peta.latlng(f);
                var warna = (idx === 0) ? '#16a34a' : (idx === pilihan.length - 1 ? '#dc2626' : '#2563eb');
                var nomor = idx + 1;
                var p = f.properties || {};
                var jarakDariSebelumnya = '-';
                if (idx > 0 && hasil.legs && hasil.legs[idx - 1]) {
                    jarakDariSebelumnya = hasil.legs[idx - 1].jarak.toFixed(2) + ' km dari titik sebelumnya';
                } else if (idx === 0) {
                    jarakDariSebelumnya = 'Titik awal';
                }
                var popupHtml = '<div style="min-width:200px;line-height:1.5">' +
                    '<div style="font-weight:700;color:#166534;margin-bottom:4px">' + Peta.esc(String(nomor)) + '. ' + Peta.esc(p.nama || '-') + '</div>' +
                    '<div><b>Alamat:</b> ' + Peta.esc(p.alamat || '-') + '</div>' +
                    '<div><b>Jarak:</b> ' + Peta.esc(jarakDariSebelumnya) + '</div>' +
                    '</div>';
                L.marker(latlng, { icon: Peta.ikonAngka(nomor, warna) }).bindPopup(popupHtml).addTo(ruteLayer);
            });

            map.fitBounds(poly.getBounds().pad(0.15));

            var info = '';
            info += '<div><b>Jumlah titik:</b> ' + Peta.esc(String(pilihan.length)) + '</div>';
            info += '<div><b>Total jarak:</b> ' + Peta.esc(hasil.jarak.toFixed(2)) + ' km</div>';
            if (hasil.durasi !== null) {
                info += '<div><b>Perkiraan waktu:</b> ' + Peta.esc(Math.round(hasil.durasi).toString()) + ' menit</div>';
            } else {
                info += '<div><b>Perkiraan waktu:</b> -</div>';
            }
            info += '<div><b>Sumber rute:</b> ' + Peta.esc(hasil.sumber) + '</div>';
            infoEl.innerHTML = info;
            statusEl.textContent = 'Rute berhasil dibuat (' + hasil.sumber + ').';
        } catch (err) {
            console.error(err);
            statusEl.textContent = 'Gagal membuat rute.';
        } finally {
            btnBuat.disabled = false;
        }
    }

    function reset() {
        pilihan = [];
        bersihkanRute();
        renderUrutan();
        renderDaftar();
    }

    async function muat() {
        statusEl.textContent = 'Memuat data sekolah...';
        try {
            semuaFitur = await Peta.ambilSekolah('');
            renderMarkerDasar();
            renderDaftar();
            renderUrutan();
            statusEl.textContent = 'Data siap. Pilih sekolah untuk membuat rute.';
            if (semuaFitur.length > 0) {
                var bounds = L.latLngBounds(semuaFitur.map(function (f) { return Peta.latlng(f); }));
                map.fitBounds(bounds.pad(0.1));
            }
        } catch (err) {
            console.error(err);
            statusEl.textContent = 'Gagal memuat data.';
        }
    }

    cariEl.addEventListener('input', renderDaftar);
    btnBuat.addEventListener('click', buatRute);
    btnReset.addEventListener('click', reset);

    muat();
})();
</script>
@endpush
