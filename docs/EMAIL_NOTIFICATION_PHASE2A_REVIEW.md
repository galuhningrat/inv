# Review Implementasi Notifikasi Email — Phase 2A

Tanggal review: 14 Desember 2026  
Workspace: `C:\Projects\sinadas`  
Branch: `feat/role-email-notifications`  
Ruang lingkup: pemeriksaan read-only implementasi Tahap 2A, validasi regresi, dan laporan temuan. Tidak ada integrasi email Borrowing, Maintenance, atau scheduler reminder pada review ini.

## Ringkasan keputusan

Status keseluruhan: **WARNING — layak bersyarat untuk ditinjau sebelum Tahap 2B**.

Tidak ditemukan temuan Critical atau High dari pembacaan kode yang dilakukan. Dua kendala reliabilitas berstatus Medium perlu ditangani pada awal pekerjaan lanjutan: pencatatan delivery log dan enqueue belum atomik, serta pengiriman SMTP tidak dapat menjamin exactly-once bila proses berhenti setelah server menerima pesan tetapi sebelum status `sent` tersimpan. Ada pula jendela dua penyimpanan ketika Admin mengganti email dan reset verifikasi. Test suite lulus, tetapi beberapa jaminan yang penting untuk membuktikan transaksi, concurrency, dan negative authorization belum diuji langsung.

## Status per bagian spesifikasi review

| Bagian | Status | Hasil |
|---|---|---|
| 1. Konteks dan keadaan Git | PASS | Spesifikasi, `AGENTS.md`, dan workspace aktual dibaca. Perubahan Tahap 2A terlihat pada working tree; tidak ada commit/merge/push yang dibuat oleh review. Berkas spesifikasi/audit yang sudah untracked tetap ada. |
| 2. Tujuan review dan batas cakupan | PASS | Review dibatasi pada implementasi email Tahap 2A dan regresinya. Borrowing, Maintenance, scheduler email, autentikasi, role, permission, dan SMTP produksi tidak diimplementasikan atau diubah. |
| 3. Audit file aktual | PASS | Diff tracked dibaca langsung; source, migration, route, template, dan delapan test baru dibaca dari isi file aktual, termasuk file yang untracked dan karenanya tidak tampil pada `git diff` biasa. |
| 4. Database dan migration | PASS | Migration menambahkan dua kolom aditif, tanpa kolom email baru; default global `false`, preference JSON nullable, log mempunyai FK nullable `nullOnDelete`, snapshot email, index, dan unique dedupe key. Tidak ada migration dijalankan selama review. Catatan risiko race migration/manual schema ada pada temuan Low. |
| 5. Email verification | PASS | Route publik dilindungi `signed` dan throttle, URL berisi ID user dan SHA-1 email saat ini, kedaluwarsa dikonfigurasi, handler tidak login otomatis, dan tidak ada `MustVerifyEmail`. Perubahan alamat Admin mereset timestamp. Test menguji signed valid, expired/tampered hash, guest tetap guest, serta reset timestamp; pengujian URL lama setelah email berubah dan login aktif tanpa verifikasi tidak ada secara eksplisit (**NOT TESTED**). |
| 6. Queue dan transaction safety | WARNING | Pemanggil workflow memanggil dispatcher setelah transaksi selesai dan job memakai `afterCommit()`. Job memeriksa ulang akun, alamat, preferensi, dan akses. Log/queue bukan satu transaksi atomik; kegagalan proses di sela insert log dan dispatch dapat meninggalkan baris `queued` tanpa job. Timeout job `90` detik sama dengan `retry_after` database `90` detik. Lihat temuan Medium. Rollback, retry SMTP, dan perubahan eligibility sebelum job tidak diuji langsung (**NOT TESTED**). |
| 7. Resolver penerima dan RBAC | WARNING | Role diambil dari `config/permissions.php`, status harus `Aktif`, helper memeriksa email valid/terverifikasi dan preferensi, dan `Gate` memeriksa akses modul serta Policy `view`. Link tindakan menuju route detail yang sudah ada. Test positif hanya membuktikan PJ Pengadaan serta akun nonaktif; cross-unit denial, role tanpa permission, email invalid/unverified, preferensi mati, serta penerima ganda lintas relasi belum diuji menyeluruh (**NOT TESTED**). |
| 8. Deduplikasi dan concurrency | WARNING | `insertOrIgnore` bersama unique index SHA-256 dedupe key memberi perlindungan atomik terhadap pencatatan ganda pada event/penerima yang sama. Pengiriman SMTP exactly-once tidak dijamin bila worker berhenti setelah transport menerima pesan sebelum log berubah menjadi `sent`; retry berpotensi mengirim ulang. Tidak ada stress/concurrency test dua dispatcher atau worker (**NOT TESTED**). |
| 9. Delivery log dan privasi | PASS | Status `queued`, `sent`, `failed`, `skipped` tersedia; metadata berupa ringkasan allowlist dan detail Pengajuan minimal, bukan objek Eloquent atau isi lengkap email. Tidak ada token verifikasi atau credential dalam delivery log. `sent` berarti transport menerima pesan, bukan bukti pesan sampai ke inbox. Tidak ditemukan route/UI untuk membaca log. Masa retensi snapshot email dan log belum ditetapkan (**NOT TESTED**). |
| 10. Pilot AssetRequest | WARNING | Pemicu terpasang untuk pengajuan baru, verifikasi, reject/deferred item, persetujuan agregat penuh, dan pencairan; pemicu memakai ID decision event untuk dedupe dan tidak menyertakan nominal. Tidak ada pemicu email penerimaan. Test baru memanggil dispatcher secara langsung, bukan memvalidasi semua endpoint controller, rollback, persetujuan parsial, serta jumlah email dari transaksi multi-item (**NOT TESTED**). |
| 11. Kualitas test | WARNING | Delapan file modular tersedia dan suite penuh lulus. Ada test helper preference, signed link, resolver, link detail, job/mail fake, dedupe unique constraint, dan pilot dispatcher. Belum ada assertion regresi eksplisit bahwa Database Notification lama tetap tersimpan, `Queue::fake()` assertion pada dispatch, rollback email, test retry/failure, concurrent dedupe, atau pemeriksaan isi mailable terhadap data sensitif. |
| 12. Hasil review | PASS | Laporan ini memuat status per bagian, bukti, severity, rekomendasi, dan keputusan kelanjutan. |
| 13. Verifikasi | PASS | `php artisan test` lulus pada `127.0.0.1 / sinadas_testing`; `php artisan view:clear` berhasil; `git diff --check` bersih. Tidak ada migration, SMTP nyata, atau `.env` yang dibaca. |
| 14. Batas pekerjaan | PASS | Perubahan review hanya dokumen ini. Tidak ada implementasi Borrowing, Maintenance, reminder email, autentikasi, role/permission, deployment, atau operasi Git destruktif. |

