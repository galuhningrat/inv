# SINADAS User Profile Specification

## 1. Latar belakang dan ruang lingkup

Halaman profil menyatukan identitas akun, perubahan informasi pribadi yang diizinkan, keamanan kata sandi, tautan pengaturan notifikasi, serta preferensi tema. Halaman profil mengelola akun yang sedang login dan tetap terpisah dari `/users`, yang digunakan untuk administrasi pengguna.

Implementasi tidak menambahkan tabel atau migration baru. Identitas organisasi tetap dikelola melalui proses administrasi pengguna.

## 2. Kondisi awal yang diaudit

- Model `User` menggunakan autentikasi session Laravel dan trait `Notifiable`, `SoftDeletes`, serta factory.
- Field akun yang relevan: `name`, `username`, `email`, `level`, `avatar`, `status`, `unit_id`, `email_verified_at`, `email_notifications_enabled`, dan `email_notification_preferences`.
- Relasi organisasi yang tersedia adalah `User::unit()`. Model tidak mempunyai relasi khusus `prodi()` atau `lab()`; konteks prodi/laboratorium hanya dapat muncul sebagai Unit jika datanya memang dimodelkan di sana.
- Avatar sudah dikelola oleh modul admin melalui disk `public`, folder `avatars/`, validasi image JPG/PNG/GIF dan batas 2 MB. Accessor `avatar_url` memeriksa keberadaan file lalu memakai `assets/admin.png` sebagai fallback.
- Pengelolaan pengguna memakai `UserPolicy` dan konfigurasi permission SINADAS sendiri, bukan package role/permission. Tidak ada fitur profil `/profile` sebelum perubahan ini.
- Pengaturan notifikasi telah tersedia pada `/profile/notifications` melalui `ProfileEmailNotificationController`; route dan logika preferensi/verifikasi tetap digunakan.
- Tombol tema navbar sudah mengubah kelas `dark-mode` dan menyimpan state ke `localStorage('darkMode')`. Tidak ada penyimpanan tema per-user di server.
- Login memeriksa akun berstatus `Aktif`. Kebijakan password yang dipakai modul pengguna adalah minimum 6 karakter dan password disimpan melalui hashing Laravel.
- Logout resmi memakai `POST /logout`, mengakhiri sesi, meregenerasi token CSRF, lalu mengarahkan pengguna ke login.

## 3. Alur profile dropdown

Profile dropdown pada navbar menampilkan foto, nama, username, role, serta Unit jika tersedia. Tautan utamanya adalah Profil Saya; tautan Pengaturan Notifikasi Email tetap tersedia. Tindakan Keluar menggunakan form `POST` dan token CSRF yang sama dengan route logout resmi.

Dropdown dibuka oleh elemen native `<details>/<summary>`, ditutup browser saat tautan dipilih, ditutup melalui klik di luar, dan dapat ditutup dengan Escape (fokus dikembalikan ke trigger). Lebar dropdown dibatasi agar muat pada viewport mobile. Komponen mengikuti variabel tema SINADAS untuk Light dan Dark Mode.

## 4. Struktur halaman profil

`/profile` menampilkan ringkasan akun, navigasi bagian, identitas, keamanan akun, tautan pengaturan notifikasi email, serta tema aplikasi. Navigasi menjadi kolom di desktop dan dapat digeser horizontal di mobile. Input dan tombol memenuhi target sentuh sekitar 44 px; gaya warna mengambil token tema global.

Bagian ringkasan menunjukkan nama, username, email, role, Unit, status akun, dan status verifikasi email. Tidak ada token, password, hash, atau session identifier yang ditampilkan.

## 5. Pemetaan sumber data dan kewenangan

| Data | Sumber | Akses pada profil |
| --- | --- | --- |
| Nama lengkap | `users.name` | Dapat diubah sendiri, wajib, maksimum 255 karakter |
| Username | `users.username` | Read-only |
| Email institusi | `users.email` | Read-only; perubahan email perlu alur verifikasi dan saat ini tidak disediakan untuk self-service |
| Role | `users.level` | Read-only |
| Unit kerja | `users.unit_id` → `User::unit()` (`units.name`, `units.type`) | Read-only |
| Prodi/Laboratorium | Tidak ada relasi terpisah pada model User | Tidak ditampilkan sebagai field terpisah |
| Foto profil | `users.avatar`, URL dari accessor `avatar_url` | Dapat diganti sendiri dengan file image valid |
| Status akun | `users.status` | Read-only |
| Verifikasi email | `users.email_verified_at` | Read-only; tindakan verifikasi tetap di pengaturan email |
| Preferensi email | `users.email_notifications_enabled`, `users.email_notification_preferences` | Dikelola route notifikasi yang sudah ada |
| Preferensi tema | Browser `localStorage('darkMode')` | Tombol profil memakai `toggleDarkMode()` global yang sama |

