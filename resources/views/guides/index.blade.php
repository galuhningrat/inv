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
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.15rem;
        box-shadow: 0 10px 26px rgba(37, 99, 235, 0.22);
    }
    .ag-hero-copy {
        flex: 1 1 560px;
        min-width: 0;
    }
    .ag-hero h2 {
        margin: 0 0 0.45rem;
        font-size: 1.32rem;
        font-weight: 800;
        line-height: 1.25;
    }
    .ag-hero p {
        margin: 0;
        font-size: 0.86rem;
        opacity: 0.94;
        line-height: 1.62;
    }
    .ag-hero-actions {
        display: flex;
        gap: 0.55rem;
        flex-wrap: wrap;
        align-items: center;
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
        padding: 1rem 1.15rem;
    }
    body.dark-mode .ag-box {
        background: #0f172a;
        border-color: #334155;
    }
    .ag-box h4 {
        margin: 0 0 0.45rem;
        font-size: 0.92rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .ag-box p, .ag-box li {
        font-size: 0.82rem;
        color: var(--text-secondary);
        line-height: 1.6;
    }
    .ag-box ul, .ag-box ol {
        margin: 0.35rem 0 0;
        padding-left: 1.15rem;
        display: flex;
        flex-direction: column;
        gap: 0.32rem;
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
        padding: 0.75rem 0.8rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        color: var(--text-primary);
        vertical-align: top;
        line-height: 1.55;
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
    .ag-callout {
        padding: 0.95rem 1.1rem;
        border-radius: 10px;
        border-left: 4px solid #2563eb;
        background: rgba(37, 99, 235, 0.08);
        font-size: 0.83rem;
        color: var(--text-primary);
        line-height: 1.6;
    }

    @media (max-width: 768px) {
        .ag-hero {
            padding: 1.15rem 1.2rem;
        }
        .ag-hero h2 {
            font-size: 1.15rem;
        }
        .ag-hero-actions {
            width: 100%;
        }
        .ag-hero-actions .btn {
            width: 100%;
            justify-content: center;
        }
        .ag-tabs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .ag-grid-2 {
            grid-template-columns: 1fr;
        }
        .ag-card {
            padding: 1rem;
        }
    }
</style>
@endpush

@section('content')
<div class="ag-wrap">
    <div class="ag-hero">
        <div class="ag-hero-copy">
            <h2>Panduan Pengisian &amp; Manajemen Aset</h2>
            <p id="agHeroDesc">
                Referensi teknis dan prosedur operasional baku untuk pencatatan Aset Fisik dan Aset Non-Fisik di SINADAS, mulai dari aturan struktur Batch dan Unit, pengisian formulir spesifikasi dinamis per jenis barang, format penomoran inventaris otomatis, penerbitan serta pengamanan token QR Code<span id="agHeroDots">... </span><span id="agHeroMore" style="display:none;">, pembagian wewenang RBAC (Admin, Sarpras, Kalab, Aslab), validasi masa berlaku lisensi perangkat lunak dan kekayaan intelektual (HAKI/Domain/Jurnal), aturan import/export Excel massal, sinkronisasi status otomatis saat aset dipinjam atau diperbaiki, batasan penghapusan aset aktif, hingga pencatatan jejak audit dan rekapitulasi nilai kekayaan pada laporan keuangan kampus. </span><button type="button" id="agHeroToggle" onclick="toggleAgHeroDesc()" style="background:none;border:none;padding:0;color:#bfdbfe;font-weight:700;text-decoration:underline;cursor:pointer;font-size:inherit;font-family:inherit;">Baca lebih banyak</button>
            </p>
        </div>
        <div class="ag-hero-actions">
            <a href="{{ route('assets-inv.index') }}" class="btn btn-secondary" style="background: rgba(255,255,255,0.16); color: #fff; border: 1px solid rgba(255,255,255,0.3);">&larr; Kembali ke Manajemen Aset</a>
            <a id="agFlowchartLink" href="{{ route('guides.flowchart', ['tab' => request('tab') === 'non-fisik' ? 'intangible' : 'lifecycle']) }}" class="btn btn-primary" style="background: #ffffff; color: #1e3a8a; font-weight: 700;">
                {{ request('tab') === 'non-fisik' ? 'Lihat Flowchart Aset Non-Fisik' : 'Lihat Flowchart Aset & QR' }} &rarr;
            </a>
        </div>
    </div>

    <div class="ag-tabs" role="tablist">
        <button type="button" class="ag-tab is-active" data-ag-tab="fisik">1. Pengisian Aset Fisik</button>
        <button type="button" class="ag-tab" data-ag-tab="non-fisik">2. Pengisian Aset Non-Fisik</button>
        <button type="button" class="ag-tab" data-ag-tab="qrcode">3. QR Code &amp; Label</button>
        <button type="button" class="ag-tab" data-ag-tab="governance">4. Tata Kelola &amp; Audit</button>
    </div>

    {{-- TAB 1: ASET FISIK --}}
    <div class="ag-section" data-ag-panel="fisik" style="display: flex;">
        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Arsitektur Batch vs Unit &amp; Kapan Membuat Batch Baru</h3>
                <span class="ag-badge">Struktur Data Inventaris</span>
            </div>
            <div class="ag-grid-2">
                <div class="ag-box">
                    <h4>1. Data Batch (Kelompok Pengadaan)</h4>
                    <ul>
                        <li>Menyimpan atribut kolektif dari satu paket pengadaan: Nama Barang, Jenis Aset, Merk/Tipe, Tahun Perolehan, Harga Satuan, dan Unit Pemilik.</li>
                        <li>Buat <strong>Batch baru</strong> bila merk, spesifikasi dasar, tahun anggaran, atau harga satuan berbeda.</li>
                        <li>Hindari mencampur pengadaan lintas tahun agar penyusutan dan rekap keuangan akurat.</li>
                    </ul>
                </div>
                <div class="ag-box">
                    <h4>2. Data Unit (Satuan Fisik Individual)</h4>
                    <ul>
                        <li>Setiap unit otomatis mendapat identitas unik (<code>0001</code>, <code>0002</code>, dst.), nomor inventaris, serial number, lokasi spesifik, dan token QR.</li>
                        <li>Kerusakan atau peminjaman 1 unit tidak mengunci unit lain dalam Batch yang sama.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Matriks Hak Akses &amp; Aturan Detail Kolom Form</h3>
                <span class="ag-badge">Standar Input Wajib</span>
            </div>
            <div class="ag-table-wrap">
                <table class="ag-table">
                    <thead>
                        <tr>
                            <th>Nama Kolom / Aturan</th>
                            <th>Sifat</th>
                            <th>Ketentuan &amp; Contoh Operasional</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Hak Akses (RBAC)</strong></td>
                            <td><span class="ag-req">Kebijakan</span></td>
                            <td><strong>Admin &amp; Sarpras</strong> dapat mengelola lintas unit. <strong>Kalab &amp; Aslab</strong> terbatas pada unit kerja yang menjadi tanggung jawabnya.</td>
                        </tr>
                        <tr>
                            <td><strong>Nama Aset</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Gunakan nama baku tanpa nomor urut unit. Contoh: <em>Laptop Praktikum Pemrograman</em>.</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis &amp; Spesifikasi Dinamis</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Memuat kolom khusus kategori (mis. CPU/RAM/SSD atau Tegangan/Daya). Hindari satuan ganda yang ambigu.</td>
                        </tr>
                        <tr>
                            <td><strong>Lokasi &amp; Detail Penempatan</strong></td>
                            <td><span class="ag-req">Wajib</span></td>
                            <td>Pilih ruangan master lalu isi posisi mikro (mis. <em>Meja Praktikum Baris 2 No. 4</em>). Mutasi lokasi tidak mengubah nomor inventaris asli.</td>
                        </tr>
                        <tr>
                            <td><strong>Harga Perolehan</strong></td>
                            <td><span class="ag-opt">Opsional</span></td>
                            <td>Masukkan angka nominal murni tanpa titik/koma desimal (contoh: <code>12500000</code>).</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="ag-callout">
            <strong>Format Penomoran Otomatis:</strong> <code>KODE_KATEGORI/TAHUN/KODE_UNIT/URUTAN</code> (contoh: <code>ELK/2026/LE/0001</code>). Dikunci unik untuk mencegah nomor ganda.
        </div>
    </div>

    {{-- TAB 2: ASET NON-FISIK --}}
    <div class="ag-section" data-ag-panel="non-fisik" style="display: none;">
        <div class="ag-card">
            <div class="ag-card-head">
                <h3>5 Kategori Aset Non-Fisik &amp; Kriteria Klasifikasinya</h3>
                <span class="ag-badge">Inventaris Digital &amp; HKI</span>
            </div>
            <div class="ag-grid-2">
                <div class="ag-box"><h4>1. Software &amp; Lisensi</h4><p>OS, aplikasi teknik/desain, antivirus institusi, langganan SaaS/cloud, dan lisensi akademik.</p></div>
                <div class="ag-box"><h4>2. HAKI / Paten</h4><p>Hak cipta perangkat lunak, modul ajar terdaftar, paten, serta desain industri milik institusi.</p></div>
                <div class="ag-box"><h4>3. Domain &amp; Hosting</h4><p>Domain resmi (.ac.id / .id), VPS, sertifikat SSL, dan layanan hosting portal akademik.</p></div>
                <div class="ag-box"><h4>4. Jurnal Ilmiah</h4><p>OJS, ISSN, sertifikat akreditasi, dan langganan basis data jurnal ilmiah.</p></div>
                <div class="ag-box" style="grid-column: 1 / -1;"><h4>5. Kurikulum &amp; Dokumen Mutu</h4><p>Kurikulum prodi, RPS induk, pedoman akademik, dan standar operasional penjaminan mutu.</p></div>
            </div>
        </div>

        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Mekanisme Status Otomatis &amp; Ambang Peringatan 30 Hari</h3>
                <span class="ag-badge">Pemantauan Masa Berlaku</span>
            </div>
            <div class="ag-table-wrap">
                <table class="ag-table">
                    <thead>
                        <tr>
                            <th>Status / Kolom</th>
                            <th>Sifat</th>
                            <th>Perilaku Sistem &amp; Prosedur Pembaruan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td><strong>Kode Non-Fisik</strong></td><td><span class="ag-opt">Otomatis</span></td><td>Format <code>NF-TAHUN-URUTAN</code> (contoh: <code>NF-2026-0001</code>).</td></tr>
                        <tr><td><strong>Masa Berlaku &le; 30 Hari</strong></td><td><span class="ag-req">Peringatan</span></td><td>Muncul pada widget pengingat Dashboard sebagai <em>Akan Kedaluwarsa</em> untuk diproses perpanjangannya.</td></tr>
                        <tr><td><strong>Kedaluwarsa &amp; Perpanjangan</strong></td><td><span class="ag-opt">Arsip PDF</span></td><td>Perbarui tanggal kedaluwarsa baru dan unggah bukti/sertifikat perpanjangan saat memperpanjang.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 3: QR CODE & LABEL --}}
    <div class="ag-section" data-ag-panel="qrcode" style="display: none;">
        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Spesifikasi Cetak, Keamanan Token, &amp; Penanganan Insiden Label</h3>
                <span class="ag-badge">Detail Unit Aset</span>
            </div>
            <div class="ag-grid-2">
                <div class="ag-box">
                    <h4>Penempelan &amp; Cetak Label</h4>
                    <p>Gunakan stiker tahan air/laminasi, tempel di permukaan rata yang jauh dari ventilasi panas dan gesekan berlebih agar kamera mudah memindai.</p>
                </div>
                <div class="ag-box">
                    <h4>Nonaktifkan vs Regenerasi vs Hapus</h4>
                    <ul>
                        <li><strong>Nonaktifkan:</strong> Membekukan sementara pemindaian tanpa menghapus data.</li>
                        <li><strong>Regenerasi Token:</strong> Menghanguskan token lama permanen bila label hilang, rusak, atau bocor.</li>
                        <li><strong>Hapus QR:</strong> Mencabut catatan QR saat unit ditarik dari pelabelan aktif.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 4: TATA KELOLA & AUDIT --}}
    <div class="ag-section" data-ag-panel="governance" style="display: none;">
        <div class="ag-card">
            <div class="ag-card-head">
                <h3>Sinkronisasi Status, Import Excel, &amp; Troubleshooting</h3>
                <span class="ag-badge">Integritas Data</span>
            </div>
            <div class="ag-table-wrap">
                <table class="ag-table">
                    <thead>
                        <tr>
                            <th>Topik</th>
                            <th>Aturan &amp; Pencegahan Kendala</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td><strong>Status Lintas Modul</strong></td><td>Unit berstatus <code>Dipinjam</code> atau <code>Maintenance</code> otomatis terkunci dari peminjaman ganda dan penghapusan.</td></tr>
                        <tr><td><strong>Import Excel Massal</strong></td><td>Gunakan template resmi, pertahankan header kolom, dan pastikan nama Unit, Jenis Aset, serta Lokasi cocok dengan master data.</td></tr>
                        <tr><td><strong>Soft Delete &amp; Audit Log</strong></td><td>Penghapusan tidak menghapus riwayat transaksi; seluruh mutasi dan perubahan token tersimpan di Log Aktivitas.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.toggleAgHeroDesc = function () {
    const more = document.getElementById('agHeroMore');
    const dots = document.getElementById('agHeroDots');
    const btn = document.getElementById('agHeroToggle');
    if (!more || !dots || !btn) return;
    const isHidden = more.style.display === 'none';
    more.style.display = isHidden ? 'inline' : 'none';
    dots.style.display = isHidden ? 'none' : 'inline';
    btn.textContent = isHidden ? 'Sembunyikan' : 'Baca lebih banyak';
};

document.addEventListener('DOMContentLoaded', () => {
    const flowchartBaseUrl = @json(route('guides.flowchart'));
    const activateTab = (key) => {
        document.querySelectorAll('[data-ag-tab]').forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.agTab === key);
        });
        document.querySelectorAll('[data-ag-panel]').forEach(panel => {
            panel.style.display = (panel.dataset.agPanel === key) ? 'flex' : 'none';
        });
        const fcLink = document.getElementById('agFlowchartLink');
        if (fcLink) {
            const isNonFisik = (key === 'non-fisik');
            fcLink.href = `${flowchartBaseUrl}?tab=${isNonFisik ? 'intangible' : 'lifecycle'}`;
            fcLink.innerHTML = `${isNonFisik ? 'Lihat Flowchart Aset Non-Fisik' : 'Lihat Flowchart Aset &amp; QR'} &rarr;`;
        }
    };

    document.querySelectorAll('[data-ag-tab]').forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.agTab));
    });

    const requestedTab = new URLSearchParams(window.location.search).get('tab');
    if (requestedTab && document.querySelector(`[data-ag-panel="${requestedTab}"]`)) {
        activateTab(requestedTab);
    }
});
</script>
@endpush