## File yang diperiksa

Diff tracked:

- `app/Http/Controllers/AssetRequestController.php`
- `app/Http/Controllers/UserController.php`
- `app/Models/User.php`
- `resources/views/layouts/app.blade.php`
- `routes/web.php`

File baru/aktual yang diperiksa:

- `app/Models/EmailNotificationLog.php`
- `app/Jobs/SendSinadasEmail.php`
- `app/Mail/SinadasActionMail.php`
- `app/Services/RoleEmailDispatcher.php`
- `app/Http/Controllers/ProfileEmailNotificationController.php`
- `config/email_notifications.php`
- `database/migrations/2026_12_14_000001_add_email_notification_preferences_to_users.php`
- `database/migrations/2026_12_14_000002_create_email_notification_logs_table.php`
- `resources/views/profile/notifications.blade.php`
- `resources/views/emails/sinadas-action.blade.php`
- `resources/views/emails/sinadas-action-text.blade.php`
- `resources/views/emails/verify-notification-email.blade.php`
- `resources/views/emails/verify-notification-email-text.blade.php`
- `resources/views/email-notifications/verified.blade.php`
- `tests/Feature/EmailNotifications/EmailPreferenceTest.php`
- `tests/Feature/EmailNotifications/EmailVerificationTest.php`
- `tests/Feature/EmailNotifications/EmailRecipientResolverTest.php`
- `tests/Feature/EmailNotifications/AssetRequestEmailTest.php`
- `tests/Feature/EmailNotifications/EmailQueueTest.php`
- `tests/Feature/EmailNotifications/EmailDeliveryLogTest.php`
- `tests/Feature/EmailNotifications/EmailDeepLinkTest.php`
- `tests/Feature/EmailNotifications/EmailSecurityTest.php`

File terkait yang turut diperiksa: `config/permissions.php`, `app/Policies/AssetRequestPolicy.php`, `app/Providers/AppServiceProvider.php`, `config/mail.php`, `config/queue.php`, dan `phpunit.xml` (nama env saja; nilai credential tidak ditampilkan). `.env` tidak dibaca.

## Rincian migration dan model

Migration pengguna memeriksa keberadaan kolom sebelum menambah `email_notifications_enabled` (boolean default `false`) dan `email_notification_preferences` (JSON nullable). Baseline pengguna telah memiliki `email` dan `email_verified_at`; implementasi tidak menambah kolom `email` dan tidak mengubah login.

