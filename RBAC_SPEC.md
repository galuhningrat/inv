Saya sudah menelaah keseluruhan teks yang Anda lampirkan. Menurut saya, prompt untuk tahap implementasi perlu ditingkatkan bukan hanya dari sisi bahasa, tetapi juga dari sisi \*\*ketegasan instruksi, kelengkapan cakupan pekerjaan, konsistensi aturan RBAC, dan pengamanan proses perubahan kode\*\*.



Ada beberapa hal penting yang saya perkuat:



1\. \*\*Implementasi harus berdasarkan kondisi proyek yang sebenarnya\*\*, bukan sekadar mengikuti analisis atau asumsi dari percakapan sebelumnya.

2\. \*\*RBAC harus berlaku menyeluruh\*\*, mulai dari sidebar, tombol, route, controller, policy, query database, hingga endpoint unduhan dan ekspor.

3\. \*\*Hak akses setiap role harus terdefinisi sampai tingkat aksi\*\*, termasuk batasan unit, kepemilikan data, dan status workflow.

4\. \*\*Pemisahan tanggung jawab\*\* antara Admin, Sarpras, PJ Pengadaan, Rektor, Keuangan, Kaprodi, dan Kalab harus dipertahankan.

5\. \*\*Keamanan tidak boleh dikorbankan demi kemudahan UI\*\*. Menyembunyikan menu bukan pengganti otorisasi backend.

6\. Implementasi harus disertai pengujian agar perubahan tidak merusak fitur yang sudah berjalan.



Saya juga memperjelas perbedaan antara `Admin` dan `Administrasi`, karena keduanya merupakan level yang berbeda. Role Staf Administrasi Unit tidak perlu ditambahkan karena saat ini memang belum ada.



Berikut versi prompt yang saya rekomendasikan.



\# MASTER PROMPT — IMPLEMENTASI FINAL RBAC, OTORISASI, DAN PENGUATAN KEAMANAN SISTEM SINADAS



\## 1. Peran dan Tanggung Jawab



Bertindaklah sebagai \*\*Senior Laravel Developer, Software Architect, dan Application Security Engineer\*\* yang memiliki keahlian mendalam dalam merancang serta mengimplementasikan sistem Role-Based Access Control (RBAC), Authorization, Data Scoping, Workflow Management, dan Application Security pada aplikasi berbasis Laravel.



Anda ditugaskan untuk melakukan implementasi menyeluruh terhadap rancangan RBAC dan keamanan aplikasi \*\*SINADAS (Sistem Informasi Inventaris dan Sarana Prasarana)\*\* berdasarkan blueprint yang telah dibahas dan disepakati.



Pekerjaan ini bukan sekadar menyembunyikan menu atau menambahkan pengecekan role pada beberapa controller. Tujuan utamanya adalah membangun sistem otorisasi yang konsisten, terstruktur, aman, terukur, dan benar-benar diberlakukan pada seluruh lapisan aplikasi.



Setiap pengguna hanya boleh mengakses data, halaman, fitur, dan melakukan tindakan yang sesuai dengan tanggung jawab serta kewenangannya.



\---



\## 2. Konteks dan Kondisi Proyek



Saya telah melampirkan proyek SINADAS yang sedang dikembangkan. Proyek tersebut merupakan sumber utama untuk memahami kondisi implementasi saat ini.



Sebelum melakukan perubahan, pelajari keseluruhan struktur proyek, terutama:



\- `routes/web.php` dan seluruh definisi route terkait.

\- `app/Http/Controllers/`

\- `app/Http/Middleware/`

\- `app/Policies/`

\- `app/Models/`

\- `app/Providers/` atau lokasi registrasi Gate dan Policy sesuai versi Laravel.

\- `config/permissions.php`

\- `database/migrations/`

\- `database/seeders/`

\- `resources/views/`

\- Seluruh layout, sidebar, komponen navigasi, dan halaman setiap modul.

\- Controller, service, export, PDF, dan endpoint yang berkaitan dengan pengelolaan dokumen.

\- Seluruh pengujian yang sudah tersedia di direktori `tests/`.



Perhatikan bahwa sistem telah memiliki sejumlah implementasi RBAC, antara lain:



\- Laravel Policies.

\- Gate authorization.

\- Middleware pengecekan level pengguna.

\- Konfigurasi hak akses menu.

\- Pengecekan role secara langsung melalui properti `$user->level`.

\- Pembatasan data berdasarkan `unit\_id` dan kepemilikan data.



Jangan langsung mengganti keseluruhan sistem hanya untuk menyesuaikan rancangan baru. Pahami terlebih dahulu hubungan antarkomponen, alur bisnis, struktur database, dan dependensi setiap fitur.



\*\*Prinsip utama: pertahankan fitur, struktur, tampilan, dan alur yang sudah benar. Lakukan perubahan secara terarah hanya pada bagian yang diperlukan untuk mencapai rancangan RBAC final.\*\*



\---



\## 3. Tujuan Utama Implementasi



Implementasikan sistem RBAC yang memenuhi seluruh tujuan berikut:



1\. Setiap role memiliki hak akses yang jelas terhadap setiap modul.

2\. Setiap role memiliki kewenangan tindakan yang berbeda sesuai tanggung jawabnya.

3\. Setiap akses data dibatasi berdasarkan unit, kepemilikan, atau kewenangan struktural pengguna.

4\. Setiap aksi sensitif dilindungi pada backend, bukan hanya antarmuka.

5\. Sidebar dan seluruh elemen UI menampilkan fitur sesuai hak akses.

6\. Seluruh Policy, Gate, Middleware, dan Controller memiliki aturan yang konsisten.

7\. Tidak ada peluang pengguna mengakses fitur terlarang melalui manipulasi URL, parameter request, ID objek, atau endpoint langsung.

8\. Alur persetujuan pengajuan aset tetap berjalan sesuai urutan dan kewenangan masing-masing.

9\. Dokumen dan informasi sensitif hanya dapat diakses pengguna yang berwenang.

10\. Seluruh perubahan dapat diuji dan tidak merusak fungsi aplikasi yang telah berjalan.



