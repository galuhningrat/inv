@extends('layouts.app')

@section('title', 'Panduan Pengisian & Manajemen Aset')
@section('page-title', 'Panduan Manajemen Aset')

@push('styles')
<style>
    .ag-wrap {
        max-width: 1180px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .ag-hero {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 1.5rem 1.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        box-shadow: 0 10px 26px rgba(37, 99, 235, 0.22);
    }
    .ag-hero h2 {
        margin: 0 0 0.35rem;
        font-size: 1.32rem;
        font-weight: 800;
    }
    .ag-hero p {
        margin: 0;
        font-size: 0.86rem;
        opacity: 0.92;
        max-width: 720px;
        line-height: 1.55;
    }

    .ag-tabs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.45rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 12px;
        padding: 0.4rem;
    }
    body.dark-mode .ag-tabs {
        background: #1e293b;
        border-color: #334155;
    }
    .ag-tab {
        min-height: 44px;
        padding: 0.45rem 0.65rem;
        border: none;
        border-radius: 9px;
        background: transparent;
        color: var(--text-secondary);
        font-family: inherit;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ag-tab:hover {
        background: var(--light-bg, #f1f5f9);
        color: var(--text-primary);
    }
    body.dark-mode .ag-tab:hover {
        background: #0f172a;
    }
    .ag-tab.is-active {
        background: var(--primary-color, #2563eb);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.24);
    }

    .ag-section {
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }
    .ag-card {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.35rem 1.5rem;
    }
    body.dark-mode .ag-card {
        background: #1e293b;
        border-color: #334155;
    }
    .ag-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
        padding-bottom: 0.65rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .ag-card-head {
        border-bottom-color: #334155;
    }
    .ag-card-head h3 {
        margin: 0;
        font-size: 1.04rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .ag-badge {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.24rem 0.65rem;
        border-radius: 999px;
        background: rgba(37, 99, 235, 0.1);
        color: var(--primary-color, #2563eb);
    }
    body.dark-mode .ag-badge {
        color: #93c5fd;
    }

    .ag-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }
    .ag-box {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 11px;
        padding: 1rem 1.1rem;
    }
    body.dark-mode .ag-box {
        background: #0f172a;
        border-color: #334155;
    }
    .ag-box h4 {
        margin: 0 0 0.4rem;
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .ag-box p, .ag-box li {
        font-size: 0.82rem;
        color: var(--text-secondary);
        line-height: 1.58;
    }
    .ag-box ul, .ag-box ol {
        margin: 0.35rem 0 0;
        padding-left: 1.15rem;
    }

    .ag-table-wrap {
        overflow-x: auto;
    }
    .ag-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.83rem;
    }
    .ag-table th {
        text-align: left;
        padding: 0.65rem 0.8rem;
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        color: var(--text-secondary);
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    body.dark-mode .ag-table th {
        background: #0f172a;
        border-bottom-color: #334155;
    }
    .ag-table td {
        padding: 0.72rem 0.8rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        color: var(--text-primary);
        vertical-align: top;
        line-height: 1.5;
    }
    body.dark-mode .ag-table td {
        border-bottom-color: #334155;
    }
    .ag-req {
        display: inline-block;
        padding: 0.14rem 0.48rem;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        background: rgba(239, 68, 68, 0.12);
        color: #dc2626;
    }
    .ag-opt {
        display: inline-block;
        padding: 0.14rem 0.48rem;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        background: rgba(100, 116, 139, 0.14);
        color: var(--text-secondary);
    }

    @media (max-width: 768px) {
        .ag-tabs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .ag-grid-2 {
            grid-template-columns: 1fr;
        }
        .ag-card {
            padding: 1rem;
        }
        .ag-hero {
            padding: 1.15rem 1.2rem;
        }
        .ag-hero h2 {
            font-size: 1.15rem;
        }
        .ag-hero > div:last-child {
            width: 100%;
        }
        .ag-hero > div:last-child .btn {
            width: 100%;
            justify-content: center;
        }
        .ag-table,
        .ag-table tbody {
            display: block;
            width: 100%;
        }
        .ag-table thead {
            display: none;
        }
        .ag-table tbody tr {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.45rem;
            padding: 0.9rem;
            margin-bottom: 0.65rem;
            background: var(--light-bg, #f8fafc);
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 11px;
        }
        body.dark-mode .ag-table tbody tr {
            background: #0f172a;
            border-color: #334155;
        }
        .ag-table tbody td {
            border: none !important;
            padding: 0 !important;
            white-space: normal !important;
            overflow-wrap: break-word !important;
            word-break: normal !important;
            max-width: 100% !important;
        }
        .ag-table tbody td:first-child {
            font-size: 0.9rem;
            font-weight: 800;
            flex: 1 1 auto;
        }
        .ag-table tbody td:nth-child(2):not(:last-child) {
            flex: 0 0 auto;
        }
        .ag-table tbody td:last-child {
            flex: 1 1 100%;
            width: 100%;
            font-size: 0.82rem;
            color: var(--text-secondary);
            line-height: 1.55;
        }
    }
</style>
@endpush

@section('content')
<div class="ag-wrap">
    <div class="ag-hero">
        <div>
            <h2>Panduan Komprehensif Pengisian &amp; Manajemen Aset</h2>
            <p>Standar operasional lengkap pencatatan Aset Fisik, Aset Non-Fisik, spesifikasi dinamis, penomoran inventaris otomatis, manajemen QR Code, import/export Excel, serta tata kelola siklus hidup aset di SINADAS.</p>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="{{ route('assets-inv.index') }}" class="btn btn-secondary" style="background: rgba(255,255,255,0.16); color: #fff; border: 1px solid rgba(255,255,255,0.3);">&larr; Kembali ke Manajemen Aset</a>
            <a id="agFlowchartLink" href="{{ route('guides.flowchart', ['tab' => request('tab') === 'non-fisik' ? 'intangible' : 'lifecycle']) }}" class="btn btn-primary" style="background: #ffffff; color: #1e3a8a; font-weight: 700;">{{ request('tab') === 'non-fisik' ? 'Lihat Flowchart Aset Non-Fisik' : 'Lihat Flowchart Aset & QR' }} &rarr;</a>
        </div>
    </div>

    <div class="ag-tabs" role="tablist">
        <button type="button" class="ag-tab is-active" data-ag-tab="fisik">1. Pengisian Aset Fisik</button>
        <button type="button" class="ag-tab" data-ag-tab="non-fisik">2. Pengisian Aset Non-Fisik</button>
        <button type="button" class="ag-tab" data-ag-tab="qrcode">3. QR Code &amp; Label</button>
        <button type="button" class="ag-tab" data-ag-tab="governance">4. Tata Kelola &amp; Status</button>
    </div>

    {{-- TAB 1: ASET FISIK --}}
    <div class="ag-section" data-ag-panel="fisik" style="display: flex;">
        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Konsep Batch vs Unit pada Inventaris Aset Fisik</h3>
                <span class="ag-badge">Arsitektur Data Aset</span>
            </div>
            <div class="ag-grid-2">
                <div class="ag-box">
                    <h4>1. Data Batch (Kelompok Pengadaan)</h4>
                    <p>Mewakili satu paket barang yang sama (misalnya 10 unit laptop dari satu pengadaan). Menyimpan informasi umum: nama barang, jenis aset, merek/tipe, tahun perolehan, harga satuan, dan unit pemilik.</p>
                </div>
                <div class="ag-box">
                    <h4>2. Data Unit (Satuan Fisik Individual)</h4>
                    <p>Setiap unit dalam batch otomatis dibuatkan identitas unik terpisah lengkap dengan nomor inventaris kampus, nomor seri, lokasi penempatan spesifik, kondisi fisik, status ketersediaan, dan QR Code unik.</p>
                </div>
            </div>
        </div>

        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Standar Pengisian Setiap Kolom Form Aset Fisik</h3>
                <span class="ag-badge">Wajib Diperhatikan</span>
            </div>
            <div class="ag-table-wrap">
                <table class="ag-table">
                    <thead>
                        <tr>
                            <th>Nama Kolom</th>
                            <th>Sifat</th>
                            <th>Aturan Pengisian &amp; Contoh yang Benar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Nama Aset</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Tulis nama benda secara baku dan deskriptif tanpa nomor urut unit. Contoh: <em>Laptop Praktikum Pemrograman</em> atau <em>Osiloskop Digital 100MHz</em>.</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis / Kategori Aset</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Pilih jenis aset yang sesuai agar formulir spesifikasi dinamis muncul sesuai kategori.</td>
                        </tr>
                        <tr>
                            <td><strong>Unit Pemilik</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Menentukan unit kerja/laboratorium penanggung jawab utama serta hak persetujuan peminjaman dan pemeliharaan.</td>
                        </tr>
                        <tr>
                            <td><strong>Lokasi Spesifik &amp; Detail</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Pilih ruangan terstruktur, lalu isi detail posisi (mis. <em>Meja Praktikum Baris 2 No. 4</em>).</td>
                        </tr>
                        <tr>
                            <td><strong>Jumlah Unit</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Masukkan jumlah unit fisik yang diterima sekaligus untuk men-generate nomor inventaris berurutan dan QR Code individual.</td>
                        </tr>
                        <tr>
                            <td><strong>Spesifikasi Tambahan</strong></td>
                            <td><span class="ag-opt">Kondisional</span></td>
                            <td>Menyesuaikan jenis aset (prosesor, RAM, storage, daya, kapasitas, dll.).</td>
                        </tr>
                        <tr>
                            <td><strong>Nomor Seri &amp; Kode Lama</strong></td>
                            <td><span class="ag-opt">Opsional</span></td>
                            <td>Isi nomor seri pabrikan atau kode arsip lama untuk mempermudah klaim garansi dan rekonsiliasi audit.</td>
                        </tr>
                        <tr>
                            <td><strong>Harga Perolehan</strong></td>
                            <td><span class="ag-opt">Opsional</span></td>
                            <td>Catat nilai perolehan satuan dalam Rupiah tanpa pemisah desimal untuk rekap nilai aset.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Format Penomoran Inventaris Otomatis</h3>
                <span class="ag-badge">Otomatis oleh Sistem</span>
            </div>
            <p style="margin: 0; font-size: 0.84rem; color: var(--text-secondary); line-height: 1.6;">
                Format baku: <code>KODE_KATEGORI/TAHUN/KODE_UNIT/URUTAN</code> (contoh: <code>ELK/2026/LE/0001</code>). Nomor dikunci unik agar tidak terjadi duplikasi saat input bersamaan.
            </p>
        </div>
    </div>

    {{-- TAB 2: ASET NON-FISIK --}}
    <div class="ag-section" data-ag-panel="non-fisik" style="display: none;">
        <div class="ag-card">
            <div class="ag-card-head">
                <h3>5 Kategori Aset Non-Fisik yang Dikelola SINADAS</h3>
                <span class="ag-badge">Inventaris Digital &amp; HKI</span>
            </div>
            <div class="ag-grid-2">
                <div class="ag-box"><h4>1. Software &amp; Lisensi</h4><p>Sistem operasi, perangkat lunak desain/rekayasa, antivirus institusi, langganan cloud, dan lisensi aplikasi akademik.</p></div>
                <div class="ag-box"><h4>2. HAKI / Paten</h4><p>Hak cipta perangkat lunak, modul ajar terdaftar, paten sederhana/biasa, serta desain industri milik institusi.</p></div>
                <div class="ag-box"><h4>3. Domain &amp; Hosting</h4><p>Nama domain resmi (.ac.id / .id), VPS, sertifikat SSL, dan layanan hosting aplikasi kampus.</p></div>
                <div class="ag-box"><h4>4. Jurnal Ilmiah</h4><p>Pengelolaan OJS, ISSN elektronik/cetak, akreditasi, dan langganan basis data jurnal.</p></div>
                <div class="ag-box" style="grid-column: 1 / -1;"><h4>5. Kurikulum &amp; Dokumen Mutu</h4><p>Dokumen kurikulum program studi, silabus standar, pedoman akademik, dan arsip standar operasional institusi.</p></div>
            </div>
        </div>

        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Standar Pengisian &amp; Pengawasan Masa Berlaku</h3>
                <span class="ag-badge">Pengingat Otomatis Dashboard</span>
            </div>
            <div class="ag-table-wrap">
                <table class="ag-table">
                    <thead>
                        <tr>
                            <th>Kolom / Aturan</th>
                            <th>Sifat</th>
                            <th>Penjelasan Lengkap</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Kode Aset Non-Fisik</strong></td>
                            <td><span class="ag-opt">Otomatis</span></td>
                            <td>Kode unik (mis. <code>NF-2026-0001</code>) untuk membedakan dari inventaris barang fisik.</td>
                        </tr>
                        <tr>
                            <td><strong>Nomor Lisensi / Pendaftaran</strong></td>
                            <td><span class="ag-opt">Disarankan</span></td>
                            <td>Nomor sertifikat HAKI, ISSN, kode aktivasi, atau nomor kontrak vendor.</td>
                        </tr>
                        <tr>
                            <td><strong>Pemegang Hak / Penyedia</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Nama institusi/pencipta (untuk HAKI) atau vendor/registrar resmi (untuk Software &amp; Domain).</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Kedaluwarsa</strong></td>
                            <td><span class="ag-opt">Kondisional</span></td>
                            <td>Kosongkan jika permanen. Jika berjangka, isi tanggal berakhir agar peringatan muncul di Dashboard (&le; 30 hari).</td>
                        </tr>
                        <tr>
                            <td><strong>Lampiran Dokumen / Sertifikat</strong></td>
                            <td><span class="ag-opt">Disarankan</span></td>
                            <td>Unggah PDF sertifikat, bukti pembayaran, atau kontrak untuk kebutuhan audit.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 3: QR CODE & LABEL --}}
    <div class="ag-section" data-ag-panel="qrcode" style="display: none;">
        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Tata Kelola Keamanan &amp; Operasional QR Code Aset</h3>
                <span class="ag-badge">Terintegrasi di Detail Unit Aset</span>
            </div>
            <div class="ag-grid-2">
                <div class="ag-box">
                    <h4>1. Penerbitan &amp; Cetak Label</h4>
                    <p>Terbitkan QR Code terenkripsi dari halaman Detail Unit Aset, lalu cetak langsung atau export PDF untuk ditempel pada fisik perangkat.</p>
                </div>
                <div class="ag-box">
                    <h4>2. Pemindaian Lapangan (Scan QR)</h4>
                    <p>Pemindaian kamera memvalidasi token dan menampilkan identitas aset, unit pemilik, lokasi, serta riwayat peminjaman/pemeliharaan.</p>
                </div>
                <div class="ag-box">
                    <h4>3. Nonaktifkan vs Regenerasi Token</h4>
                    <p><strong>Nonaktifkan</strong> membekukan sementara tanpa menghapus data. <strong>Regenerasi Token</strong> menghanguskan token lama secara permanen jika label hilang/bocor.</p>
                </div>
                <div class="ag-box">
                    <h4>4. Hapus Data QR Code</h4>
                    <p>Menghapus catatan QR Code saat unit ditarik dari pelabelan aktif atau akan dihapuskan dari inventaris.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 4: TATA KELOLA & STATUS --}}
    <div class="ag-section" data-ag-panel="governance" style="display: none;">
        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Matriks Status Ketersediaan &amp; Kondisi Fisik Aset</h3>
                <span class="ag-badge">Sinkronisasi Lintas Modul</span>
            </div>
            <div class="ag-table-wrap">
                <table class="ag-table">
                    <thead>
                        <tr>
                            <th>Status / Kondisi</th>
                            <th>Arti Operasional &amp; Dampak pada Sistem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td><strong>Tersedia</strong></td><td>Siap pakai di unit pemilik dan dapat dipilih pada formulir Pengajuan Peminjaman.</td></tr>
                        <tr><td><strong>Dipinjam</strong></td><td>Sedang berada di tangan peminjam setelah BAST; terkunci dari peminjaman ganda pada jadwal yang sama.</td></tr>
                        <tr><td><strong>Maintenance</strong></td><td>Dalam proses perbaikan pada modul Pemeliharaan; tidak dapat dipinjam sampai tiket Selesai.</td></tr>
                        <tr><td><strong>Baik (B) / Rusak Ringan (RR) / Rusak Berat (RB)</strong></td><td>Kondisi fisik aktual unit yang diperbarui berdasarkan inspeksi pengembalian atau hasil akhir pemeliharaan.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Import Massal via Excel &amp; Jejak Audit</h3>
                <span class="ag-badge">Efisiensi &amp; Kepatuhan</span>
            </div>
            <div class="ag-grid-2">
                <div class="ag-box">
                    <h4>Import Data Aset Massal</h4>
                    <p>Gunakan template resmi pada halaman Manajemen Aset agar pemetaan kolom unit, kategori, dan lokasi terbaca akurat.</p>
                </div>
                <div class="ag-box">
                    <h4>Jejak Audit Tidak Terhapus</h4>
                    <p>Setiap perubahan data aset, mutasi lokasi, pembaruan status, dan regenerasi QR tercatat otomatis di Log Aktivitas Sistem.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const activateTab = (key) => {
        document.querySelectorAll('[data-ag-tab]').forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.agTab === key);
        });
        document.querySelectorAll('[data-ag-panel]').forEach(panel => {
            panel.style.display = (panel.dataset.agPanel === key) ? 'flex' : 'none';
        });
    };

    document.querySelectorAll('[data-ag-tab]').forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.agTab));
    });

    const requestedTab = new URLSearchParams(window.location.search).get('tab');
    if (requestedTab && document.querySelector('[data-ag-panel="' + requestedTab + '"]')) {
        activateTab(requestedTab);
    }
});
</script>
@endpush