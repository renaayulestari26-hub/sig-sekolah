window.Peta = {
  pusat: [-3.3194, 114.5908],

  buat: function (idElemen, zoom) {
    if (typeof zoom === 'undefined') zoom = 12;
    var map = L.map(idElemen).setView(Peta.pusat, zoom);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    return map;
  },

  esc: function (teks) {
    var div = document.createElement('div');
    div.textContent = teks == null ? '' : String(teks);
    return div.innerHTML;
  },

  ambilSekolah: async function (jenjang) {
    if (typeof jenjang === 'undefined') jenjang = '';
    var url = window.PETA_URL.data + '?jenjang=' + encodeURIComponent(jenjang);
    var res = await fetch(url);
    if (!res.ok) {
      throw new Error('Gagal memuat data (' + res.status + ')');
    }
    var json = await res.json();
    return json.features || [];
  },

  latlng: function (fitur) {
    var c = fitur.geometry.coordinates;
    return [c[1], c[0]];
  },

  popup: function (fitur) {
    var p = fitur.properties || {};
    var kosong = function (v) { return (v === null || v === undefined || v === '') ? '-' : Peta.esc(v); };
    var latlng = Peta.latlng(fitur);
    var koordinat = latlng[0].toFixed(6) + ', ' + latlng[1].toFixed(6);
    return '' +
      '<div style="min-width:220px;line-height:1.5">' +
        '<div style="font-weight:700;font-size:14px;margin-bottom:6px;color:#166534">' + kosong(p.nama) + '</div>' +
        '<div><b>NPSN:</b> ' + kosong(p.npsn) + '</div>' +
        '<div><b>Jenjang/Status:</b> ' + kosong(p.jenjang) + ' / ' + kosong(p.status) + '</div>' +
        '<div><b>Alamat:</b> ' + kosong(p.alamat) + '</div>' +
        '<div><b>Kecamatan:</b> ' + kosong(p.kecamatan) + '</div>' +
        '<div><b>Telepon:</b> ' + kosong(p.telepon) + '</div>' +
        '<div><b>Kepala Sekolah:</b> ' + kosong(p.kepala_sekolah) + '</div>' +
        '<div><b>Akreditasi:</b> ' + kosong(p.akreditasi) + '</div>' +
        '<div><b>Jumlah Siswa:</b> ' + kosong(p.jumlah_siswa) + '</div>' +
        '<div><b>Jumlah Guru:</b> ' + kosong(p.jumlah_guru) + '</div>' +
        '<div><b>Koordinat:</b> ' + Peta.esc(koordinat) + '</div>' +
      '</div>';
  },

  jarakKm: function (a, b) {
    var R = 6371;
    var toRad = function (d) { return d * Math.PI / 180; };
    var dLat = toRad(b[0] - a[0]);
    var dLng = toRad(b[1] - a[1]);
    var lat1 = toRad(a[0]);
    var lat2 = toRad(b[0]);
    var h = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1) * Math.cos(lat2) * Math.sin(dLng / 2) * Math.sin(dLng / 2);
    return 2 * R * Math.asin(Math.sqrt(h));
  },

  ikonAngka: function (angka, warna) {
    var bg = warna || '#2563eb';
    return L.divIcon({
      className: 'ikon-angka-wrap',
      html: '<div class="ikon-angka" style="background:' + Peta.esc(bg) + '">' + Peta.esc(String(angka)) + '</div>',
      iconSize: [30, 30],
      iconAnchor: [15, 15],
      popupAnchor: [0, -15]
    });
  }
};
