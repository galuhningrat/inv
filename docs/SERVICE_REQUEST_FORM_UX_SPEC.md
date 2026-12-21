# Spesifikasi Form Pengajuan Jasa

Dokumen ini memetakan perilaku form pada lima kategori pengajuan jasa. Key `service_data` tetap mengikuti `ServiceRequestItem::SERVICE_DATA_SCHEMA` agar data lama dan alur persetujuan tetap kompatibel.

## Latar belakang dan kondisi awal

Audit menemukan bahwa semua kategori menggunakan placeholder nama jasa pemeliharaan, field jumlah/satuan tidak menjelaskan dasar harga, subtotal belum terlihat, dan item hasil validasi gagal tidak memulihkan sebagian besar nilai teknis. Item dinamis juga mengulang markup umum yang berbeda dari item pertama. Tanggal berpasangan belum dibandingkan pada server. Periode anggaran menggunakan locale aplikasi tanpa memastikan locale Indonesia. Field `notes` pemeliharaan masih berada pada schema, sehingga dipertahankan sebagai catatan tambahan opsional.

## Sumber dan alur data

- Kategori, key, tipe, dan kewajiban field berasal dari `app/Models/ServiceRequestItem.php`.
- Form umum dan item dinamis dirender di `resources/views/requests/create-service.blade.php`.
- Field kategori berasal dari `resources/views/requests/partials/service-*.blade.php`.
- `AssetRequestController::storeService` mengotorisasi pembuatan, memvalidasi kategori dan field, menegakkan satu unit tujuan per pengajuan, lalu menyimpan hanya key pada schema.
- `ServiceRequestItem::subtotal` menghitung jumlah × estimasi harga satuan; `AssetRequest` menjumlahkan subtotal item. Browser tidak mengirim subtotal sebagai nilai otoritatif.
- Unit yang dipilih adalah unit penerima manfaat atau lokasi layanan. Role tanpa hak `chooseUnit` mendapat unit akun lewat input tersembunyi; controller memverifikasi unit tersebut terhadap akun aktif.

## Matriks `service_data`

| Kategori | Label | Key backend | Tipe | Kewajiban dan validasi | Sumber / pemakaian |
|---|---|---|---|---|---|
| Pemeliharaan | Aset | `asset_id` | Integer | Wajib; harus ada di tabel aset | Pilihan aset; relasi `relatedAsset` |
| Pemeliharaan | Jenis pemeliharaan | `maintenance_type` | String | Wajib; `Preventif`, `Kuratif (Ringan)`, atau `Emergency` | Pilihan form |
| Pemeliharaan | Lokasi spesifik | `location` | String | Wajib, maks. 1000 karakter | Form; bisa diisi dari lokasi aset |
| Pemeliharaan | Deskripsi kerusakan/rencana | `damage_description` | String | Opsional, maks. 1000 karakter | Form |
| Pemeliharaan | Tanggal mulai | `start_date` | Tanggal `Y-m-d` | Wajib | Form |
| Pemeliharaan | Tanggal selesai | `end_date` | Tanggal `Y-m-d` | Wajib; sama atau setelah tanggal mulai | Form |
| Pemeliharaan | Catatan | `notes` | String | Opsional, maks. 1000 karakter | Catatan tambahan; jangan mengulang alasan |
| Instalasi | Lokasi | `location` | String | Wajib, maks. 1000 karakter | Form |
| Instalasi | Target tanggal | `target_date` | Tanggal `Y-m-d` | Wajib | Form |
| Instalasi | Lingkup | `installation_scope` | String | Opsional, maks. 1000 karakter | Form |
| Pelatihan | Jumlah peserta | `participant_count` | Integer | Wajib, minimum 1 | Form teknis; dibedakan dari jumlah paket pada field umum |
| Pelatihan | Target sertifikasi | `certification_target` | String | Wajib, maks. 1000 karakter | Form |
| Pelatihan | Jadwal mulai | `schedule_start` | Tanggal `Y-m-d` | Wajib | Form |
| Pelatihan | Jadwal selesai | `schedule_end` | Tanggal `Y-m-d` | Wajib; sama atau setelah jadwal mulai | Form |
| Pelatihan | Tempat | `venue` | String | Opsional, maks. 1000 karakter | Form |
| Sewa | Tanggal mulai | `start_date` | Tanggal `Y-m-d` | Wajib | Form |
| Sewa | Tanggal selesai | `end_date` | Tanggal `Y-m-d` | Wajib; sama atau setelah tanggal mulai | Form |
| Sewa | Durasi | `duration` | Integer | Wajib, minimum 1 | Nilai yang dikonfirmasi pengguna |
| Sewa | Satuan durasi | `duration_unit` | String | Wajib; `Hari`, `Minggu`, `Bulan`, `Tahun` | Pilihan form |
| Sewa | Tujuan | `rental_purpose` | String | Opsional, maks. 1000 karakter | Form |
| Konsultasi | Topik | `topic` | String | Wajib, maks. 1000 karakter | Form |
| Konsultasi | Durasi hari | `duration_days` | Integer | Wajib, minimum 1 | Form |
| Konsultasi | Target output | `output_target` | String | Opsional, maks. 1000 karakter | Form |

