<div align="center">

# 🧮 TOPSIS Engine

### Mesin perhitungan TOPSIS untuk Sistem Pendukung Keputusan

[![Status](https://img.shields.io/badge/status-konsep%20%26%20dokumentasi-8A2BE2?style=for-the-badge)](#)
[![License](https://img.shields.io/badge/license-MIT-blue?style=for-the-badge)](LICENSE)
[![PRs](https://img.shields.io/badge/PRs-welcome-brightgreen?style=for-the-badge)](#)
[![Made with](https://img.shields.io/badge/made%20with-%E2%9D%A4%20%26%20markdown-ff69b4?style=for-the-badge)](#)

</div>

---

## Tentang

Implementasi konsep TOPSIS yang dipakai di NEXTEAM, ditulis terpisah sebagai referensi: dari matriks keputusan mentah sampai peringkat akhir, lengkap dengan validasi bobot dan contoh perhitungan manual yang bisa dicek ulang.

> Repo ini berisi **dokumentasi, ide, dan spesifikasi**. Implementasi kode menyusul
> (lihat roadmap) - jadi jangan berharap bisa langsung dijalankan.

## 📸 Preview

![Preview](./docs/preview-topsis-engine.png)

*Preview UI (mockup desain, bukan tangkapan layar aplikasi berjalan).*

## Rencana Fitur

- Validasi bobot (total harus 1.00)
- Normalisasi vektor & matriks terbobot
- Solusi ideal A+ / anti-ideal A−
- Jarak D+ / D− dan nilai preferensi Ci
- Peringkat + contoh perhitungan manual

## Teknologi

`PHP · Laravel (konsep)`

## Cuplikan

```text
r_ij = x_ij / sqrt(sum(x_ij^2))
y_ij = w_j * r_ij
D+   = sqrt(sum((y_ij - y+_j)^2))
Ci   = D- / (D+ + D-)
```

## Roadmap

- [ ] Tulis rumus dan contoh angka
- [ ] Pseudocode langkah perhitungan
- [ ] Uji dengan golden dataset A-F

## Kontribusi

Ide, koreksi, atau contoh data sangat welcome - lihat [CONTRIBUTING.md](CONTRIBUTING.md).

## Lisensi

[MIT](LICENSE) © 2026 Muhammad Arfan Jordan Nalole
