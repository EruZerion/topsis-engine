# Catatan: Peta Rumus ke Kode `Topsis.php`

> Dokumen ini menelusuri `src/Topsis.php` baris per baris: rumus TOPSIS mana
> yang dikerjakan bagian kode mana, nilai antara apa yang dibentuk, dan di mana
> hasil akhirnya bisa berbeda dari perhitungan manual. Nomor baris mengacu ke
> commit `38e0d85`; bila kode bergeser, cari nama variabelnya (`$pembagi`,
> `$terbobot`, `$idealPada`, `$antiIdealPada`).

## 1. Peta langkah

| Langkah | Rumus | Di kode | Catatan |
| --- | --- | --- | --- |
| Validasi bobot | `|Σw − 1| <= 0.001`, `w >= 0` | constructor, baris 28-34 | melempar `InvalidArgumentException` |
| Pembagi normalisasi | `sqrt(Σ x_ij²)` per kriteria | baris 48-53 | `?: 1.0` bila hasilnya 0 |
| Matriks terbobot | `y_ij = (x_ij / pembagi_j) · w_j` | baris 55-62 | normalisasi dan pembobotan digabung |
| Solusi ideal | benefit: `max`, cost: `min` | baris 64-70 | dihitung dari **Y**, bukan dari R |
| Anti-ideal | kebalikan ideal | baris 64-70 | |
| Jarak | `D+ = sqrt(Σ(y_ij − y+_j)²)`, `D−` serupa | baris 73-82 | |
| Preferensi | `Ci = D− / (D+ + D−)` | baris 82 | `0.0` bila penyebut 0 |
| Pembulatan | 4 desimal | baris 86-88 | dibulatkan **sebelum** pengurutan |
| Peringkat | urut Ci menurun | baris 93-96 | `usort` stabil di PHP 8 |

## 2. Cuplikan yang menentukan hasil

Penjaga pembagi nol - satu kriteria yang seluruh nilainya 0 tidak membuat
`DivisionByZeroError`:

```php
$pembagi = array_map(fn ($v) => sqrt($v) ?: 1.0, $pembagi);
```

Ideal/anti-ideal mengikuti tanda benefit tiap kriteria:

```php
$idealPada[$j] = $this->benefit[$j] ? max($kolom) : min($kolom);
$antiIdealPada[$j] = $this->benefit[$j] ? min($kolom) : max($kolom);
```

Perhitungan Ci dan pengurutan:

```php
$ci = ($dPlus + $dMinus) > 0 ? $dMinus / ($dPlus + $dMinus) : 0.0;
...
usort($hasil, fn ($a, $b) => $b['ci'] <=> $a['ci']);
foreach ($hasil as $i => $_) {
    $hasil[$i]['rank'] = $i + 1;
}
```

## 3. Contoh manual

Data: 3 alternatif, 2 kriteria, `$weights = [0.7, 0.3]`,
`$benefit = [true, false]`.

Matriks keputusan:

| Alternatif | K1 (benefit) | K2 (cost) |
| --- | ---: | ---: |
| A1 | 4 | 3 |
| A2 | 2 | 5 |
| A3 | 3 | 4 |

Nilai antara (aritmetika dicek ulang dengan skrip terpisah; repo ini belum
menyertakan runner PHP):

| Besaran | K1 | K2 |
| --- | ---: | ---: |
| Pembagi `sqrt(Σx²)` | 5.38516 | 7.07107 |
| Y A1 | 0.51995 | 0.12728 |
| Y A2 | 0.25997 | 0.21213 |
| Y A3 | 0.38996 | 0.16971 |
| Ideal (A+) | 0.51995 (max) | 0.12728 (min) |
| Anti-ideal (A−) | 0.25997 (min) | 0.21213 (max) |

Hasil akhir:

| Alternatif | D+ | D− | Ci | Rank |
| --- | ---: | ---: | ---: | ---: |
| A1 | 0.0000 | 0.2735 | 1.0000 | 1 |
| A3 | 0.1367 | 0.1367 | 0.5000 | 2 |
| A2 | 0.2735 | 0.0000 | 0.0000 | 3 |

A1 menjadi terbaik karena sekaligus terbaik di K1 (benefit) dan terbaik di K2
(cost). Nilai Ci 0 dan 1 di sini wajar karena A1 dan A2 persis berada pada
titik ideal dan anti-ideal.

## 4. Detail Implementasi yang Mudah Terlewat

- **Pembulatan sebelum sort.** `ci` dibulatkan 4 desimal saat baris dibuat,
  lalu `usort` membandingkan nilai yang sudah dibulatkan. Dua alternatif dengan
  Ci `0.50004` dan `0.50002` sama-sama menjadi `0.5` dan dianggap seri.
- **Seri memakai urutan masukan.** `usort` di PHP 8.0+ stabil untuk data yang
  sama, jadi alternatif yang lebih dulu dimasukkan berada di peringkat lebih
  atas bila Ci sama.
- **Ideal dari matriks terbobot.** Banyak referensi menghitung ideal dari R lalu
  mengalikan bobot; hasilnya sama secara aljabar, tetapi di kode ini `max`/`min`
  diambil langsung dari kolom Y.
- **`rank` diisi setelah sort**, jadi `rank` bukan indeks masukan.
- **Nama fallback.** Alternatif tanpa `name` menjadi `A1`, `A2`, ... mengikuti
  urutan masukan, bukan urutan akhir.

## 5. Batasan yang Belum Divalidasi Kode

| Situasi | Akibat di kode |
| --- | --- |
| Panjang `$benefit` < jumlah bobot | indeks `$this->benefit[$j]` tidak terdefinisi (warning di PHP 8, dianggap `null`/false) |
| Baris alternatif kurang dari jumlah kriteria | `$this->weights[$j]` tidak terdefinisi untuk kriteria yang hilang |
| Baris alternatif lebih dari jumlah kriteria | nilai kriteria ekstra tetap diproses dengan `$this->weights[$j]` tidak terdefinisi: warning PHP 8, bobot dianggap `null`, kontribusinya 0 |
| `$alternatives` kosong | mengembalikan `[]` tanpa error |
| Semua Ci = 0 | peringkat mengikuti urutan masukan |

Pastikan panjang `$weights`, `$benefit`, dan setiap `values` sama sebelum
memanggil `rank()`.

## Checklist

- [ ] `Σw = 1.00` (toleransi 0.001) dan tidak ada bobot negatif.
- [ ] `count($benefit) === count($weights)`.
- [ ] Setiap alternatif punya `count($values) === count($weights)`.
- [ ] Kriteria cost ditandai `false`.
- [ ] Nilai kriteria tidak semuanya 0 pada satu kolom (atau sadari pembagi
      dipaksa `1.0`).
- [ ] Hasil seri yang dibulatkan diperiksa ulang bila peringkat menentukan
      keputusan.
- [ ] Contoh manual di dokumen ini diperbarui bila rumus di kode berubah.
