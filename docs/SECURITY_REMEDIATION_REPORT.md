# Security Assessment & Remediation — Tahap 2B

Tanggal: 13 Desember 2026

## Cakupan bukti

Test penuh terakhir `php artisan test` lulus **280 test / 1.556 assertions** pada database `testing` lokal. Cakupan tambahan ada pada `tests/Feature/Security/`; suite lain yang relevan meliputi QR, physical sensitive scope, intangible assets, request/receipt, borrowing, maintenance, procurement dan reports. Test suite lama menggunakan `RefreshDatabase`, yang dapat menyiapkan schema database testing lokal; tidak ada koneksi database produksi. Ini regression test aplikasi, bukan penetration test atau sertifikasi keamanan.

## Temuan dan tindakan

| Area | Fakta awal / temuan | Tindakan dan bukti | Status |
|---|---|---|---|
| Sertifikat `IntangibleAsset` pada disk publik | Fallback disk publik pada endpoint terotorisasi berisiko melewati Policy bila file lama juga disajikan langsung oleh web server | Fallback controller dihapus pada Tahap 2A; command migrasi dry-run default dan `--apply` eksplisit dengan verifikasi SHA-256. `PrivateFileBoundaryTest` membuktikan guest/role salah ditolak dan public-only file tidak dikirim oleh endpoint. `IntangibleAssetTest` menguji dry-run, apply, dan akses lokal privat | Source remedied; inventory file legacy nyata belum diperiksa/migrasi belum dijalankan |
| IDOR dan isolasi unit | Risiko akses objek lintas unit pada data aset/transaksi/dokumen | Regression suites `PhysicalAssetSensitiveScopeTest`, `BorrowingUnitScopeTest`, `StageThreeAuthorizationBoundariesTest`, receipt, procurement, dan QR menguji scope, ownership dan parent-child mismatch | Lulus untuk skenario test; belum mencakup seluruh record legacy/deployment |
| Data sensitif | Product key, token QR, serial, harga dan dokumen | Test membuktikan product key terenkripsi/terpisah dari JSON, token QR tidak direfleksikan, akses silang unit mem-mask serial/harga/file, dan output report tidak menampilkan secret | Lulus pada keluaran yang dites |
| XSS / SQL injection / formula injection | Risiko input stored/reflected, filter report, dan spreadsheet formula | `InputAndExportBoundaryTest` memastikan HTML di nama ter-escape, report type injection ditolak, formula prefix `=`, `+`, `-`, `@`, tab, CR diberi prefix aman. `ReportModuleTest` menguji semua kelas export | Lulus untuk payload tersebut; fuzzing payload luas belum dilakukan |
| Upload dan private download | MIME palsu, path traversal, lampiran/dokumen publik | Suite yang ada menguji ekstensi tak valid/ukuran, file receipt dan maintenance lokal, private quotation/attachment, serta otorisasi download | Lulus pada payload test; malware scanning/polyglot dan symlink deployment belum diuji |
| Session dan akun nonaktif | Risiko sesi tetap hidup pada akun nonaktif | `AuthenticationBoundaryTest` membuktikan login `Nonaktif` gagal dan logout menjadi guest; source login regenerate session, logout invalidate + regenerate token | Lulus pada feature test; flag cookie HTTPS/idle timeout deployment belum diverifikasi |
| QR dan business logic | Token dapat bocor, akses unit salah, atau aksi berulang mengubah state | `QrScanSecurityTest`, `BorrowingWorkflowTest`, `ReceiptWorkflowAndValidationTest`, dan workflow maintenance menguji token, rate limit, unit scope, locking, overlap, double submit dan state transition | Lulus; concurrency simultan dua koneksi belum dijalankan |
| Role institusional | Role acuan Wakil Rektor tidak tersedia, Administrasi aktual dashboard-only | Matriks role diperbarui; tidak mengubah konfigurasi permission. Test runtime mencakup middleware module seluruh 13 role aktual | Menunggu keputusan institusi; bukan perubahan yang aman dilakukan sepihak |

## Perubahan source terkait

- `app/Http/Controllers/IntangibleAssetController.php`: tidak lagi menyajikan sertifikat dari disk `public` sebagai fallback.
- `app/Console/Commands/MigrateLegacyCertificates.php`: inspeksi default dan migrasi hanya dengan `--apply`, pemeriksaan hash sebelum menghapus salinan publik.
- Test baru `tests/Feature/Security/AuthenticationBoundaryTest.php`, `InputAndExportBoundaryTest.php`, dan `PrivateFileBoundaryTest.php`.
- Tidak ada perubahan database, migration, dependency, role map, permission, Gate atau Policy di Tahap 2B.

## Residual risk dan langkah operasional

- Snapshot `public/storage` terdahulu tidak menunjukkan file certificate bernama jelas, tetapi DB/ref file legacy tidak diinventarisasi. Jalankan command dry-run pada data lokal/staging yang benar, tinjau daftar, backup, lalu lakukan `--apply` melalui prosedur operasional yang disetujui.
- Validasi HTTPS cookie flags, session timeout, CSP, reverse proxy, server static file, dan log/analytics QR masih memerlukan konfigurasi deployment; `.env` tidak dibaca.
- Administrasi/Wakil Rektor membutuhkan keputusan pemilik proses sebelum perubahan akses.
- Belum ada browser E2E, dynamic scanner, fuzzing menyeluruh, atau pengujian penetrasi eksternal.