Satuan `Hari` menggunakan rentang kalender inklusif: tanggal mulai dan selesai yang sama berarti satu hari. Untuk satuan `Minggu`, `Bulan`, dan `Tahun`, durasi tetap dimasukkan sesuai kesepakatan/penawaran; aplikasi tidak memakai konversi tetap seperti 30 atau 365 hari. Controller menghitung kembali jumlah hari inklusif sebelum menyimpan, sehingga angka dari browser tidak dipercaya.

## Field umum

| Field | Makna | Validasi dan kalkulasi |
|---|---|---|
| `item_name` | Nama layanan sesuai kategori | Wajib, string, maks. 255 karakter; placeholder mengikuti kategori |
| `specification` | Rincian tambahan | Opsional, maks. 255 karakter |
| `quantity` | Kuantitas yang menjadi dasar harga satuan | Wajib, integer minimum 1 |
| `unit` | Ukuran kuantitas, mis. paket, unit, peserta, titik, hari | Wajib, string maks. 50 karakter |
| `estimated_price_per_unit` | Harga estimasi untuk satu satuan | Opsional, numerik minimum 0 |
| Subtotal | `quantity × estimated_price_per_unit` | Ditampilkan real-time dalam Rupiah; accessor server menghitung ulang |
| `unit_id` | Unit tujuan layanan | Wajib dan sama pada seluruh item; unit akun untuk role tanpa hak memilih |
| `priority` | Prioritas item | Wajib: Normal, Mendesak, Sangat Mendesak |
| `reason` | Alasan/latar belakang pengajuan item | Wajib |

Jumlah peserta pada pelatihan dan durasi pada sewa/konsultasi adalah rincian teknis tersendiri. Petunjuk form meminta pengguna menjadikan jumlah umum sebagai paket/kelompok atau kuantitas barang agar kedua angka tidak dianggap sama.

## Perilaku antarmuka

- Form dibagi ke informasi umum, detail teknis kategori, dan pengajuan/anggaran.
- Menambah/menghapus baris memakai event delegation, indeks baru tidak digunakan ulang, dan minimal satu item dipertahankan.
- Nilai `old()` dipulihkan pada field umum dan rincian kategori.
- Pemilihan aset memutakhirkan kode/lokasi; lokasi detail hanya diisi otomatis bila masih kosong atau sebelumnya berasal dari pengisian otomatis.
- Validasi rentang tanggal tersedia di browser dan backend. Pada sewa dengan satuan Hari, durasi kalender inklusif dihitung ulang otomatis; satuan Minggu/Bulan/Tahun mengikuti konvensi penyedia tanpa konversi asumsi. Target tanggal instalasi tetap satu tanggal.
- Harga tetap angka pada input. Subtotal terpisah menampilkan status belum dihitung atau nilai Rupiah.
- Banner, warna, dan field memakai token tema layout agar mengikuti light/dark mode.
- Tanggal pada periode anggaran memakai locale Indonesia.
- Label input memiliki pasangan `for`/`id`, ringkasan error diumumkan sebagai alert, dan tombol repeater bertipe button. Tidak ada animasi baru yang memerlukan pengaturan khusus reduced motion.

