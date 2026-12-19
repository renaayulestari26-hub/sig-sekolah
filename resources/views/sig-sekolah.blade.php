<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIG Sekolah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #166534;
            color: white;
            padding: 24px;
            text-align: center;
        }

        main {
            max-width: 900px;
            margin: 40px auto;
            padding: 24px;
            background: white;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #166534;
        }

        #map {
            height: 450px;
            width: 100%;
            border-radius: 8px;
        }
    </style>

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>

<body>

    <header>
        <h1>Sistem Informasi Geografis Sekolah</h1>
        <p>Pemetaan Lokasi Sekolah</p>
    </header>

    <main>
        <h2>Selamat Datang di SIG Sekolah</h2>

        <p>
            Aplikasi untuk menampilkan dan mengelola informasi lokasi sekolah.
        </p>

        <div style="margin-bottom: 15px; text-align: left;">
            <label for="filterJenjang">
                <strong>Filter Jenjang Sekolah:</strong>
            </label>

            <select id="filterJenjang" style="padding: 8px; margin-left: 8px;">
                <option value="Semua">Semua Jenjang</option>
                <option value="SD">SD</option>
                <option value="SMP">SMP</option>
                <option value="SMA">SMA</option>
                <option value="SMK">SMK</option>
            </select>
        </div>

        <div id="map"></div>
    </main>

    <script>
        const map = L.map('map').setView([-3.3194, 114.5908], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let dataSekolah = null;
        let layerSekolah = null;

        // Mengambil data sekolah dari database
        fetch('/data/sekolah')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal mengambil data sekolah.');
                }

                return response.json();
            })
            .then(data => {
                dataSekolah = data;
                tampilkanSekolah('Semua');
            })
            .catch(error => {
                console.error('Gagal memuat data sekolah:', error);
            });

        // Menampilkan sekolah berdasarkan jenjang
        function tampilkanSekolah(jenjang) {
            if (!dataSekolah) {
                return;
            }

            if (layerSekolah) {
                map.removeLayer(layerSekolah);
            }

            const dataFilter = {
                type: 'FeatureCollection',

                features: dataSekolah.features.filter(feature => {
                    return jenjang === 'Semua' ||
                        feature.properties.jenjang === jenjang;
                })
            };

            layerSekolah = L.geoJSON(dataFilter, {
                onEachFeature: function (feature, layer) {
                    const p = feature.properties;

                    // Membuat elemen popup
                    const popup = document.createElement('div');

                    // Nama sekolah
                    const nama = document.createElement('strong');
                    nama.textContent = p.nama ?? '-';
                    popup.appendChild(nama);

                    popup.appendChild(document.createElement('br'));

                    // Fungsi untuk menambahkan informasi popup
                    function tambahBaris(label, nilai) {
                        popup.appendChild(
                            document.createTextNode(
                                label + ': ' + (nilai ?? '-')
                            )
                        );

                        popup.appendChild(document.createElement('br'));
                    }

                    // Informasi dasar sekolah
                    tambahBaris('NPSN', p.npsn);
                    tambahBaris('Jenjang', p.jenjang);
                    tambahBaris('Status', p.status);
                    tambahBaris('Alamat', p.alamat);
                    tambahBaris('Kecamatan', p.kecamatan);
                    tambahBaris('Telepon', p.telepon);

                    // Informasi profil sekolah
                    const judulProfil = document.createElement('strong');
                    judulProfil.textContent = 'Profil Sekolah';
                    popup.appendChild(judulProfil);

                    popup.appendChild(document.createElement('br'));

                    tambahBaris('Kepala Sekolah', p.kepala_sekolah);
                    tambahBaris('Akreditasi', p.akreditasi);
                    tambahBaris('Jumlah Siswa', p.jumlah_siswa);
                    tambahBaris('Jumlah Guru', p.jumlah_guru);

                    // Menampilkan popup ketika marker diklik
                    layer.bindPopup(popup);
                }
            }).addTo(map);
        }

        // Menjalankan filter ketika pilihan berubah
        document.getElementById('filterJenjang')
            .addEventListener('change', function () {
                tampilkanSekolah(this.value);
            });
    </script>

</body>
</html>
