# SINADAS — Performance Baseline & Benchmark Plan

Tanggal: 12 Desember 2026. Dokumen ini mencatat apa yang benar-benar terukur dan merencanakan benchmark; tidak mengarang angka waktu/throughput.

## Hasil baseline aktual

| Metrik | Hasil | Metode / batasan |
|---|---|---|
| PHP CLI | 8.5.12 dari `C:\xampp\php\php.exe` | `php -v`; tidak mewakili runtime Apache atau konfigurasi ekstensi |
| Database test yang dikonfigurasi | PostgreSQL lokal, `127.0.0.1:5432`, `sinadas_testing` | Baca `phpunit.xml` tanpa membuka `.env`; tidak menghubungkan database |
| Test method source | 262 metode pada 26 file | Hitung statis deklarasi PHPUnit `test_*`; bukan jumlah test yang lulus |
| Runtime request latency | Belum diukur | Tidak ada server/test dataset dijalankan |
| Query count / N+1 | Belum diukur | Static review saja |
| PDF/Excel throughput/memory | Belum diukur | Tidak menjalankan renderer/export |
| Browser render / asset size | Belum diukur | Tidak menjalankan Vite/browser |
| Migration/index effectiveness | Belum diukur | Tidak ada DB connection atau EXPLAIN |

Tidak ada klaim target response time. `ReportPdfScaleBenchmarkTest` mendefinisikan skenario synthetic asset scale 100, 500, 1.000, dan 5.422 unit; test tersebut belum dijalankan pada audit baseline dan hasil Tahap 2A dicatat terpisah di bawah.

## Pengukuran test PDF sintetis — 13 Desember 2026

Suite penuh Tahap 2A menjalankan `ReportPdfScaleBenchmarkTest`. Hasil yang dicetak oleh test:

| Unit sintetis | Mode | Waktu test | Peak memory proses | Ukuran PDF | Page objects |
|---:|---|---:|---:|---:|---:|
| 100 | Detail | 1.276,8 ms | 138 MB | 954.423 bytes | 8 |
| 500 | Detail | 9.760,2 ms | 346 MB | 1.102.835 bytes | 35 |
| 1.000 | Ringkasan | 659,5 ms | 356 MB | 933.407 bytes | 5 |
| 5.422 | Ringkasan | 715,7 ms | 366 MB | 933.448 bytes | 5 |

Ini pengukuran test proses PDF sintetis, bukan latency request, TTFB, atau penggunaan memory per satu kasus yang terisolasi. Hasil dipengaruhi runtime/mesin dan strategi ringkasan; angka tersebut tidak membuktikan performa production.

## Profil risiko statis

| Area | Observasi source | Risiko performa | Kompleksitas pembuktian |
|---|---|---|---|
| Inventaris fisik | `AssetController` mengumpulkan batch dan relasi assets dengan `get()` lalu mapping/grouping di PHP | Memory/render time naik seiring inventaris | Sedang |
| Inventaris gabungan | Koleksi fisik dan non-fisik digabung/sort di memori | Duplikasi data dan response besar | Sedang |
| Borrowing | Index eager-load items/asset/batch/type; hasil di-scope per role | Relasi child dan return berpotensi memperbesar payload | Sedang |
| Maintenance | Main list paginate 10 dan eager-load; beberapa count statistic dihitung terpisah | Query per request tetap beberapa count; skala belum diketahui | Rendah–Sedang |
| Reports | Aset PDF dibagi 500; Excel aset menggunakan query export; dataset report lain dikumpulkan | PDF borrowing/maintenance dan preview besar dapat menekan memory | Tinggi |
| Dashboard/layout | Banyak statistik, widget, dan notifikasi; layout dirender di setiap request | Query tambahan global; potensi N+1 harus diukur | Sedang |
| Database | Index/FK/unique tersebar; belum ditautkan dengan workload aktual | Index hilang/berlebih atau filter tidak selektif | Tinggi |
| Frontend | Vite + app CSS/JS, external Google Fonts | Render-blocking/asset size dan jaringan eksternal | Rendah |

## Rencana benchmark untuk fase profiling

1. Tetapkan dataset sintetis terkontrol di PostgreSQL lokal/staging (tanpa PII), catat versi aplikasi/DB/PHP dan hardware.
2. Ukur baseline warm/cold untuk halaman dashboard, daftar aset, borrowing, maintenance, report preview, PDF, dan Excel. Catat median/p95, status, response bytes, peak memory, dan waktu SQL.
3. Rekam jumlah query dan fingerprint SQL untuk tiap halaman; identifikasi query N+1 dan relasi eager-load yang hilang.
4. Jalankan volume aset 100/500/1.000/5.422 dan volume borrowing/request/maintenance representatif; pisahkan preview, export PDF, dan export Excel.
5. Jalankan `EXPLAIN (ANALYZE, BUFFERS)` hanya pada database lokal/staging yang diizinkan. Cocokkan filter/sort/join utama dengan indeks; jangan ubah indeks sebelum ada bukti workload.
6. Uji cache hanya dengan cache key yang memuat scope role/unit dan invalidasi yang benar; bandingkan hit/miss dan hasil konsistensi.
7. Ulangi ukuran respons/build dan browser render lokal setelah dependency/build tersedia; external font dibenchmark dengan dan tanpa cold network.
8. Simpan hasil sebelum/sesudah, konfigurasi, dataset seed, dan command reproduksi. Jangan menyebut target tercapai tanpa hasil.

