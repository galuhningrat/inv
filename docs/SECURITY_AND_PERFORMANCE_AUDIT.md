# SINADAS — Security & Performance Audit

Tanggal audit statis: 12 Desember 2026; pembaruan pengujian Tahap 2B: 13 Desember 2026. Kategori **terbukti** merujuk perilaku source atau test runtime yang benar-benar dieksekusi; **potensi/residual** memerlukan validasi deployment, browser, atau data lebih representatif.

## Temuan keamanan

| Severity awal | Status | Temuan / bukti | Dampak dan tindak lanjut |
|---|---|---|---|
| High (governance) | Terbukti | Role acuan `Wakil Rektor` tidak ada; role `Administrasi` ada dan hanya diberi dashboard. | Kewenangan aktor persetujuan bisa tidak sesuai proses yang dimaksud. Pemilik bisnis perlu menetapkan pemetaan sebelum perubahan permission/UAT. |
| Medium | Terbukti | `/guides` dan `/dashboard`, `/api/stats` hanya dibungkus `auth`; tidak memakai middleware modul. Konfigurasi role map dashboard ada untuk semua role yang dikenal, tetapi unknown/legacy level tetap perlu diuji. | Tinjau apakah semua authenticated account memang boleh mengakses route tersebut; tambah policy/negative test jika ada batasan lebih sempit. |
| Medium (risiko kebijakan) | Terbukti kode dan regression test lulus | `AssetPolicy::view()` mengizinkan authenticated role yang mencapai modul melihat detail lintas unit; `AssetSensitiveData` mem-mask serial, field file, dan nilai sensitif. `PhysicalAssetSensitiveScopeTest` membuktikan masking silang unit untuk keluaran yang diuji. | Metadata lintas-unit tetap mengikuti kebijakan yang ada; pemilik institusi perlu menyetujui tingkat detail yang boleh terlihat. |
| Medium | Terbukti konfigurasi | `IntangibleAssetController::downloadCertificate()` memiliki fallback unduh dari disk `public` untuk path legacy. Disk public disajikan sebagai URL storage bila file berada di sana. | Endpoint controller berotorisasi, namun file legacy dapat berpotensi diakses langsung lewat public storage tanpa Policy. Inventory/akses file legacy dan rencana pemindahan privat perlu diverifikasi sebelum remediasi. |
| Medium | Perlu runtime validation | Session config default tidak memaksa `secure` atau `encrypt`; `http_only` true dan `same_site` lax. Test membuktikan akun nonaktif gagal login dan logout membuat guest, tetapi bukan cookie HTTPS/session deployment. | Verifikasi cookie HTTPS, session expiration, rotation, dan konfigurasi deployment tanpa membuka secret. Login melakukan regenerate; logout invalidate dan regenerate CSRF token. |
| Low–Medium | Terbukti | Layout memuat Google Fonts dari domain eksternal; tidak terlihat CSP global. `ScanSecurityHeaders` memasang no-store/referrer policy hanya untuk `/scan/*`. | Dependensi third-party dan hardening header halaman lain perlu dikaji sesuai kebijakan institusi. Jangan menilai CSP tanpa memahami aset dan deployment. |

### Sertifikat legacy — hasil verifikasi Tahap 2A

- Upload saat ini menyimpan sertifikat ke disk `local` (`storage/app/private`); link UI memakai route `intangible-assets.download-certificate`. Route ada di grup middleware `auth`/`level:assets-inv`; controller memanggil Policy dan `IntangibleAssetPolicy` hanya mengizinkan Admin/Sarpras. Izin ini bersifat institusi-wide, bukan per-unit.
- Controller sebelumnya mengembalikan file dari disk `public` jika path tidak ada di disk lokal. `public/storage` terpasang sebagai junction ke `storage/app/public`, jadi aset yang ada di disk publik dapat diunduh langsung oleh web server tanpa menjalankan Laravel auth/Policy.
- Snapshot folder publik yang diperiksa berisi 4 file total (3 gambar di folder `assets` dan marker `.gitignore`); tidak ditemukan nama file/path yang mengandung `certificate`, `sertifikat`, atau `intangible`. Ini bukan bukti bahwa database tidak memiliki referensi legacy ke path dengan nama lain; database aplikasi tidak diperiksa.
- Remediasi source: fallback endpoint `public` dihapus; command `intangible:migrate-certificates` sekarang dry-run secara default dan memerlukan `--apply`, memverifikasi SHA-256 sebelum menghapus sumber publik, serta mempertahankan file publik jika konflik/verifikasi/gagal hapus.
- Regression test `IntangibleAssetTest` memakai filesystem fake untuk membuktikan default dry-run tidak memindah file, apply menyalin dan memverifikasi, salinan publik dihapus, endpoint hanya menyajikan file lokal, serta role mahasiswa lintas unit ditolak; test tersebut lulus bersama test laporan dan presentasi pada checkpoint ini.
- **Residual operasional:** command belum dijalankan pada data aplikasi. Jalankan dry-run dan tinjau laporan pada lingkungan lokal/staging yang tepat; jika file legacy terdaftar, buat backup dan jalankan `--apply` setelah persetujuan operasional. Sampai itu diverifikasi, jangan menyatakan seluruh penyimpanan publik legacy sudah bersih.

