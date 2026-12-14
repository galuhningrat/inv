# PHASE 2B.1 — Integrasi Email Alur Peminjaman

## Ringkasan

Integrasi email berbasis event ditambahkan pada transisi bisnis Peminjaman yang dikerjakan oleh `BorrowingController`. Email dicatat melalui `RoleEmailDispatcher` setelah transaksi controller berhasil kembali, menggunakan ID `BorrowingEvent` sebagai identitas transisi. Penerima tetap diperiksa terhadap role yang dikonfigurasi, permission modul `borrowing`, `BorrowingPolicy::view`, status akun, verifikasi email, dan preferensi email kategori.

| Area | Hasil |
| --- | --- |
| Audit transisi aktual | Selesai |
| Integrasi controller dan dispatcher | Selesai |
| Feature test Peminjaman | 6 passed, 68 assertions |
| Suite `EmailNotifications` | 38 passed, 195 assertions |
| Full suite | 318 passed, 1.751 assertions; 80,23 detik |
| `php artisan view:clear` | Berhasil |
| `git diff --check` | Berhasil, tanpa temuan whitespace |
| SMTP eksternal | Tidak dijalankan; test memakai fake/mail queue test |
| Migration/database schema | Tidak diubah atau dijalankan pada checkpoint ini |
| Maintenance dan scheduler reminder | Tidak diintegrasikan pada checkpoint ini |

## Audit Transisi Aktual

Controller menghasilkan `BorrowingEvent` untuk transisi berikut; event dikembalikan dari transaksi, kemudian dimuat ulang bersama peminjaman dan relasi yang diperlukan untuk dispatch:

| Event | Kondisi / hasil alur | Penerima email |
| --- | --- | --- |
| `REQUESTED` | Pemohon membuat pengajuan baru | Sarpras aktif yang berhak melihat peminjaman |
| `RETURNED_FOR_REVISION` | Sarpras meminta perbaikan | Pemohon |
| `SARPRAS_FORWARDED` | Sarpras meneruskan pengajuan | Kalab aktif pemilik unit aset yang terkait jika status menunggu clearance Kalab; jika status menunggu keputusan, Rektor aktif |
| `RESUBMITTED` | Pemohon mengirim ulang perbaikan | Sarpras |
| `KALAB_CLEARED` | Kalab memberi clearance lintas-unit | Rektor |
| `KALAB_REJECTED` | Kalab menolak pengajuan lintas-unit | Pemohon |
| `REKTOR_APPROVED` | Rektor menyetujui | Pemohon dan Sarpras |
| `REKTOR_REJECTED` | Rektor menolak | Pemohon |
| `HANDED_OVER` | Serah terima dicatat | Pemohon |
| `ASSETS_RETURNED` | Pengembalian dicatat | Pemohon; Sarpras juga diberi tahu untuk tindak lanjut atau pengembalian parsial yang memiliki catatan. Pengembalian parsial biasa tanpa catatan tidak mengirim email agar tidak berisik. |
| `COMPENSATION_DECIDED`, `ACADEMIC_SANCTION_UPDATED`, `CLOSED` | Tindak lanjut dicatat/diselesaikan | Pemohon; Sarpras ikut menerima ketika status selesai |
| `CANCELLED` | Pemohon membatalkan pengajuan | Sarpras |

Nilai event/status tersebut bersumber dari implementasi controller dan model yang ada. Notification inbox, ActivityLog, PDF, dan workflow database tidak diganti oleh email. Tidak ada perubahan nilai/struktur database untuk integrasi ini.

## Implementasi

- `BorrowingController` mengembalikan event yang dibuat di dalam `DB::transaction()`. Dispatcher baru dipanggil setelah transaksi tersebut berhasil kembali, sehingga rollback tidak menghasilkan email. Perubahan field biasa yang tidak menghasilkan event juga tidak memicu email.
- `RoleEmailDispatcher::borrowingTransition()` memetakan event ke penerima yang relevan. Kandidat role berasal dari `config/permissions.php`; role dan penerima aktif diperiksa lagi dengan `BorrowingPolicy::view`. Untuk aset lintas-unit, unit pemilik dikumpulkan dan penerima Kalab dideduplikasi per user.
- Identitas deduplikasi berasal dari record event dan penerima melalui mekanisme dispatcher/log yang sudah ada, sehingga satu penerima tidak mendapat duplikat hanya karena beberapa item berada dalam unit yang sama.
- Ringkasan email berisi informasi alur dan detail aset terbatas, serta deep link `borrowings.show`. Catatan pengembalian, nilai kompensasi, rincian sanksi, nomor telepon, dan kredensial tidak ditambahkan sebagai detail pesan.
- Worker mengulang pemeriksaan kelayakan pada saat job diproses: alamat email masih sama, preferensi/verifikasi/akun masih memenuhi, dan penerima tetap memiliki akses terhadap peminjaman. Perubahan kondisi penerima sebelum pengiriman membuat log berstatus skipped.
- Label kategori pada mailable menampilkan `Peminjaman` untuk kategori `borrowings`.

## Bukti Pengujian

Perintah test dijalankan memakai environment testing yang ditentukan di `phpunit.xml` dan target PostgreSQL lokal `127.0.0.1:5432 / sinadas_testing`. Tidak membaca `.env`.

1. `php artisan test tests/Feature/EmailNotifications/BorrowingEmailTest.php` — **6 passed, 68 assertions**.
2. `php artisan test tests/Feature/EmailNotifications` — **38 passed, 195 assertions**.
3. `php artisan test` — **318 passed, 1.751 assertions; 80,23 detik**.
4. `php artisan view:clear` — berhasil.
5. `git diff --check` — berhasil tanpa keluaran/error.

Suite Borrowing menguji pengajuan baru dan penerima Sarpras; clearance lintas-unit multi-aset dengan deduplikasi Kalab dan clearance ke Rektor; revisi/resubmisi serta forwarding unit yang sama; persetujuan/penolakan Rektor dan deep link; tindak lanjut kerusakan/penyelesaian; rollback; perubahan biasa tanpa event; akun/preferensi tidak memenuhi; serta persistensi Database Notification yang telah ada.

Full suite menguji integrasi bersama modul lain dan regression suite yang sudah ada. Test tidak melakukan pengiriman ke server SMTP eksternal dan tidak membuktikan konfigurasi/keberlangsungan worker production.

## Batasan dan Tindak Lanjut

- Pengiriman antrian memerlukan queue worker yang beroperasi sesuai runbook; keberhasilan test tidak membuktikan worker production aktif.
- Semantik delivery tetap *at-least-once*: kegagalan setelah transport menerima pesan tetapi sebelum status `sent` tersimpan dapat menyebabkan pengiriman ulang. Mekanisme hardening mempertahankan outcome ambigu untuk recovery/manual review sesuai implementasi yang sudah ada.
- Belum dilakukan uji browser manual, pengiriman SMTP nyata, atau profiling operasional.
- Tahap berikutnya tetap checkpoint terpisah untuk integrasi Pemeliharaan; scheduler reminder juga belum disentuh.

## Status Checkpoint

PHASE 2B.1 selesai dan siap ditinjau. Tidak ada commit, merge, atau push yang dilakukan.
