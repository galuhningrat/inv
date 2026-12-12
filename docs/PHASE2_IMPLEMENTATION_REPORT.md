# SINADAS — Laporan Implementasi Phase 2

Tanggal: 13 Desember 2026

## 1. Ringkasan pekerjaan

Tahap 2A yang disetujui dipertahankan. Tahap 2B menambah UAT modular dan regression security, memprofilkan delapan route utama di PostgreSQL testing lokal, serta mengurangi empat query layout menjadi dua query gabungan per request. Tidak ada perubahan database/migration, dependency, permission, Gate/Policy, commit, merge, atau push.

## 2. File yang diubah / ditambahkan

- Report: `resources/views/reports/index.blade.php`, `resources/views/reports/preview.blade.php`, `resources/views/reports/pdf/borrowings.blade.php`, `resources/views/reports/pdf/maintenance.blade.php`, `app/Support/MaintenancePerformerLabel.php`, `tests/Feature/ReportPresentationTest.php`.
- Akses sertifikat legacy: `app/Http/Controllers/IntangibleAssetController.php`, `app/Console/Commands/MigrateLegacyCertificates.php`, `tests/Feature/IntangibleAssetTest.php`.
- Performa layout: `resources/views/layouts/app.blade.php`.
- Suite UAT: `tests/Feature/Uat/RolePermissionUatTest.php`, `CrossModuleWorkflowUatTest.php`, `OperationalWorkflowUatTest.php`, `NotificationsAndAdminBoundaryUatTest.php`.
- Suite keamanan: `tests/Feature/Security/AuthenticationBoundaryTest.php`, `InputAndExportBoundaryTest.php`, `PrivateFileBoundaryTest.php`.
- Profil: `tests/Feature/Performance/EndpointProfileTest.php`.
- Dokumen audit: `docs/SYSTEM_BASELINE_AUDIT.md`, `UAT_ROLE_PERMISSION_MATRIX.md`, `UAT_MATRIX.md`, `UAT_EXECUTION_REPORT.md`, `SECURITY_AND_PERFORMANCE_AUDIT.md`, `SECURITY_REMEDIATION_REPORT.md`, `PERFORMANCE_BENCHMARK.md`, dokumen ini.
- `PHASE2_EXECUTION_SPEC.md` dan `SINADAS_MASTER_ENGINEERING_SPEC.md` sudah ada sebagai untracked input workspace; isinya tidak diubah.

## 3. Hasil empat polesan Modul Laporan

1. Filter kategori aset non-fisik berada dalam kartu laporan non-fisik dan hanya dikirim ketika tipe report tersebut dipilih.
2. Kop surat STTI hanya tampil untuk print; fungsi print menunggu decode/load gambar dengan timeout/error fallback.
3. Header borrowing menjadi `Unit / Org.` dan `Rincian Item & Pengembalian`, kolom dibagi proporsional agar header tidak terpotong.
4. Label pelaksana maintenance dinormalisasi pada presentasi melalui helper bersama (`Internal` untuk internal/legacy); nilai tersimpan tidak diubah.

`ReportPresentationTest` lulus; tampilan print di browser fisik belum diuji.

## 4. Hasil UAT per modul

Sembilan modul memiliki test source dan suite penuh lulus. Suite baru menguji akses middleware untuk 13 role, alur penerimaan sampai asset/QR/report, notifikasi owner-only, dan batas Administrasi. Detail test per modul serta skenario browser manual ada di `UAT_EXECUTION_REPORT.md`. Route pengajuan aktual adalah `/requests`, bukan `/asset-requests`.

## 5. Hasil pengujian per role

`RolePermissionUatTest` menguji semua 13 nilai role aktual terhadap delapan module middleware dan sesuai `config/permissions.roles`. Administrasi terbukti dashboard-only pada probe yang diuji. Wakil Rektor tidak ada di role aktif. Uji ini tidak menggantikan seluruh matriks action Policy, state workflow, unit dan kepemilikan; status `Conditional` tetap berlaku.

## 6. Temuan dan perbaikan keamanan

- Tutup fallback sertifikat legacy dari disk `public`; sertifikat hanya disajikan via endpoint dengan otorisasi dan disk privat.
- Regression test menguji akses sertifikat, login akun nonaktif/logout, injeksi tipe report, escaped stored HTML, formula injection, QR token, masking data sensitif, IDOR/unit scope, private attachments, upload validation, locking dan business logic.
- Tidak mengubah hak role atau aturan institusi.

