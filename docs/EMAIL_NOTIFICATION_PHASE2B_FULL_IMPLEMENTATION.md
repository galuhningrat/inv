# PHASE 2B Konsolidasi — Laporan Implementasi

Tanggal pelaksanaan: 14 Desember 2026

Workspace: `C:\Projects\sinadas`

## Ringkasan keputusan

**PASS — implementasi lokal dan regression suite.** Integrasi Borrowing, Maintenance rutin/emergency, dan dua command reminder harian memakai `RoleEmailDispatcher`, delivery log, queue, dan validasi eligibility yang sudah tersedia. Scheduler yang terdaftar tidak digandakan. Database Notification dan ActivityLog tetap menjadi kanal/audit terpisah.

**WARNING — readiness production belum terbukti.** Tidak ada pengiriman SMTP nyata atau bukti worker/scheduler host production sedang berjalan. Atomicity log dan queue hanya didukung bila database queue menggunakan koneksi database yang sama dengan delivery log. PIC non-pengelola aset non-fisik tetap menerima Database Notification lama, tetapi tidak menerima email detail karena policy saat ini menolak akses detail untuk role mereka.

| Kriteria | Status | Bukti / catatan |
| --- | --- | --- |
| Review Borrowing | PASS | Semua event controller ditelusuri; email dikirim sesudah transaksi; `CLOSED` kini menjadi event yang didispatch saat kompensasi/sanksi menutup alur. |
| Maintenance rutin | PASS | Create, verifikasi, dan perubahan status bisnis didispatch memakai ID `MaintenanceLog`; perubahan field tanpa transisi tidak mengirim email. |
| Maintenance emergency | PASS | Konfirmasi unit, aktivasi, penanganan, laporan review, dan keputusan dipetakan ke penerima berwenang. |
| Akun aktif & deduplikasi emergency | PASS | Database notification hanya ke `Tim Pemeliharaan` aktif dan lolos module/policy; dedupe menggunakan transition log ID dan penerima. |
| Expiry scheduler | PASS | Integrasi ke command `intangible:check-expiry` yang sudah ada; event dan periode harian menjadi identitas dedupe. |
| Overdue scheduler | PASS | Integrasi ke `borrowings:remind-overdue`; jumlah outstanding, penerima, dan dedupe harian dari alur existing dipertahankan. |
| Jadwal | PASS | Kedua command terdaftar sekali pada 07:30 `Asia/Jakarta`; recovery queue tetap terpisah setiap lima menit. |
| Database Notification | PASS | Command reminder tetap menggunakan `NotificationDeduplicator`; email gagal/nonaktif tidak menghapus notification database. |
| Test modular | PASS | EmailNotifications 43/243; workflow terkait 79/337. |
| Full suite | PASS | 323 passed, 1.799 assertions, 87,94 detik. |
| `view:clear` | PASS | Berhasil. |
| `git diff --check` | PASS | Berhasil tanpa whitespace error pada diff yang dilacak. File untracked tidak diperiksa oleh `git diff --check`; file test dan dokumentasi baru telah ditinjau sebagai bagian perubahan ini. |
| SMTP nyata | NOT TESTED | Tidak dilakukan. |
| Worker & scheduler production | NOT TESTED | Tidak dijalankan atau diaktifkan; tidak ada bukti operasional production. |

## 2B.1 — Review dan penyempurnaan Borrowing

Transisi aktual berasal dari `BorrowingController` dan record `BorrowingEvent`. Dispatcher menerima event setelah transaksi controller kembali. Penerima role dipotong oleh `config/permissions.php`, permission modul `borrowing`, status `Aktif`, dan `BorrowingPolicy::view`; Kalab dibatasi ke unit aset yang terlibat dan dideduplikasi per user.

| Event | Penerima | Hasil audit |
| --- | --- | --- |
| `REQUESTED` | Sarpras | Pengajuan baru menunggu pemeriksaan. |
| `RETURNED_FOR_REVISION` | Pemohon | Sarpras meminta perbaikan. |
| `SARPRAS_FORWARDED` | Kalab pemilik unit aset untuk lintas-unit; Rektor untuk unit yang sama | Unit pemohon dan aset menjadi dasar clearance. |
| `RESUBMITTED` | Sarpras | Perbaikan dikirim ulang. |
| `KALAB_CLEARED` | Rektor | Clearance Kalab menyelesaikan tahap unit. |
| `KALAB_REJECTED` | Pemohon | Keputusan penolakan lintas-unit. |
| `REKTOR_APPROVED` / `REKTOR_REJECTED` | Pemohon; Sarpras tambahan pada persetujuan | Menjaga tindak lanjut yang sesuai keputusan. |
| `HANDED_OVER` | Pemohon | Aset sudah diserahterimakan. |
| `ASSETS_RETURNED` | Pemohon; Sarpras pada masalah/tindak lanjut | Pengembalian parsial normal tanpa catatan sengaja tidak mengirim email berulang. |
| `COMPENSATION_DECIDED`, `ACADEMIC_SANCTION_UPDATED`, `CLOSED` | Pemohon; Sarpras saat alur selesai | Jika keputusan menutup workflow, event `CLOSED` yang didispatch agar tidak menggandakan email transisi sebelumnya. |
| `CANCELLED` | Sarpras | Pembatalan oleh pemohon. |

