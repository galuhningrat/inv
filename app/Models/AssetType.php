<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetType extends Model
{
    use HasFactory;

    // 🔥 C.1 — asset_category_id HARUS ada di fillable
    protected $fillable = [
        'code',
        'name',
        'description',
        'asset_category_id',
    ];

    public static function getOrdered()
    {
        return self::with('category')
            ->get()
            ->sortBy(function ($type) {
                return ($type->category->code ?? 'ZZZ') . '-' . $type->name;
            });
    }

    public static function getSchema($code)
    {
        $schemas = [
            // ============================================================
            // KOM — tidak berubah
            // ============================================================
            'KOM' => [
                'hide_general' => false,
                'subkategori' => ['label' => 'Jenis Perangkat', 'type' => 'select', 'options' => [
                    'laptop' => 'Laptop',
                    'desktop' => 'Desktop',
                    'server' => 'Server',
                    'monitor' => 'Monitor',
                    'printer' => 'Printer',
                    'keyboard' => 'Keyboard',
                    'mouse' => 'Mouse',
                    'lainnya' => 'Periferal Lainnya',
                ], 'required' => true, 'in_batch' => true],

                'processor' => ['label' => 'Prosesor / Chipset', 'type' => 'text', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['laptop', 'desktop', 'server']]],
                'ram' => ['label' => 'Kapasitas RAM (GB)', 'type' => 'number', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['laptop', 'desktop', 'server']]],
                'storage' => ['label' => 'Penyimpanan (SSD/HDD)', 'type' => 'text', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['laptop', 'desktop', 'server']]],
                'gpu' => ['label' => 'GPU / Grafis', 'type' => 'text', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['laptop', 'desktop', 'server']]],
                'os' => ['label' => 'Sistem Operasi & Versi', 'type' => 'text', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['laptop', 'desktop', 'server']]],
                'ukuran_layar' => ['label' => 'Ukuran Layar (Inch)', 'type' => 'number', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['laptop', 'monitor']]],
                'resolusi_layar' => ['label' => 'Resolusi Layar', 'type' => 'text', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['laptop', 'monitor']]],

                'garansi_berakhir' => ['label' => 'Masa Garansi Berakhir', 'type' => 'date', 'required' => false, 'in_batch' => true],

                'hostname' => ['label' => 'Hostname / Nama Komputer', 'type' => 'text', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['laptop', 'desktop', 'server']]],
                'mac_address' => [
                    'label' => 'MAC Address',
                    'type' => 'text',
                    'required' => false,
                    'in_unit' => true,
                    'rules' => ['regex:/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/'],
                    'messages' => ['regex' => 'Format MAC Address salah. Gunakan format seperti 00:1A:2B:3C:4D:5E'],
                    'show_if' => ['subkategori' => ['laptop', 'desktop', 'server']],
                ],
            ],

            // ============================================================
            // JAR — tidak berubah
            // ============================================================
            'JAR' => [
                'hide_general' => false,
                'subkategori' => ['label' => 'Jenis Perangkat Jaringan', 'type' => 'select', 'options' => [
                    'router' => 'Router',
                    'switch' => 'Switch',
                    'ap' => 'Access Point',
                    'modem' => 'Modem / ONT',
                    'firewall' => 'Firewall',
                    'kabel' => 'Kabel / Fiber Optic',
                    'lainnya' => 'Lainnya',
                ], 'required' => true, 'in_batch' => true],

                'jumlah_port' => ['label' => 'Jumlah Port', 'type' => 'number', 'required' => false, 'in_unit' => true],
                'kecepatan' => ['label' => 'Kecepatan Port (Mbps/Gbps)', 'type' => 'text', 'required' => false, 'in_unit' => true],
                'dukungan_poe' => ['label' => 'Dukungan PoE', 'type' => 'select', 'options' => ['Ya' => 'Ya', 'Tidak' => 'Tidak'], 'required' => false, 'in_unit' => true],
                'versi_firmware' => ['label' => 'Versi Firmware', 'type' => 'text', 'required' => false, 'in_unit' => true],
                'lokasi_rak' => ['label' => 'Nomor Rak / Identitas', 'type' => 'text', 'required' => false, 'in_unit' => true],

                'mac_address' => [
                    'label' => 'MAC Address',
                    'type' => 'text',
                    'required' => false,
                    'in_unit' => true,
                    'rules' => ['regex:/^([0-9A-Fa-f]{2}[:-]){5}([0-9A-Fa-f]{2})$/'],
                    'messages' => ['regex' => 'Format MAC Address salah. Gunakan format seperti 00:1A:2B:3C:4D:5E'],
                ],
                'ip_address' => [
                    'label' => 'IP Address',
                    'type' => 'text',
                    'required' => false,
                    'in_unit' => true,
                    'rules' => ['ip'],
                    'messages' => ['ip' => 'Format IP Address salah. Gunakan format seperti 192.168.1.1'],
                ],
            ],

            // ============================================================
            // ELK — tidak berubah
            // ============================================================
            'ELK' => [
                'hide_general' => false,
                'subkategori' => ['label' => 'Jenis Elektronik', 'type' => 'select', 'options' => [
                    'proyektor' => 'Proyektor',
                    'tv' => 'TV / Layar',
                    'kamera' => 'Kamera',
                    'audio' => 'Audio',
                    'ac' => 'AC',
                    'lainnya' => 'Lainnya',
                ], 'required' => true, 'in_batch' => true],

                'daya_listrik' => ['label' => 'Daya Listrik (Watt)', 'type' => 'number', 'required' => false, 'in_unit' => true],
                'tegangan' => ['label' => 'Tegangan (Volt)', 'type' => 'number', 'required' => false, 'in_unit' => true],
                'kapasitas_pendingin' => ['label' => 'Kapasitas Pendingin (PK)', 'type' => 'text', 'required' => false, 'in_unit' => true, 'show_if' => ['subkategori' => ['ac']]],
                'tahun_pembuatan' => ['label' => 'Tahun Pembuatan', 'type' => 'number', 'required' => false, 'in_unit' => true],
            ],

            // ============================================================
            // LAB — tidak berubah
            // ============================================================
            'LAB' => [
                'hide_general' => false,
                'subkategori' => ['label' => 'Jenis Instrumen', 'type' => 'select', 'options' => [
                    'ukur' => 'Alat Ukur',
                    'eksperimen' => 'Peralatan Eksperimen',
                    'mikroskop' => 'Mikroskop / Optik',
                    'lainnya' => 'Lainnya',
                ], 'required' => true, 'in_batch' => true],

                'fungsi_alat' => ['label' => 'Fungsi Instrumen', 'type' => 'text', 'required' => false, 'in_unit' => true],
                'rentang_ukur' => ['label' => 'Rentang Pengukuran', 'type' => 'text', 'required' => false, 'in_unit' => true],
                'akurasi' => ['label' => 'Akurasi / Ketelitian', 'type' => 'text', 'required' => false, 'in_unit' => true],
                'satuan_ukur' => ['label' => 'Satuan Pengukuran', 'type' => 'text', 'required' => false, 'in_unit' => true],

                'butuh_kalibrasi' => ['label' => 'Memerlukan Kalibrasi?', 'type' => 'select', 'options' => ['Ya' => 'Ya', 'Tidak' => 'Tidak'], 'required' => true, 'in_batch' => true],
                'interval_kalibrasi' => ['label' => 'Interval (Bulan)', 'type' => 'number', 'required' => false, 'in_batch' => true, 'show_if' => ['butuh_kalibrasi' => ['Ya']]],

                'tgl_kalibrasi_terakhir' => ['label' => 'Tgl Kalibrasi Terakhir', 'type' => 'date', 'required' => false, 'in_unit' => true, 'show_if' => ['butuh_kalibrasi' => ['Ya']]],
                'no_sertifikat_kalibrasi' => ['label' => 'No. Sertifikat Kalibrasi', 'type' => 'text', 'required' => false, 'in_unit' => true, 'show_if' => ['butuh_kalibrasi' => ['Ya']]],
            ],

            // ============================================================
            // MEB — tidak berubah
            // ============================================================
            'MEB' => [
                'hide_general' => true,
                'subkategori' => ['label' => 'Jenis Mebel (Lepas)', 'type' => 'select', 'options' => [
                    'meja' => 'Meja Kerja / Rapat',
                    'kursi' => 'Kursi',
                    'lemari' => 'Lemari Pakaian / Dokumen',
                    'rak' => 'Rak Buku / Arsip',
                    'sofa' => 'Sofa / Kursi Tamu',
                    'lainnya' => 'Mebel Lainnya',
                ], 'required' => true, 'in_batch' => true],
                'bahan_utama' => ['label' => 'Bahan Utama', 'type' => 'select', 'options' => ['Kayu' => 'Kayu', 'Besi' => 'Besi', 'Kaca' => 'Kaca', 'Plastik' => 'Plastik', 'Kombinasi' => 'Kombinasi'], 'required' => true, 'in_batch' => true],
                'dimensi' => ['label' => 'Dimensi (P x L x T cm)', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'kapasitas' => ['label' => 'Kapasitas/Day tampung', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'warna' => ['label' => 'Warna', 'type' => 'text', 'required' => false, 'in_batch' => true],
            ],

            // ============================================================
            // FUR — tidak berubah
            // ============================================================
            'FUR' => [
                'hide_general' => true,
                'subkategori' => ['label' => 'Jenis Furnitur (Terpasang/Custom)', 'type' => 'select', 'options' => [
                    'meja_custom' => 'Meja Custom (Lab/Kantor)',
                    'lemari_builtin' => 'Lemari Built-in / Dinding',
                    'partisi' => 'Partisi / Sekat Ruangan',
                    'kitchen_set' => 'Kitchen Set / Pantry',
                    'lainnya' => 'Furnitur Custom Lainnya',
                ], 'required' => true, 'in_batch' => true],
                'bahan_utama' => ['label' => 'Bahan Utama', 'type' => 'select', 'options' => ['Kayu' => 'Kayu', 'Besi' => 'Besi', 'Kaca' => 'Kaca', 'Plastik' => 'Plastik', 'Kombinasi' => 'Kombinasi'], 'required' => true, 'in_batch' => true],
                'dimensi' => ['label' => 'Dimensi (P x L x T cm)', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'kapasitas' => ['label' => 'Kapasitas/Day tampung', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'warna' => ['label' => 'Warna', 'type' => 'text', 'required' => false, 'in_batch' => true],
            ],

            // ============================================================
            // 🔥 C.2 — ATK: DITULIS ULANG TOTAL (sebelumnya berisi perkakas)
            // Menggunakan flag decomposition, bukan hide_general
            // ============================================================
            'ATK' => [
                'hide_brand' => false,
                'hide_model' => true,
                'hide_serial_number' => true,
                'brand_required' => false,
                'serial_number_required' => false,

                'subkategori' => ['label' => 'Jenis ATK', 'type' => 'select', 'options' => [
                    'alat_tulis' => 'Alat Tulis (Pulpen, Pensil, Spidol, Penghapus)',
                    'kertas' => 'Kertas & Cetak (HVS, F4, Fotokopi)',
                    'perlengkapan' => 'Perlengkapan Meja (Stapler, Lakban, Gunting, Map, Binder)',
                    'tinta' => 'Tinta & Consumable (Toner, Tinta Printer, Cartridge)',
                    'lainnya' => 'ATK Lainnya',
                ], 'required' => true, 'in_batch' => true],
                'ukuran' => ['label' => 'Ukuran / Spesifikasi', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'warna' => ['label' => 'Warna', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'satuan_kemasan' => ['label' => 'Satuan Kemasan', 'type' => 'select', 'options' => [
                    'pcs' => 'pcs',
                    'rim' => 'rim',
                    'box' => 'box',
                    'pak' => 'pak',
                    'lusin' => 'lusin',
                    'roll' => 'roll',
                    'liter' => 'liter',
                ], 'required' => true, 'in_batch' => true],
                'isi_per_kemasan' => ['label' => 'Isi per Kemasan (mis. 500 lembar/rim)', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'sifat_barang' => ['label' => 'Sifat Barang', 'type' => 'select', 'options' => [
                    'habis_pakai' => 'Habis Pakai',
                    'tahan_lama' => 'Tahan Lama',
                ], 'required' => true, 'in_batch' => true],
                'stok_minimum' => ['label' => 'Stok Minimum', 'type' => 'number', 'required' => false, 'in_batch' => true, 'show_if' => ['sifat_barang' => ['habis_pakai']]],
            ],

            // ============================================================
            // 🔥 C.2 — APK: PINDAHAN DARI ATK LAMA + komponen→modul
            // ============================================================
            'APK' => [
                'hide_general' => false,
                'subkategori' => ['label' => 'Kategori Perkakas', 'type' => 'select', 'options' => [
                    'tangan' => 'Peralatan Tangan (Obeng, Tang, Toolbox)',
                    'listrik' => 'Peralatan Listrik (Solder, Bor)',
                    'ukur' => 'Alat Ukur (Multimeter, Jangka Sorong)',
                    'modul' => 'Modul / Papan Pengendali (Arduino, Modul Sensor)',
                    'lainnya' => 'Perkakas Lainnya',
                ], 'required' => true, 'in_batch' => true],
                'ukuran' => ['label' => 'Ukuran / Spesifikasi', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'material' => ['label' => 'Material', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'daya_listrik' => ['label' => 'Daya Listrik (Watt)', 'type' => 'number', 'required' => false, 'in_batch' => true, 'show_if' => ['subkategori' => ['listrik']]],
                'jumlah_dalam_set' => ['label' => 'Jumlah dalam Set', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'butuh_kalibrasi' => ['label' => 'Memerlukan Kalibrasi?', 'type' => 'select', 'options' => ['Ya' => 'Ya', 'Tidak' => 'Tidak'], 'required' => false, 'in_batch' => true, 'show_if' => ['subkategori' => ['ukur']]],
                'interval_kalibrasi_bulan' => ['label' => 'Interval Kalibrasi (Bulan)', 'type' => 'number', 'required' => false, 'in_batch' => true, 'show_if' => ['subkategori' => ['ukur'], 'butuh_kalibrasi' => ['Ya']]],
            ],

            // ============================================================
            // 🔥 C.5 — ARS: DIREVISI (hapus pustaka, ubah ke field arsip)
            // ============================================================
            'ARS' => [
                'hide_general' => true,

                'nama_arsip' => ['label' => 'Nama / Uraian Arsip', 'type' => 'text', 'required' => true, 'in_batch' => true],
                'kode_arsip' => ['label' => 'Kode Arsip', 'type' => 'text', 'required' => true, 'in_batch' => true],
                'pencipta_arsip' => ['label' => 'Pencipta / Unit Penghasil Arsip', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'tanggal_arsip' => ['label' => 'Tanggal / Periode Arsip', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'klasifikasi_arsip' => ['label' => 'Klasifikasi Arsip', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'tingkat_akses' => ['label' => 'Tingkat Akses', 'type' => 'select', 'options' => ['Terbuka' => 'Terbuka', 'Terbatas' => 'Terbatas', 'Rahasia' => 'Rahasia'], 'required' => true, 'in_batch' => true],
                'media_arsip' => ['label' => 'Media Arsip', 'type' => 'select', 'options' => ['Fisik' => 'Fisik', 'Digital' => 'Digital', 'Keduanya' => 'Keduanya'], 'required' => false, 'in_batch' => true],
                'volume_arsip' => ['label' => 'Volume / Jumlah', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'masa_retensi_tahun' => ['label' => 'Masa Retensi (Tahun)', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'lokasi_penyimpanan' => ['label' => 'Lokasi Penyimpanan', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'nomor_aksesion' => ['label' => 'No. Aksesion / Kode Arsip Unit', 'type' => 'text', 'required' => true, 'in_unit' => true],
            ],

            // ============================================================
            // OTO — tidak berubah
            // ============================================================
            'OTO' => [
                'subkategori' => ['label' => 'Jenis Kendaraan', 'type' => 'select', 'options' => [
                    'mobil' => 'Mobil',
                    'motor' => 'Motor',
                    'truk' => 'Truk',
                    'bus' => 'Bus',
                    'lainnya' => 'Lainnya',
                ], 'required' => true, 'in_batch' => true],

                'tahun' => ['label' => 'Tahun Pembuatan', 'type' => 'number', 'required' => true, 'in_batch' => true],
                'bahan_bakar' => ['label' => 'Bahan Bakar', 'type' => 'select', 'options' => ['Bensin' => 'Bensin', 'Solar' => 'Solar', 'Listrik' => 'Listrik', 'Hybrid' => 'Hybrid'], 'required' => false, 'in_batch' => true],
                'kapasitas_mesin' => ['label' => 'Kapasitas Mesin (cc)', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'transmisi' => ['label' => 'Transmisi', 'type' => 'select', 'options' => ['Manual' => 'Manual', 'Otomatis' => 'Otomatis'], 'required' => false, 'in_batch' => true],
                'warna' => ['label' => 'Warna', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'kapasitas_penumpang' => ['label' => 'Kapasitas Penumpang', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'no_rangka' => [
                    'label' => 'Nomor Rangka (VIN)',
                    'type' => 'text',
                    'required' => true,
                    'in_unit' => true,
                    'rules' => ['regex:/^[A-HJ-NPR-Z0-9]{17}$/i'],
                    'messages' => ['regex' => 'Nomor Rangka (VIN) harus terdiri dari tepat 17 karakter alfanumerik.'],
                ],
                'no_mesin' => ['label' => 'Nomor Mesin', 'type' => 'text', 'required' => true, 'in_unit' => true, 'rules' => 'max:50'],
                'no_polisi' => ['label' => 'Nomor Polisi', 'type' => 'text', 'required' => true, 'in_unit' => true, 'rules' => 'max:15'],
                'odometer' => ['label' => 'Odometer / KM Terakhir', 'type' => 'number', 'required' => false, 'in_unit' => true],
                'masa_berlaku_stnk' => ['label' => 'Masa Berlaku STNK', 'type' => 'date', 'required' => false, 'in_unit' => true],
                'file_stnk' => ['label' => 'Upload STNK (PDF/Gambar)', 'type' => 'file', 'required' => false, 'in_unit' => true],
            ],

            // ============================================================
            // TNH — tidak berubah
            // ============================================================
            'TNH' => [
                'hide_general' => true,
                'max_qty' => 1,
                'is_static_asset' => true,
                'hide_condition' => true,
                'hide_image' => true,
                'subkategori' => ['label' => 'Status Kepemilikan', 'type' => 'select', 'options' => [
                    'HM' => 'Hak Milik',
                    'HGB' => 'Hak Guna Bangunan',
                    'HGU' => 'Hak Guna Usaha',
                    'lainnya' => 'Lainnya',
                ], 'required' => true, 'in_batch' => true],
                'luas_m2' => ['label' => 'Luas Tanah (m²)', 'type' => 'number', 'required' => true, 'in_batch' => true],
                'no_sertifikat' => ['label' => 'Nomor Sertifikat', 'type' => 'text', 'required' => true, 'in_batch' => true],
                'lokasi_administratif' => ['label' => 'Alamat / Kelurahan, Kecamatan', 'type' => 'text', 'required' => true, 'in_batch' => true],
                'koordinat' => ['label' => 'Koordinat Peta (Opsional)', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'peruntukan' => ['label' => 'Peruntukan Saat Ini', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'pemegang_hak' => ['label' => 'Pemegang Hak', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'file_sertifikat' => ['label' => 'Upload Sertifikat Tanah (PDF/Gambar)', 'type' => 'file', 'required' => false, 'in_batch' => true],
                'foto_lokasi_tanah' => ['label' => 'Upload Foto Lokasi Tanah (Bisa lebih dari 1)', 'type' => 'file', 'required' => false, 'in_batch' => true, 'multiple' => true],
            ],

            // ============================================================
            // GDG — tidak berubah
            // ============================================================
            'GDG' => [
                'hide_general' => true,
                'max_qty' => 1,
                'is_static_asset' => true,
                'hide_condition' => true,
                'hide_image' => true,
                'subkategori' => ['label' => 'Jenis Bangunan', 'type' => 'select', 'options' => [
                    'perkantoran' => 'Perkantoran',
                    'laboratorium' => 'Laboratorium',
                    'kelas' => 'Ruang Kelas',
                    'lainnya' => 'Lainnya',
                ], 'required' => true, 'in_batch' => true],
                'luas_bangunan' => ['label' => 'Luas Bangunan (m²)', 'type' => 'number', 'required' => true, 'in_batch' => true],
                'jumlah_lantai' => ['label' => 'Jumlah Lantai', 'type' => 'number', 'required' => true, 'in_batch' => true],
                'tahun_pembangunan' => ['label' => 'Tahun Pembangunan', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'no_izin_bangunan' => ['label' => 'No. IMB / PBG', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'status_kepemilikan' => ['label' => 'Status Kepemilikan', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'file_imb' => ['label' => 'Upload IMB/PBG (PDF/Gambar)', 'type' => 'file', 'required' => false, 'in_batch' => true],
                'foto_gedung' => ['label' => 'Upload Foto Gedung/Bangunan (Bisa lebih dari 1)', 'type' => 'file', 'required' => false, 'in_batch' => true, 'multiple' => true],
            ],

            // ============================================================
            // PRS — tidak berubah (tidak di-set is_static_asset)
            // ============================================================
            'PRS' => [
                'hide_general' => true,
                'subkategori' => ['label' => 'Jenis Prasarana', 'type' => 'select', 'options' => [
                    'listrik' => 'Instalasi Listrik',
                    'air' => 'Instalasi Air',
                    'jalan' => 'Jalan / Drainase',
                    'jaringan' => 'Jaringan Utilitas',
                ], 'required' => true, 'in_batch' => true],
                'panjang_meter' => ['label' => 'Panjang (meter)', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'kapasitas_volume' => ['label' => 'Kapasitas / Volume', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'material_utama' => ['label' => 'Material Utama', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'tahun_pemasangan' => ['label' => 'Tahun Pemasangan', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'cakupan_wilayah' => ['label' => 'Cakupan Wilayah', 'type' => 'text', 'required' => false, 'in_batch' => true],
            ],

            // ============================================================
            // 🔥 C.4 — KPB: SCHEMA BARU
            // ============================================================
            'KPB' => [
                'hide_general' => true,

                'judul' => ['label' => 'Judul Buku', 'type' => 'text', 'required' => true, 'in_batch' => true],
                'penulis' => ['label' => 'Penulis / Kontributor', 'type' => 'text', 'required' => true, 'in_batch' => true],
                'isbn' => ['label' => 'ISBN / ISSN', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'penerbit' => ['label' => 'Penerbit', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'tahun_terbit' => ['label' => 'Tahun Terbit', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'edisi' => ['label' => 'Edisi / Volume', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'bahasa' => ['label' => 'Bahasa', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'klasifikasi_ddc' => ['label' => 'Klasifikasi DDC', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'jumlah_halaman' => ['label' => 'Jumlah Halaman', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'no_panggil' => ['label' => 'No. Panggil / Katalog', 'type' => 'text', 'required' => true, 'in_unit' => true],
                'nomor_aksesion' => ['label' => 'No. Aksesi', 'type' => 'text', 'required' => true, 'in_unit' => true],
            ],

            // ============================================================
            // 🔥 C.3 — MSN: SCHEMA BARU (perlu type MSN via migrasi)
            // ============================================================
            'MSN' => [
                'hide_general' => false,
                'subkategori' => ['label' => 'Jenis Mesin', 'type' => 'select', 'options' => [
                    'lab' => 'Mesin Laboratorium',
                    'kantor' => 'Mesin Kantor',
                    'produksi' => 'Mesin Produksi',
                    'utilitas' => 'Mesin Utilitas',
                    'lainnya' => 'Mesin Lainnya',
                ], 'required' => true, 'in_batch' => true],
                'kapasitas' => ['label' => 'Kapasitas / Daya', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'sumber_energi' => ['label' => 'Sumber Energi', 'type' => 'select', 'options' => [
                    'listrik' => 'Listrik',
                    'bensin' => 'Bensin',
                    'solar' => 'Solar',
                    'gas' => 'Gas',
                    'uap' => 'Uap',
                    'lainnya' => 'Lainnya',
                ], 'required' => false, 'in_batch' => true],
                'tahun_pembuatan' => ['label' => 'Tahun Pembuatan', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'tahun_pemasangan' => ['label' => 'Tahun Pemasangan', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'interval_pemeliharaan_bulan' => ['label' => 'Interval Pemeliharaan (Bulan)', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'file_manual' => ['label' => 'Upload Manual / Dokumentasi', 'type' => 'file', 'required' => false, 'in_batch' => true],
                'jam_operasional' => ['label' => 'Jam Operasional (Total)', 'type' => 'number', 'required' => false, 'in_unit' => true],
            ],

            // ============================================================
            // 🔥 C.3 — KSC: SCHEMA UNTUK 163 BATCH YANG SUDAH ADA
            // ============================================================
            'KSC' => [
                'hide_brand' => false,
                'hide_model' => true,
                'hide_serial_number' => true,
                'brand_required' => false,
                'serial_number_required' => false,

                'subkategori' => ['label' => 'Jenis Suku Cadang', 'type' => 'select', 'options' => [
                    'elektronik' => 'Komponen Elektronik (Resistor, Kapasitor, IC)',
                    'mekanik' => 'Suku Cadang Mekanik (Baut, Bearing, V-Belt)',
                    'kendaraan' => 'Suku Cadang Kendaraan (Oli, Filter, Kampas Rem, Busi)',
                    'it' => 'Suku Cadang IT (RAM, HDD, PSU, Kabel)',
                    'kimia' => 'Bahan Habis Pakai Kimia (Cat, Pelumas, Cairan)',
                    'lainnya' => 'Lainnya',
                ], 'required' => true, 'in_batch' => true],
                'nomor_part' => ['label' => 'Nomor Part / SKU', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'spesifikasi' => ['label' => 'Spesifikasi Teknis', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'satuan' => ['label' => 'Satuan', 'type' => 'select', 'options' => [
                    'pcs' => 'pcs',
                    'box' => 'box',
                    'roll' => 'roll',
                    'liter' => 'liter',
                    'meter' => 'meter',
                    'set' => 'set',
                ], 'required' => true, 'in_batch' => true],
                'kompatibel_dengan' => ['label' => 'Kompatibel Dengan (Model/Aset)', 'type' => 'text', 'required' => false, 'in_batch' => true],
                'stok_minimum' => ['label' => 'Stok Minimum', 'type' => 'number', 'required' => false, 'in_batch' => true],
                'tanggal_kedaluwarsa' => ['label' => 'Tanggal Kedaluwarsa', 'type' => 'date', 'required' => false, 'in_batch' => true, 'show_if' => ['subkategori' => ['kimia']]],
                'stok' => ['label' => 'Stok Tersedia', 'type' => 'number', 'required' => true, 'in_unit' => true],
            ],

            // ============================================================
            // LAN — tidak berubah
            // ============================================================
            'LAN' => [
                'hide_general' => false,
                'subkategori' => ['label' => 'Jenis Aset', 'type' => 'text', 'required' => true, 'in_batch' => true],
                'deskripsi_fungsi' => ['label' => 'Deskripsi & Fungsi Aset', 'type' => 'textarea', 'required' => true, 'in_batch' => true],
                'alasan_lainnya' => ['label' => 'Alasan Masuk Kategori Lainnya', 'type' => 'text', 'required' => false, 'in_batch' => true],
            ],
        ];

        return $schemas[strtoupper($code)] ?? [
            'hide_general' => false,
        ];
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function assetRequests()
    {
        return $this->hasMany(AssetRequest::class);
    }

    public function category()
    {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }
}