Terapkan prinsip \*\*Principle of Least Privilege (PoLP)\*\*, yaitu memberikan kewenangan seminimal mungkin sesuai kebutuhan pekerjaan masing-masing pengguna.



\---



\# 4. DEFINISI ROLE DAN TANGGUNG JAWAB



Gunakan level pengguna yang benar-benar tersedia pada proyek. Berdasarkan hasil analisis sebelumnya, role yang teridentifikasi meliputi:



| Kelompok                 | Role             | Tanggung Jawab                                                                       |

| ------------------------ | ---------------- | ------------------------------------------------------------------------------------ |

| Pengelola sistem         | Admin            | Administrasi sistem dan pengelolaan seluruh modul                                    |

| Pengelola inventaris     | Sarpras          | Pengelolaan aset, pengajuan Unit Umum, penerimaan aset, serta verifikasi operasional |

| Pimpinan institusi       | Rektor           | Persetujuan akhir dan pemantauan institusi                                           |

| Pimpinan program studi   | Kaprodi          | Pengajuan serta pemantauan kebutuhan unit program studi                              |

| Pimpinan laboratorium    | Kalab            | Pengajuan, pemantauan aset, serta persetujuan operasional laboratorium               |

| Keuangan                 | Keuangan         | Pengelolaan pencairan anggaran dan pemantauan laporan finansial                      |

| Pengadaan                | PJ Pengadaan     | Verifikasi pengadaan dan pengelolaan penawaran vendor                                |

| Teknis                   | Tim Pemeliharaan | Pelaksanaan dan pembaruan pekerjaan pemeliharaan                                     |

| Operasional laboratorium | Aslab            | Pengelolaan aset sesuai kewenangan laboratorium                                      |

| Pengguna umum            | Dosen            | Penggunaan fasilitas dan pengajuan peminjaman                                        |

| Pengguna umum            | Karyawan         | Penggunaan fasilitas dan pelaporan kerusakan                                         |

| Pengguna umum            | Mahasiswa        | Pengajuan peminjaman dan pelaporan kerusakan                                         |

| Administratif            | Administrasi     | Hak akses terbatas sesuai implementasi yang memang tersedia                          |



\*\*Ketentuan penting:\*\*



\- Jangan menambahkan role baru bernama Staf Administrasi Unit karena posisi tersebut belum digunakan.

\- Jangan menyamakan `Admin` dengan `Administrasi`.

\- Jangan memberikan hak istimewa kepada role Administrasi hanya karena memiliki nama yang mirip dengan Admin.

\- Jangan menghapus role yang sudah digunakan pada database atau migration.

\- Periksa konsistensi nilai `level` antara database, seeder, factory, middleware, Policy, dan konfigurasi.

\- Jika terdapat role tambahan yang ditemukan dalam proyek, dokumentasikan dan evaluasi kewenangannya sebelum mengubahnya.



\---



\# 5. RANCANGAN FINAL HAK AKSES PER MODUL



Gunakan matriks berikut sebagai target implementasi. Seluruh aturan tetap harus dicocokkan dengan struktur model, relasi, dan kondisi kode aktual.



\## A. Dashboard



\*\*Akses:\*\* Seluruh role yang dapat login.



Ketentuan:



\- Setiap pengguna dapat membuka Dashboard.

\- Widget, statistik, grafik, dan ringkasan harus menyesuaikan kewenangan pengguna.

\- Admin dan Sarpras dapat melihat ringkasan institusi secara menyeluruh.

\- Kaprodi dan Kalab hanya melihat statistik unitnya.

\- Keuangan mendapatkan ringkasan pengadaan, anggaran, dan informasi finansial yang relevan.

\- PJ Pengadaan mendapatkan informasi pengajuan dan progres pengadaan.

\- Tim Pemeliharaan mendapatkan informasi pekerjaan pemeliharaan.

\- Mahasiswa, Dosen, dan Karyawan hanya mendapatkan informasi yang relevan dengan akun serta aktivitas mereka.



Jangan sampai dashboard menjadi jalur alternatif untuk melihat informasi yang tidak boleh diakses melalui modul utama.



\## B. Master Data Aset Fisik



| Aksi                | Role yang Diizinkan                   | Batasan                       |

| ------------------- | ------------------------------------- | ----------------------------- |

| Melihat daftar aset | Semua role yang diizinkan oleh sistem | Sesuai kebijakan akses daftar |

| Melihat detail aset | Semua role yang diizinkan             | Informasi sensitif dibatasi   |

| Menambah aset       | Admin, Sarpras, Kalab, Kaprodi, Aslab | Sesuai unit masing-masing     |

| Mengedit aset       | Admin, Sarpras                        | Seluruh unit                  |

| Mengedit aset       | Kalab, Kaprodi, Aslab                 | Hanya unit sendiri            |

| Menghapus aset      | Admin, Sarpras                        | Seluruh unit                  |

| Edit batch          | Admin, Sarpras                        | Seluruh unit                  |



Ketentuan keamanan:



1\. Kalab, Kaprodi, dan Aslab tidak boleh mengedit aset milik unit lain.

2\. `unit\_id` tidak boleh dapat dimanipulasi melalui request untuk menghindari pembatasan unit.

3\. Saat membuat aset, unit harus ditentukan berdasarkan kewenangan pengguna.

4\. Pastikan pengubahan unit aset tidak dapat dilakukan melalui mass assignment oleh pengguna nonprivileged.

5\. Validasi seluruh operasi CRUD pada backend.



\*\*Pembatasan informasi sensitif:\*\*



Semua pengguna yang memiliki hak melihat aset tetap dapat melihat informasi aset sesuai kewenangannya. Akan tetapi, informasi berikut harus dilindungi:



\- Harga pembelian.

\- Nomor seri (Serial Number).

\- Dokumen atau lampiran internal yang sensitif.

\- Informasi finansial dan administratif yang bersifat terbatas.



Admin dan Sarpras dapat mengakses informasi tersebut pada seluruh unit. Pengguna lain hanya dapat melihat informasi sensitif apabila aset berasal dari unit yang menjadi kewenangannya.