Detail email dibatasi pada nomor transaksi, peminjam, unit, ringkasan aset, tanggal, dan deep link. Nomor telepon, catatan return, nominal kompensasi, rincian sanksi, dan credential tidak dimasukkan. Feature test mencakup pengajuan, lintas-unit multi-aset, revisi, keputusan, serah-terima, pengembalian parsial/bermasalah, pembatalan, penutupan, rollback, preference/verifikasi, dan Database Notification. Jalur keputusan sanksi yang tidak menjadi penutup workflow tidak memiliki assertion email khusus tersendiri; workflow authorization/status tetap tercakup dalam suite Borrowing existing.

## 2B.2 — Maintenance rutin dan emergency

Controller aktual menggunakan status berikut:

- Rutin: `Menunggu Verifikasi` → `Diterima`/`Ditolak` → `Dalam Proses`/`Menunggu Komponen` → `Selesai`.
- Emergency: `Menunggu Konfirmasi Unit` → `Terkonfirmasi` → `Respons Diaktifkan` → `Dalam Penanganan`/`Menunggu Komponen` → `Laporan Menunggu Review Ketua STTI` → `Selesai`.

Transition ID diambil dari `MaintenanceLog` yang dibuat dalam transaksi status. Dispatcher dipanggil setelah commit. Penerima tindakan berikutnya dipilih memakai role/module permission dan ability Policy: koordinator unit untuk verifikasi/konfirmasi, Sarpras/Admin untuk aktivasi, Tim Pemeliharaan untuk penanganan, dan Rektor untuk review emergency. Reporter menerima status dan hasil yang relevan. Isi email tidak membawa kronologi insiden, kontak vendor/teknisi, biaya, atau catatan keputusan.

Perbaikan terbukti: `activateEmergency()` sebelumnya mengirim `MaintenanceEmergencyActivated` ke seluruh akun `Tim Pemeliharaan`. Kini penerima database notification dibatasi ke akun aktif, role yang berhak, serta akses Policy; dedupe memakai notification deduplicator dengan kunci transisi stabil. Email emergency menggunakan event log dengan kunci per user. Regression test menguji akun aktif/nonaktif, alur rutin, konfirmasi, aktivasi, penanganan, review Rektor, keputusan, dan keberlangsungan Database Notification.

## 2B.3 — Scheduler reminder

Tidak dibuat command atau jadwal reminder baru. `routes/console.php` tetap mendaftarkan masing-masing satu jadwal harian pukul 07:30 `Asia/Jakarta` dengan `withoutOverlapping()` untuk:

- `intangible:check-expiry`
- `borrowings:remind-overdue`

`email-notifications:recover-queue` tetap merupakan jadwal recovery terpisah tiap lima menit. Recovery bukan worker dan bukan pengganti pengiriman.

Expiry mempertahankan perhitungan tanggal, `reminder_days`, perubahan status `Kadaluarsa`, serta Database Notification. Email memiliki dedupe per aset/event/penerima/hari WIB dan hanya dibuat bagi user yang boleh membuka detail aset. Borrowing overdue mempertahankan pemeriksaan transaksi aktif, jumlah item belum kembali termasuk legacy/parsial, pengabaian transaksi lunas, dan dedupe harian; email hanya memuat ringkasan aset outstanding. Kedua test menjalankan command ulang pada hari yang sama untuk membuktikan dedupe. Test scheduler existing memastikan tidak ada jadwal ganda.

**Batas policy PIC aset non-fisik:** command existing tetap membuat Database Notification untuk PIC aktif. `IntangibleAssetPolicy::view()` hanya mengizinkan pengelola (`Admin`/`Sarpras`), sehingga email deep link untuk PIC role lain ditahan. Ini mencegah pengiriman tautan yang tidak dapat dibuka dan tidak mengubah permission institusi. Bila PIC harus dapat mengakses detail, perubahan Policy harus diputuskan terpisah.

## 2C — Kesiapan operasional

Dokumentasi baru: [EMAIL_NOTIFICATION_GUIDE.md](EMAIL_NOTIFICATION_GUIDE.md). SOP deployment diperbarui pada [DEPLOYMENT_AND_SOP.md](DEPLOYMENT_AND_SOP.md).

