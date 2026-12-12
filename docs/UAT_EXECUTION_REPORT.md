# Laporan Eksekusi UAT — Tahap 2B

Tanggal: 13 Desember 2026

## Lingkungan dan bukti

- Test memakai environment `testing` dan PostgreSQL lokal `127.0.0.1:5432` / `sinadas_testing` sesuai `phpunit.xml`; tidak membaca `.env` atau mengakses database produksi. Test suite lama memakai trait `RefreshDatabase`, sehingga harness dapat menyiapkan schema pada database testing lokal.
- Perintah penuh terakhir: `php artisan test` — **280 passed, 1.556 assertions**, durasi 78,87 detik.
- Pemeriksaan khusus: `php artisan view:clear` berhasil. `tests/Feature/Uat/` memuat role/middleware, alur lintas modul, notifikasi dan batas Administrasi.
- Daftar route aktual menunjukkan 118 route non-vendor. Pengajuan terdaftar sebagai `/requests`; `/asset-requests` tidak ada.

## Hasil skenario

| Skenario | Bukti test | Hasil otomatis | Batas bukti |
|---|---|---|---|
| Sembilan modul utama | Existing feature suites per modul, termasuk `PostRefactorSmokeTest`, workflows request/receipt, inventory, borrowing, maintenance, users, logs, report, QR | Lulus pada suite penuh | Angka produksi dan semua kombinasi filter belum diuji manual |
| Akses positif/negatif 13 role | `Uat/RolePermissionUatTest`: setiap role aktual diuji melewati `auth` + middleware `level` untuk 8 modul | Semua kombinasi sesuai `config/permissions.roles` | Menguji akses modul, bukan semua action Policy/status/unit |
| Administrasi | `Uat/RolePermissionUatTest`, `Uat/NotificationsAndAdminBoundaryUatTest` | Dashboard diizinkan; Reports dan Activity Logs ditolak; notifikasi tetap milik user | Keputusan apakah role ini harus menerima kewenangan tambahan belum dibuat |
| Wakil Rektor | `config/permissions.levels`, role matrix, test katalog role | Tidak terdaftar sebagai role aktif | Tidak ada akun/permission aktual untuk diuji; perlu keputusan pemilik institusi |
| Pengajuan → penerimaan → aset master → QR → laporan | `Uat/CrossModuleWorkflowUatTest` | Lulus: receipt membuat asset dan QR, scan terautentikasi berhasil, report preview ter-render | Pengujian kamera QR dan alur UI tidak dilakukan |
| Peminjaman multi-item dan overlap | `Uat/OperationalWorkflowUatTest`, `BorrowingWorkflowTest` | Lulus; UAT modular membuktikan multi-item dan penolakan request aset overlapping; suite lama mencakup handover, return parsial, hilang/rusak, dan lock/status transaksi | Bukan uji dua koneksi/database worker yang berjalan bersamaan |
| Pemeliharaan rutin/emergensi | `Uat/OperationalWorkflowUatTest`, `MaintenanceWorkflowTest` | Lulus; UAT modular menjalankan verifikasi rutin dan emergency confirmation/activation; suite lama mencakup keputusan Rektor, unit, biaya, serta status aset | Tidak ada uji browser multi-user |
| Notifikasi | `ScheduledRemindersTest`, `Uat/NotificationsAndAdminBoundaryUatTest` | Lulus; inbox sendiri, `read-all`, dedupe, akun nonaktif, dan scheduler teruji | Pengiriman kanal eksternal/worker production belum dijalankan |
| QR dan report | `QrScanSecurityTest`, `ReportModuleTest`, `ReportPresentationTest` | Lulus | Kamera, printer fisik, dan aplikasi spreadsheet tidak diuji manual |

## Langkah manual browser yang belum dijalankan

| Langkah | Status | Alasan |
|---|---|---|
| Login dan alur nyata untuk setiap role | Belum dijalankan | Tidak tersedia base URL lokal/staging terverifikasi dan akun UAT |
| Print report dan inspeksi kop surat di browser | Belum dijalankan | Test memeriksa source/HTML dan wait logic; tidak menjalankan browser print dialog |
| Kamera QR, pemindaian perangkat, dan printer label | Belum dijalankan | Perlu perangkat/kamera dan URL deployment yang dapat dijangkau |
| Autosave `localStorage`, responsive, file picker/upload nyata | Belum dijalankan | Tidak ada browser/E2E runner atau URL aman yang disediakan |
| Multi-user concurrency lintas sesi | Belum dijalankan | Test saat ini menguji lock, race guard, double-submit, dan urutan request secara deterministik, bukan simultan lintas koneksi |

`package.json` hanya menyediakan Vite dev/build; tidak ditemukan konfigurasi Playwright/Cypress. Hasil ini adalah automated feature UAT, bukan penerimaan pengguna atau persetujuan kebijakan institusi.
