# SINADAS — Repository Baseline & System Audit

Tanggal audit: 12 Desember 2026 (Asia/Jakarta)  
Mode: inspeksi read-only; hanya dokumen audit yang dibuat. Tidak membuka `.env`, tidak menjalankan migration atau mengubah database, source, permission, dependency, maupun Git history.

## Ringkasan

Repository berisi aplikasi Laravel 12 dengan sembilan modul utama yang tercermin pada route, controller, model, dan view. RBAC terpusat melalui `config/permissions.php`, Gate, `CheckUserLevel`, dan tujuh Policy yang didaftarkan di `AppServiceProvider`. Cakupan unit sebagian besar diterapkan di Policy/query controller dan terdapat feature test yang relevan.

**Ketidaksesuaian role terkonfirmasi:** spec menetapkan `Wakil Rektor` sebagai salah satu dari 13 role acuan, sementara konfigurasi aktual memiliki `Administrasi` dan tidak memiliki `Wakil Rektor`. Tidak ada keputusan bisnis yang dibuat untuk mengganti role.

**Polesan laporan belum lengkap:** kategori non-fisik masih di area filter periode global; PDF peminjaman masih menggunakan dua label lama; preview/PDF pemeliharaan mencetak `Internal/Legacy` apa adanya. Kop surat sudah ada di markup dan CSS print, tetapi handler hanya menjalankan `window.print()` tanpa menunggu gambar.

## Git dan baseline

- Branch: `feat/uat-security-perf-final`.
- HEAD: `8e48a25 test(report): selaraskan nama file unduhan pdf rincian pada StageThreeAuthorizationBoundariesTest`.
- Kondisi awal: satu file untracked, `SINADAS_MASTER_ENGINEERING_SPEC.md`. File tersebut adalah input audit yang sudah ada sebelum dokumen ini dibuat.
- Tidak ditemukan perubahan tracked pada `git status --short --branch` saat pemeriksaan awal. Status akhir perlu dicek ulang; lima dokumen audit baru memang diharapkan muncul sebagai untracked.
- Tidak ada commit, merge, atau push.

## Baseline test dan runtime

- Inventaris statis: 26 file PHP di `tests/` dan 262 metode `public function test_*`.
- Suite PHPUnit dikonfigurasi untuk direktori `tests/Unit` dan `tests/Feature`.
- `phpunit.xml` menetapkan `APP_ENV=testing`, PostgreSQL pada `127.0.0.1:5432`, database `sinadas_testing`, cache/session array, queue sync. Tidak menjalankan test atau koneksi database dalam fase audit ini.
- `php artisan test --list-tests` tidak dijalankan; daftar dihitung dari file test untuk memenuhi baseline tanpa mengeksekusi aplikasi. Angka 247 test/1.192 assertion dari spec bukan baseline aktual yang telah diverifikasi.
- PHP CLI yang ditemukan: XAMPP `C:\xampp\php\php.exe`, PHP 8.5.12. Konfigurasi ekstensi, OPcache/FPM/Apache aktif, dan runtime web belum diuji.
- Belum ada browser/E2E test yang dijalankan. `package.json` hanya mendefinisikan Vite build/dev, tanpa skrip Playwright/Cypress. Aplikasi tidak dijalankan untuk menghindari ketergantungan pada konfigurasi runtime yang tidak diaudit.

## Inventaris aplikasi

Hitungan file bersumber dari listing repository (mengabaikan vendor/node_modules):

| Area | Jumlah/isi yang teramati |
|---|---|
| Route | `routes/web.php`, `routes/console.php` |
| Controller | 17 PHP termasuk subdirektori API/Auth |
| Model | 32 PHP |
| Blade view | 71 |
| JavaScript | 5 file di `resources/js` |
| Migration | 78 file |
| Feature/Unit test | 25 Feature + 1 Unit |
| Storage | disk `local` diarahkan ke `storage/app/private`; disk `public` diarahkan ke `storage/app/public` |
| Frontend/build | Vite, `resources/css/app.css`, `resources/js/app.js`; asset font Inter dimuat dari Google Fonts pada layout |

Sembilan modul yang tercakup: Dashboard; Master Data Aset fisik dan non-fisik; Peminjaman; Pemeliharaan; Pengguna/RBAC; Log Aktivitas; Pengajuan/Pengadaan; Laporan; QR Code.

## Arsitektur database (berdasarkan migration/model, tanpa koneksi DB)

