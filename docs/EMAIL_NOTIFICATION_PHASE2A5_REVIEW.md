# Review Independen Email Notification Phase 2A.5

Tanggal review: 14 Desember 2026  
Workspace: `C:\Projects\sinadas`  
Branch: `feat/role-email-notifications`  
Mode: **read-only**, kecuali pembuatan laporan review ini.

## 1. Ringkasan keputusan

Keputusan: **WARNING — layak bersyarat sebelum Tahap 2B**.

Audit mengonfirmasi bahwa pada konfigurasi test lokal yang digunakan, delivery log dan database queue memakai koneksi PostgreSQL default yang sama. Push job dilakukan di transaksi yang memuat insert log; rollback membatalkan keduanya. Jalur recovery terdaftar, dijadwalkan setiap lima menit, membatasi percobaan, memeriksa keberadaan row job sebelum requeue, dan tidak mengirim ulang log yang pernah mulai diproses tetapi kehilangan job.

Perubahan alamat email dan reset verifikasi dilakukan dalam satu `save()`. Lock database, pemeriksaan ulang kelayakan penerima, deduplikasi, retry, serta semantik *at-least-once* didukung oleh kode dan test. Test terarah pada review ini lulus: **29 test, 107 assertion**.

Tidak ditemukan temuan Critical atau High. Ada dua temuan Medium yang perlu dibereskan atau diterima secara eksplisit sebelum perluasan pengiriman: callback terminal `failed()` menghapus petunjuk bahwa hasil transport mungkin ambigu; dan belum ada bukti konfigurasi worker email berkelanjutan pada deployment, sementara dokumen deployment masih menyatakan queue worker tidak diperlukan untuk sistem notifikasi yang berjalan. Temuan ini tidak membatalkan bukti transaksi lokal, tetapi menyisakan risiko operasional dan audit status.

## 2. Ruang lingkup dan metode

Dibaca langsung: `AGENTS.md`, `PHASE2A5_REVIEW_SPEC.md`, `PHASE2A5_HARDENING_SPEC.md`, `EMAIL_NOTIFICATION_SPEC.md`, `docs/EMAIL_NOTIFICATION_PHASE2A5_HARDENING.md`, `docs/EMAIL_NOTIFICATION_PHASE2A_REVIEW.md`, `docs/EMAIL_NOTIFICATION_AUDIT.md`, source dispatcher/enqueuer/job/recovery/controller/model, migration, konfigurasi queue/cache/email, route/scheduler/bootstrap, dokumentasi deployment, seluruh sembilan file test di `tests/Feature/EmailNotifications/`, tracked diff, dan `git status --short`.

Tidak membaca `.env`; tidak menjalankan migration/rollback, tidak mengubah source/config/database, tidak mengirim email, dan tidak menjalankan full suite pada review ini. Test terarah dijalankan dengan env dari `phpunit.xml`, lalu `APP_ENV=testing`, `DB_CONNECTION=pgsql`, `DB_HOST=127.0.0.1`, `DB_PORT=5432`, dan `DB_DATABASE=sinadas_testing` dipaksa secara eksplisit. Username/password tidak dicetak.

## 3. Daftar file yang diperiksa

**Core dan konfigurasi:**

- `app/Services/EmailJobEnqueuer.php`
- `app/Services/RoleEmailDispatcher.php`
- `app/Models/EmailNotificationLog.php`
- `app/Models/User.php`
- `app/Jobs/SendSinadasEmail.php`
- `app/Console/Commands/RecoverEmailNotificationQueue.php`
- `app/Http/Controllers/UserController.php`
- `app/Http/Controllers/ProfileEmailNotificationController.php`
- `database/migrations/2026_12_14_000003_add_email_queue_tracking_to_notification_logs.php`
- `database/migrations/2026_12_14_000002_create_email_notification_logs_table.php`
- `config/queue.php`, `config/cache.php`, `config/email_notifications.php`, `config/mail.php`, `phpunit.xml`
- `routes/console.php`, `routes/web.php`, `bootstrap/app.php`
- Laravel `DatabaseQueue`, `Queue`, `Queueable`, dan `Worker` source pada `vendor/laravel/framework` untuk memeriksa perilaku push, before-commit, dan timeout.
- `docs/DEPLOYMENT_AND_SOP.md`, `composer.json`

