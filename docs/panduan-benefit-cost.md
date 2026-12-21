# Panduan Benefit & Cost (TOPSIS)

## Keterangan
Di konstruksi `Topsis`, setiap kriteria dapat ditandai **benefit** (`true`) atau **cost** (`false`). 
- `true` = semakin tinggi semakin baik (misal: kualitas, layar).
- `false` = semakin rendah semakin baik (misal: harga, baterai).

Solusi **ideal (A+)** diambil dengan nilai tertinggi untuk kriteria *benefit* dan terendah untuk *cost*. 
Solusi **anti-ideal (A−)** adalah sebaliknya.

## Prinsip
| Kriteria | Jenis | Normalisasi | Ideal (max/min) |
|---|---|---|---|
| Harga | cost (false) | min/value | A: min, B: max |
| Kualitas | benefit (true) | value/max | A: max, B: min |

## Contoh
Data 3 alternatif × 5 kriteria (harga, ram, layar, baterai, ...):

| Alternatif | Harga | Ram | Layar | Baterai |
|---|---|---|---|---|
| A | 100 | 8 | 14 | 50 |
| B | 150 | 32 | 15 | 70 |
| C | 200 | 9 | 13 | 45 |

Normalisasi TOPSIS (vektor Euclidean):
- Harga: A≈0.566, B≈0.707, C≈0.424
- Ram: A≈0.436, B≈0.873, C≈0.218
- Layar: A≈0.576, B≈0.617, C≈0.535
- Baterai: A≈0.515, B≈0.721, C≈0.464

Bobot contoh: `[0.30, 0.25, 0.20, 0.10]` (total 1.00), benefit `[true,true,true,true,false]`.

## Implementasi (PHP)
```php
new Topsis([0.30, 0.25, 0.20, 0.15, 0.10], [true, true, true, true, false]);
```

## Checklist
- [ ] Definisi kriteria benar (benefit/cost)
- [ ] Total bobot = 1.00 ± 0.001
- [ ] Bobot tidak negatif
- [ ] Kriteria cost diproses sebagai cost (min/value)
- [ ] Kriteria benefit diproses sebagai value/max
- [ ] Tidak ada pembagian nol saat normalisasi
- [ ] Hasil Ci dalam rentang 0..1
