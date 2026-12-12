# SINADAS — Matriks Role dan Permission Aktual

Audit baseline: 12 Desember 2026; pemetaan role diperbarui pada checkpoint Tahap 2A, 13 Desember 2026. Sumber: `config/permissions.php`, `AppServiceProvider`, `CheckUserLevel`, Policy/controller, seeder, dan route. Ini pemetaan statis izin yang dikonfigurasi; tidak berarti seluruh kombinasi sudah diuji runtime.

## Ketidaksesuaian daftar acuan

| Acuan spec | Konfigurasi aktual | Status |
|---|---|---|
| Wakil Rektor | Tidak tercantum di `permissions.levels` / role map | Belum terwakili; perlu keputusan bisnis |
| Administrasi | Tercantum sebagai role ke-13 | Tambahan dibanding daftar acuan |
| 12 role lainnya | Nama sesuai | Ada di konfigurasi aktual |

Tidak ada role yang ditambah/dihapus dalam audit ini. Role `Administrasi` memperoleh dashboard saja; hak tersebut terlihat berbeda dari ekspektasi role acuan Wakil Rektor.

## Keputusan klasifikasi role aktual

Status **Verified** di bawah berarti nilai role dan kewenangan statisnya telah dicocokkan dengan konfigurasi, Gate/Policy, route, dan seeder yang relevan. Status tersebut tidak menyatakan bahwa akun aktif di database telah dihitung; database aplikasi tidak diperiksa dalam checkpoint ini.

| Role | Sumber konfigurasi/seed | Kewenangan aktual ringkas | Status |
|---|---|---|---|
| Admin | `permissions.levels`, role/module map, semua ability; `AdminSeeder` | Akses seluruh modul dan report; manage-all pada aset, peminjaman, maintenance, request, user/QR sesuai Policy/status | Verified |
| Sarpras | `permissions.levels`, role/module map, abilities dan Gates | Operasional lintas modul; manage-all utama aset/maintenance/request; user operasional dan QR | Verified |
| PJ Pengadaan | `permissions.levels`, role/module map, procurement/request/report abilities | Verifikasi pengajuan dan penawaran; akses aset/reports yang diizinkan; bukan role borrowing | Verified |
| Keuangan | `permissions.levels`, role/module map, report/request abilities | Disbursement dan report; finance maintenance output dibatasi ringkasan | Verified |
| Rektor | `permissions.levels`, role/module map, approval/emergency/report abilities | Keputusan pengajuan dan peminjaman; review emergency; report sesuai type allowlist | Verified |
| Wakil Rektor | Tidak ada di config levels/roles, abilities, Gate, Policy, atau seeder role | Tidak ada login role/permission aktual yang dapat diuji; lokasi/unit bernama Wakil Rektor bukan bukti role pengguna | Not Available / Needs Confirmation |
| Administrasi | `permissions.levels`; `roles.Administrasi`; `StakeholderSeeder`; assignable operational user list | Dashboard saja pada module Gate; tidak mendapat user, request, reports, borrowing, maintenance, QR. Dapat ditetapkan oleh user manager sesuai UserPolicy | Needs Classification |
| Kaprodi | `permissions.levels`, role/module map, abilities | Request, maintenance, borrowing dan report; tindakan tertentu mengikuti unit sendiri, termasuk sanksi mahasiswa | Verified |
| Kalab | `permissions.levels`, role/module map, abilities | Asset, borrowing, maintenance, request dan report; scope/approval lintas unit bergantung kepemilikan unit aset | Verified |
| Tim Pemeliharaan | `permissions.levels`, role/module map, maintenance/scan abilities | Manage/view maintenance sesuai status; report maintenance; scan-unit jika dapat membuka endpoint scan | Verified |
| Dosen | `permissions.levels`, role/module map, asset/scan abilities | Dashboard, asset, borrowing, maintenance; data dan tindakan dibatasi Policy/ownership/unit | Verified |
| Karyawan | `permissions.levels`, role/module map, asset/scan abilities | Dashboard, asset, borrowing, maintenance; data dan tindakan dibatasi Policy/ownership/unit | Verified |
| Aslab | `permissions.levels`, role/module map, asset/maintenance/scan abilities | Dashboard, asset, maintenance; pengelolaan aset unit sesuai Policy; tidak mendapat route QR management | Verified |
| Mahasiswa | `permissions.levels`, role/module map, asset/borrowing/maintenance/scan abilities | Dashboard, asset, borrowing, maintenance; borrowing milik sendiri dan record lain mengikuti Policy/unit | Verified |

Keputusan bisnis yang masih diperlukan: apakah `Administrasi` dipertahankan sebagai dashboard-only, dan apakah `Wakil Rektor` perlu ditambahkan ke katalog pada perubahan terpisah. Tidak ada perubahan hak akses dibuat pada Tahap 2A.

## Akses modul aktual

`A` = Gate `access-module` mengizinkan modul; `—` = tidak diberi izin modul. Policy/otorisasi record dapat tetap lebih ketat dari akses modul.

