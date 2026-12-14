# SINADAS Mobile List UX Specification

Tanggal implementasi: 14 Desember 2026  
Ruang lingkup: daftar aset, QR Code, peminjaman, pemeliharaan, pengajuan, pengguna, dan log aktivitas.

## Tujuan dan temuan awal

Tangkapan layar yang diberikan memperlihatkan sidebar mengambil sebagian besar layar pada lebar 400 px, tombol dan isi navbar berdesakan, kolom aset terpotong pada sisi kanan, dan beberapa tombol mengambang bertumpuk di atas daftar. Pemeriksaan kode menemukan sticky behavior lama mengandalkan selector generik, `overflow: visible !important` pada banyak parent, sementara EasyTouch dan handler drag hanya ditanam pada view aset. Pencarian/filter aktual berbeda antarhalaman; tidak semua daftar memiliki filter.

Desain menggunakan progressive disclosure: pencarian tetap ringkas dan terlihat, sedangkan filter yang memang sudah tersedia ditempatkan dalam sheet. Ini mengurangi scroll awal pada layar kecil tanpa menghapus kontrol, mempertahankan label yang dikenal pengguna, dan menjaga fungsi form GET. Ukuran kontrol sentuh 44 px, jarak filter 8–12 px, dan sticky search berfungsi sebagai penanda lokasi serta akses cepat saat daftar panjang.

## Halaman dan kontrol aktual

| Route | Search/filter yang ditemukan | Perilaku implementasi |
|---|---|---|
| `/assets-inv` | Search aset dan filter unit/status/jenis pada tab fisik/semua; form kategori dan atribut khusus pada tab non-fisik | Search tetap di bar; kontrol lanjutan masuk drawer; tombol Terapkan memakai `applyFilters()` untuk aset fisik; tab `view` dipertahankan oleh query aktif atau form |
| `/qrcodes` | Search QR; tidak ada filter lanjutan | Search mendapat bar sticky; tombol Filter disembunyikan |
| `/borrowings` | Form GET `q` dan `status` | Search berada pada bar; status dan tombol Apply/Reset pada drawer, submit tetap melalui form GET |
| `/maintenances` | Form GET status | Status berada di drawer; Apply mengirim form GET |
| `/users` | Unit dan jumlah per halaman | Kontrol ditempatkan di drawer; navigasi GET mempertahankan `per_page`; Reset hanya membersihkan unit |
| `/activity-logs` | Search dan form GET, parameter modul tersembunyi | Search sticky; parameter modul tetap berada pada form; tidak ada filter tambahan palsu |
| `/requests` | Tidak ditemukan search/filter pada view index | Tidak ditambahkan kontrol filter fiktif; EasyTouch dan Back-to-Top tetap tersedia |

## Search, sticky bar, dan filter sheet

`resources/js/mobile-list-ux.js` menyesuaikan struktur DOM yang sudah ada untuk route daftar yang ditargetkan. Modul hanya diubah ketika search atau kontrol filter tersedia. Search dipindahkan ke toolbar sticky dan mempertahankan asosiasi dengan form GET melalui atribut `form`. Filter asli dipindahkan ke drawer tanpa mengganti nama parameter backend. Kontrol `onchange` langsung dilepas selama berada dalam drawer agar pengguna dapat meninjau pilihan sebelum menerapkan.

Pada viewport sampai 768 px, toolbar menempel di bawah tinggi navbar yang diukur pada saat halaman dimuat. Tombol menampilkan hitungan select/input filter yang benar-benar berisi nilai, tidak menghitung search, `per_page`, parameter tab/modul, atau kontrol kosong. Drawer memiliki judul, tutup, Terapkan, Reset, safe area bawah, role dialog, focus trap, body scroll lock, dan ditutup oleh Escape atau klik backdrop. Reset mempertahankan parameter alur seperti `view`/`module`; ukuran halaman pengguna juga tetap dipertahankan.

Pada viewport mulai 769 px, kontrol tetap tampil inline dan toolbar membungkus ketika ruang tidak cukup. Wrapper tabel mempertahankan horizontal scroll untuk tabel lebar; overflow horizontal halaman dipotong pada wrapper utama dengan `overflow-x: clip`, bukan dengan menjadikan seluruh parent scroll container.

## EasyTouch dan Back-to-Top

