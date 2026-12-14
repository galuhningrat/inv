# Email Notification Phase 2A.6 — Reliability & Operational Readiness Closure

Tanggal: 14 Desember 2026  
Workspace: `C:\Projects\sinadas`  
Branch: `feat/role-email-notifications`  
Status: **PASS dengan batas operasional yang dinyatakan**; berhenti pada checkpoint sebelum Tahap 2B.

## Ringkasan

Dua temuan Medium dari review Phase 2A.5 ditangani:

1. Delivery log kini membedakan kegagalan sebelum pemanggilan mail transport dari outcome yang tidak diketahui setelah transport dipanggil. Callback `failed()` mempertahankan outcome ambigu, berjalan dalam transaksi dengan row lock, dan menjadi no-op setelah record terminal. Tidak diperlukan migration baru.
2. Deployment runbook dan spesifikasi email kini menyatakan bahwa email queue memerlukan worker persisten yang berbeda dari scheduler recovery, memberi contoh worker berdasarkan fallback source, serta menjelaskan bahwa belum ada bukti worker production aktif.

**PASS:** suite EmailNotifications — 32 test/127 assertion; full suite — 312 test/1.683 assertion; `view:clear`; `git diff --check`. Semua test dijalankan dengan target eksplisit `127.0.0.1:5432 / sinadas_testing`. Tidak ada email nyata, migration, atau rollback.

## Temuan A — klasifikasi dan transisi delivery

`SendSinadasEmail` sekarang mencatat batas pengiriman sebelum memanggil transport:

| Tahap | Status log | Makna |
|---|---|---|
| Sebelum persiapan mailable | `queued`, `delivery_pre_transport_in_progress` | Transport belum dipanggil. |
| Persiapan mailable gagal | `queued`, `delivery_pre_transport_failed` | Kegagalan definitif sebelum transport. Jika percobaan lebih awal sudah memiliki hasil ambigu, indikator ambigu tetap dipertahankan. |
| Tepat sebelum `Mail::send()` | `queued`, `delivery_outcome_unknown` | Transport akan/dapat dipanggil; crash atau exception setelah titik ini tidak membuktikan pesan ditolak. Marker disimpan sebelum pemanggilan. |
| Transport kembali dan update status berhasil | `sent`, error dibersihkan | Transport menerima pesan; bukan bukti pesan tiba di inbox. |
| Retry habis | `failed`, marker pre-transport atau `delivery_outcome_unknown` | Hasil akhir mempertahankan kategori kegagalannya. |

Exception saat/sesudah pemanggilan transport dan kegagalan menyimpan `sent` mempertahankan `delivery_outcome_unknown`. Kode callback juga mengenali marker lama `transport_error` sebagai ambigu. Callback mengunci row, hanya mengubah record yang masih `queued`, lalu mengubahnya menjadi `failed`; pemanggilan berulang tidak mengubah timestamp atau error state. Record terminal tidak dipilih oleh recovery. Tidak ada klaim *exactly-once*: transport SMTP tetap *at-least-once* dan pesan duplikat masih mungkin setelah acceptance diikuti crash.

## Test regresi

Di `tests/Feature/EmailNotifications/EmailQueueTest.php` ditambahkan/perkuat failure injection untuk:

- Exception pada pembuatan mailable sebelum transport: mencatat `delivery_pre_transport_failed` dan tidak mengirim mail.
- Exception setelah batas pemanggilan transport: mencatat `delivery_outcome_unknown`.
- Retry habis dan callback `failed()` berulang: state gagal serta `failed_at` tetap idempoten; hasil ambigu tidak ditimpa.
- Transport fake menerima pesan tetapi update `sent` gagal: retry menunjukkan semantik at-least-once, lalu callback akhir tetap mempertahankan outcome ambigu.
- Recovery dijalankan berulang setelah job berhasil di-enqueue: ID dan jumlah queue row tidak berubah. Recovery juga tidak mengantrekan ulang log terminal ambigu.

Test memakai fake mail dan exception simulasi. Ini membuktikan state logic aplikasi, bukan hasil SMTP nyata. Test queue/database sebelumnya tetap lulus, termasuk rollback log/job, enqueue failure/recovery, dedupe, dan Database Notification regression.

## Temuan B — operasional queue worker

`docs/DEPLOYMENT_AND_SOP.md` dan `EMAIL_NOTIFICATION_SPEC.md` kini menerangkan bahwa:

- Queue worker mengambil dan mengirim email; scheduler tidak melakukannya.
- Scheduler dijalankan oleh host dan jadwal recovery aplikasi berjalan tiap lima menit; recovery tidak menggantikan worker. Keduanya memiliki fungsi terpisah.
- Worker harus persisten, dimulai ulang otomatis jika berhenti, direstart setelah deploy, dan dipantau untuk backlog serta failed jobs.
- Contoh command untuk fallback source: `php artisan queue:work database --queue=default --sleep=3 --tries=3 --timeout=60`.
- Job menetapkan 3 tries, backoff `[30, 120, 300]`, timeout 60 detik; database queue menetapkan `retry_after=90` detik.
- Contoh konfigurasi Linux hanya referensi. Tidak ada service Linux/Windows yang dibuat atau diaktifkan.

**Status worker dan scheduler production: NOT TESTED / tidak diketahui.** Tidak ada inspeksi host atau service manager, sehingga dokumen tidak menyatakan worker production aktif.

## Batas dukungan queue connection

- Fallback source memakai queue connection bernama `database`, tabel `jobs`, dan queue `default`. `DB_QUEUE_CONNECTION` yang tidak diset membuat database queue memakai koneksi database default aplikasi.
- Transaksi log/job hanya dapat dianggap atomik bila database queue dan delivery log memakai koneksi DB yang sama. Koneksi queue DB berbeda tidak memberikan transaksi lintas-database.
- Driver eksternal mempunyai jendela crash setelah driver menerima job tetapi sebelum ID dicatat; recovery dapat membuat duplicate job. Dedupe dan job lock membatasi dampak, tetapi tidak memberi jaminan exactly-once.
- Nilai environment production aktual tidak diverifikasi. `.env` tidak dibaca dan driver global tidak diubah.

Konfigurasi yang direkomendasikan dan diuji adalah database queue pada koneksi database default yang sama dengan delivery log.

## File yang berubah

- `app/Jobs/SendSinadasEmail.php`
- `tests/Feature/EmailNotifications/EmailQueueTest.php`
- `docs/DEPLOYMENT_AND_SOP.md`
- `EMAIL_NOTIFICATION_SPEC.md`
- `docs/EMAIL_NOTIFICATION_PHASE2A6_CLOSURE.md` (laporan ini)

Tidak ada migration baru. Tidak ada perubahan pada controller Borrowing/Maintenance, command reminder, role, permission, atau Database Notification. Tidak dilakukan commit, merge, maupun push.

## Validasi aktual

Perintah dijalankan memakai env test dari `phpunit.xml`, dengan `APP_ENV=testing` dan target database dipaksa eksplisit ke `pgsql` pada `127.0.0.1:5432`, database `sinadas_testing`. Nilai credential tidak ditampilkan; `.env` tidak dibaca.

- `php artisan test tests/Feature/EmailNotifications` — **PASS**, 32 test, 127 assertion, 4,58 detik.
- `php artisan test` — **PASS**, 312 test, 1.683 assertion, 89,38 detik.
- `php artisan view:clear` — **PASS**.
- `git diff --check` — **PASS**.
- Migration/rollback — tidak dijalankan.
- SMTP nyata — tidak dikirim/tidak diuji.

## Status dan risiko yang tersisa

- **PASS:** outcome ambigu dipertahankan sampai status akhir; callback terminal idempoten; recovery mengabaikan status terminal; tidak ada migration baru.
- **PASS:** runbook membedakan scheduler dan worker serta tidak mengklaim worker production aktif.
- **WARNING:** SMTP at-least-once masih memungkinkan email duplikat bila SMTP menerima pesan sebelum worker berhenti dan status `sent` belum tersimpan.
- **NOT TESTED:** koneksi SMTP/provider nyata, worker multi-process/multi-host, driver queue eksternal, serta proses scheduler/worker pada deployment production.
- **NOT TESTED:** nilai environment production untuk `QUEUE_CONNECTION`, `DB_QUEUE_CONNECTION`, nama queue, dan service process manager.

## Keputusan Tahap 2B

**Fondasi email Phase 2A.6 siap menjadi dasar integrasi Tahap 2B**, dengan batas queue koneksi dan semantik at-least-once di atas. Sebelum aktivasi production, operator tetap perlu membuktikan worker persisten dan scheduler host aktif pada lingkungan sasaran. Pekerjaan berhenti di checkpoint ini; integrasi Borrowing, Maintenance, dan scheduler reminder tidak dimulai.