## Daftar file

- `app/Http/Controllers/AssetRequestController.php` — validasi format dan urutan tanggal, serta penghitungan ulang durasi Hari sewa.
- `resources/views/requests/create-service.blade.php` — susunan field umum, placeholder/helper, subtotal, repeater, validasi tanggal dan durasi.
- `resources/views/requests/partials/service-pemeliharaan.blade.php`
- `resources/views/requests/partials/service-instalasi.blade.php`
- `resources/views/requests/partials/service-pelatihan.blade.php`
- `resources/views/requests/partials/service-sewa.blade.php`
- `resources/views/requests/partials/service-konsultasi.blade.php` — rincian kategori dan pemulihan old input.
- `tests/Feature/ServiceRequestFormUxTest.php` — test fitur kategori, penyimpanan, subtotal, validasi, dan otorisasi.
- `docs/SERVICE_REQUEST_FORM_UX_SPEC.md` — dokumentasi pemetaan dan perilaku.

## Hasil QA browser dan interaksi

Browser QA dilakukan pada kelima kategori (Pemeliharaan, Instalasi, Pelatihan, Sewa, Konsultasi). Placeholder, helper text, required marker, dan field teknis tampil sesuai kategori. Item awal, item dinamis, dan item yang dipulihkan dari old input menggunakan susunan field yang sama.

Interaksi repeater Instalasi diuji dengan tiga item: tambah item, hapus item pertama dan tengah, tambah setelah penghapusan, ubah jumlah dan harga secara terpisah, kosongkan harga, serta pertahankan satu item minimum. Subtotal berubah hanya pada item yang diedit; harga kosong menampilkan status belum dihitung. Nama field tetap `items[index][field]` dengan indeks baru yang tidak dipakai ulang, dan tidak ada ID duplikat. Tombol Hapus kini selalu terlihat; JavaScript mencegah penghapusan item terakhir. Browser tidak memperlihatkan event listener ganda maupun error console.

Durasi Sewa diuji di browser: tanggal sama menghasilkan 1 hari, rentang 10–12 menghasilkan 3 hari, tanggal akhir sebelum tanggal mulai ditolak, dan mengganti satuan dari Hari membuka input durasi manual tanpa konversi. Controller menghitung ulang durasi Hari secara inklusif sehingga nilai browser tidak menjadi sumber kebenaran. Minggu/Bulan/Tahun tidak dikonversi otomatis. Aturan inklusif ini masih keputusan sementara dan perlu dikonfirmasi pemilik proses pengadaan sebelum dipakai sebagai dasar estimasi biaya operasional.

Old input diuji melalui kegagalan validasi. Item, nama, spesifikasi, jumlah, satuan, harga, lokasi, tanggal, dan rincian kategori tetap dipulihkan; subtotal dihitung ulang. Pesan validasi tampil dalam Bahasa Indonesia dan terhubung ke field yang salah melalui `aria-describedby`, dengan `aria-invalid` pada input terkait. Perbaikan ini tidak melemahkan validasi server.

Matriks visual mencakup kelima kategori, lima viewport (360×800, 390×844, 400×840, 768×900, 1366×768), serta Light dan Dark Mode: 50 kombinasi. Tidak ada horizontal overflow, ID duplikat, atau kontrol yang keluar dari batas konten. Screenshot Instalasi desktop pada kedua tema dan Konsultasi mobile tema gelap diperiksa. Console browser berakhir dengan 0 error dan 0 warning.