EasyTouch tunggal dirender oleh layout pada tujuh route index target. Aksi dibuat dari kontrol yang benar-benar tersedia: tautan/tombol create yang dirender RBAC, tautan export/cetak yang ditemukan, fungsi ekspor/pilih aset jika tersedia, lokasi filter, dan kembali ke atas. Tombol dengan aksi yang tidak tersedia tidak dibuat. Aksi memakai elemen `<button>`, target sentuh minimal 44 px, label aksesibel, serta `aria-expanded`.

Back-to-Top berada di layout dan tersembunyi sampai `window.scrollY > 320`; klik menggulir `window` ke atas dan memakai gerakan otomatis jika `prefers-reduced-motion` aktif. Audit CSS tidak menemukan container daftar yang menjadi scroll root terpisah; `.content-area` tidak lagi membuat scroll container horizontal. Kontainer tabel tetap dapat digeser horizontal. Area bawah daftar memiliki ruang 144 px agar dua tombol mengambang tidak menutupi baris terakhir.

## Safe area, ukuran, dan layering

- Navbar tetap sticky, mengukur tinggi aktual, menyingkat judul dengan ellipsis, serta menjaga hamburger, notifikasi, tema, dan profil minimal 44 × 44 px.
- Sidebar mobile memakai `100dvh` dengan fallback `100vh`, safe area atas/bawah, scroll internal, identitas pengguna, role, unit jika ada, dan tautan preferensi email.
- Lapisan aktual: toolbar sticky `900`; Back-to-Top dan EasyTouch `940`; menu EasyTouch `945`; navbar `950`; backdrop `1000`; sidebar `1001`; filter sheet `1050`; dropdown profil `1200`. Modal aplikasi mengikuti aturan modal lama dan perlu pemeriksaan visual khusus bila dibuka bersamaan.
- Tabel mempertahankan pembungkus scroll horizontal agar kolom tidak dipaksa menjadi terlalu sempit.

## Light Mode, Dark Mode, dan aksesibilitas daftar

Token `--surface`, `--surface-muted`, `--text-muted`, dan `--focus-ring` memakai palet tema yang sudah ada. Komponen toolbar, drawer, form, tabel, notifikasi, dan dropdown mengikuti token. Normalisasi Dark Mode untuk template lama dibatasi pada warna netral inline yang dikenal (permukaan putih/slate muda dan teks slate gelap); warna status operasional berwarna tidak dinetralkan. Theme switcher menghormati nilai `localStorage` true maupun false, tetap memakai fallback kelas sesi jika belum ada preferensi browser.

Fokus keyboard memiliki outline, tombol panel mengumumkan statusnya, Escape menutup panel, dan media reduced-motion dihormati. Search memakai font 16 px untuk menghindari zoom otomatis browser mobile.

## Verifikasi dan batas yang diketahui

- `npm run build -- --configLoader runner`: berhasil.
- `php artisan view:clear`: berhasil.
- `php artisan test`: 326 test lulus, 1.821 assertion; konfigurasi `phpunit.xml` menunjukkan PostgreSQL lokal `127.0.0.1`, database `sinadas_testing`.
- `git diff --check`: bersih.
- Browser Playwright diarahkan ke `http://127.0.0.1:8000/assets-inv`, tetapi aplikasi mengalihkan sesi browser terpisah ke `/login`. Tidak ada kredensial yang dimasukkan; navigasi autentikasi dan visual inspection halaman internal tidak dijalankan.
- Suite Laravel memvalidasi aplikasi yang ada, tetapi tidak menguji interaksi DOM baru pada drawer, EasyTouch, navbar, atau tema. Tidak ada automated browser/E2E test untuk perubahan frontend ini pada tahap ini.
- Screenshot pengguna menjadi bukti audit awal pada viewport 400 × 840 px. Viewport 360 × 800, 390 × 844, 768, 769, dan 1366 px serta kedua tema belum diuji visual langsung. Tidak ada klaim bahwa pemeriksaan visual browser telah lulus.
- `requests.index` belum memiliki search/filter di implementasi aktual; kontrol tersebut tidak dibuat di sisi klien. Tombol create atau export hanya muncul untuk tindakan yang benar-benar tersedia dan diizinkan pada halaman.
- Sisa inline color dan komponen khusus pada halaman detail/form yang tidak tampil pada daftar masih memerlukan inspeksi visual per halaman. Audit CSS umum tidak membuktikan seluruh kombinasi tema, dialog, dan plugin pihak ketiga secara visual.