- Database relasional mendukung MySQL/MariaDB, PostgreSQL, SQLite, SQL Server; phpunit menetapkan PostgreSQL lokal.
- Entitas inti meliputi users/units/locations, asset types/categories/batches/assets, intangible assets, borrowings/items/returns/events/documents, maintenances/incidents/cost items/attachments/logs, asset requests/items/service items/receipts/rollovers, procurement offers/items, QR codes, activity logs, notifications, sessions/cache/jobs.
- Relasi aset fisik dinormalisasi sebagai batch dan unit individual; borrowing dan request mendukung item child/multi-item, return item parsial, serta snapshots untuk kompatibilitas data legacy.
- Soft deletes digunakan pada sejumlah model; field audit dan FK/unique/index tersebar lintas migration. Contoh constraint teramati: asset/category/code unik, `borrowing_items` unik per borrowing+asset, dan index untuk unit/periode, foreign key, dan activity/notification lookup.
- Audit skema ini bersifat statis. Tidak ada verifikasi migration aktual, drift skema, data legacy, ukuran tabel, execution plan, atau indeks efektif pada database.

## Status verifikasi

Semua penilaian berasal dari pembacaan file. Tidak ada klaim UAT selesai, test lulus, benchmark runtime, ataupun persetujuan bisnis. Rincian role, UAT, keamanan, performa, dan keterbatasan ada di dokumen pendamping.

## Empat penyempurnaan visual Modul Laporan

| File / area | Fakta aktual | Status audit |
|---|---|---|
| `reports/index.blade.php` — kategori aset non-fisik | Dropdown kategori tampil di dalam panel filter periode global. JavaScript hanya menambahkan `category` ketika `type === 'intangible'`; preview membawa filter lewat hidden/link parameters. | Parameter sudah dikondisikan, namun hierarki visual masih berpotensi membuat kategori dianggap filter global. Pindahkan ke kartu non-fisik atau beri penanda khusus. |
| `reports/preview.blade.php` — kop surat browser print | `asset('assets/kop-surat-stti-asli.jpg')` berada di header print; `.print-letterhead` disembunyikan pada layar dan ditampilkan dalam `@media print`. `printReport()` hanya memanggil `window.print()`. | Dasar CSS/URL sudah ada; belum ada mekanisme menunggu gambar siap sebelum print. Uji gambar gagal/lambat dan urutan cetak di browser. |
| `reports/pdf/borrowings.blade.php` | Header masih `Unit/Organisasi` dan `Rincian Item dan Pengembalian`; 12 kolom berjumlah 100% dan beberapa kolom kecil. Detail item/return berada dalam nested table. | Dua label yang diminta belum diterapkan; layout perlu verifikasi render PDF untuk header terpotong, kode, peminjam, pengembalian, kompensasi, sanksi. |
| `reports/pdf/maintenance.blade.php` dan preview maintenance | Keduanya menampilkan `technician_type` langsung atau fallback `Internal/Legacy`; preview juga menambahkan vendor/teknisi. | Normalisasi label presentasi belum dilakukan; tampilkan `Internal` untuk nilai legacy dan label eksternal yang konsisten tanpa mengubah data historis. |

## Urutan kerja lanjutan dan kompleksitas risiko

Urutan berikut adalah rekomendasi ketergantungan teknis, bukan jadwal penyelesaian:

1. **Kunci baseline dan keputusan role bisnis** — kompleksitas sedang, risiko tinggi karena menyangkut otoritas dan nama aktor persetujuan.
2. **Tutup batas otorisasi/data privat prioritas tinggi** — kompleksitas tinggi; membutuhkan feature test positive, lintas-unit, dan role denial serta pemeriksaan file legacy.
3. **Selesaikan empat polesan laporan dan regression test output** — kompleksitas rendah–sedang; validasi preview, print, PDF, Excel secara konsisten.
4. **Lengkapi UAT modular sembilan modul dan 13 role yang disepakati** — kompleksitas tinggi; memerlukan dataset sintetis, role fixtures, state workflow, dan browser/device.
5. **Profil performa baseline dan indeks/query** — kompleksitas tinggi; ukur query/time/memory pada PostgreSQL lokal/staging, lalu optimalkan berdasarkan bukti.
6. **Regression, dokumentasi operasional, dan review hasil** — kompleksitas sedang; pastikan seluruh perubahan mendapat bukti test dan persetujuan UAT sebelum rilis.

Risiko terbesar lintas tahap: ketidakjelasan pemetaan Wakil Rektor/Administrasi; regresi alur multi-item/state legacy; kebocoran attachment lama yang pernah disimpan di public storage; serta optimasi cache/query yang dapat mengabaikan scope unit.