## Kontrol positif yang terlihat

- Semua route bisnis utama berada dalam `auth`; modul menggunakan `CheckUserLevel` -> Gate `access-module`; action sensitif memanggil Policy/Gate.
- Report controller memvalidasi filter, mengotorisasi tipe report, memaksa scope unit bagi role yang tidak berhak memilih unit, dan mengecilkan subrecord borrowing lintas unit.
- Borrowing policy memeriksa owner/requester dan unit; maintenance policy membatasi unit dan status; request policy memisahkan peran per tahap.
- Test source mencakup IDOR/scope aset, borrowing, QR, request item-parent matching, user privilege escalation, report scope, notifikasi privat, dan file privat.
- QR token dibuat dari 32 random bytes, URL-safe, hash untuk lookup dan ciphertext terenkripsi untuk URL; token lama dirotasi/revoke; route scan auth + throttle 30/menit, generic 404, serta no-store/referrer headers.
- `User` menyembunyikan `password` dan `remember_token`; password cast hashed. `product_key` terpisah, setter JSON menghapus field itu, test source menguji ciphertext dan pembuangan dari JSON.
- View Blade umumnya memakai `{{ }}`; dua `{!! !!}` report menyisipkan `<wbr>` setelah `e()` asset code. Export helper dan test source menyatakan sanitasi text formula; verifikasi implementasi aktual pada `ReportExportSupport` saat remediation.
- Upload utama menggunakan allowlist MIME/ekstensi dan batas ukuran; dokumen privat disimpan di disk local. Ini perlu dites terhadap MIME palsu, file polyglot, nama file, traversal, dan download authorization.

## Area uji keamanan yang disarankan

| Area | Status audit | Uji verifikasi berikutnya |
|---|---|---|
| IDOR/broken access control | Static Policy/query scopes dan regression tests tersedia; belum dieksekusi | Direct GET/POST/PUT/DELETE lintas unit, parent/child ID campur, record unit null, role tak berhak |
| Private file | Banyak controller memeriksa Policy dan memakai disk local; fallback sertifikat public terkonfirmasi | Coba URL storage langsung untuk file lama; cek attachment, signed receipt, quotation, dokumen aset, maintenance |
| XSS | Blade escaping dominan; input rich text tidak ditinjau payload per payload | Stored/reflected HTML/script di nama, uraian, kronologi, catatan, vendor, CSV/PDF |
| SQLi | Query builder dan binding JSON terlihat; ada `whereRaw` dengan binding di intangible search | Fuzz filter/order/search dan audit semua raw expression; pastikan identifier tidak disisipkan tanpa allowlist |
| Formula injection | Test source menguji helper export sanitization | Uji cell awal `=`, `+`, `-`, `@`, tab/CR pada seluruh export |
| Upload | Beberapa validasi allowlist dan limit terlihat | MIME mismatch, file besar, path lama, replacement/deletion, malware scanning, symlink |
| QR | Token auth/scope/rotation/rate limit terlihat dan test tersedia | Browser camera, leakage di referer/log/analytics, expiry/revocation dan concurrency |
| Session/auth | Regenerate login/logout terlihat | Status akun nonaktif, session fixation/reuse, idle timeout, cookie deployment flags |
| Business logic/concurrency | Transaction/lockForUpdate pada peminjaman, receipt dan keputusan request | Uji dua transaksi bersamaan pada PostgreSQL lokal test/staging; assertion konsistensi status dan inventory |
| Audit log/sensitive data | ActivityLog dan intangible audit tersedia; beberapa path telah mask field | Telusuri exception/log, export/PDF/JSON, SQL debug, notification payload untuk credentials/PII |

## Data sensitif dan scope unit

