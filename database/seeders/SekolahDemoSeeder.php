<?php

namespace Database\Seeders;

use App\Models\Sekolah;
use Illuminate\Database\Seeder;

class SekolahDemoSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);

        $kecamatan = [
            ['Banjarmasin Utara', -3.2900, 114.5950, 30],
            ['Banjarmasin Timur', -3.3150, 114.6150, 22],
            ['Banjarmasin Tengah', -3.3250, 114.5900, 16],
            ['Banjarmasin Selatan', -3.3550, 114.5900, 26],
            ['Banjarmasin Barat', -3.3200, 114.5650, 12],
        ];

        $jenjangs = ['SD', 'SD', 'SD', 'SMP', 'SMP', 'SMA', 'SMK'];
        $nomor = 1;

        foreach ($kecamatan as $k) {
            [$namaKec, $lat, $lng, $jumlah] = $k;
            for ($i = 0; $i < $jumlah; $i++) {
                $npsn = sprintf('9%07d', $nomor);
                $jenjang = $jenjangs[mt_rand(0, count($jenjangs) - 1)];
                $status = (mt_rand(1, 3) <= 2) ? 'Negeri' : 'Swasta';
                $nama = $jenjang . ' Demo ' . $nomor;
                $latitude = round($lat + (mt_rand(-100, 100) / 10000), 7);
                $longitude = round($lng + (mt_rand(-100, 100) / 10000), 7);

                $sekolah = Sekolah::updateOrCreate(
                    ['npsn' => $npsn],
                    [
                        'nama' => $nama,
                        'jenjang' => $jenjang,
                        'status' => $status,
                        'alamat' => 'Jl. Demo No. ' . $nomor . ', ' . $namaKec,
                        'kecamatan' => $namaKec,
                        'telepon' => null,
                        'latitude' => $latitude,
                        'longitude' => $longitude,
                    ]
                );

                $sekolah->profil()->updateOrCreate([], [
                    'kepala_sekolah' => 'Kepala ' . $nama,
                    'akreditasi' => ['A', 'B', 'C'][mt_rand(0, 2)],
                    'jumlah_siswa' => mt_rand(80, 900),
                    'jumlah_guru' => mt_rand(8, 60),
                ]);

                $nomor++;
            }
        }
    }
}