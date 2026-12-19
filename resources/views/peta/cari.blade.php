@extends('layouts.publik')

@section('title', 'Pencarian Sekolah')

@section('content')
    <div class="toolbar">
        <label for="cari-input">Cari</label>
        <input type="text" id="cari-input" placeholder="Nama, NPSN, atau kecamatan..." style="min-width:240px;">
        <label for="filter-jenjang">Jenjang</label>
        <select id="filter-jenjang">
            <option value="">Semua</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
            <option value="SMA">SMA</option>
            <option value="SMK">SMK</option>
        </select>
        <button type="button" id="btn-hapus" class="btn-secondary">Hapus</button>
        <span id="jumlah-sekolah" class="muted">Memuat data...</span>
    </div>
    <div id="peta" class="peta"></div>
    <div id="panel-hasil" class="panel" style="top:70px; right:14px; width:320px; max-height:calc(100% - 100px); overflow:auto; display:none;">
        <h3>Hasil Pencarian</h3>
        <div id="daftar-hasil"></div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var map = Peta.buat('peta');
    var layer = L.layerGroup().addTo(map);
    var semuaFitur = [];
    var markerByKey = {};
    var timer = null;

    var inputEl = document.getElementById('cari-input');
    var jenjangEl = document.getElementById('filter-jenjang');
    var jumlahEl = document.getElementById('jumlah-sekolah');
    var hapusEl = document.getElementById('btn-hapus');
    var panelEl = document.getElementById('panel-hasil');
    var daftarEl = document.getElementById('daftar-hasil');

    function keyFitur(f) {
        var p = f.properties || {};
        return (p.npsn || '') + '|' + (p.nama || '');
    }

    function cocok(f, q, jenjang) {
        var p = f.properties || {};
        if (jenjang && p.jenjang !== jenjang) return false;
        if (!q) return true;
        var hay = ((p.nama || '') + ' ' + (p.npsn || '') + ' ' + (p.kecamatan || '')).toLowerCase();
        return hay.indexOf(q) !== -1;
    }

    function render() {
        var q = inputEl.value.trim().toLowerCase();
        var jenjang = jenjangEl.value;
        var hasil = semuaFitur.filter(function (f) { return cocok(f, q, jenjang); });

        layer.clearLayers();
        markerByKey = {};
        hasil.forEach(function (f) {
            var m = L.marker(Peta.latlng(f)).bindPopup(Peta.popup(f));
            m.addTo(layer);
            markerByKey[keyFitur(f)] = m;
        });

        jumlahEl.textContent = hasil.length + ' dari ' + semuaFitur.length + ' sekolah';

        daftarEl.innerHTML = '';
        if (hasil.length === 0) {
            panelEl.style.display = 'block';
            var kosong = document.createElement('div');
            kosong.className = 'muted';
            kosong.textContent = 'Tidak ada sekolah yang cocok.';
            daftarEl.appendChild(kosong);
            return;
        }

        panelEl.style.display = 'block';
        hasil.forEach(function (f) {
            var p = f.properties || {};
            var item = document.createElement('button');
            item.type = 'button';
            item.style.display = 'block';
            item.style.width = '100%';
            item.style.textAlign = 'left';
            item.style.padding = '8px 6px';
            item.style.border = 'none';
            item.style.borderBottom = '1px solid #e5e7eb';
            item.style.background = 'transparent';
            item.style.cursor = 'pointer';
            item.style.fontSize = '13px';

            var judul = document.createElement('div');
            judul.style.fontWeight = '700';
            judul.style.color = '#166534';
            judul.textContent = p.nama || '-';

            var meta = document.createElement('div');
            meta.style.color = '#64748b';
            meta.style.fontSize = '12px';
            meta.textContent = (p.jenjang || '-') + ' · NPSN ' + (p.npsn || '-') + ' · ' + (p.kecamatan || '-');

            item.appendChild(judul);
            item.appendChild(meta);
            item.addEventListener('click', function () {
                var k = keyFitur(f);
                var m = markerByKey[k];
                var latlng = Peta.latlng(f);
                map.flyTo(latlng, 17);
                if (m) { m.openPopup(); }
            });
            item.addEventListener('mouseenter', function () { item.style.background = '#f0fdf4'; });
            item.addEventListener('mouseleave', function () { item.style.background = 'transparent'; });
            daftarEl.appendChild(item);
        });

        if (hasil.length > 0) {
            var bounds = L.latLngBounds(hasil.map(function (f) { return Peta.latlng(f); }));
            map.fitBounds(bounds.pad(0.1));
        }
    }

    async function muat() {
        jumlahEl.textContent = 'Memuat data...';
        try {
            semuaFitur = await Peta.ambilSekolah('');
            render();
        } catch (err) {
            console.error(err);
            jumlahEl.textContent = 'Gagal memuat data';
            daftarEl.innerHTML = '';
            var errEl = document.createElement('div');
            errEl.textContent = 'Gagal memuat data.';
            errEl.style.color = '#b91c1c';
            daftarEl.appendChild(errEl);
            panelEl.style.display = 'block';
        }
    }

    inputEl.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(render, 300);
    });
    jenjangEl.addEventListener('change', render);
    hapusEl.addEventListener('click', function () {
        inputEl.value = '';
        jenjangEl.value = '';
        render();
    });

    muat();
})();
</script>
@endpush