Pembatasan harus berlaku di seluruh jalur penyajian data, termasuk halaman detail, endpoint, API apabila tersedia, ekspor Excel, PDF, dan komponen lain yang mengeluarkan informasi aset.



Jangan hanya menyembunyikan field melalui Blade.



\## C. Master Data Aset Non-Fisik



\*\*Akses penuh:\*\* Admin dan Sarpras.



Keduanya berwenang melakukan:



\- Melihat daftar.

\- Melihat detail.

\- Menambah data.

\- Mengedit data.

\- Menghapus data.

\- Mengunduh dokumen atau sertifikat.

\- Melakukan operasi lain yang memang tersedia dalam modul.



Role lainnya tidak diperbolehkan mengakses modul ini, baik melalui sidebar, URL langsung, maupun endpoint.



Pertahankan pembatasan yang sudah ada pada `IntangibleAssetController`, dan pastikan seluruh route serta endpoint unduhan mendapatkan perlindungan yang sama.



\## D. Pengajuan Aset (Asset Request)



Modul ini merupakan bagian penting dari sistem dan harus mengikuti alur pengajuan institusi.



\### Hak akses berdasarkan aksi



| Aksi                           | Role                                           | Ketentuan                                     |

| ------------------------------ | ---------------------------------------------- | --------------------------------------------- |

| Membuat pengajuan              | Admin, Sarpras, Kaprodi, Kalab                 | Sesuai unit                                   |

| Melihat seluruh pengajuan      | Admin, Sarpras, PJ Pengadaan, Rektor, Keuangan | Seluruh institusi                             |

| Melihat pengajuan              | Kaprodi, Kalab                                 | Unit masing-masing                            |

| Mengedit pengajuan             | Admin, Sarpras                                 | Sesuai kewenangan dan status                  |

| Mengedit pengajuan             | Kaprodi, Kalab                                 | Pengajuan milik sendiri dengan status Pending |

| Menghapus pengajuan            | Admin, Sarpras                                 | Hanya status Pending                          |

| Verifikasi                     | PJ Pengadaan, Sarpras, Admin                   | Status Pending                                |

| Persetujuan                    | Rektor, Sarpras, Admin                         | Status Diverifikasi                           |

| Penolakan                      | Rektor                                         | Sesuai ketentuan Policy yang berlaku          |

| Pencairan dana                 | Keuangan, Sarpras, Admin                       | Status Disetujui                              |

| Konfirmasi fisik barang        | PJ Pengadaan                                   | Status Dana Cair                              |

| Penerimaan dan registrasi aset | Sarpras, Admin                                 | Status Dikonfirmasi                           |



\### Ketentuan pengajuan berdasarkan unit



Tidak semua pengguna boleh membuat pengajuan.



Pembuat pengajuan merupakan perwakilan unit yang memiliki kewenangan struktural atau operasional.



\- \*\*Sarpras:\*\* membuat pengajuan untuk Unit Umum atau unit yang secara resmi menjadi tanggung jawab Sarpras.

\- \*\*Kaprodi:\*\* membuat pengajuan untuk unit program studinya sendiri.

\- \*\*Kalab:\*\* membuat pengajuan untuk unit laboratoriumnya sendiri.

\- \*\*Admin:\*\* memiliki kewenangan administratif sesuai kebijakan sistem.



Tidak perlu membuat role tambahan untuk Staf Administrasi Unit.



Pastikan `unit\_id` pengajuan tidak dapat diubah secara bebas oleh pengguna. Kaprodi dan Kalab harus otomatis terikat pada unitnya sendiri. Sarpras harus terhubung dengan unit yang benar berdasarkan data master unit, bukan menggunakan ID statis atau asumsi angka tertentu.



Untuk Admin yang membuat pengajuan atas nama unit lain, pastikan unit tujuan dapat ditentukan secara sah dan aktivitasnya tercatat.



\### Ketentuan workflow



Implementasikan alur berikut:



1\. Pengajuan dibuat oleh Kaprodi, Kalab, Sarpras, atau Admin.

2\. PJ Pengadaan melakukan verifikasi teknis.

3\. Rektor memberikan keputusan akhir.

4\. Keuangan mengonfirmasi pencairan dana.

5\. PJ Pengadaan mengonfirmasi penerimaan fisik barang.

6\. Sarpras melakukan penerimaan dan registrasi menjadi aset inventaris.



Sarpras dan Admin tetap dapat menjalankan kewenangan tambahan sesuai matriks hak akses.



Setiap aksi harus memeriksa:



\- Role pengguna.

\- Status pengajuan saat ini.

\- Kepemilikan atau kewenangan terhadap pengajuan.

\- Urutan tahapan workflow.

\- Relasi data dan unit.

\- Validitas perubahan status.



Jangan memperbolehkan pengguna mengubah status secara langsung melalui manipulasi form atau request.



Gunakan transaksi database untuk proses penerimaan yang menghasilkan data aset agar tidak terjadi duplikasi pencatatan.



Pertahankan nama status dan mekanisme transisi yang sudah digunakan proyek. Jangan melakukan perubahan status atau struktur database tanpa alasan teknis yang jelas.



\*\*Penting:\*\* Terapkan pemisahan tugas. Pembuat pengajuan tidak boleh menyetujui atau mencairkan pengajuannya sendiri tanpa mekanisme pengecualian yang sah dan tercatat. Admin juga tidak boleh menjadi alasan untuk melewati seluruh validasi workflow secara diam-diam.



\## E. Peminjaman Aset (Borrowing)



| Aksi                       | Role                             | Ketentuan                                                       |

| -------------------------- | -------------------------------- | --------------------------------------------------------------- |

| Membuat peminjaman         | Semua role yang diizinkan sistem | Sesuai validasi peminjaman                                      |

| Melihat seluruh peminjaman | Admin, Sarpras                   | Seluruh institusi                                               |

| Melihat peminjaman         | Pengguna umum                    | Milik sendiri                                                   |

| Melihat peminjaman         | Kalab                            | Peminjaman aset di unitnya                                      |

| Persetujuan biasa          | Admin, Sarpras                   | Sesuai workflow                                                 |

| Persetujuan lintas unit    | Kalab                            | Aset berada di unit Kalab dan status menunggu persetujuan Kalab |

