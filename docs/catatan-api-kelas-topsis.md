# Catatan: API Kelas `Topsis` (PHP)

> Ringkasan antarmuka kelas `Topsis` di `src/Topsis.php`: apa yang diterima, apa
> yang dikembalikan, dan bagaimana perilakunya pada kasus tepi. Semua contoh di
> bawah mengikuti kode yang ada di repo ini.

## 1. Membuat objek

```php
require 'src/Topsis.php';

$topsis = new Topsis(
    [0.30, 0.25, 0.20, 0.15, 0.10], // bobot, total harus 1.00
    [true, true, true, true, true]  // true = benefit, false = cost
);
```

Constructor langsung memvalidasi bobot:

| Pemeriksaan | Aturan di kode | Hasil jika gagal |
|---|---|---|
| Total bobot | `abs(sum($weights) - 1.0) <= 0.001` | `InvalidArgumentException` |
| Bobot negatif | tidak boleh ada `$w < 0` | `InvalidArgumentException` |

Toleransi 0.001 dipakai karena penjumlahan float tidak selalu tepat 1.0
(mis. `0.1 + 0.2 + 0.7`).

## 2. Menjalankan peringkat

```php
$hasil = $topsis->rank([
    ['name' => 'Kandidat A', 'values' => [4, 3, 5, 4, 3]],
    ['name' => 'Kandidat B', 'values' => [5, 4, 4, 3, 5]],
    ['name' => 'Kandidat C', 'values' => [3, 5, 4, 5, 4]],
]);
```

`rank()` mengembalikan list terurut dari Ci terbesar ke terkecil:

| Field | Tipe | Keterangan |
|---|---|---|
| `name` | string | `name` alternatif, atau `A1`, `A2`, ... bila tidak diisi |
| `d_plus` | float | jarak ke solusi ideal, dibulatkan 4 desimal |
| `d_minus` | float | jarak ke solusi anti-ideal, dibulatkan 4 desimal |
| `ci` | float | nilai preferensi `D- / (D+ + D-)`, 0..1, 4 desimal |
| `rank` | int | 1 = terbaik, diisi setelah pengurutan |

Contoh cepat dari CLI:

```bash
php src/Topsis.php
```

## 3. Kasus tepi yang ditangani

| Situasi | Perilaku kode |
|---|---|
| Semua nilai satu kriteria = 0 | pembagi `sqrt(sum(x^2))` = 0 diganti `1.0` agar tidak bagi nol |
| `D+ + D- = 0` | `ci` diisi `0.0` |
| Alternatif tanpa `name` | diberi nama `A1`, `A2`, sesuai urutan masukan |
| Dua alternatif dengan `ci` sama | urutan mengikuti urutan masukan (sort stabil di PHP 8.0+) |

Catatan: `ci` dibulatkan **sebelum** diurutkan, jadi dua nilai yang berbeda di
desimal kelima bisa tampak seri dan memakai aturan di atas.

## 4. Batasan yang perlu diingat

- Panjang array `$benefit` tidak divalidasi terhadap `$weights`; pastikan keduanya sama panjang.
- Setiap alternatif harus punya jumlah nilai yang sama dengan jumlah kriteria.
  Baris yang lebih pendek membuat `max()`/`min()` menerima array kosong dan
  melempar `ValueError` di PHP 8.
- Belum ada metode untuk mengambil matriks antara (R dan Y); `rank()` hanya mengembalikan hasil akhir.

## Checklist sebelum memakai

- [ ] Total bobot = 1.00 (selisih maksimal 0.001)
- [ ] Tidak ada bobot negatif
- [ ] Jumlah `$benefit` = jumlah `$weights`
- [ ] Semua baris alternatif lengkap (tidak ada nilai kosong)
- [ ] Kriteria cost sudah ditandai `false`