## 7. Temuan keamanan yang belum terselesaikan

- Keputusan kelembagaan untuk `Administrasi` dan role `Wakil Rektor` masih diperlukan.
- Inventaris sertifikat legacy pada database/data nyata belum dijalankan; hanya test fake storage membuktikan perilaku source.
- Session cookie HTTPS/timeout, CSP, scanner/fuzzing menyeluruh, file polyglot/symlink, serta concurrency dua koneksi memerlukan staging/deployment.
- Browser print, kamera QR dan UAT pengguna belum dilakukan.

## 8. Hasil profiling performa

Dedicated profile test di `tests/Feature/Performance/EndpointProfileTest.php` mengukur delapan route aktual dengan satu cold dan tujuh warm request per route, Admin dan 100 aset sintetis. Mengukur durasi backend test request, query count/duration, response bytes dan delta peak memory PHP. Detail metode dan tabel di `PERFORMANCE_BENCHMARK.md`.

## 9. Benchmark before/after

Layout sebelumnya menjalankan empat query terpisah (notifikasi terbaru, unread count, hitung aset, hitung user); layout sesudah menjalankan dua query gabungan. Pengukuran sebelum/sesudah menunjukkan pengurangan tepat dua query pada masing-masing endpoint. Median warm backend bervariasi antar sampel: sebagian turun, sementara dashboard sedikit naik; karena itu tidak diklaim sebagai peningkatan latency yang universal. Cache tidak ditambahkan. TTFB jaringan, browser timing, list volume transaksi besar, EXPLAIN dan RSS Apache belum diukur.

## 10. Hasil test suite

- `php artisan view:clear`: berhasil.
- `php artisan test` (eksekusi akhir): **280 passed, 1.556 assertions**, 78,87 detik.
- `git diff --check`: exit 0.
- `php artisan route:list --except-vendor`: exit 0, 118 route.
- `php artisan schedule:list`: exit 0.

## 11. Hasil frontend build

`npm run build -- --configLoader runner`: berhasil menggunakan Vite 6.4.1. Output: CSS 24,78 kB (gzip 5,10 kB), JS 51,33 kB (gzip 20,09 kB). Vite memberi warning `/assets/bg-logo-002.jpg` tidak ditemukan saat build dan akan dicoba di runtime; warning ini tidak diperbaiki pada scope ini.

## 12. Perubahan database atau dependency

Tidak ada perintah migration dijalankan manual atau migration dibuat oleh perubahan implementasi; test lama memakai `RefreshDatabase` yang dapat menyiapkan schema pada database testing lokal sesuai `phpunit.xml`. Perubahan data test berada dalam transaksi/fake storage. Tidak ada dependency diubah dan tidak ada akses database produksi.

## 13. Status Git

Tidak ada commit, merge, atau push. Working tree berisi modifikasi Phase 2A/2B dan dokumen baseline yang sudah untracked sebelum pekerjaan ini; daftar final diperiksa melalui `git status --short`.

## 14. Risiko residual

Benchmark menggunakan 100 aset sintetis, tujuh warm sample, proses PHP test yang sama dan database lokal; bukan dataset volume institusi atau runtime XAMPP Apache. Peak-memory delta bukan worker RSS. Test concurrency tidak menjalankan dua koneksi bersamaan. Browser flow dan persetujuan pengguna tetap pending. Belum ada bukti sistem 100% aman atau semua target performa terpenuhi.

## 15. Rekomendasi langkah berikutnya

1. Tinjau hasil Tahap 2B dan minta keputusan institusi atas Administrasi/Wakil Rektor.
2. Siapkan staging lokal yang aman untuk inventory dry-run sertifikat dan uji multi-session concurrency.
3. Lakukan manual browser UAT untuk print, autosave, responsive, QR camera, dan upload; catat hasil pengguna.
4. Profil ulang daftar aset serta report PDF/Excel pada volume representatif 500/1.000/5.422 aset dan volume transaksi, lalu evaluasi pemuatan koleksi sebelum perubahan lebih luas.
5. Verifikasi konfigurasi session, CSP, dan asset image warning pada runtime yang dikelola.