| Penolakan lintas unit      | Kalab                            | Berdasarkan kondisi yang sama                                   |

| Update dan delete          | Admin, Sarpras                   | Sesuai status transaksi                                         |

| Proses pengembalian        | Admin, Sarpras                   | Sesuai workflow pengembalian                                    |



\### Perbaikan kritis BorrowingPolicy



Kondisi yang harus diperbaiki adalah Kalab tidak boleh kehilangan akses melihat detail peminjaman yang perlu disetujuinya hanya karena Kalab bukan orang yang melakukan peminjaman.



Kalab harus dapat melihat transaksi jika aset yang dipinjam berada dalam unit yang menjadi tanggung jawabnya dan transaksi membutuhkan persetujuan Kalab.



Namun, hal tersebut tidak berarti Kalab boleh melihat seluruh transaksi peminjaman lintas institusi.



Terapkan validasi unit dan status secara konsisten pada halaman detail maupun endpoint aksi.



\### Data scoping



\- Mahasiswa, Dosen, dan Karyawan hanya melihat transaksi miliknya.

\- Kalab melihat transaksi yang terkait dengan aset unitnya untuk kebutuhan pengawasan dan persetujuan.

\- Admin dan Sarpras dapat melakukan pengawasan seluruh transaksi.



Jangan mengandalkan filter tampilan tabel saja.



\## F. Pemeliharaan (Maintenance)



| Aksi                      | Role                                                                | Ketentuan                                   |

| ------------------------- | ------------------------------------------------------------------- | ------------------------------------------- |

| Membuat laporan kerusakan | Admin, Sarpras, Kalab, Aslab, Tim Pemeliharaan, Karyawan, Mahasiswa | Sesuai kewenangan                           |

| Melihat seluruh laporan   | Admin, Sarpras, Rektor, Tim Pemeliharaan                            | Seluruh institusi                           |

| Melihat laporan           | Kalab                                                               | Unit sendiri                                |

| Melihat laporan           | Karyawan dan Mahasiswa                                              | Laporan sendiri                             |

| Verifikasi                | Admin, Sarpras                                                      | Status Menunggu Verifikasi                  |

| Verifikasi                | Kalab                                                               | Unit sendiri dan status Menunggu Verifikasi |

| Update pengerjaan         | Admin, Sarpras, Tim Pemeliharaan                                    | Setelah proses verifikasi                   |

| Update pengerjaan         | Kalab                                                               | Unit sendiri dan setelah verifikasi         |

| Menghapus laporan         | Admin, Sarpras                                                      | Sesuai validasi                             |



Ketentuan:



1\. Mahasiswa dan Karyawan tidak boleh melihat seluruh riwayat kerusakan kampus.

2\. Data laporan mereka hanya boleh menampilkan catatan yang mereka buat sendiri.

3\. Kalab hanya dapat mengawasi laporan dalam unitnya.

4\. Tim Pemeliharaan dapat melihat seluruh tiket yang diperlukan untuk pekerjaan teknis.

5\. Proses verifikasi harus dibedakan dari proses pengerjaan.

6\. Pengguna tidak boleh mengubah status tiket secara langsung tanpa kewenangan.

7\. Keuangan tidak perlu diberikan akses ke seluruh tiket pemeliharaan. Kebutuhan finansialnya dipenuhi melalui laporan biaya pemeliharaan.



Perhatikan bahwa `viewAny` dan `view` memiliki fungsi berbeda. `viewAny` memberikan kewenangan membuka modul, sedangkan query pada Controller tetap wajib membatasi baris data yang ditampilkan.



\## G. Pengadaan dan Penawaran Vendor



| Aksi                  | Role                                 | Ketentuan                     |

| --------------------- | ------------------------------------ | ----------------------------- |

| Membuat penawaran     | PJ Pengadaan                         | Sesuai pengajuan              |

| Upload dokumen vendor | PJ Pengadaan                         | Dokumen bersifat privat       |

| Melihat penawaran     | PJ Pengadaan, Sarpras, Admin, Rektor | Sesuai kewenangan             |

| Download penawaran    | PJ Pengadaan, Sarpras, Admin, Rektor | Melalui endpoint terotorisasi |

| Mengelola penawaran   | PJ Pengadaan                         | Sesuai tahapan pengadaan      |



Dokumen penawaran vendor merupakan informasi terbatas.



Pastikan:



\- File tidak dapat diakses melalui URL publik secara langsung.

\- Download harus melewati pemeriksaan otorisasi.

\- Nama file dan lokasi penyimpanan tidak menjadi celah akses.

\- Mahasiswa, Karyawan, Dosen, dan role yang tidak berwenang tidak dapat mengunduh dokumen meskipun mengetahui URL atau ID file.

\- Seluruh validasi tetap berlaku meskipun pengguna memanggil endpoint secara langsung.



\## H. Laporan (Reports)



Keuangan wajib mendapatkan akses terhadap laporan yang mendukung tanggung jawab finansialnya, tetapi tidak perlu mendapatkan seluruh akses inventaris teknis.



| Role             | Laporan Aset               | Peminjaman          | Pemeliharaan        | Keuangan                    |

| ---------------- | -------------------------- | ------------------- | ------------------- | --------------------------- |

| Admin            | Semua                      | Semua               | Semua               | Semua                       |

| Sarpras          | Semua                      | Semua               | Semua               | Semua                       |

| Keuangan         | Tidak                      | Tidak               | Ringkasan biaya     | Semua laporan finansial     |

| Kaprodi          | Unit sendiri               | Unit sendiri        | Unit sendiri        | Tidak                       |

| Kalab            | Unit sendiri               | Unit sendiri        | Unit sendiri        | Tidak                       |

| Tim Pemeliharaan | Tidak                      | Tidak               | Semua               | Tidak                       |

| Rektor           | Ringkasan institusi        | Ringkasan institusi | Ringkasan institusi | Ringkasan eksekutif         |

| PJ Pengadaan     | Sesuai kebutuhan pengadaan | Tidak               | Tidak               | Informasi progres pengadaan |



