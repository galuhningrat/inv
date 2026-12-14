



\# UNIFIED MOBILE-FIRST UX, SIDEBAR, PROFILE ACCESS, STICKY FILTER DRAWER \& EASYTOUCH — SINADAS STTI CIREBON



\## 1. Konteks \& Acuan Wajib

\- Workspace: `C:\\Projects\\sinadas` | Branch: `feat/mobile-ux-easytouch-unified`

\- Baca `AGENTS.md` terlebih dahulu. Pertahankan seluruh backend, RBAC, dan fitur notifikasi email yang sudah lulus 325 test.

\- Jangan membaca `.env`, jangan menjalankan reset database, dan jangan melakukan `git commit` atau `git push` sebelum dilaporkan.



\## 2. Profil Pengguna pada Navbar \& Sidebar Mobile (`resources/views/layouts/app.blade.php`)

\- \*\*Navbar Mobile (`<= 768px`):\*\*

&#x20; - Tampilkan tombol/chip \*\*Profil Pengguna\*\* yang ringkas dan dapat disentuh (`min-height: 44px`, `min-width: 44px`) di navbar mobile (menampilkan inisial avatar + badge role singkat) yang membuka dropdown profil (Nama lengkap, Role, unit, tautan `/profile/notifications`, dan tombol Logout) tanpa memotong elemen navbar lain.

\- \*\*Sidebar Mobile (`<= 768px`):\*\*

&#x20; - Gunakan `height: 100dvh; max-height: 100dvh; overflow-y: auto; overscroll-behavior: contain;` dengan padding aman `env(safe-area-inset-top)` dan `env(safe-area-inset-bottom)`.

&#x20; - Tambahkan kartu identitas \*\*User Aktif (Avatar, Nama, Role, Unit, \& tautan Pengaturan Email `/profile/notifications`)\*\* di bagian atas atau bawah sidebar mobile, serta rapikan jarak antar-menu (`min-height: 44px`, `gap: 4px`, ikon sejajar rapi).



\## 3. Bilah Pencarian \& Filter Sticky Ringkas + Collapsible Drawer di Semua Halaman Daftar

\- \*\*Cakupan Halaman:\*\* Terapkan secara konsisten pada seluruh halaman daftar utama:

&#x20; 1. `/assets-inv` (mencakup tab `Semua`, `Fisik`, dan `Non-Fisik`)

&#x20; 2. `/qrcodes`

&#x20; 3. `/borrowings`

&#x20; 4. `/maintenances`

&#x20; 5. `/requests`

&#x20; 6. `/users`

&#x20; 7. `/activity-logs`

\- \*\*Perilaku Mobile (`<= 768px`):\*\*

&#x20; - Bilah pencarian \& filter menempel (`position: sticky; top: var(--sinadas-navbar-h, 64px); z-index: 900`) dalam \*\*1 baris ramping\*\* (tinggi \~`56px–64px`) berisi:

&#x20;   1. \*\*Kotak Pencarian Utama\*\* (`flex: 1`, `min-height: 44px`, `font-size: 16px` mencegah auto-zoom mobile).

&#x20;   2. \*\*Tombol Filter (`min-width: 44px; min-height: 44px`)\*\* lengkap dengan badge jumlah filter aktif (`Filter (N)`).

&#x20; - Seluruh kontrol filter lanjutan (Unit, Status, Jenis, Kategori, Masa Berlaku, Periode, JSON attribute filter) dan tombol aksi tambahan diringkas ke dalam \*\*Collapsible Filter Drawer / Bottom Sheet\*\* (`z-index: 1050`) dengan tombol \*Terapkan\* dan \*Reset\* yang proporsional (tidak bertumpuk seperti pada tab Non-Fisik).

\- \*\*Perilaku Desktop (`>= 769px`):\*\*

&#x20; - Tampilkan seluruh input pencarian, dropdown filter, dan tombol aksi dalam bilah sticky horizontal yang rapi tepat di bawah navbar.



\## 4. Perluasan Pola EasyTouch \& Contextual Back-to-Top ke Seluruh Halaman Daftar

\- \*\*Contextual Back-to-Top (`#sinadasBackToTop`):\*\*

