# Dokumentasi Audit RBAC, Hak Akses CRUD, Struktur Unit, & Keamanan Sistem SINADAS

- **Sistem:** SINADAS — Sistem Informasi Inventaris dan Administrasi Aset (Sekolah Tinggi Teknologi Indonesia Cirebon)
- **Tanggal Pembaruan:** 31 Desember 2026
- **Commit Referensi:** `de49aad`, `689e531`, `337c925`, `cc0e556`

---

## 1. Daftar Resmi Peran (`users.level`) & Ruang Lingkup Unit

Sebanyak **11 peran kanonik** ditetapkan di `config/permissions.php`. Peran lama `PJ Pengadaan` dan `Tim Pemeliharaan` telah dikonsolidasikan ke dalam peran tunggal **`Sarpras`** dengan pemisahan kewenangan berbasis unit spesialisasi (*Segregation of Duties*).

| No. | Level / Jabatan | Ruang Lingkup Unit (`unit_id`) | Kolom Identitas Wajib / Opsional | Keterangan Kewenangan Utama |
|---|---|---|---|---|
| **1** | `Admin` | Global (tanpa unit) | `NIP / NIDN` (Wajib) | Akses penuh seluruh modul, konfigurasi, dan manajemen semua pengguna. |
| **2** | `Sarpras` | 3 Unit Spesialisasi Sarpras | `NIP / NIDN` (Wajib) | Akses modul operasional dengan pemisahan kewenangan ketat per unit spesialisasi (lihat Bagian 2). |
| **3** | `Rektor` | `Rektorat` | `NIP / NIDN` (Wajib) | Pengesahan pengadaan, persetujuan peminjaman lintas unit/institusi, review laporan emergensi, & laporan eksekutif. |
| **4** | `Kaprodi` | 3 Program Studi (`TM`, `TE`, `TI`) | `NIP / NIDN` (Wajib) | Pengelolaan aset Prodi, usulan pengadaan Prodi, verifikasi pemeliharaan Prodi, & sanksi akademik peminjam. |
| **5** | `Kalab` | 3 Laboratorium (`LABKOM`, `LABEL`, `LABMS`) | `NIP / NIDN` (Wajib) | Pengelolaan aset & lisensi Lab, persetujuan peminjaman Lab (bersama Aslab), & verifikasi pemeliharaan Lab. |
| **6** | `Aslab` | 3 Laboratorium (`LABKOM`, `LABEL`, `LABMS`) | `NIM / NIP / NIDN` (Opsional) | Verifikasi peminjaman Lab (bersama Kalab), serah terima/pengembalian Lab, & pemantauan aset Lab (*read-only*). |
| **7** | `Dosen` | 3 Program Studi + `Unit Mata Kuliah Umum (MKU/MKDU)` | `NIP / NIDN` (Wajib) | Peminjaman aset/ruangan & pelaporan kerusakan aset. |
| **8** | `Karyawan` | 5 Unit Operasional & Layanan (`K3L`, `SDM`, `Kemahasiswaan`, `UPT TI`, `UPT Perpustakaan`) | `NIP / NIDN / NISN / NIK` (Wajib) | Peminjaman aset/ruangan & pelaporan kerusakan aset. |
| **9** | `Mahasiswa` | 3 Program Studi (`TM`, `TE`, `TI`) + `Rombel / Kelas *` | `NIM` (Wajib) | Peminjaman aset/ruangan & pelaporan kerusakan aset (tanpa akses Master Data Aset). |
| **10** | `Keuangan` | `Unit Administrasi Umum & Keuangan (BAUK)` | `NIP / NIDN` (Wajib) | Pencairan dana pengadaan (`disburse`), audit pengadaan, & laporan keuangan/pemeliharaan. |
| **11** | `Administrasi` | `BAUK` & `Unit Pelaksana Administrasi Akademik (BAAK)` | `NIP / NIDN` (Wajib) | Akses Dashboard & dukungan tata usaha administrasi. |

*(Catatan: Pejabat struktural yang merangkap tugas mengajar memiliki 2 akun terpisah: akun jabatan struktural dan akun `*_dosen` dengan `level = 'Dosen'` serta nomor NIDN yang identik).*

---

## 2. Pemisahan Kewenangan (*Segregation of Duties*) pada 3 Unit Spesialisasi `Sarpras`

Setiap pengguna dengan `level = 'Sarpras'` wajib terikat ke salah satu dari **3 unit spesialisasi** berikut (`app/Models/User.php`, `AssetRequestPolicy.php`, `MaintenancePolicy.php`), dan label unitnya otomatis ditampilkan pada UI, dokumen persetujuan, serta jejak audit (`ActivityLog`):

1. **`Unit Perencanaan & Pengadaan (Procurement)` (`PRG`):**
   - Mengajukan usulan pengadaan (`AssetRequestPolicy::create`), memverifikasi usulan unit (`verify`), mengonfirmasi penerimaan barang pengadaan (`confirmPhysical`), serta menyelesaikan layanan (`completeService`).
   - Diblokir dari eksekusi teknis perbaikan aset (`MaintenancePolicy::update` / `manageEmergency`) dan penghapusan master aset.
2. **`Unit Inventarisasi & Pergudangan (Aset)` (`INV`):**
   - Mengelola pencatatan kode barang, pelabelan QR Code, mutasi, serta penghapusan aset rusak (`AssetPolicy::delete`).
   - Diblokir dari verifikasi/konfirmasi pengadaan maupun eksekusi perbaikan teknis.
