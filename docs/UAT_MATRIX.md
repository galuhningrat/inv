# SINADAS — UAT Matrix (Sembilan Modul)

Tanggal baseline: 12 Desember 2026; pembaruan eksekusi: 13 Desember 2026. Matriks ini memisahkan fakta source, test otomatis yang benar-benar lulus, dan UAT browser/manual.

## Status

- Baseline statis saat audit: 26 file test, 262 metode `test_*` sebelum suite Tahap 2B.
- Suite otomatis Tahap 2B mencakup test baru di `tests/Feature/Uat/` dan test lama yang dipetakan di tabel di bawah; hasil penuh tercatat di `UAT_EXECUTION_REPORT.md`.
- Browser manual/E2E tetap belum dijalankan; tidak tersedia base URL aplikasi yang terverifikasi dan `package.json` tidak memiliki runner browser.
- Matriks permission aktual ada di `UAT_ROLE_PERMISSION_MATRIX.md`.

## Matriks cakupan modul

| Modul | Skenario bisnis yang wajib UAT | Bukti automated test yang terinventaris | Status fase ini / gap utama |
|---|---|---|---|
| Dashboard | Login tiap role; statistik, notifikasi, API; unit scope dan widget | `PostRefactorSmokeTest`, `StageThreeAuthorizationBoundariesTest`, `ScheduledRemindersTest` | Source test ada, belum dijalankan. Uji angka vs dataset dan seluruh role manual belum dilakukan |
| Master Data Aset | Batch/unit, validasi kode/serial, lokasi, foto/dokumen privat, status, scope, masking sensitif | `AssetCreationTest`, `AssetCategoryAndIdTest`, `PhysicalAssetSensitiveScopeTest`, `PhysicalAssetReceiptTest`, `NonPhysicalAssetReceiptTest`, `IntangibleAssetTest` | Source test ada. UAT seluruh kategori, file legacy di public storage, volume tinggi, dan seluruh role belum dilakukan |
| Peminjaman | Multi-item; approval; lintas unit; handover; parsial; hilang/rusak; kompensasi/sanksi; PDF; concurrency | `BorrowingWorkflowTest`, `BorrowingUnitScopeTest`, `StageThreeAuthorizationBoundariesTest` | Cakupan kode test terlihat kuat; belum dieksekusi. Perlu validasi user terhadap arti approval dan skenario bersamaan pada DB target |
| Pemeliharaan | Rutin/emergency; koordinator unit; vendor/teknisi; lampiran; biaya; rekomendasi; PDF | `MaintenanceWorkflowTest`, `Gap3And4Test`, `StageFiveSixViewAuthorizationTest` | Belum dijalankan. Uji upload berbahaya, file lama, serta view biaya lintas role masih perlu UAT |
| Pengguna / RBAC | Login/logout, role assignment, privilege escalation, akun nonaktif, menu vs direct request | `AuthorizationFoundationTest`, `StageThreeAuthorizationBoundariesTest`, `StageFiveSixViewAuthorizationTest` | Cakupan authorization tertulis. Tidak ditemukan bukti UAT ke-13 role aktual maupun keputusan Wakil Rektor/Administrasi |
| Log Aktivitas | Filter, scope, immutable, tanpa secret, catatan action lintas modul | `StageThreeAuthorizationBoundariesTest`, `Gap3And4Test`, `IntangibleAssetTest` | Test source menguji restriction/immutability; belum run. Retensi dan query skala belum diukur |
| Pengajuan / Pengadaan | Draft, multi-item, verify, approval per item, reject/defer/rollover, disburse, receipt parsial, jasa, penawaran | `AssetRequestApprovalWorkflowTest`, `ReceiptWorkflowAndValidationTest`, `ReceiptImplementationTest`, `PhysicalAssetReceiptTest`, `NonPhysicalAssetReceiptTest`, `ProcurementOfferTest` | Banyak alur punya test. Draft autosave browser, retry/submit simultan, dan seluruh state legacy belum diverifikasi E2E |
| Laporan | Preview/PDF/Excel; filter; unit scope; mask; formula injection; agregasi konsisten | `ReportModuleTest`, `ReportPdfScaleBenchmarkTest`, `StageThreeAuthorizationBoundariesTest` | Test source ada. Tidak dijalankan; perbandingan preview-PDF-Excel dan print browser belum dilakukan |
| QR Code | Generate/rotate/revoke; token invalid/nonaktif; auth; unit/role scope; rate limit; print/PDF | `QrScanSecurityTest` | Test source memuat 18 skenario bernomor; belum dijalankan. Kamera/perangkat dan konfigurasi URL deployment perlu UAT |

## Matriks lintas role

Gunakan role **aktual** (13: Admin, Sarpras, Rektor, Kaprodi, Kalab, Keuangan, PJ Pengadaan, Tim Pemeliharaan, Aslab, Dosen, Karyawan, Mahasiswa, Administrasi). Status berikut adalah target UAT berbasis role map, bukan hasil test.

