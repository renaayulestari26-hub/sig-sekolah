# SIG Sekolah Banjarmasin

Aplikasi Laravel untuk Sistem Informasi Geografis (SIG) pendataan dan persebaran sekolah di Banjarmasin.

## Menu Peta Publik

Halaman publik dapat diakses tanpa login:

| Menu | URL | Keterangan |
|---|---|---|
| Peta Sekolah | `/` | Marker sekolah, popup detail, filter jenjang |
| Pencarian | `/pencarian` | Cari nama, NPSN, kecamatan; hasil dapat diklik |
| Klaster | `/klaster` | Marker berdekatan digabung (marker clustering) |
| Peta Panas | `/peta-panas` | Heatmap kepadatan berdasarkan jumlah sekolah/siswa |
| Wilayah | `/wilayah` | Poligon perkiraan sebaran sekolah per kecamatan (convex hull) |
| Rute | `/rute` | Rute antar sekolah pilihan (OSRM + cadangan garis lurus) |
| Cek Lokasi | `/cek-alamat` | Alamat titik klik (Nominatim) dan 3 sekolah terdekat |

Endpoint data (GeoJSON):
- `GET /data/sekolah` (opsional `?jenjang=SD|SMP|SMA|SMK`)
- `GET /data/wilayah` (opsional `?jenjang=...`)

## Prasyarat

- PHP 8.2+ dan Composer
- Database MySQL (sesuai konfigurasi `.env`)

## Menjalankan Aplikasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Data Demo Peta (106 sekolah)

Seeder demo bersifat idempoten (berdasarkan `npsn`) dan deterministik (`mt_srand(2026)`).

Jalankan manual (jangan lewat `DatabaseSeeder`):

```bash
php artisan db:seed --class=SekolahDemoSeeder
```

Seeder menambah 106 sekolah demo (NPSN berawalan `9`) di 5 kecamatan Banjarmasin beserta profilnya.

Hapus data demo:

```sql
DELETE FROM sekolahs WHERE npsn LIKE '9%';
```

Atau via tinker:

```bash
php artisan tinker --execute="App\Models\Sekolah::where('npsn','like','9%')->delete();"
```

## Pengujian

```bash
php artisan test
```

Konfigurasi test (`phpunit.xml`) menggunakan SQLite in-memory (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`) sehingga tidak menyentuh database `sig_sekolah`.

## Catatan Batasan Layanan Eksternal

- **Tile peta**: OpenStreetMap (`https://tile.openstreetmap.org`) — patuhi kebijakan penggunaan OSM.
- **Geocoding (Cek Lokasi)**: Nominatim (`https://nominatim.openstreetmap.org/reverse`) — layanan publik dengan batas laju; aplikasi membatasi permintaan (>= 1200 ms antar klik) dan hanya dipanggil saat klik pengguna (bukan pemrosesan massal). Untuk produksi gunakan layanan geocoding sendiri/komersial yang sesuai.
- **Routing (Rute)**: OSRM demo (`https://router.project-osrm.org`) — hanya untuk pemakaian ringan/demo; untuk produksi gunakan server OSRM sendiri. Jika OSRM gagal, aplikasi otomatis memakai cadangan garis lurus (Haversine) dan menandai sumber rute.
- **Poligon Wilayah**: merupakan *perkiraan sebaran titik sekolah* (convex hull), **bukan batas administrasi resmi**.
- **Plugin CDN**: Leaflet, markercluster, leaflet.heat, dan leaflet-polylinedecorator dimuat dari unpkg. Untuk produksi sebaiknya simpan aset secara lokal.

## Lisensi

Aplikasi ini dikembangkan untuk kebutuhan praktikum. Kerangka Laravel berlisensi [MIT](https://opensource.org/licenses/MIT).