Migration log membuat unique index `dedupe_key`, FK `user_id` nullable dengan `nullOnDelete`, snapshot `recipient_email`, tipe/status event, attempts, error ringkas, metadata JSON, action URL, dan timestamp antrean/pengiriman/kegagalan. Index kategori/status dan reference mendukung pemfilteran. Model memberi cast metadata dan timestamp. Foreign key membiarkan jejak delivery tetap ada saat pengguna dihapus; penerima lama tetap merupakan data pribadi dan memerlukan kebijakan retensi.

Migration belum dijalankan ulang dalam review karena spesifikasi melarangnya tanpa migration baru yang disetujui. Hasil migration Tahap 2A sebelumnya bukan pengganti verifikasi skema tambahan pada review ini.

## Rincian verifikasi dan queue

`email-notifications.verify` bersifat publik dan memakai middleware `signed` serta `throttle:10,1`; pengiriman ulang memakai auth dan `throttle:5,1`. Signed URL dibentuk memakai URL generator yang di-root ke `config('app.url')` oleh `AppServiceProvider`, sehingga bukan dari Host request mentah. Hash email saat ini diverifikasi lagi oleh controller. Transport `log` menahan pengiriman verifikasi, sehingga token signed tidak ditulis ke mail log. Verifikasi tidak membuat sesi dan `User` tidak menerapkan `MustVerifyEmail`.

Job memakai 3 percobaan, backoff `[30, 120, 300]`, lock cache database per log, dan memuat ulang user/log sebelum mengirim. `wantsEmailNotification()` memeriksa status, format email, timestamp verifikasi, toggle global, kategori, dan default kategori. Perubahan alamat atau preferensi setelah enqueue menyebabkan job skip.

Dispatcher baru dipanggil setelah transaksi Pengajuan berhasil commit, dan queued job meminta `afterCommit()` walau `after_commit=false` pada koneksi global database. Ini menghindari dispatch sebelum commit bisnis, tetapi insert delivery log dan insert job masih merupakan operasi terpisah. Gangguan proses di antaranya dapat meninggalkan log queued tanpa pekerjaan. Batas `timeout=90` dan database `retry_after=90` berimpit; konfigurasi worker sebaiknya memberi jarak aman.

## Rincian resolver, deduplikasi, dan privasi

Resolver menggunakan daftar role dan permission modul aktual, kemudian mengecek Policy `view` untuk record Pengajuan. Penerima operasional difilter berdasarkan status aktif, validitas email, verifikasi, dan preferensi. Pemohon ditargetkan melalui relasi `requester`; job masih menguji `access-module` dan Policy `view` sebelum pengiriman. Penerima deduplicated berdasarkan ID user. Scope yang diberikan `viewAll` tetap mengikuti kebijakan aplikasi yang sudah ada.

Dedupe key mencakup event, request, transition, dan user. Unique DB constraint bersama `insertOrIgnore` adalah jaminan atomik untuk pembuatan log. Lock job mengurangi pemrosesan bersamaan untuk log yang sama. SMTP tidak mempunyai kunci idempotensi lintas transport, sehingga crash sesudah server menerima email tetapi sebelum update `sent` masih dapat menghasilkan pengiriman ulang saat retry.

Email action berisi nomor pengajuan, jenis, unit, ringkasan, dan link detail. Nilai di-escape Blade; tidak ada harga, serial, product key, file privat, atau credential dalam metadata yang dibentuk dispatcher. Link memakai named route `requests.show`; URL root dikunci ke `app.url`. Log menyimpan snapshot alamat penerima dan URL tindakan. Tidak ditemukan endpoint pembacaan log, tetapi tidak ada kebijakan retensi/anonimisasi yang tercatat.

## Rincian pilot dan regresi notifikasi

Pemicu terlihat sesudah commit pada `store`, `storeService`, `verify`, `approve`, `reject`, `disburseFund`, `approveItem`, dan `approveServiceItem`. Verifikasi diarahkan ke Rektor; persetujuan hanya mengirim ke Keuangan setelah semua item selesai dan status agregat `Disetujui`; reject/deferred item mengirim ke pemohon; pencairan mengirim ke PJ Pengadaan/Sarpras. Bulk reject memakai satu event header, sedangkan keputusan individual mempunyai event item. Email tidak menambahkan database notification baru.

Kode lama `NotificationInboxController`, notification classes, `NotificationDeduplicator`, dan reminder commands tidak diubah. Suite yang dijalankan mencakup test lama untuk inbox/reminder, tetapi belum ada test baru yang assert notifikasi database tetap dibuat pada setiap transisi Pengajuan yang diberi email.

