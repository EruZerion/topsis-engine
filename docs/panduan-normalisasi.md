# Panduan Normalisasi Matriks Keputusan (TOPSIS)

Normalisasi mengubah nilai kriteria yang memiliki satuan berbeda ke skala seragam agar bisa dibandingkan secara adil.

## Rumus

```
r_ij = x_ij / sqrt(sum(x_kj^2 untuk semua alternatif k))
```

Hasilnya setiap kolom (kriteria) memiliki panjang vektor 1.

## Contoh

Alternatif A, B, C dengan kriteria Harga (C1) dan Kualitas (C2):

| Alternatif | C1 Harga | C2 Kualitas | C1 setelah normalisasi | C2 setelah normalisasi |
|---|---|---|---|---|
| A | 100 | 8 | 0.447 | 0.640 |
| B | 150 | 7 | 0.671 | 0.560 |
| C | 200 | 9 | 0.894 | 0.720 |

## Implementasi (Python)

```python
import numpy as np

def normalize(matrix):
    matrix = np.array(matrix, dtype=float)
    norms = np.sqrt(np.sum(matrix ** 2, axis=0))
    return matrix / norms
```

## Checklist

- [ ] Semua nilai dalam satu kolom dikurangi oleh akar kuadrat jumlah kuadrat kolom tersebut
- [ ] Tidak ada pembagian dengan nol (kolom kosong)
- [ ] Hasil normalisasi berada dalam rentang 0 sampai 1
- [ ] Bobot diterapkan setelah normalisasi, bukan sebelum
