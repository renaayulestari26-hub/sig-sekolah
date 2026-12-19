<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use App\Support\Geometri;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    // Menampilkan halaman peta
    public function index()
    {
        return view('peta.index');
    }

    public function cari()
    {
        return view('peta.cari');
    }

    public function klaster()
    {
        return view('peta.klaster');
    }

    public function panas()
    {
        return view('peta.panas');
    }

    public function wilayah()
    {
        return view('peta.wilayah');
    }

    public function rute()
    {
        return view('peta.rute');
    }

    public function alamat()
    {
        return view('peta.alamat');
    }

    // Mengambil data sekolah dalam format GeoJSON
    public function geojson(Request $request)
    {
        $features = Sekolah::with('profil')
            ->when($request->jenjang, fn ($q, $j) => $q->where('jenjang', $j))
            ->get()
            ->map(fn ($s) => [
                'type' => 'Feature',

                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [
                        (float) $s->longitude,
                        (float) $s->latitude,
                    ],
                ],

                'properties' => [
                    'npsn'           => $s->npsn,
                    'nama'           => $s->nama,
                    'jenjang'        => $s->jenjang,
                    'status'         => $s->status,
                    'alamat'         => $s->alamat,
                    'kecamatan'      => $s->kecamatan,
                    'telepon'        => $s->telepon,

                    // Informasi profil sekolah
                    'kepala_sekolah' => $s->profil?->kepala_sekolah,
                    'akreditasi'     => $s->profil?->akreditasi,
                    'jumlah_siswa'   => $s->profil?->jumlah_siswa,
                    'jumlah_guru'    => $s->profil?->jumlah_guru,
                ],
            ]);

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }

    public function geojsonWilayah(Request $request)
    {
        $kelompok = Sekolah::with('profil')
            ->when($request->jenjang, fn ($q, $j) => $q->where('jenjang', $j))
            ->get()
            ->groupBy('kecamatan');

        $features = [];

        foreach ($kelompok as $kecamatan => $sekolahs) {
            $titik = $sekolahs
                ->map(fn ($s) => [(float) $s->longitude, (float) $s->latitude])
                ->values()
                ->all();

            $hull = Geometri::convexHull($titik);

            if (count($hull) < 3) {
                continue;
            }

            $hull[] = $hull[0];

            $jumlahSiswa = $sekolahs->sum(function ($s) {
                return $s->profil?->jumlah_siswa ?? 0;
            });

            $features[] = [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [$hull],
                ],
                'properties' => [
                    'kecamatan' => $kecamatan,
                    'jumlah_sekolah' => $sekolahs->count(),
                    'jumlah_siswa' => $jumlahSiswa,
                ],
            ];
        }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features,
        ]);
    }
}
