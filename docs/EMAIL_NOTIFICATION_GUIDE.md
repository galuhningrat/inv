# Panduan Operasional Email SINADAS

Dokumen ini melengkapi SOP deployment SINADAS untuk administrator aplikasi. Dokumen ini menjelaskan perilaku yang telah diterapkan; dokumen ini tidak membuktikan konfigurasi mail, worker, atau scheduler production telah aktif.

## Ringkasan alur

Email hanya merupakan kanal tambahan. Database Notification dan ActivityLog yang sudah menjadi bagian workflow tetap diproses terpisah. Email dibuat sebagai delivery log, dimasukkan ke queue, lalu diproses oleh queue worker. Preferensi global, preferensi kategori, status akun, alamat terverifikasi, dan kelayakan penerima diperiksa sebelum enqueue; worker memeriksa kembali kelayakan sebelum transport.

Kategori preferensi yang tersedia: `requests`, `borrowings`, `maintenances`, dan `intangible`. Pengguna mengatur status global dan kategori melalui halaman Profil → Notifikasi Email. Verifikasi alamat email dilakukan melalui signed temporary URL; mengganti email mengharuskan verifikasi ulang. Proses ini tidak mengubah login username/password.

## Event operasional

- **Pengajuan:** event workflow diteruskan ke peran pemilik tindakan yang ditetapkan pada konfigurasi permission.
- **Peminjaman:** pengajuan, review/perbaikan, clearance unit, keputusan Rektor, serah terima, pengembalian, tindak lanjut, dan pembatalan mengikuti event `BorrowingEvent` aktual.
- **Pemeliharaan:** tiket rutin, verifikasi, perubahan status, konfirmasi dan aktivasi emergency, laporan untuk review pimpinan, serta keputusan emergency mengikuti transisi status dan `MaintenanceLog`.
- **Pengingat harian:** `intangible:check-expiry` mengirim reminder expiry dan `borrowings:remind-overdue` mengirim reminder overdue. Email memakai identitas per objek, event, penerima, dan periode; pengulangan command pada hari yang sama tidak menambah email duplikat.

Penerima harus aktif dan lolos role/module permission serta Policy atau keterkaitan unit/pemohon yang berlaku. PIC aset non-fisik tetap dapat menerima Database Notification lama. Email dengan tautan detail non-fisik saat ini hanya dikirim bila penerima lolos `IntangibleAssetPolicy::view`; Policy tersebut hanya memberikan akses kepada pengelola aset. Perlu keputusan/perubahan policy terpisah bila institusi ingin PIC dengan role lain dapat membuka detail aset.

Isi email hanya memuat ringkasan yang diperlukan untuk tindakan dan tautan menuju route aplikasi. Email tidak menyertakan product key, credential, telepon, rincian biaya/kompensasi, catatan kronologi insiden, atau rincian sanksi.

## Persiapan deployment

1. Verifikasi konfigurasi koneksi database aplikasi, driver mail, queue driver, queue name, cache lock, serta tabel `jobs`, `failed_jobs`, `notifications`, dan `email_notification_logs` melalui prosedur change yang berwenang. Jangan menyalin credential ke log atau dokumentasi.
2. Pilihan asynchronous yang didukung dan diuji adalah database queue pada koneksi database yang sama dengan delivery log. `EmailJobEnqueuer` dapat menulis log dan job dalam transaksi bersama hanya pada kondisi tersebut. Queue database di koneksi lain dan driver eksternal tidak memberikan atomicity lintas koneksi; kasus tersebut perlu validasi deployment tersendiri dan dapat membuka celah job duplikat pada crash setelah queue menerima job.
3. Pastikan `retry_after` queue database lebih besar daripada timeout job email. Nilai source fallback saat ini: `retry_after=90` detik, job email timeout `60` detik, `tries=3`, backoff `[30, 120, 300]`. Jika nilai deployment dioverride, verifikasi pasangan nilai aktual sebelum menjalankan worker.
4. Setelah migration aplikasi dijalankan melalui rilis yang disetujui, pastikan tabel queue dan delivery log tersedia. Jangan menjalankan reset database sebagai langkah deployment.
5. Uji konfigurasi mail di staging menggunakan penerima staging yang disetujui. Tes lokal/fake mail tidak membuktikan SMTP nyata.