## Temuan dan severity

### Critical

- Tidak ditemukan.

### High

- Tidak ditemukan.

### Medium

1. **Enqueue tidak atomik dengan delivery log** — `RoleEmailDispatcher::queueForRecipient()` menyimpan log lalu dispatch job dalam langkah terpisah. Jika proses mati sesudah insert log sebelum enqueue, baris akan tetap `queued` tanpa job dan tidak ada sweeper/recovery yang ditemukan. Dampak: notifikasi dapat hilang diam-diam. Rekomendasi: transactional outbox atau mekanisme recovery idempotent; uji crash/failure di antara dua operasi.
2. **Retry SMTP berpotensi mengirim duplikat** — job dapat diulang jika transport menerima pesan tetapi proses mati sebelum log berstatus `sent`. Unique dedupe key mencegah log/job kedua, tetapi tidak dapat meng-idempotent-kan SMTP yang sudah menerima pesan. Dampak: penerima bisa mendapat email duplikat. Rekomendasi: dokumentasikan jaminan at-least-once, ukur dan minimalkan jendela ini, gunakan provider idempotency bila tersedia, dan tambah failure-injection test.
3. **Reset verifikasi email memakai dua penyimpanan** — `UserController::update()` menyimpan alamat baru lewat `$user->update()` lalu menyimpan `email_verified_at=null` lewat query kedua. Jika proses terhenti di antaranya, alamat berubah sementara timestamp lama masih verified. Dampak: ada jendela kecil yang memungkinkan email operasional ditujukan ke alamat baru yang belum dikonfirmasi. Rekomendasi: satukan kedua perubahan pada satu update atomik dan uji alamat lama/link lama.

### Low

1. **`timeout` sama dengan `retry_after`** — job menetapkan timeout 90 detik dan koneksi database menetapkan retry_after 90 detik. Lock cache database mengurangi risiko worker bersamaan, tetapi batas waktu berimpit. Rekomendasi: tetapkan timeout lebih kecil dari retry_after atau berikan retry_after lebih besar melalui konfigurasi worker setelah menilai dampak global.
2. **`down()` migration kolom pengguna tidak simetris terhadap guard `hasColumn`** — `up()` melewati kolom yang sudah ada, sedangkan `down()` menghapus kolom tersebut bila ada. Baseline saat ini tidak memiliki kolom tersebut, jadi tidak terbukti merusak data pada kondisi repository ini. Namun jika kolom dibuat manual sebelum migration, rollback dapat menghapus data. Rekomendasi: track kolom yang ditambahkan oleh migration atau sederhanakan guard dengan asumsi deployment yang terkontrol.

## Test dan verifikasi aktual

Perintah dijalankan dengan variabel test dari `phpunit.xml`, `APP_ENV=testing`, dan target DB dipaksa eksplisit ke `127.0.0.1:5432 / sinadas_testing`. Nilai username/password tidak ditampilkan. Tidak ada email SMTP nyata yang dikirim.

- `php artisan test` — **PASS**, 292 tests, 1.595 assertions, durasi 71,82 detik.
- `php artisan view:clear` — **PASS** pada verifikasi sebelumnya; akan dijalankan lagi sebagai pemeriksaan akhir review.
- `git diff --check` — **PASS** pada pemeriksaan awal review; akan dijalankan lagi setelah laporan ini ditulis.
- Migration — **NOT TESTED pada review ini**; tidak ada migration baru untuk tahap review dan spesifikasi melarang menjalankan migration tanpa perubahan yang disetujui.
- SMTP produksi — **NOT TESTED**.
- Stress concurrency, rollback/enqueue failure, dan injection kegagalan mail transport — **NOT TESTED**.
- Browser/manual mail-client rendering — **NOT TESTED**.

## Keputusan dan rekomendasi Tahap 2B

Tidak ada temuan Critical atau High yang menghalangi kelanjutan. **Layak bersyarat untuk memulai Tahap 2B setelah laporan ini ditinjau.** Sebelum mengaktifkan pengiriman luas, prioritaskan perbaikan atomisitas reset verifikasi dan penanganan queued orphan, serta dokumentasikan semantik at-least-once. Tambahkan test transaction rollback, dispatch failure, queue retry, email berubah/nonaktif/preferensi berubah sebelum worker, cross-unit recipient denial, serta regresi Database Notification.

Tidak ada keputusan institusi atau perubahan role/permission yang diperlukan dari review ini. Tidak ada source code, database, dependency, atau konfigurasi aplikasi yang diubah selama review.