Tidak ada field nomor telepon atau preferensi pengingat yang didukung untuk diedit pada model saat ini, sehingga kontrol semu tidak dibuat.

## 6. Pembaruan identitas dan avatar

Route `PATCH /profile` hanya memvalidasi `name` dan `avatar`, lalu menyimpan daftar field tersebut secara eksplisit pada `request->user()`. Parameter `user_id`, role, unit, username, email, dan status yang disisipkan pada request diabaikan dan tidak dipakai saat memilih akun.

Avatar menerima image JPG/PNG/GIF maksimum 2 MB dan disimpan dengan nama yang dibuat Laravel ke disk `public` dalam folder `avatars/`. Avatar lama dihapus setelah perubahan database berhasil; file baru dibersihkan jika penyimpanan database gagal. Tidak ada migration atau storage privat baru.

## 7. Keamanan akun dan kata sandi

Route `PUT /profile/password` mewajibkan `current_password:web`, password baru minimum 6 karakter, konfirmasi, dan password baru berbeda dari password saat ini. Route memakai CSRF dan throttle 5 permintaan per menit. Model `User` memiliki cast `hashed`, jadi password baru di-hash oleh Laravel ketika disimpan. Tidak ada password yang dimasukkan ke log atau response.

Setelah berhasil, session pengguna saat ini tetap terautentikasi dan form kembali kosong. Audit kode tidak menemukan pemanggilan `Auth::logoutOtherDevices` atau pencabutan session perangkat lain pada alur yang tersedia; karena itu pesan keberhasilan menyatakan bahwa sesi perangkat lain tidak dicabut.

## 8. Pengaturan notifikasi email

Profil menampilkan status global notifikasi dan verifikasi secara ringkas, kemudian mengarahkan ke `/profile/notifications` untuk preferensi kategori dan tindakan verifikasi. `ProfileEmailNotificationController`, daftar kategori, validasi, penyimpanan, mailer, dan endpoint verification tidak diduplikasi atau diubah oleh profil.

Controller notifikasi mengambil pengguna dari request terautentikasi, bukan menerima `user_id` sebagai target. Route yang ada tetap berada di middleware `auth`; permintaan verifikasi tetap memiliki throttle-nya sendiri.

## 9. Preferensi tampilan

Kontrol tema pada halaman profil memanggil `toggleDarkMode()` yang sama dengan navbar. Fungsi global tersebut mengubah kelas pada `html`/`body`, menyimpan `darkMode` pada localStorage, dan memperbarui ikon navbar. Halaman profil menampilkan state Light/Dark aktif; tidak ada kolom database atau sumber preferensi tema kedua.

## 10. Route dan komponen

| Method | Path | Nama route | Tanggung jawab |
| --- | --- | --- | --- |
| GET | `/profile` | `profile.show` | Menampilkan profil sendiri |
| PATCH | `/profile` | `profile.update` | Mengubah nama dan/atau avatar sendiri |
| PUT | `/profile/password` | `profile.password.update` | Mengubah password sendiri; throttle 5/menit |
| GET | `/profile/notifications` | `profile.notifications.edit` | Halaman preferensi email yang sudah ada |
| PUT | `/profile/notifications` | `profile.notifications.update` | Menyimpan preferensi email yang sudah ada |
| POST | `/profile/notifications/verification` | `profile.notifications.verification` | Mengirim email verifikasi yang sudah ada |
| POST | `/logout` | `logout` | Logout resmi aplikasi |

Komponen utama: `ProfileController`, `ProfileEmailNotificationController`, `User`, `UserPolicy`, `resources/views/profile/show.blade.php`, `resources/views/profile/notifications.blade.php`, navbar `layouts/app.blade.php`, dan gaya navbar `partials/mobile-ux-styles.blade.php`.

