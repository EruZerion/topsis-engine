<?php

/**
 * Mesin perhitungan TOPSIS sederhana.
 *
 * R = X / sqrt(sum(X^2))   -> normalisasi
 * Y = R * W               -> terbobot
 * D+ / D-                 -> jarak ke solusi ideal / anti-ideal
 * Ci = D- / (D+ + D-)      -> nilai preferensi (0..1)
 */

declare(strict_types=1);

final class Topsis
{
    /** @var list<float> */
    private array $weights;

    /** @var list<bool> */
    private array $benefit;

    /**
     * @param list<float> $weights
     * @param list<bool>  $benefit true = benefit, false = cost
     */
    public function __construct(array $weights, array $benefit)
    {
        $total = array_sum($weights);
        if (abs($total - 1.0) > 0.001) {
            throw new InvalidArgumentException('Total bobot harus 1.00 (toleransi 0.001), sekarang ' . $total);
        }
        if (in_array(true, array_map(fn ($w) => $w < 0, $weights), true)) {
            throw new InvalidArgumentException('Bobot tidak boleh negatif.');
        }
        $this->weights = array_values($weights);
        $this->benefit = array_values($benefit);
    }

    /**
     * @param list<array{name?: string, values: list<float>}> $alternatives
     * @return list<array{name: string, d_plus: float, d_minus: float, ci: float, rank: int}>
     */
    public function rank(array $alternatives): array
    {
        $pembagi = [];
        $jumlahKriteria = count($this->weights);

        foreach ($alternatives as $alt) {
            foreach (array_values($alt['values']) as $j => $nilai) {
                $pembagi[$j] = ($pembagi[$j] ?? 0) + $nilai ** 2;
            }
        }
        $pembagi = array_map(fn ($v) => sqrt($v) ?: 1.0, $pembagi);

        $terbobot = [];
        foreach ($alternatives as $alt) {
            $baris = [];
            foreach (array_values($alt['values']) as $j => $nilai) {
                $baris[$j] = ($nilai / $pembagi[$j]) * $this->weights[$j];
            }
            $terbobot[] = $baris;
        }

        $idealPada = [];
        $antiIdealPada = [];
        for ($j = 0; $j < $jumlahKriteria; $j++) {
            $kolom = array_column($terbobot, $j);
            $idealPada[$j] = $this->benefit[$j] ? max($kolom) : min($kolom);
            $antiIdealPada[$j] = $this->benefit[$j] ? min($kolom) : max($kolom);
        }

        $hasil = [];
        foreach ($terbobot as $i => $baris) {
            $dPlus = 0.0;
            $dMinus = 0.0;
            foreach ($baris as $j => $nilai) {
                $dPlus += ($nilai - $idealPada[$j]) ** 2;
                $dMinus += ($nilai - $antiIdealPada[$j]) ** 2;
            }
            $dPlus = sqrt($dPlus);
            $dMinus = sqrt($dMinus);
            $ci = ($dPlus + $dMinus) > 0 ? $dMinus / ($dPlus + $dMinus) : 0.0;

            $hasil[] = [
                'name' => $alternatives[$i]['name'] ?? 'A' . ($i + 1),
                'd_plus' => round($dPlus, 4),
                'd_minus' => round($dMinus, 4),
                'ci' => round($ci, 4),
                'rank' => 0,
            ];
        }

        usort($hasil, fn ($a, $b) => $b['ci'] <=> $a['ci']);
        foreach ($hasil as $i => $_) {
            $hasil[$i]['rank'] = $i + 1;
        }

        return $hasil;
    }
}

if (PHP_SAPI === 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $topsis = new Topsis([0.30, 0.25, 0.20, 0.15, 0.10], [true, true, true, true, true]);
    $alternatives = [
        ['name' => 'Kandidat A', 'values' => [4, 3, 5, 4, 3]],
        ['name' => 'Kandidat B', 'values' => [5, 4, 4, 3, 5]],
        ['name' => 'Kandidat C', 'values' => [3, 5, 4, 5, 4]],
    ];
    printf("%-12s %8s %8s %7s %5s\n", 'Alternatif', 'D+', 'D-', 'Ci', 'Rank');
    foreach ($topsis->rank($alternatives) as $row) {
        printf("%-12s %8.4f %8.4f %7.4f %5d\n", $row['name'], $row['d_plus'], $row['d_minus'], $row['ci'], $row['rank']);
    }
}