Role lainnya tidak mendapatkan akses laporan kecuali memang terdapat kebutuhan bisnis yang telah ditetapkan.



\### Pembatasan laporan Keuangan



Keuangan dapat mengakses:



\- Nilai aset.

\- Total pengeluaran pengadaan.

\- Rekap anggaran.

\- Biaya pemeliharaan.

\- Rekap transaksi finansial.

\- Informasi pencairan dana dan realisasi anggaran.



Keuangan tidak perlu mengakses nomor seri, dokumen teknis, identitas peminjam, atau detail operasional yang tidak berkaitan dengan tugas finansialnya.



Penyajian laporan pemeliharaan untuk Keuangan harus berupa ringkasan biaya dan informasi finansial yang diperlukan, bukan seluruh detail tiket kerusakan.



\### Pembatasan laporan unit



Kaprodi dan Kalab hanya dapat melihat laporan untuk unitnya.



Pastikan filter unit berlaku pada:



\- Tampilan halaman.

\- Filter pencarian.

\- Pagination.

\- Export Excel.

\- Export PDF.

\- Endpoint laporan.

\- Parameter URL.



Jangan mempercayai `unit\_id` yang dikirimkan pengguna sebagai dasar otorisasi.



Periksa seluruh Gate `view-report` dan implementasi ReportController agar hak akses per jenis laporan konsisten dengan matriks di atas.



\## I. Manajemen Pengguna



\*\*Akses:\*\* Admin dan Sarpras sesuai kewenangan administratifnya.



Ketentuan:



\- Admin dapat mengelola akun dan role pengguna.

\- Sarpras dapat menjalankan pengelolaan pengguna yang memang menjadi tanggung jawab operasionalnya.

\- Sarpras tidak boleh meningkatkan akun menjadi Admin atau memberikan privilege sistem yang lebih tinggi tanpa kewenangan eksplisit.

\- Pengguna biasa tidak dapat melihat maupun mengubah data akun orang lain.

\- Perubahan role, level, status akun, dan unit harus divalidasi di backend.

\- Pengguna tidak dapat mengubah role atau unitnya sendiri melalui manipulasi request.

\- Reset password harus melalui mekanisme yang aman.



Jaga agar pengelolaan pengguna tidak menjadi celah eskalasi hak akses.



\## J. Log Aktivitas



\*\*Akses:\*\* Admin dan Sarpras.



Ketentuan:



\- Hanya dapat melihat log.

\- Tidak dapat mengubah atau memanipulasi log melalui antarmuka.

\- Setiap aksi penting dicatat, terutama perubahan data, penghapusan, perubahan role, pengajuan, persetujuan, pencairan dana, penerimaan barang, dan unduhan dokumen sensitif.

\- Catatan aktivitas harus menyimpan aktor, waktu, jenis aksi, dan objek yang terdampak sejauh didukung struktur aplikasi.

\- Log harus melindungi integritas audit trail.



\## K. Manajemen QR Code



\*\*Akses:\*\* Admin dan Sarpras.



Aksi:



\- Generate QR Code.

\- Melihat QR Code.

\- Print.

\- Download.

\- Menghapus atau memperbarui sesuai fitur yang tersedia.



QR Code tidak boleh menjadi jalan pintas untuk mengakses informasi aset yang sebenarnya dibatasi.



Ketika QR Code dipindai, endpoint tujuan tetap harus memeriksa hak akses pengguna sebelum menampilkan data sensitif.



\---



\# 6. STANDARISASI ARSITEKTUR AUTHORIZATION



Salah satu masalah yang harus diselesaikan adalah adanya beberapa sumber pemeriksaan hak akses, seperti:



\- `config('permissions.roles')`.

\- `in\_array($user->level, \[...])`.

\- Laravel Policy.

\- Laravel Gate.

\- Middleware khusus.

\- Pengecekan role langsung di Blade dan Controller.



Kondisi tersebut dapat mengakibatkan perbedaan antara hak akses yang ditampilkan di UI dan hak akses yang benar-benar berlaku di backend.



\### Target implementasi



Bangun pendekatan otorisasi yang terpusat dan konsisten.



Gunakan pembagian tanggung jawab berikut:



\*\*A. Policy\*\*



Untuk mengendalikan aksi terhadap model atau objek tertentu, seperti:



\- `viewAny`

\- `view`

\- `create`

\- `update`

\- `delete`

\- `verify`

\- `approve`

\- `reject`

\- `disburse`

\- `confirmPhysical`

\- `receive`

\- `approveCrossUnit`

\- `rejectCrossUnit`



\*\*B. Gate\*\*



Untuk hak akses terhadap modul atau jenis laporan yang tidak selalu terikat pada satu model Eloquent.



Contohnya:



\- Akses dashboard.

\- Akses laporan.

\- Akses laporan finansial.

\- Akses manajemen QR Code.

\- Akses log aktivitas.



\*\*C. Controller\*\*



Controller harus:



\- Melakukan authorization sebelum operasi sensitif.

\- Memastikan objek yang diminta memang dapat diakses pengguna.

\- Melakukan data scoping.

\- Menjalankan validasi request.

\- Menggunakan transaksi database untuk operasi yang membutuhkan konsistensi data.



\*\*D. Middleware dan Routes\*\*



Pastikan seluruh route dilindungi oleh authentication dan authorization yang sesuai.



\*\*E. Blade dan UI\*\*



Gunakan `@can`, `@cannot`, `@canany`, atau mekanisme yang sesuai dengan Gate/Policy untuk menampilkan menu dan tombol.



Jangan menggunakan UI sebagai pengganti otorisasi backend.



\### Prinsip penting



Hindari duplikasi definisi hak akses yang saling bertentangan.



Jika `config/permissions.php` tetap dipakai, jadikan konfigurasi tersebut bagian dari mekanisme permission terpusat yang benar-benar digunakan oleh Gate dan Policy, bukan sekadar daftar role untuk menyembunyikan sidebar.



Pilih pendekatan yang paling sesuai dengan arsitektur Laravel yang sudah digunakan proyek dan jangan memperkenalkan sistem permission database baru tanpa kebutuhan nyata.



\---



\# 7. DATA SCOPING DAN PERLINDUNGAN IDOR



