# Email Notification Phase 2A.5 — Reliability Hardening

Tanggal: 14 Desember 2026  
Workspace: `C:\Projects\sinadas`  
Branch: `feat/role-email-notifications`  
Status checkpoint: selesai untuk ditinjau; tidak memulai Tahap 2B.

## Ringkasan keputusan

Fondasi email Pengajuan sudah diperkeras pada delivery log/enqueue, recovery antrean, reset verifikasi email, dan retry worker. Perubahan email dan reset `email_verified_at` kini tersimpan dalam satu operasi model. Untuk queue database pada koneksi yang sama dengan delivery log, insert job dan pembaruan log berada di transaksi yang sama. Kegagalan enqueue di luar kondisi itu dicatat sebagai pekerjaan recovery, dengan batas percobaan dan pemeriksaan idempotensi.

Status: **PASS** untuk seluruh test otomatis, `view:clear`, dan `git diff --check`. **WARNING** tetap berlaku untuk semantik SMTP *at-least-once*: crash sesudah SMTP menerima email tetapi sebelum log menjadi `sent` dapat menghasilkan pengiriman ulang. Test lock membuktikan eksklusivitas lock database secara berurutan; uji beberapa proses worker sungguhan dan SMTP nyata tidak dilakukan.

Tidak ditemukan temuan Critical atau High selama pekerjaan ini. Tidak ada email nyata yang dikirim, konfigurasi SMTP produksi tidak diubah, dan pekerjaan tidak mencakup integrasi email Borrowing, Maintenance, maupun scheduler reminder.

## Temuan dan akar masalah

1. **Log `queued` dan job dapat terpisah.** Dispatcher sebelumnya membuat log dan mengantrekan job melalui operasi terpisah. Kegagalan di antaranya dapat meninggalkan log tanpa job; recovery juga perlu membedakan job database yang tertunda dari job yang hilang.
2. **Reset verifikasi merupakan penyimpanan kedua.** Perubahan alamat dan reset timestamp verifikasi sebelumnya dapat terpisah, sehingga ada jendela data yang tidak konsisten.
3. **Timeout dan retry queue berimpit.** Job dan `retry_after` database sama-sama 90 detik, yang membuka peluang queue menganggap job tersedia lagi saat worker lama belum selesai.
4. **Exactly-once tidak dapat dijamin oleh SMTP biasa.** Server SMTP mungkin sudah menerima pesan sebelum worker gagal menyimpan status `sent`.

## Desain perbaikan

### Delivery log, enqueue, dan recovery

- `RoleEmailDispatcher` membuat log deduplikasi dan meminta `EmailJobEnqueuer` memasukkan pekerjaan dalam transaksi.
- Jika driver adalah database dan koneksi queue sama dengan koneksi log, job didorong dengan `beforeCommit()` dalam transaksi yang sama. Queue job ID, koneksi, serta jumlah usaha enqueue ditulis pada log.
- Jika queue tidak berbagi transaksi database, callback `afterCommit()` mengantrekan pekerjaan. Status `enqueue_in_progress`/`enqueue_pending` menjadi penanda untuk recovery ketika callback gagal atau proses berhenti.
- Command `email-notifications:recover-queue` memeriksa log `queued` yang sudah stale. Lock cache database dan row lock membatasi recovery paralel. Job database yang masih ada direkonsiliasi dengan log; untuk log lama, payload hanya di-decode sebagai JSON dan tidak pernah di-unserialize.
- Recovery hanya mengantrekan ulang log yang belum pernah mulai mengirim, membatasi percobaan enqueue, dan tidak memproses ulang status terminal `sent`, `failed`, atau `skipped`. Jika `attempts > 0` tetapi job hilang, hasil transport dianggap ambigu dan log ditandai `failed/delivery_outcome_unknown` untuk pemeriksaan manual, agar recovery tidak mengirim ulang secara buta.
- Migration aditif menambah `queue_connection`, `queue_job_id`, `enqueue_attempts`, dan index recovery. Kolom ini dibutuhkan untuk menghubungkan log dengan queue row serta membatasi usaha recovery. Migration dijalankan hanya ke `127.0.0.1:5432 / sinadas_testing`; tidak dilakukan rollback.

### Perubahan alamat email dan timeout

- `UserController::update()` mengisi perubahan yang tervalidasi, mengosongkan `email_verified_at` hanya saat alamat berubah, dan menyimpan model sekali. Signed URL lama mencakup hash alamat email sehingga ditolak setelah perubahan.
- `SendSinadasEmail::$timeout` menjadi 60 detik; `config/queue.php` dan `retry_after=90` tidak diubah. Timeout job memiliki jarak 30 detik dari nilai retry database.

### Semantik delivery

Pengiriman bersifat *at-least-once*. Unique dedupe key mencegah log baru untuk event/penerima yang sama, sedangkan lock database mengurangi pemrosesan paralel. Keduanya tidak dapat menarik kembali pesan yang sudah diterima SMTP. Crash setelah penerimaan transport dan sebelum status `sent` tersimpan dapat membuat retry mengirim duplikat. `sent` berarti transport menerima pesan, bukan bukti inbox menerima atau menampilkan pesan. Semantik ini dicatat juga di `EMAIL_NOTIFICATION_SPEC.md`.