- Field sensitif yang ditemukan di domain: product key/license credential, serial number, harga/funding source, dokumen legal/sertifikat, informasi borrower, nomor kontak, bukti penerimaan, dan data audit.
- Physical helper mem-mask serial, unit file fields, batch price, purchase date, funding source, residual/economic data saat lintas unit. Controller/report harus selalu memakai masker; policy detail tetap broader.
- Intangible asset view Policy membatasi ke Admin/Sarpras. Report intangible mengeluarkan kolom metadata tanpa product key; model memisahkan key. Verifikasi JSON/API/log dan lampiran legacy masih diperlukan.
- Unit scope terlihat pada report, borrowing list/detail, maintenance list/detail, asset sensitive fields, request workflow, dan QR. Beberapa list/filter sengaja menampilkan data ringkasan lintas unit; persetujuan atas tingkat metadata tersebut perlu diuji UAT.

## Performa statis

- **Potensi full collection / memory:** `AssetController` memanggil `get()` untuk kelompok batch/aset dan membuat grouping di PHP; beberapa list inventaris tidak memakai pagination. Aset besar berpotensi menambah memory dan waktu render.
- **Query dashboard/layout:** layout memuat notification dropdown/global user data per request; dashboard menghitung beberapa statistik terpisah. Belum ada query count/timing.
- **Eager loading:** borrowing dan maintenance index menggunakan `with()`; report queries juga eager-load sebagian relasi. Preview tabel mengakses banyak relasi; perlu query-log test pada data berukuran representative untuk mencari N+1 tersisa.
- **Exports:** aset Excel memakai export query; PDF aset membatasi per bagian 500, ringkasan agregat di atas threshold; report lain mengumpulkan dataset ke memory sebelum PDF/Excel. Uji ukuran besar.
- **Index:** migration menunjukkan banyak FK/index/unique termasuk unit/periode, status, borrowing item, notification, log. Belum ada pemetaan query-to-index, EXPLAIN, cardinality, atau duplikasi indeks.
- **Caching:** config menyertakan driver array/database/file/Redis, tetapi tidak terlihat strategi cache bisnis utama pada controller yang diperiksa. Penggunaan cache bersama perlu memasukkan role/unit di cache key.
- **Frontend:** Vite assets dan 5 file JS; Google Fonts eksternal; tidak ada E2E script di package.json. Build belum dijalankan.
- **Runtime:** PHP CLI XAMPP 8.5.12 terdeteksi; konfigurasi Apache/XAMPP, OPcache, memory limit, PHP-FPM/worker, database latency, dan deployment berbeda belum diketahui.

## Keterbatasan

Audit ini bukan penilaian penetrasi dan tidak membuktikan sistem 100% aman. Tahap 2B menjalankan feature regression pada database `testing` lokal; tidak membuka `.env`, tidak menjalankan migration, dan tidak memeriksa data/deployment production. Browser/E2E, scanner, SQL `EXPLAIN`, penilaian CSP/cookie HTTPS, dan volume data institusi tetap belum diverifikasi.

## Hasil regression Tahap 2B

- `tests/Feature/Security/AuthenticationBoundaryTest.php`: login akun nonaktif ditolak dan session logout diinvalidasi.
- `PrivateFileBoundaryTest` + `IntangibleAssetTest`: guest/role tak berwenang ditolak, sertifikat pada disk `public` tidak disajikan fallback controller, dan migrasi legacy diuji dry-run/apply pada fake storage. Pemindahan data legacy nyata belum dijalankan.
- `InputAndExportBoundaryTest` + `ReportModuleTest`: tipe report injection ditolak sebelum dataset, formula prefixes `=`, `+`, `-`, `@`, tab, CR dinetralkan.
- `QrScanSecurityTest`, `PhysicalAssetSensitiveScopeTest`, borrowing/request/receipt/maintenance feature tests mencakup token QR yang tidak direfleksikan, masking data lintas unit, IDOR, private attachments, validasi upload, double submit, serta state transition.
- Tidak ada perubahan permission/Policy untuk menutup konflik kelembagaan `Administrasi`/`Wakil Rektor`; decision gate tetap terbuka dan tercatat di matriks role.
- Tidak ada temuan High/Medium runtime baru yang dapat diremediasi tanpa perubahan kebijakan pada cakupan feature test yang dijalankan. Risiko Medium konfigurasi session/deployment dan inventory public file legacy tersisa sebagai pekerjaan operasional.

Rincian bukti dan daftar file tersedia di `SECURITY_REMEDIATION_REPORT.md`.