## Tooling/performa frontend

`package.json` memuat `vite build`/`vite`; Vite terkonfigurasi (`vite.config.js`). Tidak ada script browser-test. Bundle size, sourcemap, compression, cache headers, CSP, dan responsivitas aktual belum diukur. Tool browser bisa membantu setelah base URL test aman tersedia; fase ini tidak menjalankan aplikasi.

## Profil endpoint Tahap 2B — 13 Desember 2026

Test reproduksi: `php artisan test tests/Feature/Performance/EndpointProfileTest.php`. PostgreSQL `testing` lokal (`sinadas_testing`, ditentukan oleh `phpunit.xml`), PHP CLI XAMPP 8.5.12, Admin, 100 physical assets sintetis dalam satu batch/unit. Tiap route mendapat satu request cold diikuti tujuh warm requests; tabel memakai median warm dan p95 nearest-rank (dengan n=7, p95 sama dengan nilai maksimum sampel). Sampel lama dan baru dijalankan berurutan dengan fixture yang sama. Tabel `asset-requests` pada spesifikasi dipetakan ke route aktif `/requests`.

| Endpoint | Route aktual | Role | Before median / p95 ms | After median / p95 ms | Query sebelum → sesudah | Median SQL ms sebelum → sesudah |
|---|---|---|---:|---:|---:|---:|
| Dashboard | `/dashboard` | Admin | 12.74 / 13.45 | 13.66 / 15.48 | 12 → 10 | 5.28 → 4.95 |
| Master aset | `/assets-inv` | Admin | 19.31 / 22.41 | 18.35 / 19.86 | 12 → 10 | 6.17 → 5.13 |
| Pengajuan | `/requests` | Admin | 9.76 / 10.64 | 8.78 / 10.14 | 5 → 3 | 2.11 → 1.63 |
| Peminjaman | `/borrowings` | Admin | 8.54 / 8.99 | 8.31 / 9.58 | 5 → 3 | 1.98 → 1.62 |
| Pemeliharaan | `/maintenances` | Admin | 10.62 / 11.93 | 10.28 / 11.06 | 8 → 6 | 3.47 → 2.88 |
| Laporan | `/reports` | Admin | 9.31 / 11.11 | 8.46 / 9.46 | 5 → 3 | 2.56 → 1.62 |
| QR | `/qrcodes` | Admin | 8.49 / 9.72 | 8.33 / 9.45 | 5 → 3 | 2.00 → 1.76 |
| Activity log | `/activity-logs` | Admin | 9.92 / 11.44 | 9.47 / 10.37 | 6 → 4 | 2.55 → 2.28 |

Optimasi layout menggabungkan query notifikasi terbaru + unread count menjadi satu select dengan scalar subquery, dan dua hitungan footer menjadi satu select berisi dua scalar subquery. Itu menjelaskan pengurangan tepat dua query per halaman. Tidak ditambahkan cache; hitungan tetap konsisten per request. Hasil latency kecil/noisy (Dashboard sesudah lebih lambat pada sampel ini, p95 borrowing sedikit lebih tinggi), jadi tidak diklaim sebagai peningkatan waktu yang universal.

Angka peak memory delta warm per route pada post-run: dashboard 383.984 B; aset 491.272 B; pengajuan 331.752 B; borrowing 296.488 B; pemeliharaan 305.896 B; laporan 313.336 B; QR 300.424 B; activity log 306.784 B. Ini delta puncak alokasi PHP per request di proses test, bukan RSS worker Apache/XAMPP. Cold/warm p95 memiliki sampel kecil dan proses yang sama.

Response body warm pasca optimasi berkisar 29.115–53.643 bytes per rute. HTTP test tidak mengukur TTFB jaringan, DOMContentLoaded, browser `load`, CSS/JS/font waterfall, kompresi, atau page-load. Semua list transaksi selain 100 aset fixture berada pada isi database testing saat test berjalan; hasil bukan representasi volume transaksi institusi. Profil inventaris merupakan sampel synthetic 100 unit; ukuran 500/1.000/5.422 aset detail endpoint belum diukur di fase ini.

Pemeriksaan sebelum/after membuktikan N+1 tidak muncul sebagai pertumbuhan jumlah query terhadap 100 unit aset di test ini (jumlah tetap per route). Pengumpulan aset di PHP yang terlihat pada controller masih menjadi risiko volume tinggi; belum diubah karena benchmark ini tidak cukup untuk memilih strategi paginasi/agregasi yang mempertahankan fitur tampilan.