Contoh worker untuk fallback konfigurasi database queue (`default` queue):

```bash
php artisan queue:work database --queue=default --sleep=3 --tries=3 --timeout=60
```

Sesuaikan nama koneksi/queue dengan konfigurasi runtime yang sudah diverifikasi. Worker harus berjalan berkelanjutan sebagai layanan terkelola dan dimulai ulang setelah berhenti maupun setelah deployment. Lingkungan Linux dapat menggunakan Supervisor atau systemd; gunakan pengelola proses yang disetujui untuk Windows/XAMPP. Belum ada bukti bahwa worker production telah diaktifkan.

## Scheduler

Pertahankan satu scheduler host yang memanggil `php artisan schedule:run` setiap menit. Source mendaftarkan masing-masing command berikut satu kali pukul 07:30 `Asia/Jakarta`, dengan `withoutOverlapping()`:

```text
intangible:check-expiry
borrowings:remind-overdue
```

Scheduler recovery `email-notifications:recover-queue` terdaftar terpisah setiap lima menit. Recovery mencari log enqueue yang stale atau job database yang hilang. Scheduler hanya memulihkan enqueue; **scheduler tidak memproses pengiriman email dan tidak menggantikan worker**.

Periksa jadwal terdaftar dengan:

```bash
php artisan schedule:list
```

Jangan mendaftarkan command reminder kedua atau menjalankan jadwal paralel dari dua host tanpa kebijakan lock/koordinasi yang eksplisit.

## Monitoring dan penanganan masalah

Periksa ringkasan/exit code command scheduler, log aplikasi, keberlangsungan proses worker, backlog `jobs`, record `failed_jobs`, dan status/error code di `email_notification_logs`. Fokuskan pemeriksaan pada record `queued` lama, `enqueue_pending`, `enqueue_failed`, `failed`, serta `delivery_outcome_unknown`.

- `skipped`: eligibility berubah atau preferensi/status/verifikasi tidak mengizinkan email. Periksa alasan pada `error_code`; perbaiki akun/policy melalui proses resmi sebelum event bisnis baru dibuat.
- Kegagalan sebelum mail transport: job dapat dicoba ulang sesuai retry/backoff; status permanen dicatat `failed` bila percobaan habis.
- `delivery_outcome_unknown`: transport pernah dipanggil dan penerimaan tidak dapat dipastikan. Jangan langsung retry manual; cocokkan dengan provider/mail log dan lakukan keputusan operasional agar tidak mengirim duplikat.
- Queue backlog: pulihkan worker/DB queue, periksa scheduler recovery dan lock cache, lalu pantau log. Jangan menghapus log delivery untuk memaksa pengiriman ulang.
- Pengingat database ada tetapi email tidak ada: periksa preferensi email, verifikasi, policy/permission, hubungan pemohon/PIC, kategori, dan log delivery. Database Notification tidak dihapus ketika email dinonaktifkan atau gagal.

SMTP lazimnya memiliki semantik **at-least-once**. Bila transport menerima pesan tetapi proses mati sebelum status `sent` tersimpan, percobaan ulang dapat membuat penerima menerima pesan lebih dari sekali. Recovery menandai delivery yang sudah dimulai sebagai outcome ambigu untuk pemeriksaan; jaminan exactly-once tidak diklaim.

## Verifikasi dan batas bukti

Untuk perubahan aplikasi, gunakan test feature dengan mail/queue fake pada database testing lokal. `php artisan test` yang lulus tidak membuktikan SMTP nyata, worker persisten, scheduler host, cache lock production, maupun deployment berjalan. Catat pengujian staging/operasional secara terpisah dan jangan mencantumkan credential.