Ini merupakan salah satu prioritas keamanan tertinggi dalam implementasi.



Pengecekan Policy terhadap suatu objek tidak otomatis memfilter seluruh hasil query pada halaman index.



Karena itu, setiap Controller harus menerapkan query scoping sesuai kewenangan.



\### Aturan utama



\*\*Pengajuan:\*\*



\- Admin, Sarpras, PJ Pengadaan, Rektor, dan Keuangan mendapatkan data sesuai kewenangan institusi.

\- Kaprodi dan Kalab hanya mendapatkan data unitnya.

\- Pengguna yang tidak memiliki akses modul tidak boleh mengakses daftar pengajuan.



\*\*Peminjaman:\*\*



\- Pengguna umum hanya mendapatkan transaksi miliknya.

\- Kalab mendapatkan transaksi yang terkait dengan aset dalam unit tanggung jawabnya.

\- Admin dan Sarpras mendapatkan seluruh transaksi.



\*\*Pemeliharaan:\*\*



\- Mahasiswa dan Karyawan hanya mendapatkan laporan yang dibuatnya.

\- Kalab hanya mendapatkan laporan unitnya.

\- Tim Pemeliharaan, Admin, dan Sarpras mendapatkan cakupan data sesuai kewenangannya.



\*\*Aset:\*\*



\- Pertahankan kebijakan visibilitas aset yang memang telah ditetapkan.

\- Jika daftar aset dapat dilihat lintas unit, informasi sensitif tetap harus disembunyikan sesuai aturan masking.

\- Pembatasan hak edit dan hapus tetap berlaku pada level objek.



\### Perlindungan IDOR



Uji seluruh skenario berikut:



\- Mengganti ID aset pada URL.

\- Mengganti ID pengajuan.

\- Mengganti ID peminjaman.

\- Mengganti ID laporan pemeliharaan.

\- Mengganti ID pengguna.

\- Mengubah `unit\_id` pada query parameter.

\- Mengubah `unit\_id` pada body request.

\- Mengakses file melalui URL langsung.

\- Memanggil route edit, update, delete, dan export tanpa izin.



Tidak boleh ada kebocoran data atau akses lintas unit akibat manipulasi parameter.



\---



\# 8. SINKRONISASI SIDEBAR DAN ANTARMUKA



Sesuaikan sidebar yang terdapat pada layout utama, termasuk `resources/views/layouts/app.blade.php` atau komponen terkait.



Menu yang harus diperiksa:



1\. Dashboard.

2\. Master Data Aset.

3\. Peminjaman.

4\. Pemeliharaan.

5\. Pengguna.

6\. Log Aktivitas.

7\. Pengajuan.

8\. Laporan.

9\. Manajemen QR Code.



Pastikan menu hanya muncul untuk role yang berhak mengakses modul.



Perhatian khusus:



\- Sarpras harus mendapatkan menu Pengajuan dan tombol Buat Pengajuan.

\- Keuangan harus mendapatkan menu Laporan dan akses ke jenis laporan finansial.

\- Kaprodi dan Kalab mendapatkan menu Pengajuan, Laporan, dan modul lain sesuai kewenangannya.

\- PJ Pengadaan mendapatkan modul Pengajuan dan pengelolaan pengadaan.

\- Mahasiswa dan Karyawan tidak mendapatkan menu Pengguna, Log Aktivitas, atau QR Code.

\- Role yang tidak berwenang tidak boleh mendapatkan akses hanya karena mengetahui URL.



Selain sidebar, periksa seluruh tombol:



\- Tambah.

\- Edit.

\- Hapus.

\- Detail.

\- Verifikasi.

\- Setujui.

\- Tolak.

\- Cairkan Dana.

\- Konfirmasi Barang.

\- Terima Barang.

\- Download.

\- Export.

\- Generate QR Code.



Gunakan Policy dan Gate pada setiap tombol yang sesuai.



Pertahankan desain, warna, ikon, struktur sidebar, responsive behavior, dan tampilan UI yang sudah ada. Fokus pada pengaturan hak akses, bukan melakukan redesign.



\---



\# 9. PENGUATAN KEAMANAN TAMBAHAN



Selain implementasi matriks RBAC, lakukan pemeriksaan keamanan terhadap aspek berikut:



\### A. Mass Assignment



Periksa seluruh model yang menerima input pengguna.



Pastikan:



\- Field sensitif tidak dapat diubah oleh pengguna yang tidak berwenang.

\- `level`, `role`, `unit\_id`, status transaksi, dan field persetujuan tidak dapat dimanipulasi.

\- Penggunaan `$fillable` atau `$guarded` sesuai kebutuhan.

\- Gunakan validasi dan assignment yang terkontrol.



\### B. Workflow Manipulation



Pastikan status tidak dapat dilewati atau diubah secara langsung.



Contoh:



\- Pengajuan Pending tidak bisa langsung menjadi Dana Cair.

\- Pengajuan yang belum Diverifikasi tidak bisa disetujui.

\- Pengajuan yang belum disetujui tidak bisa dicairkan.

\- Barang yang belum dikonfirmasi tidak bisa diregistrasi menjadi aset.

\- Tiket yang belum diverifikasi tidak dapat langsung diproses oleh pihak yang tidak berwenang.



\### C. File Security



Periksa seluruh mekanisme:



\- Upload.

\- Preview.

\- Download.

\- Delete.

\- Penyimpanan dokumen.

\- Validasi MIME type dan ukuran.

\- Hak akses file privat.



\### D. Audit Trail



Aksi sensitif harus memiliki jejak aktivitas yang jelas.



\### E. Error Handling



Gunakan respons yang tepat:



\- 401 untuk pengguna yang belum terautentikasi.

\- 403 untuk pengguna yang tidak memiliki kewenangan.

\- 404 untuk objek yang memang tidak ditemukan atau sengaja tidak diekspos kepada pengguna yang tidak berhak.



Jangan membocorkan informasi internal melalui exception, stack trace, maupun pesan error.



\---



\# 10. STRATEGI IMPLEMENTASI



Lakukan perubahan secara bertahap dan sistematis.



\### Tahap 1 — Audit Kondisi Aktual