## Validasi otomatis dan perbandingan baseline

Feature test di `tests/Feature/ServiceRequestFormUxTest.php` memeriksa render seluruh kategori, penyimpanan key schema tiap kategori, subtotal model dan total pengajuan, rentang tanggal, satuan durasi sewa, kewenangan role, dan penguncian unit bagi role non-privileged. Suite memakai konfigurasi testing lokal di `phpunit.xml`; `.env` tidak dibaca dan database operasional tidak digunakan.

Suite penuh pada working tree terakhir menghasilkan 311 lulus, 30 gagal, 1787 assertion. Suite yang sama pada temporary worktree detached di `HEAD` (`42cb04cbdd157cf17e3d27ffe2dc8920d69c8727`) menghasilkan 306 lulus, 30 gagal, 1694 assertion. Nama 30 test gagal identik pada kedua run (set difference 0); kenaikan 5 test dan 93 assertion berasal dari `ServiceRequestFormUxTest`. Tidak ditemukan kegagalan baru dari perubahan form jasa.

Klasifikasi kegagalan baseline (30):

- 22 failure berhenti langsung pada `InvalidArgumentException: Order direction must be "asc" or "desc"` dari Laravel Query Builder. Jejak sumber yang diperiksa mengarah ke `app/Models/Asset.php` (sekitar baris 83), yang memanggil `orderBy('asset_id', 'legacy_code', 'desc')` dengan argumen arah yang tidak valid. Model ini tidak diubah dalam pekerjaan form jasa.
- 8 failure lain terjadi di assertion/alur lanjutan, termasuk hasil detail request, borrowing/report, receipt, authorization, dan UAT. Set nama testnya tetap sama antara HEAD dan current; beberapa alur memiliki error order-direction yang sama di stack trace.
- Pengelompokan suite: `AssetCategoryAndIdTest` (11), `AssetCreationTest` (1), `AssetRequestApprovalWorkflowTest` (1), `BorrowingWorkflowTest` (1), `PhysicalAssetReceiptTest` (2), `ReceiptImplementationTest` (2), `ReportModuleTest` (7), `StageFiveSixViewAuthorizationTest` (1), `StageThreeAuthorizationBoundariesTest` (3), `Uat\CrossModuleWorkflowUatTest` (1).

Daftar lengkap nama 30 test gagal (identik pada HEAD dan current):