&#x20; - Tersedia global di seluruh halaman daftar; tersembunyi saat di puncak halaman dan muncul halus setelah scroll melewati `320px`.

&#x20; - Ukuran `48px × 48px`, kontras tinggi (Light \& Dark Mode), umpan balik `:active`, dan posisi aman (`right: 20px; bottom: calc(20px + env(safe-area-inset-bottom, 0px))`).

\- \*\*Perluasan EasyTouch ke Seluruh Halaman Daftar:\*\*

&#x20; - Perluas menu mengambang EasyTouch (yang sebelumnya hanya ada di `/assets-inv`) agar tersedia secara konsisten di seluruh halaman daftar utama dengan aksi kontekstual halaman (seperti \*Tambah Data Baru\*, \*Buka Filter\*, \*Ekspor / Cetak\*, dan \*Kembali ke Atas\*), ditempatkan tertib di atas tombol Back-to-Top (`bottom: calc(80px + env(safe-area-inset-bottom, 0px))`) sehingga tidak pernah saling menimpa.

&#x20; - Tambahkan `padding-bottom: 96px` pada pembungkus akhir tabel/pagination agar baris terakhir tidak tertutup tombol mengambang.



\## 5. Standar Ukuran RPL, HCI \& ADPL + Dokumentasi (`docs/MOBILE\_LIST\_UX\_SPEC.md`)

\- Touch target minimum `44px × 44px` dengan `gap >= 8px`; teks isi `>= 14px`, label sekunder `>= 12px`, `line-height: 1.5`; urutan `z-index` tertib (`tabel: 1`, `sticky filter: 900`, `back-to-top: 940`, `easy-touch: 945`, `navbar: 950`, `sidebar: 1000`, `filter drawer/modal: 1050`).

\- Buat dokumentasi spesifikasi interaksi dan ukuran elemen di \*\*`docs/MOBILE\_LIST\_UX\_SPEC.md`\*\*.



\## 6. Verifikasi Akhir

\- Jalankan `php artisan view:clear`, `php artisan test` pada `127.0.0.1:5432 / sinadas\_testing`, `npm run build -- --configLoader runner`, dan `git diff --check`.


## 7. Catatan Implementasi dan Verifikasi Aktual

Dokumen persyaratan ini sudah ada sebagai perubahan lokal sebelum pekerjaan dimulai. Bagian sebelumnya dipertahankan; status aktual implementasi dicatat di sini dan rincian daftar berada di `docs/MOBILE_LIST_UX_SPEC.md`.

- Navbar mobile kini menampilkan akses avatar/profil; dropdown menampilkan nama, role, unit, pengaturan notifikasi, dan logout melalui form POST ber-CSRF. Sidebar menampilkan identitas akun, tautan pengaturan email, safe area, tinggi `100dvh`, dan scroll internal.
- Sticky search/filter dibentuk hanya ketika search/filter sudah tersedia. Aset mempertahankan tab dan filter yang berbeda; peminjaman, pemeliharaan, pengguna, dan log mempertahankan form/parameter GET. QR hanya memiliki search. Index pengajuan tidak memiliki search/filter aktual, sehingga tidak dibuat filter baru.
- EasyTouch dan Back-to-Top menggunakan komponen layout bersama, target sentuh 48 px, dan tindakan kontekstual yang ditemukan pada halaman aktif. Ruang bawah daftar ditambah agar kontrol mengambang tidak menutupi konten.
- Token tema dan aturan Dark Mode untuk komponen umum ditambahkan. Aturan hanya menetralkan warna inline netral yang dikenal; warna status dipertahankan. Detail status visual untuk setiap halaman masih perlu diperiksa langsung.
- Build Vite berhasil, `view:clear` berhasil, `git diff --check` bersih, dan `php artisan test` lulus dengan 326 test / 1.821 assertion.
- Visual QA belum selesai: Playwright menuju halaman aset tetapi sesi dialihkan ke `/login`. Tangkapan layar yang diberikan dipakai sebagai audit awal, bukan bukti visual pascaimplementasi. Viewport dan tema yang belum dibuka langsung tercatat di spesifikasi list UX.
- Tidak ada automated browser/E2E test untuk interaksi frontend baru; suite Laravel yang lulus tidak membuktikan klik/fokus/filter pada browser.