**Seluruh test email:**

- `tests/Feature/EmailNotifications/AssetRequestEmailTest.php`
- `tests/Feature/EmailNotifications/EmailDeepLinkTest.php`
- `tests/Feature/EmailNotifications/EmailDeliveryLogTest.php`
- `tests/Feature/EmailNotifications/EmailPreferenceTest.php`
- `tests/Feature/EmailNotifications/EmailQueueTest.php`
- `tests/Feature/EmailNotifications/EmailRecipientResolverTest.php`
- `tests/Feature/EmailNotifications/EmailSecurityTest.php`
- `tests/Feature/EmailNotifications/EmailVerificationTest.php`
- `tests/Feature/EmailNotifications/EmailWorkerConcurrencyTest.php`

## 4. Audit A — Transaksi dan database queue

**Status: PASS untuk koneksi test lokal; WARNING untuk konfigurasi runtime di luar test yang tidak diketahui.**

- `EmailNotificationLog` tidak menetapkan koneksi model khusus; Eloquent dan `DB::transaction()` menggunakan koneksi default.
- `config/queue.php` mendefinisikan database queue dengan `connection => env('DB_QUEUE_CONNECTION')`. Bila nilainya `null`, `EmailJobEnqueuer` menggantinya dengan `DB::getDefaultConnection()`. Pada konfigurasi test, default adalah `pgsql`; test `database_log_and_job_are_written_in_the_same_transaction` secara eksplisit menetapkan queue connection `null` dan memakai tabel `jobs` di database test.
- Untuk kondisi yang terdeteksi sama, `RoleEmailDispatcher` membungkus insert delivery log dan pemanggilan enqueuer dalam `DB::transaction()`. Enqueuer memanggil `Queue::connection(...)->push()` secara langsung di dalam transaksi itu, lalu menyimpan job ID yang dikembalikan. Laravel `DatabaseQueue` menulis melalui connection queue yang sama. Job memakai `beforeCommit()`, yang menonaktifkan defer `afterCommit` Laravel; queue row karena itu masuk sebagai bagian dari transaksi aktif dan belum terlihat bagi koneksi worker lain sebelum commit.
- Test membuktikan row job dan ID log setelah enqueue, serta bahwa rollback transaksi bisnis menghilangkan asset request, log, dan row job. Pengujian tidak menjalankan worker pada koneksi/proses kedua untuk mengamati invisibilitas sebelum commit; klaim visibilitas sebelum commit disimpulkan dari transaksi PostgreSQL dan source Laravel, bukan hasil stress test.
- Jika insert database queue gagal atau tidak mengembalikan ID, exception membatalkan transaksi yang sama. Dispatcher kemudian menyisipkan marker `enqueue_pending` dengan `insertOrIgnore`, tanpa menggandakan log berkat unique `dedupe_key`. Test mengarahkan queue ke tabel yang tidak tersedia, kemudian memulihkan konfigurasi dan membuktikan recovery membuat satu queue row.
- Jika ada transaksi bisnis luar, rollback menghapus data bisnis, delivery log, dan queue row. Job tidak dikirim melalui mail transport pada jalur enqueue.
- Konfigurasi `DB_QUEUE_CONNECTION` runtime/deployment aktual tidak dapat dipastikan tanpa environment produksi; `.env` tidak dibaca. Jaminan atomik lintas koneksi tidak berlaku bila konfigurasi deployment menunjuk queue database yang berbeda. Kode mengalihkan driver/koneksi berbeda ke callback setelah commit, bukan mengklaim transaksi lintas database.

## 5. Audit B — Recovery antrean

**Status: PASS untuk mekanisme kode dan pendaftaran jadwal; WARNING untuk operasi scheduler aktif serta variasi queue eksternal.**