## File yang berubah untuk hardening

- `app/Http/Controllers/UserController.php` — perubahan email dan reset verifikasi dalam satu `save()`.
- `app/Models/EmailNotificationLog.php` — atribut tracking queue dan cast attempt.
- `app/Services/RoleEmailDispatcher.php` — transaksi log/enqueue, fallback record recovery, dan dedupe tetap memakai unique key.
- `app/Services/EmailJobEnqueuer.php` — enqueue bersama transaksi atau setelah commit, pencatatan ID, dan penanganan gagal.
- `app/Jobs/SendSinadasEmail.php` — timeout 60 detik, pemeriksaan kelayakan, lock, retry, dan failure state.
- `app/Console/Commands/RecoverEmailNotificationQueue.php` — rekonsiliasi dan recovery stale queue.
- `routes/console.php` — jadwal recovery setiap lima menit dengan `withoutOverlapping()`.
- `config/email_notifications.php` — batas stale, maksimum usaha, dan batch recovery.
- `database/migrations/2026_12_14_000003_add_email_queue_tracking_to_notification_logs.php` — tracking queue aditif.
- `tests/Feature/EmailNotifications/EmailQueueTest.php` — rollback, enqueue failure, recovery, retry, eligibility, duplikasi, dan notifikasi database.
- `tests/Feature/EmailNotifications/EmailVerificationTest.php` — tautan lama ditolak, email tetap mempertahankan verified state, dan login tanpa verifikasi.
- `tests/Feature/EmailNotifications/EmailRecipientResolverTest.php` — keputusan pemohon dibatasi pada penerima aktual.
- `tests/Feature/EmailNotifications/EmailWorkerConcurrencyTest.php` — lock database mencegah lock kedua selama lock pertama aktif.
- `EMAIL_NOTIFICATION_SPEC.md` — penjelasan semantik *at-least-once*.

File-file sebelumnya yang masih `untracked` atau berubah dari Tahap 2A tetap ada pada working tree dan bukan dibuat ulang dalam checkpoint ini. Tidak ada dokumen audit/review sebelumnya yang diubah.

## Test dan hasil verifikasi

Semua perintah test dijalankan dengan variabel test yang dibaca dari `phpunit.xml`, `APP_ENV=testing`, dan target database eksplisit `127.0.0.1:5432 / sinadas_testing`. Isi `.env` tidak dibaca. Mail memakai fake/failure injection pada test; tidak ada transport SMTP nyata.

- `php artisan test tests/Feature/EmailNotifications` — **PASS**, 29 test, 107 assertion.
- `php artisan test` — **PASS**, 309 test, 1.663 assertion, durasi 89,36 detik.
- `php artisan view:clear` — **PASS**.
- `git diff --check` — **PASS**, tidak menghasilkan whitespace error.
- `git status --short` — **PASS** sebagai pemeriksaan; perubahan tahap sebelumnya dan berkas spesifikasi yang sudah untracked tetap tampak, tanpa commit/merge/push.
- Migration tracking queue — **PASS**, berhasil diterapkan pada `sinadas_testing` lokal. Tidak ada migration ke database lain.

Skenario tambahan yang lulus mencakup log dan database queue dalam transaksi yang sama, rollback Pengajuan tanpa log/job, kegagalan enqueue dan recovery satu kali, rekonsiliasi legacy job tanpa duplikasi, status terminal, kegagalan sebelum transport hingga `failed`, retry SMTP yang dapat duplikat setelah transport acceptance, perubahan email/status/preferensi sebelum worker, negative scope lintas unit, serta keberlanjutan Database Notification.

## Risiko tersisa dan batas verifikasi

- **WARNING — at-least-once:** duplikasi masih mungkin pada jendela crash setelah SMTP menerima pesan. Tidak ada provider idempotency key yang dikonfigurasi atau dibuktikan.
- **NOT TESTED — SMTP nyata:** test memakai fake/failure injection; keberhasilan koneksi dan delivery provider produksi tidak dibuktikan.
- **NOT TESTED — beberapa proses worker sungguhan:** lock database diuji dari dua objek lock dalam satu test proses, bukan stress test proses/host terpisah.
- **NOT TESTED — deployment scheduler/worker:** command recovery lulus di test aplikasi; keberlangsungan scheduler dan worker production serta konfigurasi deployment perlu diverifikasi pada lingkungan operasional.
- **WARNING — schema deployment:** migration baru bersifat aditif. Deployment perlu menjalankan migration sebelum kode baru mengandalkan kolom tracking; tidak dilakukan rollback karena berisiko menghapus data yang telah dipakai.

## Kelayakan Tahap 2B

**Layak sebagai dasar untuk ditinjau sebelum Tahap 2B**, dengan pemahaman bahwa pengiriman SMTP adalah *at-least-once*. Checkpoint ini selesai dan pekerjaan berhenti di sini; integrasi Borrowing, Maintenance, dan scheduler reminder belum dimulai.