3. **`Unit Pemeliharaan & Perbaikan (Maintenance)` (`MNT`):**
   - Memverifikasi laporan pemeliharaan (`MaintenancePolicy::verify`), menangani perbaikan reguler (`update`), serta mengaktifkan dan mengelola respons darurat (`activateEmergency`, `manageEmergency`).
   - Diblokir dari verifikasi/konfirmasi pengadaan maupun penghapusan master aset.

---

## 3. Matriks Hak Akses Modul & Operasi CRUD

| Modul / Fitur | `Admin` | `Sarpras` | `Rektor` | `Kaprodi` | `Kalab` | `Aslab` | `Keuangan` | `Dosen` | `Karyawan` | `Mahasiswa` | `Administrasi` |
|---|---|---|---|---|---|---|---|---|---|---|---|
| **Dashboard** | Lihat | Lihat | Lihat | Lihat | Lihat | Lihat | Lihat | Lihat | Lihat | Lihat | Lihat |
| **Master Data Aset Fisik** | CRUD | CRUD *(INV)* / Lihat | Lihat | CRUD *(Unit)* | CRUD *(Unit)* | Lihat *(Unit)* | Tidak | Tidak | Tidak | Tidak | Tidak |
| **Aset Non-Fisik & Lisensi** | CRUD | CRUD | Tidak | Tidak | Lihat *(Unit)* | Lihat *(Unit)* | Tidak | Tidak | Tidak | Tidak | Tidak |
| **QR Code Management** | CRUD | CRUD | Tidak | Tidak | Tidak | Tidak | Tidak | Tidak | Tidak | Tidak | Tidak |
| **Scan QR Fisik (`/scan/{token}`)** | Semua | Semua | Semua | Unit | Unit | Unit | Semua | Unit | Unit | Unit | Tidak |
| **Peminjaman Aset & Lab** | Semua | Review / Semua | Approve Lintas Unit | Sanksi Akademik | Approve & Operasi Lab | Verifikasi & Operasi Lab | Tidak | Ajukan & Lihat Sendiri | Ajukan & Lihat Sendiri | Ajukan & Lihat Sendiri | Tidak |
| **Pemeliharaan & Emergensi** | Semua | Kelola *(MNT)* | Review Emergensi | Verifikasi & Kelola *(Unit)* | Verifikasi & Kelola *(Unit)* | Lapor & Lihat Sendiri | Lihat *(Via Laporan)* | Lapor & Lihat Sendiri | Lapor & Lihat Sendiri | Lapor & Lihat Sendiri | Tidak |
| **Pengajuan & Pengadaan** | Semua | Verifikasi & Terima *(PRG)* | Approve / Reject | Ajukan & Lihat *(Unit)* | Ajukan & Lihat *(Unit)* | Tidak | Pencairan Dana (`disburse`) | Tidak | Tidak | Tidak | Tidak |
| **Manajemen Pengguna & Log** | Semua Role | Role Operasional Saja | Tidak | Tidak | Tidak | Tidak | Tidak | Tidak | Tidak | Tidak | Tidak |
| **Laporan & Ekspor PDF/Excel** | Semua | Semua | Semua | Unit | Unit | Tidak | Keuangan & Pemeliharaan | Tidak | Tidak | Tidak | Tidak |

---

## 4. Ringkasan Perbaikan Keamanan (*Hardening*) yang Diterapkan

1. **Pencegahan IDOR pada Detail Aset (`AssetPolicy::view`):**
   - Membatasi akses detail aset non-tersedia hanya bagi role lintas unit (`Admin`, `Sarpras`, `Rektor`, `Keuangan`), pengguna di unit pemilik aset (`unit_id`), atau pengguna yang memiliki riwayat peminjaman/pelaporan pada aset tersebut.
2. **Pencegahan Eskalasi Hak Akses Manajemen Pengguna (`UserPolicy::update` & `delete`):**
   - `Sarpras` hanya diperbolehkan mengelola akun level operasional (`Dosen`, `Karyawan`, `Mahasiswa`, `Administrasi`, `Aslab`) dan dilarang keras mengubah atau menghapus akun `Admin`, `Rektor`, `Kaprodi`, `Kalab`, `Keuangan`, maupun sesama `Sarpras`.
3. **Pembatasan Modul `Master Data Aset` (`config/permissions.php`):**
   - Mencabut akses modul `/assets-inv` dari `Mahasiswa`, `Dosen`, dan `Karyawan` sesuai prinsip *Least Privilege*.
4. **Penyaringan Panduan Alur & Keamanan Diagram (`/flowchart`):**
   - Tab diagram pada `resources/views/guides/flowchart.blade.php` difilter secara dinamis berdasarkan hak akses modul masing-masing role (mencegah Mahasiswa melihat alur internal pengadaan/registrasi aset), dan konfigurasi Mermaid dikunci ke `securityLevel: 'strict'` untuk mencegah injeksi HTML/XSS.
5. **Validasi Identitas & Kontak Pengguna (`UserController` & `StakeholderSeeder`):**
   - Wajib mengisi `No. HP / WhatsApp *` untuk koordinasi operasional serta nomor identitas sesuai jabatan (`NIM *` untuk Mahasiswa, `NIP / NIDN / NISN / NIK *` dengan perlindungan privasi untuk Karyawan, `NIM / NIP / NIDN` opsional untuk Aslab, dan `NIP / NIDN *` untuk pejabat/dosen lainnya).