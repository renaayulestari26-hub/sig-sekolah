<?php

namespace Tests\Feature;

use App\Models\Sekolah;
use App\Models\User;
use App\Support\Geometri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetaMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function buatSekolah(array $overrides = [], ?array $profil = null): Sekolah
    {
        $defaults = [
            'npsn' => '12345678',
            'nama' => 'SD Negeri 1',
            'jenjang' => 'SD',
            'status' => 'Negeri',
            'alamat' => 'Jl. Contoh 1',
            'kecamatan' => 'Banjarmasin Tengah',
            'telepon' => '0511001',
            'latitude' => -3.3250,
            'longitude' => 114.5900,
        ];

        $sekolah = Sekolah::create(array_merge($defaults, $overrides));

        $profilDefaults = [
            'kepala_sekolah' => 'Budi',
            'akreditasi' => 'A',
            'jumlah_siswa' => 200,
            'jumlah_guru' => 12,
        ];

        $sekolah->profil()->create($profil ?? $profilDefaults);

        return $sekolah;
    }

    public function test_ketujuh_halaman_menu_berstatus_200_untuk_tamu(): void
    {
        $urls = ['/', '/pencarian', '/klaster', '/peta-panas', '/wilayah', '/rute', '/cek-alamat'];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
        }
    }

    public function test_halaman_memuat_tautan_menu_lain_dan_tautan_masuk_bagi_tamu(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Peta Sekolah');
        $response->assertSee('Pencarian');
        $response->assertSee('Klaster');
        $response->assertSee('Peta Panas');
        $response->assertSee('Wilayah');
        $response->assertSee('Rute');
        $response->assertSee('Cek Lokasi');
        $response->assertSee('Masuk');
    }

    public function test_pengguna_login_melihat_tautan_dashboard_bukan_masuk(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertDontSee('Masuk');
    }

    public function test_data_sekolah_mengembalikan_feature_collection_dengan_koordinat_lng_lat_angka(): void
    {
        $this->buatSekolah();

        $response = $this->getJson('/data/sekolah');

        $response->assertStatus(200);
        $response->assertJson(['type' => 'FeatureCollection']);
        $json = $response->json();
        $this->assertCount(1, $json['features']);

        $coords = $json['features'][0]['geometry']['coordinates'];
        $this->assertIsFloat($coords[0] + 0.0);
        $this->assertIsFloat($coords[1] + 0.0);
        $this->assertEqualsWithDelta(114.5900, $coords[0], 0.0001);
        $this->assertEqualsWithDelta(-3.3250, $coords[1], 0.0001);
    }

    public function test_data_sekolah_filter_jenjang_hanya_memuat_jenjang_tersebut(): void
    {
        $this->buatSekolah(['npsn' => '11111111', 'jenjang' => 'SMA', 'nama' => 'SMA 1']);
        $this->buatSekolah(['npsn' => '22222222', 'jenjang' => 'SD', 'nama' => 'SD 1']);

        $response = $this->getJson('/data/sekolah?jenjang=SMA');

        $response->assertStatus(200);
        $json = $response->json();
        $this->assertCount(1, $json['features']);
        $this->assertSame('SMA', $json['features'][0]['properties']['jenjang']);
    }

    public function test_data_sekolah_memuat_properti_profil_dan_tidak_memuat_email_website(): void
    {
        $this->buatSekolah([], [
            'kepala_sekolah' => 'Kepala Uji',
            'akreditasi' => 'B',
            'jumlah_siswa' => 321,
            'jumlah_guru' => 20,
            'email' => 'rahasia@example.com',
            'website' => 'https://contoh.test',
        ]);

        $response = $this->getJson('/data/sekolah');
        $response->assertStatus(200);

        $props = $response->json('features.0.properties');
        $this->assertSame(321, $props['jumlah_siswa']);
        $this->assertSame('Kepala Uji', $props['kepala_sekolah']);
        $this->assertSame('B', $props['akreditasi']);
        $this->assertArrayNotHasKey('email', $props);
        $this->assertArrayNotHasKey('website', $props);
    }

    public function test_data_wilayah_mengembalikan_satu_polygon_tertutup_dengan_jumlah_sekolah_benar(): void
    {
        $this->buatSekolah(['npsn' => '10000001', 'kecamatan' => 'Banjarmasin Tengah', 'longitude' => 114.5900, 'latitude' => -3.3200], ['jumlah_siswa' => 100, 'kepala_sekolah' => 'A', 'akreditasi' => 'A', 'jumlah_guru' => 10]);
        $this->buatSekolah(['npsn' => '10000002', 'kecamatan' => 'Banjarmasin Tengah', 'longitude' => 114.6000, 'latitude' => -3.3200], ['jumlah_siswa' => 150, 'kepala_sekolah' => 'B', 'akreditasi' => 'B', 'jumlah_guru' => 11]);
        $this->buatSekolah(['npsn' => '10000003', 'kecamatan' => 'Banjarmasin Tengah', 'longitude' => 114.5950, 'latitude' => -3.3300], ['jumlah_siswa' => 50, 'kepala_sekolah' => 'C', 'akreditasi' => 'C', 'jumlah_guru' => 9]);

        $response = $this->getJson('/data/wilayah');
        $response->assertStatus(200);

        $json = $response->json();
        $this->assertSame('FeatureCollection', $json['type']);
        $this->assertCount(1, $json['features']);

        $feature = $json['features'][0];
        $this->assertSame('Polygon', $feature['geometry']['type']);
        $ring = $feature['geometry']['coordinates'][0];
        $this->assertGreaterThanOrEqual(4, count($ring));
        $this->assertSame($ring[0], $ring[count($ring) - 1]);
        $this->assertSame('Banjarmasin Tengah', $feature['properties']['kecamatan']);
        $this->assertSame(3, $feature['properties']['jumlah_sekolah']);
        $this->assertSame(300, $feature['properties']['jumlah_siswa']);
    }

    public function test_data_wilayah_mengembalikan_nol_fitur_jika_kecamatan_hanya_dua_sekolah(): void
    {
        $this->buatSekolah(['npsn' => '20000001', 'kecamatan' => 'Banjarmasin Utara', 'longitude' => 114.5900, 'latitude' => -3.2900]);
        $this->buatSekolah(['npsn' => '20000002', 'kecamatan' => 'Banjarmasin Utara', 'longitude' => 114.6000, 'latitude' => -3.2950]);

        $response = $this->getJson('/data/wilayah');
        $response->assertStatus(200);
        $this->assertCount(0, $response->json('features'));
    }

    public function test_geometri_convex_hull_mengembalikan_sudut_dan_menolak_titik_segaris(): void
    {
        $persegi = [
            [0.0, 0.0],
            [1.0, 0.0],
            [1.0, 1.0],
            [0.0, 1.0],
            [0.5, 0.5], // titik dalam
        ];

        $hull = Geometri::convexHull($persegi);
        $this->assertCount(4, $hull);

        $segaris = [
            [0.0, 0.0],
            [1.0, 1.0],
            [2.0, 2.0],
        ];
        $hullSegaris = Geometri::convexHull($segaris);
        $this->assertLessThan(3, count($hullSegaris));
    }

    public function test_data_wilayah_filter_jenjang_menyaring_poligon(): void
    {
        // Tiga SMA di kecamatan A (membentuk poligon)
        $this->buatSekolah(['npsn' => '30000001', 'jenjang' => 'SMA', 'kecamatan' => 'Kec A', 'longitude' => 114.5900, 'latitude' => -3.3200]);
        $this->buatSekolah(['npsn' => '30000002', 'jenjang' => 'SMA', 'kecamatan' => 'Kec A', 'longitude' => 114.6000, 'latitude' => -3.3200]);
        $this->buatSekolah(['npsn' => '30000003', 'jenjang' => 'SMA', 'kecamatan' => 'Kec A', 'longitude' => 114.5950, 'latitude' => -3.3300]);

        // Tiga SD di kecamatan B (membentuk poligon)
        $this->buatSekolah(['npsn' => '30000004', 'jenjang' => 'SD', 'kecamatan' => 'Kec B', 'longitude' => 114.5600, 'latitude' => -3.3200]);
        $this->buatSekolah(['npsn' => '30000005', 'jenjang' => 'SD', 'kecamatan' => 'Kec B', 'longitude' => 114.5700, 'latitude' => -3.3200]);
        $this->buatSekolah(['npsn' => '30000006', 'jenjang' => 'SD', 'kecamatan' => 'Kec B', 'longitude' => 114.5650, 'latitude' => -3.3300]);

        $response = $this->getJson('/data/wilayah?jenjang=SMA');
        $response->assertStatus(200);
        $json = $response->json();
        $this->assertCount(1, $json['features']);
        $this->assertSame('Kec A', $json['features'][0]['properties']['kecamatan']);
        $this->assertSame(3, $json['features'][0]['properties']['jumlah_sekolah']);
    }
}
