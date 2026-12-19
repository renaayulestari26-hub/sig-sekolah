<?php

namespace App\Support;

class Geometri
{
    /**
     * @param  array<int, array{0: float, 1: float}>  $titik
     * @return array<int, array{0: float, 1: float}>
     */
    public static function convexHull(array $titik): array
    {
        $unik = [];
        $lihat = [];

        foreach ($titik as $p) {
            $x = (float) $p[0];
            $y = (float) $p[1];
            $kunci = $x . '|' . $y;
            if (isset($lihat[$kunci])) {
                continue;
            }
            $lihat[$kunci] = true;
            $unik[] = [$x, $y];
        }

        $n = count($unik);
        if ($n < 3) {
            return $unik;
        }

        usort($unik, function ($a, $b) {
            if ($a[0] === $b[0]) {
                return $a[1] <=> $b[1];
            }
            return $a[0] <=> $b[0];
        });

        $cross = function ($o, $a, $b) {
            return ($a[0] - $o[0]) * ($b[1] - $o[1]) - ($a[1] - $o[1]) * ($b[0] - $o[0]);
        };

        $bawah = [];
        foreach ($unik as $p) {
            while (count($bawah) >= 2 && $cross($bawah[count($bawah) - 2], $bawah[count($bawah) - 1], $p) <= 0) {
                array_pop($bawah);
            }
            $bawah[] = $p;
        }

        $atas = [];
        for ($i = $n - 1; $i >= 0; $i--) {
            $p = $unik[$i];
            while (count($atas) >= 2 && $cross($atas[count($atas) - 2], $atas[count($atas) - 1], $p) <= 0) {
                array_pop($atas);
            }
            $atas[] = $p;
        }

        array_pop($bawah);
        array_pop($atas);

        return array_merge($bawah, $atas);
    }
}
