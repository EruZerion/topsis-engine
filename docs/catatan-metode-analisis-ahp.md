# Catatan Metode Analisis AHP (Analytic Hierarchy Process)

## Ringkasan
Metode Analisis AHP (AHP) adalah teknik penilaian multi-kriteria yang memecah keputusan kompleks menjadi hierarki criteria dan sub-criteria. AHP memungkinkan penilaian pairwise (berpasangan) dengan skala 1-9.

## Contoh Struktur Data (Tabel)
Berikut contoh tabel pairwise untuk 3 kriteria utama: **Biaya**, **Waktu**, **Kualitas**.

| Kriteria | Biaya | Waktu | Kualitas |
|----------|-----:|------:|----------:|
| **Biaya** | 1 | 3 | 5 |
| **Waktu** | 0.33 | 1 | 3 |
| **Kualitas** | 0.2 | 0.33 | 1 |

*Nilai pada sel selain diagonal (i,j) adalah reciprocals (1/value).*

## Langkah Praktis
1. Tentukan **kritis utama** dan **sub-kriteria** yang relevan.
2. Pilih **pairwise comparison** untuk setiap level (1-9 scale).
3. Hitung **eigenvalue** dan **consistency ratio** (CR < 0.1 diperlukan).
4. Deretkan bobot relatif tiap elemen.
5. Gunakan bobot untuk menghitung skor akhir.

## Checklist Dokumentasi
- [ ] Daftar kriteria utama & sub-kriteria (terperinci).
- [ ] Tabel pairwise (terisi nilai 1-9).
- [ ] Hasil perhitungan eigenvalue & CR (dokumentasi).
- [ ] Bobot relatif tiap elemen (persentase).
- [ ] Contoh perhitungan akhir (mis. skala skor 0-100).
- [ ] Referensi metodologi (buku atau sumber online).

*Catatan: Simpan file ini di folder `docs/` dan sertakan contoh kode (mis. Python) bila diperlukan.*