1. `AssetCategoryAndIdTest::test_generated_id_matches_correct_format`
2. `AssetCategoryAndIdTest::test_generated_id_uses_category_prefix_not_subcategory`
3. `AssetCategoryAndIdTest::test_generated_id_uses_unit_asset_id_code`
4. `AssetCategoryAndIdTest::test_generated_id_uses_current_year`
5. `AssetCategoryAndIdTest::test_sequential_numbering_increments_correctly`
6. `AssetCategoryAndIdTest::test_no_duplicate_ids_across_multiple_creates`
7. `AssetCategoryAndIdTest::test_different_units_have_independent_sequences`
8. `AssetCategoryAndIdTest::test_old_format_pattern_is_not_used_anymore`
9. `AssetCategoryAndIdTest::test_asset_id_uniqueness_enforced_by_database`
10. `AssetCategoryAndIdTest::test_direct_generator_returns_correct_pattern`
11. `AssetCategoryAndIdTest::test_generator_handles_unit_with_null_asset_id_code`
12. `AssetCreationTest::test_sarpras_can_create_tanah_without_location`
13. `AssetRequestApprovalWorkflowTest::test_request_detail_shows_decisions_reasons_approved_total_and_item_history_but_hides_vendor_link_from_rektor`
14. `BorrowingWorkflowTest::test_asset_relation_and_borrowing_report_support_item_rows`
15. `PhysicalAssetReceiptTest::test_receive_physical_assets_fully`
16. `PhysicalAssetReceiptTest::test_receive_physical_assets_partially`
17. `ReceiptImplementationTest::test_partial_physical_receipts_are_accumulated_and_each_asset_can_be_assigned_to_its_unit`
18. `ReceiptImplementationTest::test_lab_computer_room_belongs_to_lab_unit_and_can_be_selected_for_receipt`
19. `ReportModuleTest::test_non_filter_roles_cannot_override_unit_and_filters_apply_to_preview_pdf_and_excel`
20. `ReportModuleTest::test_scoped_borrowing_report_only_exposes_items_and_returns_owned_by_the_users_unit`
21. `ReportModuleTest::test_borrowing_report_supports_multi_item_legacy_overdue_compensation_and_sanction`
22. `ReportModuleTest::test_borrowing_overdue_helper_distinguishes_open_and_returned_late_transactions`
23. `ReportModuleTest::test_maintenance_emergency_vendor_decision_and_cost_use_only_maintenance_total`
24. `ReportModuleTest::test_financial_metrics_are_separate_and_maintenance_totals_are_not_double_counted`
25. `ReportModuleTest::test_finance_maintenance_output_is_only_a_unit_cost_summary`
26. `StageFiveSixViewAuthorizationTest::test_batch_edit_actions_and_endpoint_use_the_same_gate`
27. `StageThreeAuthorizationBoundariesTest::test_reports_scope_html_and_exports_to_actor_unit_and_finance_gets_only_maintenance_summary`
28. `StageThreeAuthorizationBoundariesTest::test_activity_log_is_restricted_and_immutable_and_qr_management_is_admin_sarpras_only`
29. `StageThreeAuthorizationBoundariesTest::test_dashboard_widgets_and_api_only_show_role_appropriate_unit_data`
30. `Uat\CrossModuleWorkflowUatTest::test_request_receipt_creates_master_asset_qr_and_report_output`

Hasil baseline membuktikan 30 kegagalan tersebut sudah ada pada HEAD, bukan akibat perubahan form. Rincian stack trace mentah tersedia pada laporan JUnit run lokal `storage/logs/qa-current.xml` dan hasil baseline pada temporary worktree `storage/logs/qa-baseline.xml`; kedua file tersebut adalah artefak QA lokal dan bukan dokumentasi yang dilacak Git. Tidak ada perbaikan di luar lingkup form jasa yang dilakukan.

## Build, asset, dan status temuan

Build Vite berhasil. Referensi `/assets/bg-logo-002.jpg` berada pada stylesheet aplikasi (`resources/css/app.css`) dan file tersedia di `public/assets/bg-logo-002.jpg` (2,832,888 byte). Karena file tersedia di direktori publik dan dipanggil sebagai URL publik, peringatan build tidak menunjukkan asset hilang; tidak ada penggantian atau perubahan asset.

| Temuan | Status |
|---|---|
| Konsistensi lima kategori, field awal/dinamis/old input | Lulus QA browser |
| Repeater, subtotal independen, penghapusan minimum satu item | Lulus QA browser |
| Durasi sewa Hari inklusif dan manipulasi nilai browser | Lulus browser dan feature test; kebijakan bisnis menunggu konfirmasi |
| Old input dan asosiasi error ke field | Lulus QA browser |
| Responsive dan Light/Dark Mode | Lulus 50 kombinasi browser |
| Console JavaScript | 0 error, 0 warning |
| Suite penuh | 30 baseline failures identik; tidak ada nama kegagalan baru |
| Asset `/assets/bg-logo-002.jpg` | Tersedia; tidak perlu perubahan |

Pemeriksaan akhir: `php artisan view:clear` berhasil, `npm run build -- --configLoader runner` berhasil dengan warning URL publik di atas, `php artisan test` menghasilkan 311 lulus dan 30 gagal (1787 assertion; semua failure baseline), dan `git diff --check` bersih. Pemanggilan suite final memakai environment `testing` dan konfigurasi koneksi dari `phpunit.xml` tanpa override `DB_*`.