| Role | Dashboard | Aset | Peminjaman | Rawat | Pengguna | Pengajuan | Laporan | QR | Uji lintas unit yang wajib |
|---|---|---|---|---|---|---|---|---|---|
| Admin | Allowed | Allowed* | Allowed* | Allowed* | Allowed | Allowed* | Allowed* | Allowed | Pastikan action all-scope tidak bypass workflow/status |
| Sarpras | Allowed | Allowed* | Allowed* | Allowed* | Conditional | Allowed* | Allowed* | Allowed | Cross-unit operational actions, upload/download privat |
| Rektor | Allowed | Denied | Conditional | Conditional | Denied | Conditional | Conditional | Denied | Approval request/borrowing serta emergency review; report scopes |
| Wakil Rektor | Denied | Denied | Denied | Denied | Denied | Denied | Denied | Denied | Role tidak tersedia; perlu keputusan pemilik proses sebelum UAT |
| Kaprodi | Allowed | Denied | Conditional | Conditional | Denied | Conditional | Conditional | Denied | Hanya aset/transaksi unit sendiri dan sanksi mahasiswa unit |
| Kalab | Allowed | Conditional | Conditional | Conditional | Denied | Conditional | Conditional | Denied | Unit-owned assets/borrowing; clearance lintas unit hanya owner asset |
| Keuangan | Allowed | Denied | Denied | Denied | Denied | Conditional | Conditional | Denied | Disbursement; financial/maintenance report; tanpa detail maintenance |
| PJ Pengadaan | Allowed | Conditional | Denied | Denied | Denied | Conditional | Conditional | Denied | Verification/vendor, report sesuai allowlist |
| Tim Pemeliharaan | Allowed | Denied | Denied | Conditional | Denied | Denied | Conditional | Conditional | Maintenance scope; QR scan-all tidak granted (scan-unit only tanpa scope module QR) |
| Aslab | Allowed | Conditional | Denied | Conditional | Denied | Denied | Denied | Denied | Hanya kemampuan unit aset; tidak punya modul peminjaman |
| Dosen | Allowed | Conditional | Conditional | Conditional | Denied | Denied | Denied | Denied | Pemilik/requester dan unit, serta objek masing-masing |
| Karyawan | Allowed | Conditional | Conditional | Conditional | Denied | Denied | Denied | Denied | Pemilik/requester dan unit, serta objek masing-masing |
| Mahasiswa | Allowed | Conditional | Conditional | Conditional | Denied | Denied | Denied | Denied | Borrower milik sendiri; denda/sanksi dan unit |
| Administrasi | Allowed | Denied | Denied | Denied | Denied | Denied | Denied | Denied | Dashboard only sesuai map; role tambahan perlu validasi bisnis |

`*` Modul dapat dibuka tetapi tindakan record tetap tunduk pada Policy, status, unit, atau pemilik. `Conditional` berarti wajib diuji dengan pasangan record own-unit/cross-unit dan status allow/deny.

## Skenario per role yang belum ditutup oleh audit statis

Untuk tiap role aktual, jalankan login/redirect/dashboard, menu, direct route/request, positive dan negative action, detail sendiri/lintas unit, file privat, report/export, notifikasi milik sendiri vs pengguna lain, logout/session. Uji juga role yang tidak termasuk daftar acuan dan record dengan unit null/legacy. Buat hasil per role/action setelah lingkungan staging aman disediakan.

## Keterbatasan pengujian browser/E2E

`package.json` hanya berisi `vite build` dan `vite`; tidak ada suite Playwright/Cypress. Ada tool browser terintegrasi, tetapi aplikasi tidak dijalankan dan tidak tersedia base URL test yang telah diverifikasi. `.env` dilarang dibaca; tidak mengasumsikan app URL/credential. Pengujian print/PDF, autosave localStorage, kamera QR, layout responsive, dan upload melalui browser masih membutuhkan setup UAT terkontrol.

## Eksekusi Tahap 2B

| Area | Test otomatis / bukti | Hasil | Manual browser |
|---|---|---|---|
| 9 modul | test feature yang tercantum per modul di atas; `php artisan test` | Lulus pada eksekusi penuh (angka rinci di `UAT_EXECUTION_REPORT.md`) | Belum dilakukan |
| 13 role | `Uat/RolePermissionUatTest` menjalankan middleware `level` untuk tiap kombinasi role x 8 modul; gate memakai `config/permissions.php` | Lulus; `Administrasi` dashboard-only ditolak pada reports; `Wakil Rektor` tidak ada di katalog aktual | Persetujuan bisnis belum ada |
| Pengajuan → Penerimaan → Aset → QR → Laporan | `Uat/CrossModuleWorkflowUatTest` membuat penerimaan fisik, memeriksa master asset dan QR terbit, mengakses scan, lalu render preview laporan | Lulus | Scan kamera/perangkat belum dilakukan |
| Peminjaman multi-item / concurrency | `BorrowingWorkflowTest`, `BorrowingUnitScopeTest`, `ReceiptWorkflowAndValidationTest` (double submit receipt) | Lulus pada suite penuh; concurrency memakai urutan request test, bukan dua koneksi bersamaan | Uji konkurensi browser multi-user belum dilakukan |
| Pemeliharaan rutin / emergensi | `MaintenanceWorkflowTest` mencakup verifikasi rutin dan keputusan darurat Rektor, scope, biaya, serta status aset | Lulus pada suite penuh | Alur UI lintas perangkat belum dilakukan |
| Notifikasi global / batas Administrasi | `Uat/NotificationsAndAdminBoundaryUatTest`; ownership inbox dan `read-all` | Lulus | Belum dilakukan |
| Peminjaman multi-item, overlap, rutin/emergency maintenance | `Uat/OperationalWorkflowUatTest`; alur test lama tetap dipetakan di atas | Lulus | Concurrency simultan dua koneksi belum dijalankan |
| Print report, autosave, responsive, QR camera, file picker | Tidak dapat dibuktikan oleh HTTP feature test | Belum diuji browser | Manual diperlukan |

Path kanonis pengajuan adalah `/requests`; `/asset-requests` tidak terdaftar. Profil dan test memakai route yang benar.