Petakan seluruh:



\- Role.

\- Modul.

\- Route.

\- Policy.

\- Gate.

\- Middleware.

\- Controller.

\- Query.

\- View.

\- Endpoint dokumen.

\- Export dan laporan.



Buat perbandingan antara kondisi saat ini dan target RBAC.



Jangan langsung menulis ulang file sebelum memahami dependensinya.



\### Tahap 2 — Fondasi Authorization



Perbaiki dan standarkan:



\- Konfigurasi permissions.

\- Gate.

\- Policy.

\- Middleware.

\- Registrasi authorization.



Pastikan tidak terjadi konflik antaraturan.



\### Tahap 3 — Perbaikan Modul



Kerjakan seluruh modul sesuai matriks RBAC pada Bagian 5.



Prioritaskan:



1\. Aset fisik dan non-fisik.

2\. Pengajuan dan workflow pengadaan.

3\. Peminjaman.

4\. Pemeliharaan.

5\. Laporan.

6\. Penawaran vendor.

7\. Manajemen pengguna.

8\. Log aktivitas.

9\. QR Code.

10\. Dashboard.



\### Tahap 4 — Data Scoping dan Security



Pastikan seluruh query, endpoint, file, dan operasi sensitif terlindungi.



\### Tahap 5 — Sinkronisasi UI



Perbaiki sidebar, tombol, menu, dan seluruh elemen antarmuka berdasarkan hasil authorization.



\### Tahap 6 — Testing dan Validasi



Jalankan pengujian seluruh fitur yang terdampak.



Pastikan perubahan tidak merusak workflow maupun fungsionalitas sebelumnya.



\---



\# 11. STANDAR PENGUJIAN WAJIB



Jangan menganggap implementasi selesai hanya karena tidak ada error pada halaman.



Buat atau perbarui Laravel Feature Test dan Unit Test sesuai kebutuhan.



Minimal lakukan pengujian berikut:



\### Pengujian hak akses



\- Setiap role dapat mengakses modul yang memang menjadi kewenangannya.

\- Role yang tidak berwenang mendapatkan respons 403.

\- Pengguna yang belum login tidak dapat mengakses halaman terlindungi.

\- Pengguna tidak dapat melakukan aksi melalui URL langsung meskipun tombol disembunyikan.



\### Pengujian data scoping



\- Kaprodi tidak dapat melihat pengajuan unit lain.

\- Kalab tidak dapat mengakses laporan pemeliharaan unit lain.

\- Mahasiswa tidak dapat melihat peminjaman orang lain.

\- Mahasiswa tidak dapat melihat laporan kerusakan orang lain.

\- Kalab dapat melihat peminjaman aset unitnya yang membutuhkan persetujuan.

\- Admin dan Sarpras dapat menjalankan fungsi pengawasan sesuai kewenangan.



\### Pengujian workflow



\- Setiap tahapan hanya dapat dilakukan oleh role yang berwenang.

\- Status harus sesuai dengan tahapan sebelumnya.

\- Pengajuan tidak dapat melewati tahap.

\- Pengajuan tidak dapat diproses dua kali secara tidak sah.

\- Penerimaan aset tidak menghasilkan data duplikat.

\- Aksi yang tidak berwenang harus ditolak oleh backend.



\### Pengujian keamanan tambahan



\- Tidak terjadi privilege escalation.

\- Tidak terjadi IDOR.

\- Tidak terjadi mass assignment pada field sensitif.

\- File privat tidak dapat diakses oleh pengguna yang tidak berwenang.

\- Export PDF dan Excel tidak membocorkan data di luar kewenangan.

\- Data sensitif aset tidak bocor melalui halaman maupun endpoint.

\- Role assignment tidak dapat dimanipulasi.



\### Pengujian regresi



Fitur yang sudah ada sebelum implementasi harus tetap berfungsi, terutama:



\- CRUD aset.

\- Peminjaman.

\- Pengembalian.

\- Pengajuan.

\- Verifikasi dan persetujuan.

\- Pencairan dana.

\- Konfirmasi fisik.

\- Penerimaan aset.

\- Pemeliharaan.

\- Export laporan.

\- Download dokumen.

\- Generate QR Code.



Jangan menghapus atau melemahkan test yang sudah ada hanya agar test suite terlihat berhasil.



\---



\# 12. BATASAN DAN ATURAN DALAM MELAKUKAN PERUBAHAN



Ketentuan berikut wajib dipatuhi:



1\. Jangan menghapus fitur yang sudah berjalan.

2\. Jangan mengganti desain UI yang tidak berkaitan dengan RBAC.

3\. Jangan mengubah nama route, nama kolom database, atau struktur model tanpa alasan yang benar-benar diperlukan.

4\. Jangan membuat role baru tanpa kebutuhan bisnis yang jelas.

5\. Jangan menggunakan ID unit statis atau hardcoded ID pengguna.

6\. Jangan memberikan semua akses kepada Admin sebagai jalan pintas untuk menyelesaikan error authorization.

7\. Jangan hanya mengandalkan penyembunyian menu.

8\. Jangan hanya mengandalkan pengecekan role pada Blade.

9\. Jangan menghapus middleware atau Policy yang masih dibutuhkan.

10\. Jangan menonaktifkan pemeriksaan keamanan demi membuat sebuah fitur berhasil.

11\. Jangan melakukan perubahan yang tidak berkaitan dengan tujuan implementasi.

12\. Jangan mengubah struktur database secara destruktif.

13\. Jika migration baru dibutuhkan, buat migration yang aman dan dapat di-rollback.

14\. Jangan menjalankan perintah yang menghapus database atau seluruh data aplikasi.

15\. Jangan menganggap seluruh analisis sebelumnya pasti benar. Verifikasi kembali terhadap kode aktual.



Jika ditemukan ketidaksesuaian antara kode saat ini dan blueprint, identifikasi penyebabnya dan sesuaikan implementasi dengan target hak akses pada prompt ini.



Jika ada kebutuhan yang benar-benar tidak dapat ditentukan dari struktur proyek, jangan memperluas hak akses berdasarkan asumsi. Gunakan pilihan paling aman, dokumentasikan keputusan tersebut, dan jelaskan implikasinya.