- Source fallback menggunakan database queue `jobs`, nama antrean `default`, `retry_after=90` detik, dan timeout job email `60` detik (`tries=3`, backoff `[30, 120, 300]`). Worker contoh pada dokumentasi menggunakan timeout 60 detik.
- Atomicity delivery log dan job hanya berlaku saat database queue dan `email_notification_logs` memakai koneksi database yang sama. Koneksi berbeda dan driver queue eksternal tidak memiliki atomicity lintas koneksi; proses enqueue dapat memiliki celah ketika provider menerima job tetapi ID belum tersimpan. Kondisi itu tidak dinyatakan teruji.
- Database queue perlu worker yang berjalan terus-menerus dan dikelola sebagai service. Scheduler recovery lima menit hanya menangani enqueue stale/hilang. Production worker tidak dinyatakan aktif.
- Runbook mencakup monitoring `jobs`, `failed_jobs`, delivery log, backlog, `enqueue_pending`/`enqueue_failed`, `failed`, serta outcome ambiguity.
- Transport SMTP memiliki semantik *at-least-once*. Bila SMTP menerima pesan lalu status `sent` gagal disimpan, retry berpotensi mengirim ulang. `delivery_outcome_unknown` perlu dicocokkan dengan provider sebelum retry manual; exactly-once tidak diklaim.

## Bukti pengujian

Semua perintah test menggunakan environment dari `phpunit.xml` dengan override eksplisit `APP_ENV=testing`, PostgreSQL `127.0.0.1:5432`, database `sinadas_testing`. File `.env` tidak dibaca.

| Perintah | Hasil |
| --- | --- |
| `php artisan test tests/Feature/EmailNotifications` | 43 passed, 243 assertions, 8,68 detik |
| `php artisan test tests/Feature/BorrowingWorkflowTest.php tests/Feature/BorrowingUnitScopeTest.php tests/Feature/MaintenanceWorkflowTest.php tests/Feature/ScheduledRemindersTest.php` | 79 passed, 337 assertions, 16,28 detik |
| `php artisan test` | 323 passed, 1.799 assertions, 87,94 detik |
| `php artisan view:clear` | Berhasil |
| `git diff --check` | Berhasil tanpa error |

Test tidak menghubungi SMTP nyata. Tidak dilakukan migrasi manual, reset database, pengiriman ke penerima nyata, worker production, ataupun scheduler production.

## File terdampak pada eksekusi konsolidasi

- `app/Services/RoleEmailDispatcher.php` — event resolver Maintenance dan reminder; dedupe; eligibility dan pemuatan ulang authorization untuk worker.
- `app/Http/Controllers/MaintenanceController.php` — ambil transition log dan dispatch setelah transaksi; filter/dedupe penerima emergency database notification.
- `app/Notifications/MaintenanceEmergencyActivated.php` — payload dedupe key untuk Database Notification.
- `app/Console/Commands/CheckIntangibleAssetExpiry.php`, `app/Console/Commands/RemindOverdueBorrowings.php` — sambungkan email ke command existing setelah Database Notification deduped.
- `app/Http/Controllers/BorrowingController.php` — dispatcher menerima event `CLOSED` hasil `tryComplete()` dan hanya mengirim satu event final pada penyelesaian tindak lanjut.
- `tests/Feature/EmailNotifications/BorrowingEmailTest.php` — tambahan coverage event Borrowing yang sebelumnya belum diperiksa langsung.
- `tests/Feature/EmailNotifications/MaintenanceEmailTest.php` — test alur rutin/emergency serta filter akun.
- `tests/Feature/EmailNotifications/ScheduledEmailReminderTest.php` — test command expiry/overdue, policy, dan dedupe.
- `docs/EMAIL_NOTIFICATION_GUIDE.md`, `docs/DEPLOYMENT_AND_SOP.md` — panduan operasional dan SOP queue/scheduler.
- `docs/EMAIL_NOTIFICATION_PHASE2B_FULL_IMPLEMENTATION.md` — laporan ini.

`routes/console.php` tidak diubah pada eksekusi ini; jadwal yang sudah ada diaudit melalui source dan test scheduler.

## Working tree dan batas tindak lanjut

Working tree **tidak bersih** pada awal pekerjaan; ada file sumber, migration, spec, dan dokumentasi tidak ter-commit dari fase email sebelumnya. File tersebut dipertahankan dan tidak dihapus/di-reset. Karena itu `git status --short` menampilkan perubahan fase sebelumnya selain berkas konsolidasi di atas. Tidak ada commit, merge, atau push.

### Rekomendasi sebelum deployment

1. Tetapkan database queue pada koneksi yang sama dengan delivery log atau lakukan validasi khusus terhadap driver/koneksi lain.
2. Konfigurasikan dan pantau worker persisten melalui pengelola proses lingkungan deployment; verifikasi restart setelah deployment.
3. Verifikasi mail transport dan jadwal host di staging dengan akun/record staging, lalu pantau `failed_jobs` dan status outcome ambigu.
4. Putuskan kebijakan akses PIC non-fisik secara terpisah sebelum mengirim email detail kepada PIC yang saat ini tidak dapat membuka detail aset.