- `php artisan list --raw` menampilkan `email-notifications:recover-queue`.
- `bootstrap/app.php` memuat `routes/console.php`; `php artisan schedule:list` menampilkan recovery `*/5 * * * *`. Ini membuktikan jadwal Laravel termuat, bukan bahwa cron/Task Scheduler production benar-benar menjalankannya.
- `Schedule::withoutOverlapping()` bergantung pada scheduler mutex cache Laravel. Runtime config default cache di source adalah `database`; nilai environment production dan shared cache antar-host tidak diverifikasi. Recovery command sendiri secara eksplisit memakai `Cache::store('database')->lock(...)` selama 120 detik, kemudian row lock `lockForUpdate()` di dalam transaksi.
- Ambang stale adalah 5 menit; batch maksimum 100. Pada database queue, recovery hanya menganggap log `queued` yang stale. Bila queue row dengan `queue_job_id` masih ada, recovery tidak mengantrekan ulang, termasuk row yang reserved/aktif. Implementasi tidak membedakan secara eksplisit row yang pending dari row yang reserved; keduanya diperlakukan sebagai “job masih ada, jangan requeue”. Dengan timeout 60 detik dan `retry_after=90`, ambang 5 menit tidak mengganggu retry queue normal ketika row tetap ada.
- Bila job row hilang dan `attempts > 0`, record menjadi `failed/delivery_outcome_unknown`, tanpa requeue buta. Bila belum pernah mulai, recovery menghormati `enqueue_attempts` dan batas tiga percobaan. Status `sent`, `failed`, `skipped` tidak masuk query awal recovery.
- `attempts` adalah usaha worker/pengiriman; `enqueue_attempts` adalah usaha memasukkan ulang queue. Pemeriksaan stale memakai queue row, `queue_job_id`, `queue_connection`, kedua counter, serta marker error. Legacy row tanpa ID dicari dengan payload JSON yang di-decode (tidak di-unserialize).
- Test mencakup enqueue failure/recovery sekali, job legacy direkonsiliasi tanpa menambah row, terminal states, stale record dengan usaha delivery yang ambigu, duplicate dispatcher, dan rollback.
- **Batas idempotensi:** untuk driver non-database, recovery hanya dapat menggunakan marker log. Jika proses berhenti sesudah external queue menerima job tetapi sebelum ID tersimpan, recovery dapat mengirim job duplikat. Job lock dan status log membatasi pengiriman paralel/berulang, tetapi tidak menjamin exactly-once setelah penerimaan SMTP.

## 6. Audit C — Keamanan dan semantik retry SMTP

**Status: WARNING.**

- Unique index pada `dedupe_key` dan `insertOrIgnore` mencegah log kedua untuk pasangan event/penerima yang sama. Test menguji unique constraint, repeated dispatch, dan duplicate job setelah status `sent`.
- `SendSinadasEmail` mengunci `email-notification-send:{logId}` memakai database cache lock selama 120 detik. Test memakai dua lock object dalam proses yang sama dan membuktikan lock kedua gagal saat lock pertama aktif, lalu berhasil setelah dilepas. Ini bukan uji dua worker/proses bersamaan.
- Sebelum transport, job memuat ulang user dan memastikan email cocok dengan snapshot, status/preferensi/email terverifikasi masih layak melalui `wantsEmailNotification()`, serta policy/Gate masih mengizinkan akses ke `AssetRequest`. Test mencakup email berubah, akun `Nonaktif`, belum verified, toggle global/kategori mati, email invalid, dan perubahan unit/akses.
- Exception dari jalur `deliver()`/`markSent()` mencatat kode generik `transport_error` dan nama kelas exception, lalu dilempar ulang agar Laravel dapat retry. Pesan exception, token, credential, dan isi pribadi tidak disimpan pada kolom error.
- **Temuan Medium:** `failed()` selalu mengganti error code dengan `delivery_failed`. Setelah retry habis, informasi `transport_error` yang mungkin timbul setelah SMTP menerima pesan hilang. Test crash setelah penerimaan hanya memanggil ulang job untuk menunjukkan duplikasi; test permanen gagal hanya menguji kegagalan sebelum penerimaan dan memanggil `failed()` secara langsung. Belum ada test bahwa status terminal mempertahankan penanda hasil transport ambigu. Dampak: Admin dapat mengartikan `failed` sebagai tidak terkirim, padahal transport mungkin sudah menerima salah satu percobaan. Rekomendasi: bedakan failure-before-acceptance dari outcome-unknown dan pertahankan marker ambigu dalam callback akhir.
- `sent` hanya ditulis setelah `Mail::send()` selesai, sehingga bermakna transport menerima pesan, bukan inbox menerima atau pengguna membacanya. SMTP nyata tidak diuji. Semantik *at-least-once* dan risiko duplikat dinyatakan benar di laporan hardening serta `EMAIL_NOTIFICATION_SPEC.md`.