| Role aktual | Dasbor | Aset | Pinjam | Rawat | Pengguna | Pengajuan | Laporan | QR | Catatan |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---|
| Admin | A | A | A | A | A | A | A | A | Hak administratif luas; action tetap melewati Policy/Gate |
| Sarpras | A | A | A | A | A | A | A | A | Operasional lintas modul |
| Rektor | A | — | A | A | — | A | A | — | Persetujuan dan laporan sesuai Gate/Policy |
| Wakil Rektor | — | — | — | — | — | — | — | — | Tidak ada role aktual |
| Kaprodi | A | — | A | A | — | A | A | — | Scope unit untuk beberapa workflow |
| Kalab | A | A | A | A | — | A | A | — | Scope aset/peminjaman/pemeliharaan per unit pada tindakan terkait |
| Keuangan | A | — | — | — | — | A | A | — | Laporan maintenance dibatasi ringkasan oleh controller |
| PJ Pengadaan | A | A | — | — | — | A | A | — | Penawaran/pengadaan dan beberapa report |
| Tim Pemeliharaan | A | — | — | A | — | — | A | — | Lihat/manage maintenance sesuai Policy |
| Aslab | A | A | — | A | — | — | — | — | Tindakan aset/manage unit dikonfigurasi |
| Dosen | A | A | A | A | — | — | — | — | Aset dan workflow sesuai Policy |
| Karyawan | A | A | A | A | — | — | — | — | Aset dan workflow sesuai Policy |
| Mahasiswa | A | A | A | A | — | — | — | — | Aset dan workflow sesuai Policy |
| Administrasi | A | — | — | — | — | — | — | — | Role aktual tambahan; tidak termasuk ability asset viewAny |

## Izin tindakan per area

| Area / kemampuan terkonfigurasi | Role yang diberi izin | Batas penting dari implementasi |
|---|---|---|
| Buat aset fisik | Admin, Sarpras, Kalab, Kaprodi, Aslab | Update unit untuk Kalab/Kaprodi/Aslab memerlukan unit yang sama; manageAll Admin/Sarpras |
| Kelola aset non-fisik | Admin, Sarpras | Policy non-fisik membatasi index/show/create/update/delete/download ke dua role ini walau route modul aset lebih luas |
| Peminjaman review/serah-terima/pengembalian | Admin, Sarpras | Approve oleh Admin/Rektor; cross-unit clearance oleh Kalab pemilik aset; sanksi akademik Admin/Kaprodi dengan scope program |
| Pemeliharaan | Create: beberapa role operasional; verify/manage/delete per role dan status | Kalab/Kaprodi memerlukan unit pemilik; Reaktor hanya emergensi; rincian mengikuti Policy |
| Pengajuan | Create Kaprodi, Kalab, Sarpras, Admin; verify PJ Pengadaan/Sarpras/Admin; approve/reject Rektor; disburse Keuangan/Sarpras/Admin; receive Sarpras/Admin | Per-item decisions dan status workflow; penerimaan lintas unit hanya Sarpras/Admin |
| Pengguna | Kelola penuh Admin; operasional Sarpras; assignable operational Dosen/Karyawan/Mahasiswa/Administrasi | UserPolicy membatasi assignment dan update self; role/unit self tidak boleh dinaikkan menurut feature test |
| Procurement offer | View Admin/Sarpras/PJ Pengadaan/Rektor; create PJ Pengadaan; select Rektor/Sarpras/Admin | Download quotation melalui policy dan storage privat |
| QR | Kelola QR Admin/Sarpras; scan-all Admin/Sarpras/Rektor/PJ Pengadaan/Keuangan; scan-unit Kalab/Kaprodi/Aslab/Dosen/Karyawan/Mahasiswa/Tim Pemeliharaan | Scan route authenticated, token 43 karakter URL-safe, rate-limited |
| Report | Assets/intangible: Admin/Sarpras/Rektor/Kalab/Kaprodi/PJ Pengadaan; borrowing: Admin/Sarpras/Rektor/Kalab/Kaprodi; maintenance: Admin/Sarpras/Rektor/Kalab/Kaprodi/Tim Pemeliharaan/Keuangan; financial: Admin/Sarpras/Rektor/Keuangan | Gate memeriksa type dan role; controller membatasi scope unit dan memisahkan ringkasan Keuangan |
| Activity log | Admin, Sarpras | Route di grup users dan Gate terpisah |

## Cara membaca kategori UAT

- **Allowed:** permission konfigurasi dan jalur kode memberi akses untuk tindakan yang disebut.
- **Denied:** permission/Gate/Policy menolak role tersebut.
- **Conditional:** bergantung pada unit, kepemilikan, status workflow, atau jenis record.
- **Not Applicable:** tidak ada route/tindakan relevan untuk role atau area.

Untuk skenario lintas unit dan state workflow, kategori yang tepat adalah **Conditional**; verifikasi runtime per role masih dibutuhkan. Matriks UAT dan bukti test yang tersedia dirinci di `UAT_MATRIX.md`.

## Verifikasi runtime middleware — Tahap 2B (13 Desember 2026)

`tests/Feature/Uat/RolePermissionUatTest.php` membuat akun untuk masing-masing dari 13 nilai role aktual dan mengirim request ke route probe yang memakai middleware `auth` + `level:{module}` untuk delapan modul. Hasilnya sesuai `config/permissions.roles` pada seluruh kombinasi (lulus). Test juga membuktikan `Administrasi` dapat membuka Dashboard, tetapi ditolak pada Reports dan Activity Logs. Test ini memverifikasi module gate/middleware, bukan semua tindakan, status workflow, unit record, atau keputusan kebijakan; aturan **Conditional** di tabel tetap memerlukan pasangan skenario record own-unit/cross-unit.

Tidak ada akun `Wakil Rektor` aktual untuk diuji. Keputusan menambah role atau mengubah kewenangan Administrasi tetap milik pemilik kebijakan institusi.