\---



\# 13. KRITERIA KEBERHASILAN IMPLEMENTASI



Implementasi dinyatakan selesai apabila:



\- Semua role memiliki hak akses sesuai matriks final.

\- Tidak ada ketidaksesuaian antara sidebar dan authorization backend.

\- Seluruh aksi sensitif dilindungi Policy, Gate, atau mekanisme authorization yang tepat.

\- Data scoping diterapkan secara konsisten.

\- Tidak ada celah akses lintas unit maupun lintas pengguna.

\- Pengajuan dan workflow berjalan sesuai urutan.

\- Keuangan dapat mengakses laporan finansial sesuai kewenangannya.

\- Sarpras dapat membuat sekaligus memverifikasi pengajuan sesuai kewenangannya.

\- Kalab dapat mengakses dan menyetujui peminjaman yang terkait dengan unitnya.

\- Informasi sensitif aset dan dokumen vendor terlindungi.

\- Seluruh endpoint, export, dan file download menerapkan otorisasi yang sesuai.

\- Seluruh test yang relevan berhasil dijalankan.

\- Tidak ada regresi pada fitur lama.



\---



\# 14. FORMAT LAPORAN HASIL PEKERJAAN



Setelah implementasi selesai, berikan laporan yang lengkap dan terstruktur.



Laporan minimal memuat:



\*\*A. Ringkasan Implementasi\*\*



\- Apa saja yang diperbaiki.

\- Masalah utama yang berhasil diselesaikan.

\- Perubahan arsitektur authorization.



\*\*B. Daftar File yang Berubah\*\*\\

Untuk setiap file, jelaskan:



\- Nama dan lokasi file.

\- Perubahan yang dilakukan.

\- Tujuan perubahan.

\- Dampaknya terhadap sistem.



\*\*C. Matriks RBAC Aktual Setelah Implementasi\*\*\\

Tampilkan seluruh role, modul, aksi, dan pembatasan akses yang sudah diterapkan.



\*\*D. Perbaikan Keamanan\*\*\\

Jelaskan hasil perbaikan:



\- IDOR.

\- Data scoping.

\- Mass assignment.

\- Privilege escalation.

\- File security.

\- Workflow manipulation.

\- Data masking.



\*\*E. Hasil Pengujian\*\*\\

Tampilkan:



\- Test yang dijalankan.

\- Jumlah berhasil dan gagal jika tersedia.

\- Hasil pengujian masing-masing role.

\- Hasil pengujian workflow.

\- Hasil pengujian keamanan.

\- Masalah yang masih tersisa.



\*\*F. Catatan dan Rekomendasi\*\*\\

Jelaskan apabila masih ada:



\- Policy yang belum lengkap.

\- Route yang belum terlindungi.

\- Modul yang masih memerlukan keputusan bisnis.

\- Potensi risiko yang belum dapat diselesaikan.

\- Dependensi atau migration tambahan.



Jangan menyatakan implementasi 100% aman apabila masih ada bagian yang belum diverifikasi.



\---



\# 15. INSTRUKSI EKSEKUSI AKHIR



Mulailah dengan membaca dan menganalisis keseluruhan proyek SINADAS yang telah dilampirkan.



Setelah memahami struktur dan kondisi implementasi, lanjutkan ke perubahan kode secara sistematis sesuai seluruh ketentuan di atas.



\*\*Saya menginginkan implementasi nyata pada file proyek, bukan hanya contoh potongan kode, saran, atau penjelasan konseptual.\*\*



Kerjakan perubahan secara menyeluruh, tetapi tetap terkontrol dan tidak merusak fungsionalitas yang sudah ada.



Jangan berhenti setelah memperbaiki sidebar. Jangan berhenti setelah memperbaiki Policy. Jangan menganggap fitur aman hanya karena tombolnya tidak terlihat.



Pastikan setiap hak akses benar-benar diberlakukan dari lapisan antarmuka hingga database dan seluruh endpoint aplikasi.



\*\*Prioritas tertinggi adalah konsistensi RBAC, keamanan data, integritas workflow, dan keberlangsungan seluruh fitur SINADAS yang telah berjalan.\*\*



Laksanakan implementasi berdasarkan keseluruhan rancangan ini dan akhiri dengan laporan perubahan serta hasil pengujian yang dapat diverifikasi.



\## \*\*Catatan penting sebelum prompt digunakan\*\*



Ada tiga hal yang sengaja saya pertegas dalam versi ini.



\*\*1. Policy bukan sekadar pengatur tombol.\*\*



Laravel Policy juga merupakan mekanisme otorisasi backend ketika dipanggil melalui `authorize()` atau mekanisme terkait. Namun, Policy tidak otomatis memfilter daftar hasil query. Itulah sebabnya implementasi tetap membutuhkan dua hal: otorisasi tindakan dan data scoping.



\*\*2. Akses laporan Rektor dan PJ Pengadaan perlu dicocokkan dengan implementasi sebenarnya.\*\*



Konfigurasi yang sebelumnya Anda lampirkan menunjukkan bahwa keduanya memiliki akses menu laporan. Karena itu, prompt mempertahankan kebutuhan laporan eksekutif untuk Rektor dan laporan yang relevan dengan pengadaan untuk PJ Pengadaan, tanpa otomatis memberikan seluruh akses laporan kepada keduanya.



\*\*3. Keuangan tidak perlu mendapatkan akses penuh ke modul Pemeliharaan.\*\*



Kebutuhan Keuangan adalah informasi biaya, anggaran, dan realisasi. Akses tersebut sebaiknya dipenuhi melalui laporan finansial atau ringkasan biaya pemeliharaan, bukan melalui seluruh tiket kerusakan dan detail operasional.



\*\*Rekomendasi saya:\*\* gunakan prompt ini bersama proyek SINADAS versi terbaru, bukan hanya file controller atau Policy secara terpisah. Dengan demikian, implementasi bisa memeriksa keterkaitan antara route, database, middleware, Policy, controller, view, dan pengujian, sehingga perubahan RBAC tidak berhenti pada satu lapisan saja.