## 7. Audit D — Perubahan alamat email

**Status: PASS.**

- `UserController::update()` menangkap alamat lama, memvalidasi data, `fill()` model, mengatur `email_verified_at = null` hanya saat alamat berubah, lalu memanggil satu `$user->save()`.
- Test memastikan alamat berubah mereset timestamp, signed URL lama menghasilkan forbidden, email tak berubah mempertahankan timestamp, dan akun yang belum terverifikasi tetap bisa login dengan username/password.
- Route verifikasi memakai middleware `signed` dan throttle. URL berisi user ID serta SHA-1 email saat dibentuk; controller membandingkan hash terhadap email saat ini dengan `hash_equals()`. Tidak ada login otomatis pada handler verifikasi.
- `SendSinadasEmail` menolak penerima yang belum verified melalui helper `wantsEmailNotification()` sebelum mengirim email operasional. Test eligibility worker membuktikan penolakan.
- Tidak ditemukan perubahan mekanisme username/password atau aktivasi `MustVerifyEmail` pada perubahan yang diperiksa.

## 8. Audit E — Timeout, retry, dan deployment

**Status: PASS untuk nilai source/test; NOT TESTED untuk worker dan scheduler production.**

- Job memiliki `tries=3`, `backoff=[30,120,300]`, `timeout=60`; database queue source menetapkan `retry_after=90`. Test membuktikan timeout job lebih kecil dari retry-after.
- Source Laravel Worker memilih timeout per job ketika job memberi nilai timeout; queue database menggunakan `retry_after` untuk reservation. Waktu proses nyata dan ketersediaan mekanisme alarm worker pada host tidak diuji.
- `withoutOverlapping()` dan internal lock mencegah sebagian overlap, tetapi tidak menggantikan kebutuhan menjalankan queue worker dan scheduler secara persisten.
- `schedule:list` hanya membuktikan jadwal dimuat. Dokumen `docs/DEPLOYMENT_AND_SOP.md` mendokumentasikan scheduler Linux/Windows, tetapi menyebut queue worker belum diperlukan untuk notifikasi yang ada. Pernyataan itu mendahului email queue Tahap 2A dan perlu direvisi sebelum fitur email diaktifkan. `composer.json` hanya menunjukkan `queue:listen --tries=1` dalam skrip development; tidak ditemukan bukti service worker production.
- Karena email hanya dikirim melalui queue, tidak adanya worker operasional akan menahan pekerjaan dalam queue. **Rekomendasi medium:** sebelum integrasi berikutnya/aktivasi production, tetapkan proses worker berkelanjutan, opsi timeout/tries/backoff yang sesuai, restart saat deploy, pemantauan queue/failed jobs, serta scheduler runner. Keberadaan proses itu **NOT TESTED**.

## 9. Audit F — Kualitas test

**Status: PASS untuk suite satu proses dan integrasi database lokal; NOT TESTED untuk multi-process dan SMTP nyata.**