## 11. Batas otorisasi dan keamanan

Route `/profile` dan aksi profil berada dalam middleware `auth`. Route notifikasi tetap dilindungi autentikasi sesuai implementasi yang ada, sedangkan tautan verifikasi email tetap memakai route bertanda tangan dan throttle yang telah ada. `UserPolicy::viewOwnProfile` dan `updateOwnProfile` hanya mengizinkan actor yang sama dengan target. Controller memilih target langsung dari `$request->user()` dan route profil tidak mempunyai parameter user.

Tidak ada perubahan role, permission, unit, status, username, atau email melalui endpoint profil. Tes juga mengirim nilai manipulasi tersebut dan memverifikasi bahwa nilai tidak berubah. Akun role non-administratif dapat mengakses profil sendiri tetapi tetap tidak memperoleh akses ke `/users`.

## 12. Skenario pengujian

`tests/Feature/UserProfileTest.php` mencakup:

1. Identitas, status, dan status verifikasi pada profil akun aktif.
2. Akses pengguna Mahasiswa ke profil sendiri serta penolakan modul `/users`.
3. Redirect guest untuk halaman dan aksi profil.
4. Penolakan policy lintas akun dan query `user_id` tidak memilih akun lain.
5. Pembaruan nama/avatar sendiri, pengabaian field terlindungi, dan penggantian file avatar lama.
6. Penolakan nama terlalu panjang dan upload PDF.
7. Perubahan password dengan password saat ini benar, hashing, session tetap aktif, dan response tidak mengandung password baru.
8. Password saat ini salah, password baru terlalu pendek/sama, dan konfirmasi tidak cocok.
9. Link profile dropdown, notifikasi, logout CSRF, dan handler Escape.
10. Preferensi notifikasi hanya berubah untuk pengguna yang terautentikasi.

Tes proyek dijalankan menggunakan konfigurasi `phpunit.xml` ke `127.0.0.1:5432 / sinadas_testing`. Tidak ada reset database atau seeding operasional.

## 13. Hasil verifikasi aktual

- `php artisan test --filter=UserProfileTest`: 10 test lulus, 72 assertion.
- `php artisan test`: 336 test lulus, 1.893 assertion, durasi 101,16 detik.
- `php artisan view:clear`: berhasil.
- `git diff --check`: bersih.
- Browser QA dilakukan pada server lokal yang secara eksplisit memakai `DB_HOST=127.0.0.1`, port 5432, database `sinadas_testing`, session file, dan URL lokal. Akun sementara digunakan lalu dibersihkan setelah QA.
- Halaman profil diperiksa pada viewport 360×800, 390×844, 400×840, 768×900, 769×900, dan 1366×768 pada Light Mode dan Dark Mode. Pengukuran `documentElement.scrollWidth` tidak melebihi lebar viewport pada seluruh kombinasi. Navigasi bagian di mobile memang dapat digeser horizontal sebagai kontrolnya sendiri.
- Dropdown profil dicoba pada mobile dan desktop: menu terbuka, berada di dalam lebar viewport, ditutup oleh Escape dengan fokus kembali ke trigger, dan ditutup saat mengklik kontrol tema di luar menu. Link profil/notifikasi dan form logout terlihat.
- Tema di halaman profil dicoba; kelas `dark-mode`, `localStorage('darkMode')`, teks status, dan status aksesibel kontrol tersinkron. Toggle kata sandi juga dicoba dan mengubah input antara `password` dan `text`.
- Konsol browser tidak melaporkan error setelah halaman berhasil dimuat. Pemeriksaan visual berupa screenshot dilakukan pada desktop 1366×768 Light Mode dan mobile 360×800 Dark Mode.

## 14. Batasan dan pengembangan mendatang

- Tidak ada relasi Prodi/Laboratorium langsung dari User; jika perlu label khusus, model dan aturan organisasi perlu ditentukan terlebih dahulu.
- Email institusi tidak dapat diubah sendiri karena jalur profil tidak mempunyai validasi uniqueness serta proses ulang verifikasi untuk perubahan email.
- Tidak ada pencabutan semua sesi lain pada alur password yang ada.
- Pemeriksaan visual di atas mencakup halaman profil serta navbar. Halaman modul lain tidak diubah dan tidak termasuk inspeksi visual ini.
