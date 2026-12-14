# Deployment dan SOP Operasional SINADAS

Dokumen ini menjelaskan operasi rilis, scheduler pengingat, backup, pemulihan, dan pembagian tanggung jawab berdasarkan role yang tercantum di `config/permissions.php`. Tidak ada nilai rahasia aktual yang dicantumkan di sini.

## 1. Checklist konfigurasi produksi

### Aplikasi dan keamanan

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` menunjuk domain resmi yang menggunakan HTTPS.
- [ ] Cookie sesi hanya dikirim melalui HTTPS (`SESSION_SECURE_COOKIE=true`); tinjau konfigurasi domain, SameSite, dan masa berlaku sesi.
- [ ] Akun database produksi memakai hak minimum yang dibutuhkan aplikasi dan tidak memakai akun superuser.
- [ ] Hak tulis hanya diberikan pada direktori runtime yang dibutuhkan Laravel. Source dan file konfigurasi deployment tidak boleh dapat ditulis oleh web worker.
- [ ] Email operasional SINADAS menggunakan queue dan memerlukan queue worker yang berjalan persisten. Database Notification untuk reminder yang sudah ada tetap ditulis melalui channel database; ini tidak menggantikan worker email.
- [ ] Scheduler dan application log dipantau. Pastikan ruang disk cukup untuk log dan berkas backup.
- [ ] Jangan menaruh `.env`, kredensial, dump database, atau kunci enkripsi di Git, web root, tiket dukungan, atau log.

### Perlindungan `APP_KEY`

`APP_KEY` harus dibuat untuk instalasi produksi, disimpan di secret manager atau penyimpanan rahasia dengan akses terbatas, dan memiliki backup terenkripsi di lokasi terpisah. Jangan menampilkan nilainya atau memasukkannya ke Git/log. Jangan mengganti kunci secara spontan: identifikasi lebih dulu data terenkripsi yang bergantung pada kunci lama dan rencanakan rotasi/migrasi yang dapat diverifikasi. Perlindungan ini tidak berarti `APP_KEY` melindungi semua token atau semua data aplikasi.

## 2. Urutan deployment Laravel

1. Konfirmasi rilis, versi PHP/extension, ruang disk, koneksi database, dan backup yang berhasil diverifikasi.
2. Deploy source dari rilis yang disetujui dan install dependency produksi dari lockfile, misalnya `composer install --no-dev --prefer-dist --optimize-autoloader`.
3. Pastikan environment production tersedia melalui mekanisme secret yang disetujui. Jangan mencetak isinya ke terminal/log.
4. Bersihkan cache lama, lalu bangun cache aplikasi:

   ```bash
   php artisan optimize:clear
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan storage:link
   ```

5. Untuk rilis yang memiliki migration, ambil dan verifikasi backup dahulu. Jalankan `php artisan migrate --force` hanya sebagai langkah rilis terkontrol setelah pemilik layanan menyetujui dan rencana rollback tersedia.
6. Periksa `php artisan schedule:list`, jalankan smoke test melalui staging, cek log, dan pastikan UI notifikasi dapat dibuka.
7. Bila rilis gagal, ikuti prosedur rollback aplikasi/database yang telah diuji; jangan menghapus atau mengganti kunci enkripsi untuk memperbaiki cache.

## 3. Aktivasi Laravel Scheduler pada Linux

Laravel Scheduler harus dipanggil setiap menit; Laravel sendiri memilih jadwal reminder harian pukul 07:30 WIB.

Contoh crontab untuk user layanan yang memiliki izin ke aplikasi:

```cron
* * * * * cd /path/to/sinadas && /path/to/php artisan schedule:run >> /path/to/sinadas/storage/logs/scheduler.log 2>&1
```

Ganti path aplikasi dan executable PHP dengan path yang diverifikasi di server. Gunakan user sistem khusus aplikasi, batasi permission `storage` dan `bootstrap/cache`, serta pastikan cron hanya didaftarkan sekali. Jangan membuat cron yang hanya hidup pukul 07:30. Jangan menjalankan cron sebagai root bila tidak diperlukan.

Periksa jadwal dan jalankan manual saat pemeliharaan:

```bash
cd /path/to/sinadas
php artisan schedule:list
php artisan schedule:run
php artisan intangible:check-expiry --dry-run
php artisan borrowings:remind-overdue --dry-run
```

Periksa `storage/logs/laravel.log` dan log scheduler sesudah proses. Kedua command menggunakan `withoutOverlapping()`. Default cache produksi SINADAS memakai database; tabel cache/lock harus tersedia dan dapat ditulis. Jika aplikasi berjalan pada beberapa host, gunakan cache bersama dengan atomic lock yang sama di semua host. Jangan menambahkan `onOneServer()` kecuali kondisi shared lock ini sudah dipastikan.

## 4. Aktivasi Scheduler pada Windows

Buat task pada Task Scheduler yang berjalan setiap satu menit menggunakan akun Windows layanan dengan izin minimum. Konfigurasi:

- **Program/script:** path absolut `php.exe` yang sudah diuji.
- **Arguments:** `artisan schedule:run`.
- **Start in:** direktori root SINADAS.
- **Trigger:** berulang setiap 1 menit tanpa batas waktu akhir.
- **Security:** akun layanan yang dapat membaca source dan menulis direktori runtime; pilih “Run whether user is logged on or not”.
- **Logging:** arahkan stdout/stderr ke log terproteksi atau gunakan wrapper PowerShell yang mencatat exit code tanpa mencetak secret.
- **Window:** jalankan sebagai background task, tanpa console interaktif permanen.

Pemeriksaan manual dari direktori proyek:

```powershell
php artisan schedule:list
php artisan schedule:run
php artisan intangible:check-expiry --dry-run
php artisan borrowings:remind-overdue --dry-run
```

Pastikan Last Run Result berhasil, task tidak dinonaktifkan, Working Directory benar, dan hanya satu task aktif untuk instalasi tersebut.

## 5. Queue worker untuk email

Queue worker adalah proses layanan yang berbeda dari Laravel Scheduler. Worker mengambil dan mengirim email yang sudah masuk queue. Scheduler host menjalankan `schedule:run`; jadwal recovery email berjalan setiap lima menit untuk memperbaiki marker enqueue yang tertinggal. Scheduler tidak mengambil atau mengirim queue job. Operasi email dengan recovery terjadwal membutuhkan keduanya.

Source aplikasi menetapkan nama koneksi queue default ke `database` bila tidak dioverride oleh environment. Database queue memakai tabel `jobs`, queue name dari `DB_QUEUE` (fallback `default`), dan `retry_after=90` detik (fallback source). Jika `DB_QUEUE_CONNECTION` tidak diset, Laravel memakai koneksi database default aplikasi. Nilai environment deployment aktual tidak diperiksa pada workspace ini; operator harus memverifikasi konfigurasi terpasang tanpa mencetak credential.

Atomicity log dan job hanya terbukti serta direkomendasikan untuk database queue yang memakai koneksi yang sama dengan delivery log/aplikasi. Bila database queue memakai koneksi database lain, kedua transaksi tidak atomik lintas database. Bila memakai driver eksternal, proses dapat berhenti setelah driver menerima job tetapi sebelum job ID dicatat; recovery mungkin mengantrekan job duplikat. Job lock dan dedupe mengurangi pemrosesan ganda, tetapi SMTP tetap *at-least-once*. Jangan menganggap semua driver memiliki jaminan database queue bersama.

Untuk konfigurasi database queue bernama `database`, queue `default`, dan worker yang menjalankan kode aplikasi ini, contoh perintah foreground untuk verifikasi adalah:

```bash
php artisan queue:work database --queue=default --sleep=3 --tries=3 --timeout=60
```

Job menetapkan `tries=3`, backoff `[30, 120, 300]` detik, dan timeout per job 60 detik; koneksi database queue menetapkan `retry_after=90` detik. Timeout lebih kecil dari `retry_after` memberi worker waktu berhenti sebelum reservation normalnya tersedia kembali. Nilai connection, queue name, dan parameter harus dicocokkan dengan konfigurasi deployment aktual. Perintah di atas contoh sesuai fallback source, bukan bukti konfigurasi production.

Worker harus dijalankan sebagai proses persisten di bawah pengelola proses yang disetujui operator, dimulai ulang otomatis bila berhenti, dan direstart setelah deployment yang mengganti kode. Pada Linux, Supervisor atau systemd dapat mengelola proses seperti ini; di Windows gunakan pengelola service/proses yang disetujui lingkungan. Contoh potongan konfigurasi referensi Linux:

```ini
[Service]
WorkingDirectory=/path/to/sinadas
ExecStart=/path/to/php artisan queue:work database --queue=default --sleep=3 --tries=3 --timeout=60
Restart=always
RestartSec=5
```

Ini hanya contoh, bukan service yang dibuat atau diaktifkan oleh perubahan ini. Verifikasi executable PHP, working directory, user layanan, queue connection/name, logging, dan prosedur restart di host sasaran. Task Scheduler yang menjalankan `schedule:run` setiap menit pada bagian sebelumnya hanya mengelola scheduler; task tersebut bukan queue worker.

Pantau backlog pada tabel queue yang dikonfigurasi, failed jobs, log Laravel, serta ringkasan command `email-notifications:recover-queue`. Setelah rilis kode, restart worker agar proses panjang memuat versi baru. Jangan menandai status email `sent` berdasarkan keberadaan queue row; status tersebut hanya dicatat setelah transport menerima pesan.

**Status deployment:** workspace ini tidak memeriksa host production, service manager, proses worker, cron, atau Task Scheduler aktif. Karena itu belum ada klaim bahwa queue worker atau scheduler production tersedia/berjalan. Sebelum aktivasi email, operator harus mengonfirmasi keduanya pada lingkungan sasaran.

## 6. Backup dan restore PostgreSQL

Jalankan backup dengan akun PostgreSQL berhak minimum. Jangan menulis password pada argumen command, script yang masuk version control, atau history shell. Gunakan `PGPASSFILE` dengan permission ketat atau secret manager yang didukung host.

Contoh backup custom format:

```bash
pg_dump --format=custom --no-owner --file="sinadas_YYYYMMDD_HHMM.dump" DATABASE_NAME
```

Operasional backup:

- Jadwalkan backup database harian dan tetapkan retensi menurut kebijakan institusi.
- Gunakan pola nama dengan identitas sistem, tanggal, dan waktu; simpan di storage backup terenkripsi di luar host aplikasi.
- Batasi akses file backup ke operator yang ditunjuk. Enkripsi sebelum transfer/penyimpanan eksternal.
- Verifikasi keberadaan, ukuran, checksum, dan keterbacaan backup. Catat hasil dan kegagalan tanpa mencatat secret.
- Pertahankan salinan terpisah dari host utama dan lakukan uji restore berkala pada lingkungan terisolasi.

Contoh pemulihan ke database target yang sudah disiapkan dan dikosongkan sesuai prosedur change:

```bash
pg_restore --no-owner --clean --if-exists --dbname=TARGET_DATABASE sinadas_YYYYMMDD_HHMM.dump
```

Jangan arahkan prosedur uji restore ke database produksi. Verifikasi schema, jumlah record yang relevan, login, file terkait, dan konsistensi aplikasi sebelum menyatakan pemulihan berhasil. Catat siapa yang menyetujui restore dan waktu pemulihannya.

## 7. Backup storage privat

Konfigurasi `local` di `config/filesystems.php` memakai `storage/app/private` sebagai root. Controller menyimpan antara lain sertifikat aset non-fisik, bukti penerimaan, lampiran maintenance, dan dokumen PDF peminjaman melalui disk `local`. Pastikan backup menyertakan **seluruh** root disk privat tersebut selain database.

Backup harus terenkripsi, aksesnya terbatas, dan disalin ke lokasi berbeda dari server aplikasi. Sinkronkan jadwal database dan file agar foreign key/path masih mengarah ke file yang tersedia. Uji restore bersama database; jangan membuat disk privat dapat diakses langsung dari web publik. Pulihkan permission sesuai user layanan setelah restore.

## 8. SOP operasional per role

Nama role di bawah mengikuti nilai aktual `users.level`. Hak menu diatur oleh `config/permissions.php`; aksi sensitif tetap harus mengikuti policy/Gate dan cakupan unit aplikasi.

| Role | Tujuan/menu utama | Aktivitas dan alur | Batasan dan penanganan |
|---|---|---|---|
| `Admin` | Administrasi lintas modul, termasuk `dashboard`, `assets-inv`, `borrowing`, `maintenance`, `users`, `requests`, `reports`, `qrCode`. | Menjaga akun/konfigurasi operasional; membantu Sarpras saat terjadi kendala; memantau notifikasi dan log; eskalasi kegagalan scheduler ke operator aplikasi. | Gunakan akun personal dan hak minimum; jangan membagikan akun, mengubah status peminjaman secara informal, atau menghapus bukti transaksi. |
| `Sarpras` | Pengelolaan lintas unit pada aset, peminjaman, pemeliharaan, permintaan, laporan, dan QR. | Tindak lanjuti reminder expiry; cek pemilik/PIC, tanggal dan dokumen; proses review/serah-terima/pengembalian borrowing sesuai workflow; koordinasikan tiket maintenance; pastikan notifikasi yang perlu tindak lanjut dibuka. | Jangan menetapkan denda/sanksi atau menyelesaikan borrowing di luar workflow dan kewenangan aplikasi. Laporkan notifikasi salah sasaran kepada Admin/operator. |
| `PJ Pengadaan` | `dashboard`, `requests`, `assets-inv`, `reports`. | Tindak lanjuti proses penerimaan/pengadaan dan bukti penerimaan; pastikan aset yang dicatat sesuai dokumen pengadaan. | Tidak mengambil alih persetujuan final atau keputusan unit pemilik di luar hak yang diberikan. |
| `Keuangan` | `dashboard`, `requests`, `reports`. | Memeriksa dokumen dan tindak lanjut pembayaran sesuai alur permintaan. | Jangan mengubah inventaris/peminjaman untuk menutup perbedaan keuangan; eskalasikan bukti yang tidak cocok. |
| `Rektor` | `dashboard`, `requests`, `maintenance`, `reports`, `borrowing`. | Meninjau dan memutus permohonan/eskalasi yang memang berada pada kewenangan Rektor; membuka detail melalui tautan notifikasi jika berhak. | Keputusan harus dicatat melalui menu/alur resmi; notifikasi bukan bukti persetujuan. |
| `Kalab` | `dashboard`, `assets-inv`, `borrowing`, `maintenance`, `reports`, `requests` dalam cakupan unit. | Meninjau peminjaman lintas unit yang melibatkan unit asetnya; konfirmasi/kelola pekerjaan unit; tindak lanjuti kondisi aset pada unit. | Jangan membuka atau mengubah data lintas unit tanpa hak. Eskalasikan perbedaan aset kepada Sarpras. |
| `Kaprodi` | `dashboard`, `requests`, `maintenance`, `reports`, `borrowing` sesuai cakupan unit dan policy. | Menangani keputusan unit program studi yang tersedia di workflow dan menyampaikan sanksi akademik bila proses memintanya. | Sanksi dan keputusan harus berdasarkan hasil resmi, bukan otomatis dari notifikasi keterlambatan. |
| `Tim Pemeliharaan` | `dashboard`, `maintenance`, `reports`. | Membaca notifikasi emergency, membuka tiket, mencatat diagnosis, tindakan, komponen, dan hasil sesuai proses maintenance. | Jangan menganggap notifikasi sebagai otorisasi mengubah aset di luar tiket; catat bukti pekerjaan dan eskalasikan risiko. |
| `Dosen`, `Karyawan`, `Mahasiswa` | `dashboard`, aset yang diizinkan, `borrowing`, dan `maintenance` sesuai role. | Pemohon memeriksa status permohonan dan notifikasi, mengembalikan aset sebelum tanggal wajib, serta menindaklanjuti pengembalian parsial atau permintaan klarifikasi. | Jaga aset dan jaminan; notifikasi terlambat adalah pengingat, bukan penetapan denda/sanksi otomatis. Hubungi Sarpras bila data tidak sesuai. |
| `Aslab` | `dashboard`, `assets-inv`, `maintenance`. | Melaporkan kondisi aset dan membantu penanganan operasional unit sesuai kewenangan. | Jangan mengubah keputusan yang hanya tersedia untuk Sarpras/Admin/koordinator. |
| `Administrasi` | `dashboard`. | Menggunakan informasi dashboard sesuai akses yang tersedia dan meneruskan masalah kepada pemilik proses. | Tidak memiliki akses modul operasional lain berdasarkan mapping permission saat ini. |

## 9. SOP pengingat dan notifikasi

1. Buka lonceng pada header SINADAS. Badge menampilkan jumlah notifikasi belum dibaca; menu menampilkan notifikasi terbaru dan tautan detail.
2. Buka tautan untuk melihat record melalui route aplikasi. Jika ditolak oleh policy atau module access, jangan membagikan tautan; minta pemilik proses memeriksa cakupan akses.
3. Tandai satu notifikasi dibaca atau gunakan “Tandai semua dibaca” setelah tindak lanjut dicatat. Status baca hanya mengubah notifikasi milik akun yang sedang login.
4. Pengingat expiry memproses aset aktif yang memiliki expiry date dan jendela `reminder_days` valid (default 30 bila null; nilai nol/negatif diabaikan). Tipe event membedakan akan berakhir, berakhir hari ini, dan sudah kedaluwarsa. Status `Aktif` yang melewati tanggal akan diubah menjadi `Kadaluarsa` oleh perilaku existing command.
5. Pengingat borrowing hanya mencakup transaksi yang masih overdue dan memiliki jumlah aset belum kembali. Command tidak mengubah status/aset, tidak mengenakan denda, dan tidak menetapkan sanksi.
6. Bila reminder tidak terlihat, cek role/status akun penerima, status PIC/peminjam, tanggal/tenggat, item yang masih outstanding, halaman detail dan policy. Operator memeriksa log Laravel, log scheduler, lock cache, dan ketersediaan tabel `notifications`.
7. Bila command gagal, catat command, waktu WIB, exit code, dan ringkasan error yang tidak berisi credential. Perbaiki penyebabnya lalu jalankan ulang. Dedupe key membuat notifikasi sukses hari tersebut tidak dikirim ulang; kegagalan sebelum penyimpanan dapat dicoba kembali.
8. Lakukan pengujian jadwal dan reminder terlebih dahulu di staging dengan `--dry-run`, lalu uji pengiriman memakai akun/record staging yang disetujui. Verifikasi command tidak berjalan paralel pada host yang sama.

Email reminder menggunakan eligibility tambahan: akun aktif, alamat terverifikasi, preferensi kategori aktif, dan otorisasi penerima. PIC aset non-fisik tetap menerima Database Notification, tetapi email detail hanya dikirim kepada user yang diizinkan oleh `IntangibleAssetPolicy::view`; saat ini Policy tersebut membatasi akses detail kepada pengelola aset. Jangan menjanjikan email atau akses detail kepada PIC dengan role lain sebelum perubahan policy institusi disetujui.

### Email queue dan worker

Pengiriman email membutuhkan queue worker persisten yang dijalankan sebagai layanan terkelola. Worker ini terpisah dari scheduler `schedule:run`: scheduler reminder berjalan harian pukul 07:30 WIB, sedangkan `email-notifications:recover-queue` hanya memulihkan antrean stale setiap lima menit dan tidak mengirim email.

Konfigurasi fallback source memakai database queue pada koneksi database default, queue `default`, `retry_after` 90 detik, dan timeout job email 60 detik. Atomicity delivery log dan job hanya berlaku bila keduanya menggunakan koneksi database yang sama. Koneksi berbeda atau driver queue eksternal belum memiliki jaminan transaksi lintas koneksi yang sama dan memerlukan validasi khusus. Verifikasi konfigurasi aktual lingkungan sebelum deployment; dokumen ini tidak menyatakan worker production sedang berjalan.

Contoh worker untuk konfigurasi fallback (sesuaikan koneksi dan queue runtime):

```bash
php artisan queue:work database --queue=default --sleep=3 --tries=3 --timeout=60
```

Pantau worker, backlog tabel `jobs`, tabel `failed_jobs`, dan status delivery `email_notification_logs`. Periksa record `queued` yang stale, `enqueue_pending`/`enqueue_failed`, `failed`, serta `delivery_outcome_unknown`. Outcome ambigu berarti transport sempat dipanggil dan penerimaan tidak pasti; cocokkan dengan log mail provider sebelum retry manual. SMTP mengikuti semantik at-least-once dan tidak menjamin exactly-once.

Panduan deployment dan penanganan email lengkap: [Panduan Operasional Email](EMAIL_NOTIFICATION_GUIDE.md).

## 10. Operasi dan monitoring

Gunakan perintah berikut pada lingkungan yang benar:

```bash
php artisan schedule:list
php artisan schedule:run
php artisan intangible:check-expiry --dry-run
php artisan borrowings:remind-overdue --dry-run
```

Command normal dapat dijalankan manual ketika ada change/insiden yang tercatat. Deduplikasi berlaku per objek, event, penerima, dan tanggal WIB; notifikasi yang sudah dibaca tetap dianggap terkirim. Hari berikutnya dapat mengirim pengingat baru selama kondisi masih berlangsung.

| Komponen | Pemeriksaan | Indikator keberhasilan |
|---|---|---|
| Scheduler | `php artisan schedule:list`; cek cron/Task Scheduler tiap menit | Kedua command tercatat sekali pada 07:30 Asia/Jakarta dan scheduler host aktif |
| Expiry Reminder | Dry-run, cek ringkasan command/log, Database Notification, dan delivery log | PIC/Sarpras menerima Database Notification menurut command lama; email hanya dibuat untuk penerima yang lolos policy, verifikasi, status, dan preferensi |
| Overdue Reminder | Dry-run, cek item outstanding serta notifikasi peminjam/Sarpras | Borrowing yang masih terbuka terdeteksi; lunas dikecualikan |
| Deduplikasi | Jalankan command ulang pada hari WIB sama | Notifikasi sukses tidak bertambah; notifikasi hari sebelumnya tetap tersimpan |
| Database Notification | Cek record lewat UI user | Notification terlihat, tautan detail diotorisasi, aksi read bekerja |
| Email Worker | Cek proses worker, backlog `jobs`, `failed_jobs`, dan delivery log | Worker berkelanjutan aktif; retry/recovery dan outcome ambiguous ditinjau; scheduler recovery bukan pengganti worker |
| Backup PostgreSQL | Cek job backup, checksum, ukuran, retensi dan hasil `pg_restore --list` | Dump valid, terenkripsi, tersimpan off-host dengan akses terbatas |
| Backup Privat | Cocokkan hasil backup dengan `storage/app/private` | Sertifikat, lampiran, bukti dan dokumen privat termasuk backup |
| Restore Test | Pulihkan salinan database dan storage ke staging terisolasi | Login, relasi dokumen, dan file dapat diakses melalui aplikasi |

### Jadwal pemeliharaan operasional

- **Harian:** periksa scheduler, exit code/ringkasan reminder, error log, disk, dan status backup.
- **Mingguan:** tinjau notifikasi gagal/tidak tertangani dan kapasitas log/storage.
- **Berkala sesuai retensi:** uji restore database serta storage privat pada staging dan catat durasi pemulihan.
- **Setiap rilis:** periksa daftar jadwal dan test reminder di staging; konfirmasi hanya ada satu scheduler aktif per instalasi.

Jika reminder tidak terkirim, jangan menandai record secara manual sebagai sudah diproses. Periksa notification table, recipient aktif, kondisi eligibility, cache lock, dan kegagalan transport/database; setelah masalah teratasi, jalankan ulang command secara terkendali.