- `php artisan test tests/Feature/EmailNotifications` pada review ini: **29 passed, 107 assertions**, durasi 5,45 detik.
- Transaction/database integration: test memakai PostgreSQL `sinadas_testing` dengan transaksi test. Ada bukti queue/log roll back bersama, enqueue tabel gagal dan recovery, serta dedupe DB. Test rollback memastikan tidak ada database notification dari mail transport, namun tidak menjalankan worker proses kedua.
- Failure injection memakai `Mail::fake()` dan subclass job untuk failure sebelum transport serta sesudah transport acceptance. Ini memvalidasi state logic yang dikendalikan test, bukan hasil SMTP provider.
- Database Notification regression membuat notifikasi Laravel nyata ke tabel `notifications`, memicu kegagalan job email simulasi, lalu memastikan row Database Notification masih ada. Test ini membuktikan persistensi notification yang sudah dibuat, tetapi bukan bahwa setiap transisi `AssetRequest` menghasilkan Database Notification dan email dalam transaksi bisnis yang sama.
- Lock concurrency hanya dua lock object dalam satu proses. Multi-process stress/concurrency test: **NOT TESTED**.
- SMTP transport nyata, bounce/delivery confirmation, serta provider idempotency: **NOT TESTED**.
- Full suite tidak dijalankan ulang pada review independen; angka full suite di laporan hardening adalah klaim terdahulu, bukan bukti eksekusi review ini.

## 10. Audit G — Migration dan kompatibilitas

**Status: PASS untuk struktur aditif; WARNING untuk sequencing deployment dan rollback manual.**

- Migration `2026_12_14_000003_add_email_queue_tracking_to_notification_logs.php` menambah `queue_connection` nullable string(100), `queue_job_id` nullable string(191), `enqueue_attempts` unsigned small integer default 0, dan index `(status, error_code, updated_at)`.
- Tidak mengubah foreign key, data lama, atau nilai status. Existing log menerima `enqueue_attempts=0` dan kolom identitas queue nullable.
- `down()` drop index dan tiga kolom tanpa pemeriksaan keberadaan. Ini normal untuk migration yang diasumsikan berjalan sekali pada schema yang sesuai, tetapi tidak tahan terhadap perubahan manual/drift; rollback pada schema yang kolom/index-nya sudah dihapus manual dapat gagal. Migration tidak dijalankan atau di-rollback pada review ini.
- Legacy job yang sudah ada tanpa `queue_job_id` dapat dicocokkan via isi JSON payload dan kemudian ID disimpan; ada test yang membuktikan row tidak diduplikasi.
- Kode dispatcher baru mengirim atribut tracking queue. Karena itu migration perlu berjalan sebelum kode baru menerima traffic; deployment kode lebih dahulu pada database tanpa kolom akan membuat insert log gagal. Rekomendasi: urutkan deploy migration aditif sebelum rilis kode dan jangan rollback schema ketika versi baru masih aktif.
- Klaim migration telah diterapkan ke `sinadas_testing` berasal dari laporan hardening sebelumnya. Status migration database tidak diperiksa ulang pada review ini untuk menjaga ruang lingkup tanpa operasi schema.

## 11. Audit H — Git dan scope

**Status: WARNING — working tree berisi perubahan lintas tahap yang asal per file tidak seluruhnya dapat dibuktikan dari Git.**

- Branch aktual: `feat/role-email-notifications`.
- `git status --short` menunjukkan perubahan tracked pada `AssetRequestController.php`, `UserController.php`, `User.php`, `layouts/app.blade.php`, `routes/console.php`, dan `routes/web.php`; serta banyak file untracked termasuk seluruh implementasi email, tiga migration email, dokumen spesifikasi/audit, view, dan test.
- Karena sebagian besar implementasi dan dokumen merupakan file untracked, Git tidak menyediakan baseline commit untuk menentukan kapan setiap file dibuat. Pengelompokan “Tahap 2A” versus “Tahap 2A.5” pada laporan hardening tidak dapat diverifikasi independen hanya dari status Git; laporan sebelumnya dan isi aktual memberi konteks, bukan bukti provenance.
- Diff tracked yang dibaca menunjukkan `UserController` reset verifikasi atomik, `routes/console.php` recovery terjadwal, dan route/profile email. `AssetRequestController` berisi integrasi pilot Tahap 2A yang menjadi konteks, bukan integrasi Borrowing/Maintenance/reminder email baru pada review ini.
- Tidak terlihat perubahan pada controller Borrowing/Maintenance, command reminder, role, permission, atau policy pada status yang dibaca. Tidak ada commit/merge/push atau penghapusan file.
- Hanya laporan review ini dibuat pada tahap read-only.

