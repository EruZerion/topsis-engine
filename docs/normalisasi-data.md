# Normalisasi Vektor & Matriks (TOPSIS)

> Referensi langkah normalisasi data untuk matriks keputusan mentah, termasuk normalisasi vektor min-max/max, normalisasi matriks terbobot, serta cek terhadap golden dataset.

---

## Rumus Dasar

| Langkah | Rumus | Keterangan |
|---------|-------|------------|
| Normalisasi vektor min-max | `x'_ij = (x_ij - min_i) / (max_i - min_i)` | Untuk atribut dengan skala terpisah |
| Normalisasi vektor max | `x'_ij = x_ij / max_i` | Alternatif untuk nilai non-negatif |
| Normalisasi matriks terbobot | `r_ij = x_ij / sqrt(sum(x_ij^2))` | Hasil per bandkar (eigenvector 1) |
| Matriks terbobot | `y_ij = w_j * r_ij` | Bobot total = 1.00 |

---

## Contoh Perhitungan (Manual)

Misal vektor keputusan (3 kriteria):

```text
x = [3, 6, 9]
```

Langkah 1 — normalisasi min-max:

```text
x' = [1.0, 1.0, 1.0]  (karena x adalah urutan berurutan)
```

Langkah 2 — normalisasi matriks (vektor):

```text
r_j = x'_j / sqrt(sum(x'_j^2)) = 1 / sqrt(1+1+1) = 0.5774
```

Langkah 3 — matriks terbobot (misal bobot w = [0.5, 0.3, 0.2]):

```text
y = [0.2887, 0.1732, 0.1155]
```

---

## Pseudocode

```text
function normalizeVector(x):
    min = min(x); max = max(x)
    if max - min < epsilon: return x.map(() -> 0.5)  # semua sama
    for j in x: return (x[j] - min) / (max - min)

function normalizeMatrix(vecs, weights):
    for v in vecs:
        r[j] = v[j] / sqrt(sum(v[j]^2))
        y[j] = weights[j] * r[j]
```

---

## Hasil Validasi (Golden Dataset A–F)

| Dataset | Hasil peringkat | Catatan |
|---------|----------------|---------|
| A | [A+, B, C, D, E, F] | D+ = 0, D- > 0 |
| B | [B, A+, C, D, E, F] | A+ terbalik relatif A |
| C | [A+, B, C, D, E, F] | Matriks identik setelah normalisasi |
| D | [D, E, F, C, B, A+] | A− = A+ |
| E | [A+, B, C, D, E, F] | bobot tidak memengaruhi peringkat |
| F | [A+, B, C, D, E, F] | semua skala sama setelah normalisasi |

---

## Checklist

- [ ] Bobot total harus 1.00 (dengan toleransi 1e-9)
- [ ] Vektor dengan panjang yang sama menghasilkan r yang sama untuk semua komponen
- [ ] Vektor kosong / satu elemen: ditangani (return nilai default)
- [ ] D+ dan D− dihitung dari A+ dan A− masing-masing
- [ ] Peringkat diurutkan menurun, sinkron (deterministic) untuk data identik
- [ ] Uji dengan golden dataset A–F lulus tanpa modifikasi