## 12. Temuan berdasarkan severity

### Critical

- Tidak ditemukan.

### High

- Tidak ditemukan.

### Medium

1. **Outcome ambigu hilang dari delivery log setelah retry habis.** Bukti: `SendSinadasEmail::handle()` menyimpan `transport_error`, sedangkan `failed()` selalu menimpa dengan `delivery_failed`; test terminal gagal hanya failure sebelum acceptance. Dampak: log tidak membedakan kegagalan pasti sebelum penerimaan dari kemungkinan SMTP sudah menerima pesan. Rekomendasi: pertahankan status/error outcome-unknown sampai pemeriksaan operator; tambahkan test retry-habis setelah acceptance simulasi.
2. **Worker email belum memiliki bukti konfigurasi deployment.** Bukti: email menggunakan queue; deployment runbook menjelaskan scheduler tetapi masih menyebut worker tidak dibutuhkan, dan hanya skrip development menunjukkan `queue:listen`. Dampak: queue dapat menumpuk dan email tidak diproses bila worker tidak aktif; scheduler recovery sendiri tidak mengirim pesan tanpa worker. Rekomendasi: verifikasi/konfigurasikan worker persisten dan update runbook sebelum aktivasi operasional atau perluasan email.

### Low

1. **Migration `down()` mengasumsikan kolom/index masih ada.** Dampak: rollback dapat gagal jika schema drift atau kolom dihapus manual; bukan masalah pada jalur deploy normal yang menjalankan migration tepat sekali. Rekomendasi: gunakan disiplin migrasi terkontrol; hindari rollback otomatis pada database shared.
2. **Recovery tidak membedakan row queue pending dengan reserved.** Keduanya dianggap ada dan tidak di-requeue. Ini menghindari duplikasi, tetapi log recovery tidak memberikan diagnosis apakah worker sedang memegang row atau antrean menunggu. Rekomendasi: bila dibutuhkan operasional, tambahkan observabilitas reserved/available tanpa mengubah keputusan requeue yang aman.

## 13. Keterbatasan pengujian

- Test terarah dijalankan di PostgreSQL lokal `127.0.0.1:5432 / sinadas_testing`, tanpa migration pada review. **PASS — 29 test, 107 assertion.**
- Full suite tidak dijalankan ulang; angka 309 test/1.663 assertion hanya berasal dari laporan hardening sebelumnya.
- **NOT TESTED:** worker multi-proses/multi-host, queue driver eksternal, SMTP nyata, email bounce/delivery confirmation, konfigurasi service production, scheduler host aktif, dan upgrade database deployment non-test.
- Tidak membaca `.env`; konfigurasi environment production dan queue connection aktif production tidak diketahui.

## 14. Keputusan kelayakan Tahap 2B

**Layak bersyarat**, bukan persetujuan operasional penuh. Bukti lokal memenuhi atomicity database queue, rollback, deduplikasi, recovery tidak mengirim ulang outcome ambigu secara buta, reset verifikasi, lock, dan Database Notification regression. Tidak ada temuan Critical/High.

Sebelum mengandalkan email saat Tahap 2B atau mengaktifkannya di production, dua temuan Medium perlu ditutup atau diterima secara eksplisit: (1) pertahankan indikator outcome SMTP ambigu pada kegagalan final, dan (2) buktikan/konfigurasikan worker email berkelanjutan serta sesuaikan deployment runbook. Review berhenti di sini; tidak ada implementasi Tahap 2B atau perbaikan source yang dilakukan.
