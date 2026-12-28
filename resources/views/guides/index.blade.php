@extends('layouts.app')

@section('title', 'Flowchart & Panduan Alur Sistem')
@section('page-title', 'Flowchart Alur Sistem')

@push('styles')
<style>
    .fc-page {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }
    .fc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.85rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.2rem 1.45rem;
    }
    body.dark-mode .fc-header {
        background: #1e293b;
        border-color: #334155;
    }
    .fc-header h2 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .fc-header p {
        margin: 0.22rem 0 0;
        font-size: 0.84rem;
        color: var(--text-secondary);
    }
    .fc-role-badge {
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        background: rgba(37, 99, 235, 0.1);
        border: 1px solid rgba(37, 99, 235, 0.25);
        color: var(--primary-color, #2563eb);
        font-size: 0.8rem;
        font-weight: 700;
    }
    body.dark-mode .fc-role-badge {
        color: #93c5fd;
    }

    .fc-tabs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.45rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 12px;
        padding: 0.4rem;
    }
    body.dark-mode .fc-tabs {
        background: #1e293b;
        border-color: #334155;
    }
    .fc-tab {
        min-height: 42px;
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
    .fc-tab:hover {
        background: var(--light-bg, #f1f5f9);
        color: var(--text-primary);
    }
    body.dark-mode .fc-tab:hover {
        background: #0f172a;
    }
    .fc-tab.is-active {
        background: var(--primary-color, #2563eb);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.24);
    }

    .fc-board {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        overflow: hidden;
    }
    body.dark-mode .fc-board {
        background: #1e293b;
        border-color: #334155;
    }
    .fc-board:fullscreen {
        border-radius: 0;
        display: flex;
        flex-direction: column;
        height: 100vh;
    }
    .fc-board:fullscreen .fc-viewport {
        flex: 1;
        max-height: none;
    }
    .fc-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.6rem;
        padding: 0.85rem 1.25rem;
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .fc-toolbar {
        background: #0f172a;
        border-bottom-color: #334155;
    }
    .fc-toolbar-title {
        font-size: 0.94rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .fc-zoom-controls {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.35rem;
    }
    .fc-zoom-btn {
        min-width: 34px;
        height: 34px;
        padding: 0 0.65rem;
        border: 1px solid var(--border-color, #cbd5e1);
        border-radius: 8px;
        background: var(--card-bg, #ffffff);
        color: var(--text-primary);
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
    }
    body.dark-mode .fc-zoom-btn {
        background: #1e293b;
        border-color: #334155;
        color: #f8fafc;
    }

    .fc-legend {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.85rem;
        padding: 0.55rem 1.25rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        font-size: 0.75rem;
        color: var(--text-secondary);
    }
    body.dark-mode .fc-legend {
        border-bottom-color: #334155;
    }
    .fc-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-weight: 600;
    }
    .fc-swatch {
        width: 11px;
        height: 11px;
        border-radius: 3px;
        display: inline-block;
    }

    .fc-viewport {
        width: 100%;
        overflow: auto;
        padding: 1.5rem;
        background-image: radial-gradient(rgba(148, 163, 184, 0.22) 1px, transparent 1px);
        background-size: 16px 16px;
        min-height: 440px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    .fc-diagram-stage {
        transform-origin: top center;
        transition: transform 0.15s ease;
        display: inline-block;
    }
    .fc-diagram-stage svg {
        max-width: none !important;
        height: auto;
    }

    .fc-notes-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
        padding: 1.15rem 1.25rem;
        border-top: 1px solid var(--border-color, #e2e8f0);
        background: var(--light-bg, #f8fafc);
    }
    body.dark-mode .fc-notes-grid {
        background: #0f172a;
        border-top-color: #334155;
    }
    .fc-note-card {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 10px;
        padding: 0.95rem 1.05rem;
    }
    body.dark-mode .fc-note-card {
        background: #1e293b;
        border-color: #334155;
    }
    .fc-note-title {
        display: block;
        font-size: 0.86rem;
        font-weight: 800;
        color: var(--primary-color, #2563eb);
        margin: 0 0 0.35rem;
    }
    body.dark-mode .fc-note-title {
        color: #93c5fd;
    }
    .fc-note-card p {
        margin: 0;
        font-size: 0.8rem;
        color: var(--text-secondary);
        line-height: 1.55;
    }
    .fc-note-card p strong {
        display: inline !important;
        font-weight: 700;
        color: var(--text-primary);
    }

    @media (max-width: 768px) {
        .fc-tabs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .fc-notes-grid {
            grid-template-columns: 1fr;
        }
        .fc-viewport {
            padding: 1rem;
            min-height: 360px;
            justify-content: flex-start;
        }
        .fc-diagram-stage {
            transform-origin: top left;
        }
    }
</style>
@endpush

@section('content')
<div class="fc-page">
    <div class="fc-header">
        <div>
            <h2>Diagram Flowchart &amp; Aturan Operasional SINADAS</h2>
            <p>Diagram alur kerja komprehensif mencakup jalur normal, titik keputusan, penolakan, hingga tindak lanjut ganti rugi.</p>
        </div>
        <div class="fc-role-badge">
            Role Aktif: {{ auth()->user()->level }}
        </div>
    </div>

    <div class="fc-tabs" role="tablist">
        <button type="button" class="fc-tab is-active" data-fc-tab="borrowing">1. Alur Peminjaman</button>
        <button type="button" class="fc-tab" data-fc-tab="maintenance">2. Pemeliharaan &amp; Emergensi</button>
        <button type="button" class="fc-tab" data-fc-tab="requests">3. Pengajuan Aset &amp; Jasa</button>
        <button type="button" class="fc-tab" data-fc-tab="lifecycle">4. Siklus Aset &amp; QR Code</button>
    </div>

    {{-- TAB 1: FLOWCHART PEMINJAMAN --}}
    <div class="fc-board" id="board-borrowing" data-fc-panel="borrowing">
        <div class="fc-toolbar">
            <span class="fc-toolbar-title">Flowchart End-to-End Peminjaman Alat &amp; Ruangan</span>
            <div class="fc-zoom-controls">
                <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('borrowing', -0.15)" title="Perkecil">-</button>
                <button type="button" class="fc-zoom-btn" id="zoom-label-borrowing" onclick="resetFlowchart('borrowing')" title="Reset Zoom">100%</button>
                <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('borrowing', 0.15)" title="Perbesar">+</button>
                <button type="button" class="fc-zoom-btn" onclick="toggleFullscreenBoard('board-borrowing')">Layar Penuh</button>
                <a href="{{ route('borrowings.index') }}" class="btn btn-primary" style="min-height: 34px; padding: 0.3rem 0.8rem; font-size: 0.78rem;">Buka Modul &rarr;</a>
            </div>
        </div>
        <div class="fc-legend">
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#3b82f6;"></span> Mulai / Proses</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#f59e0b;"></span> Titik Keputusan</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#10b981;"></span> Disetujui / Selesai</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#ef4444;"></span> Ditolak / Tindak Lanjut</span>
        </div>
        <div class="fc-viewport">
            <div class="fc-diagram-stage" id="stage-borrowing"></div>
        </div>
        <div class="fc-notes-grid">
            <div class="fc-note-card">
                <span class="fc-note-title">Jalur Cepat Laboratorium</span>
                <p>Peminjaman alat maupun ruangan laboratorium langsung diproses oleh <strong>Kalab atau Aslab</strong> unit pemilik tanpa memerlukan verifikasi Sarpras maupun Ketua STTI.</p>
            </div>
            <div class="fc-note-card">
                <span class="fc-note-title">Berita Acara Digital (BAST)</span>
                <p>Dokumen <strong>BA Serah Terima</strong> terbit otomatis setelah serah terima fisik dicatat, dan <strong>BA Pengembalian</strong> terbit saat aset dikembalikan.</p>
            </div>
            <div class="fc-note-card">
                <span class="fc-note-title">Penanganan Kerusakan / Hilang</span>
                <p>Jika saat inspeksi pengembalian ditemukan kerusakan atau kehilangan, status berubah menjadi <strong>Perlu Tindak Lanjut</strong> hingga proses ganti rugi/perbaikan selesai.</p>
            </div>
        </div>
    </div>

    {{-- TAB 2: FLOWCHART PEMELIHARAAN & EMERGENSI --}}
    <div class="fc-board" id="board-maintenance" data-fc-panel="maintenance" style="display: none;">
        <div class="fc-toolbar">
            <span class="fc-toolbar-title">Flowchart Pemeliharaan Reguler &amp; Insiden Emergensi</span>
            <div class="fc-zoom-controls">
                <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('maintenance', -0.15)" title="Perkecil">-</button>
                <button type="button" class="fc-zoom-btn" id="zoom-label-maintenance" onclick="resetFlowchart('maintenance')" title="Reset Zoom">100%</button>
                <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('maintenance', 0.15)" title="Perbesar">+</button>
                <button type="button" class="fc-zoom-btn" onclick="toggleFullscreenBoard('board-maintenance')">Layar Penuh</button>
                <a href="{{ route('maintenances.index') }}" class="btn btn-primary" style="min-height: 34px; padding: 0.3rem 0.8rem; font-size: 0.78rem;">Buka Modul &rarr;</a>
            </div>
        </div>
        <div class="fc-legend">
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#3b82f6;"></span> Mulai / Proses</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#f59e0b;"></span> Titik Keputusan</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#10b981;"></span> Selesai</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#ef4444;"></span> Jalur Emergensi / Ditolak</span>
        </div>
        <div class="fc-viewport">
            <div class="fc-diagram-stage" id="stage-maintenance"></div>
        </div>
        <div class="fc-notes-grid">
            <div class="fc-note-card">
                <span class="fc-note-title">Pemeliharaan Reguler</span>
                <p>Diajukan oleh unit atau pelapor, diverifikasi <strong>Sarpras / Kalab</strong>, lalu ditangani Tim Pemeliharaan beserta input rincian biaya hingga aset kembali <strong>Tersedia</strong>.</p>
            </div>
            <div class="fc-note-card">
                <span class="fc-note-title">Protokol Insiden Emergensi</span>
                <p>Wajib melalui <strong>Konfirmasi Lapangan Unit</strong>, Aktivasi Respons Darurat Sarpras, penanganan teknis + invoice, dan Keputusan Akhir Ketua STTI.</p>
            </div>
            <div class="fc-note-card">
                <span class="fc-note-title">Kalkulasi Rincian Biaya</span>
                <p>Setiap baris item biaya (Jasa, Komponen, Lainnya) dihitung otomatis oleh sistem dan diakumulasi ke total biaya pemeliharaan serta laporan keuangan.</p>
            </div>
        </div>
    </div>

    {{-- TAB 3: FLOWCHART PENGAJUAN ASET & JASA --}}
    <div class="fc-board" id="board-requests" data-fc-panel="requests" style="display: none;">
        <div class="fc-toolbar">
            <span class="fc-toolbar-title">Flowchart Pengajuan Pengadaan Aset &amp; Jasa Baru</span>
            <div class="fc-zoom-controls">
                <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('requests', -0.15)" title="Perkecil">-</button>
                <button type="button" class="fc-zoom-btn" id="zoom-label-requests" onclick="resetFlowchart('requests')" title="Reset Zoom">100%</button>
                <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('requests', 0.15)" title="Perbesar">+</button>
                <button type="button" class="fc-zoom-btn" onclick="toggleFullscreenBoard('board-requests')">Layar Penuh</button>
                <a href="{{ route('requests.index') }}" class="btn btn-primary" style="min-height: 34px; padding: 0.3rem 0.8rem; font-size: 0.78rem;">Buka Modul &rarr;</a>
            </div>
        </div>
        <div class="fc-legend">
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#3b82f6;"></span> Tahap Administrasi</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#f59e0b;"></span> Verifikasi / Persetujuan</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#10b981;"></span> Dana Cair &amp; Masuk Inventaris</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#ef4444;"></span> Ditolak / Ditangguhkan</span>
        </div>
        <div class="fc-viewport">
            <div class="fc-diagram-stage" id="stage-requests"></div>
        </div>
        <div class="fc-notes-grid">
            <div class="fc-note-card">
                <span class="fc-note-title">Verifikasi Berjenjang</span>
                <p>Usulan unit diperiksa kelengkapan spesifikasinya oleh <strong>Sarpras</strong>, disahkan oleh <strong>Ketua STTI</strong>, dan dicairkan anggarannya oleh Bagian Keuangan.</p>
            </div>
            <div class="fc-note-card">
                <span class="fc-note-title">Registrasi Otomatis ke Inventaris</span>
                <p>Setelah barang diterima dan dikonfirmasi masuk inventaris, sistem otomatis membuat entri pada <strong>Master Data Aset</strong> beserta label QR Code.</p>
            </div>
            <div class="fc-note-card">
                <span class="fc-note-title">Pelacakan End-to-End</span>
                <p>Seluruh proses pengadaan dapat dilacak melalui kode <code>REQ-...</code> pada bilah pencarian cepat di halaman Riwayat Pengajuan.</p>
            </div>
        </div>
    </div>

    {{-- TAB 4: SIKLUS HIDUP ASET & QR CODE --}}
    <div class="fc-board" id="board-lifecycle" data-fc-panel="lifecycle" style="display: none;">
        <div class="fc-toolbar">
            <span class="fc-toolbar-title">Flowchart Siklus Hidup Aset &amp; Keamanan QR Code</span>
            <div class="fc-zoom-controls">
                <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('lifecycle', -0.15)" title="Perkecil">-</button>
                <button type="button" class="fc-zoom-btn" id="zoom-label-lifecycle" onclick="resetFlowchart('lifecycle')" title="Reset Zoom">100%</button>
                <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('lifecycle', 0.15)" title="Perbesar">+</button>
                <button type="button" class="fc-zoom-btn" onclick="toggleFullscreenBoard('board-lifecycle')">Layar Penuh</button>
                <a href="{{ route('assets-inv.index') }}" class="btn btn-primary" style="min-height: 34px; padding: 0.3rem 0.8rem; font-size: 0.78rem;">Buka Aset &rarr;</a>
            </div>
        </div>
        <div class="fc-legend">
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#3b82f6;"></span> Registrasi &amp; QR</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#10b981;"></span> Aset Tersedia / Terverifikasi</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#f59e0b;"></span> Aktivitas Lapangan</span>
            <span class="fc-legend-item"><span class="fc-swatch" style="background:#ef4444;"></span> Token Hangus / Rusak</span>
        </div>
        <div class="fc-viewport">
            <div class="fc-diagram-stage" id="stage-lifecycle"></div>
        </div>
        <div class="fc-notes-grid">
            <div class="fc-note-card">
                <span class="fc-note-title">Manajemen QR Terpadu di Detail Aset</span>
                <p>Kontrol QR Code (Cetak, Export PDF, Nonaktifkan, <strong>Regenerasi Token</strong>, dan Hapus) dikelola langsung dari halaman Detail Unit Aset.</p>
            </div>
            <div class="fc-note-card">
                <span class="fc-note-title">Keamanan Token Terenkripsi</span>
                <p>Setiap label QR memuat token terenkripsi. Jika label fisik hilang atau rusak, lakukan <strong>Regenerasi Token</strong> agar QR lama otomatis tidak berlaku.</p>
            </div>
            <div class="fc-note-card">
                <span class="fc-note-title">Audit Log Otomatis</span>
                <p>Setiap perubahan status aset, peminjaman, pemeliharaan, dan QR Code tercatat otomatis di <strong>Log Aktivitas Sistem</strong>.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/mermaid.min.js') }}"></script>
<script>
const STYLE_FOOTER = `
    classDef startNode fill:#dbeafe,stroke:#2563eb,stroke-width:2px,color:#1e3a8a;
    classDef decNode fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#92400e;
    classDef okNode fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d;
    classDef badNode fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d;
`;

const FLOWCHART_DEFS = {
    borrowing: `flowchart TD
        A([Peminjam: Mahasiswa / Dosen / Staff]):::startNode --> B[Isi Form Peminjaman Alat atau Ruangan]
        B --> C{Kategori Aset?}:::decNode
        C -->|Aset / Ruang Laboratorium| D[Menunggu Persetujuan Kalab / Aslab]
        C -->|Fasilitas Umum Kampus| E[Menunggu Pemeriksaan Sarpras]
        E --> F{Lolos Cek Sarpras?}:::decNode
        F -->|Ditolak| X1([Status: Ditolak]):::badNode
        F -->|Diteruskan| G[Persetujuan Ketua STTI]
        G -->|Ditolak| X1
        G -->|Disetujui| H[Status: Disetujui]:::okNode
        D -->|Ditolak Kalab/Aslab| X1
        D -->|Disetujui Kalab/Aslab| H
        H --> I[Serah Terima Fisik & Cek Kondisi Awal]
        I --> J[Terbit BA Serah Terima Digital & Status: Dipinjam]
        J --> K[Masa Peminjaman Berjalan]
        K --> L[Pengembalian & Inspeksi Kondisi Akhir]
        L --> M{Kondisi Lengkap & Baik?}:::decNode
        M -->|Ya, Baik| N[Terbit BA Pengembalian & Stok Kembali Tersedia]
        N --> Z1([Status: Selesai]):::okNode
        M -->|Rusak / Hilang| O[Status: Perlu Tindak Lanjut]:::badNode
        O --> P[Proses Perbaikan / Ganti Rugi]
        P --> Z1 ${STYLE_FOOTER}`,
    maintenance: `flowchart TD
        A([Pelapor / Unit Pemilik Aset]):::startNode --> B[Buat Tiket Pemeliharaan + Kronologi & Foto]
        B --> C{Jenis Tiket?}:::decNode
        C -->|Reguler| D[Status: Menunggu Verifikasi]
        D --> E{Keputusan Sarpras / Kalab?}:::decNode
        E -->|Ditolak| X1([Status: Ditolak]):::badNode
        E -->|Diterima| F[Status: Diterima / Dalam Proses]
        C -->|Emergensi| G[Status: Menunggu Konfirmasi Unit]:::badNode
        G --> H[Unit Pemilik Amankan Area & Konfirmasi Lapangan]
        H --> I[Sarpras Aktivasi Respons Darurat & Tunjuk Teknisi/Vendor]
        I --> J[Status: Dalam Penanganan]
        F --> K[Pelaksanaan Perbaikan + Input Rincian Biaya Jasa/Komponen + Invoice]
        J --> K
        K --> L{Tipe Tiket?}:::decNode
        L -->|Reguler| M[Update Kondisi Akhir Aset -> Tersedia]
        M --> Z1([Status: Selesai + Berita Acara PDF]):::okNode
        L -->|Emergensi| N[Status: Laporan Menunggu Review Ketua STTI]
        N --> O{Keputusan Ketua STTI}:::decNode
        O -->|Disetujui| P[Update Kondisi Aset / Rekomendasi Tindak Lanjut]
        O -->|Perlu Tindak Lanjut| J
        P --> Z1 ${STYLE_FOOTER}`,
    requests: `flowchart TD
        A([Unit Kerja / Pengaju]):::startNode --> B[Susun Usulan Pengadaan Aset atau Jasa + RAB]
        B --> C[Status: Pending]
        C --> D[Pemeriksaan Kelengkapan & Stok oleh Sarpras]
        D --> E{Hasil Verifikasi Sarpras?}:::decNode
        E -->|Ditolak| X1([Status: Ditolak]):::badNode
        E -->|Ditangguhkan| H1[Status: Ditangguhkan / Revisi]:::badNode
        H1 --> B
        E -->|Terverifikasi| F[Status: Diverifikasi]
        F --> G[Tinjauan Urgensi & Anggaran oleh Ketua STTI]
        G --> I{Keputusan Ketua STTI?}:::decNode
        I -->|Ditolak| X1
        I -->|Disetujui| J[Status: Disetujui]:::okNode
        J --> K[Proses Verifikasi & Pencairan Dana oleh Keuangan]
        K --> L[Status: Dana Cair]:::okNode
        L --> M[Pelaksanaan Pembelian / Pekerjaan Jasa]
        M --> N[Konfirmasi Penerimaan & Kesesuaian Barang]
        N --> O{Tipe Pengadaan?}:::decNode
        O -->|Aset Fisik| P[Registrasi Otomatis ke Master Data Aset + Generate QR Code]
        O -->|Jasa| Q[Arsip Berita Acara Penyelesaian Jasa]
        P --> Z1([Status: Selesai]):::okNode
        Q --> Z1 ${STYLE_FOOTER}`,
    lifecycle: `flowchart TD
        A([Pengadaan / Input Manual]):::startNode --> B[Registrasi Batch & Unit Aset]
        B --> C[Generate Token Terenkripsi & QR Code]
        C --> D[Cetak / Export PDF Label QR & Tempel pada Fisik]
        D --> E[Status Aset: Tersedia]:::okNode
        E --> F{Aktivitas Operasional}:::decNode
        F -->|Dipinjam| G[Status: Dipinjam -> Kembali -> Tersedia]
        F -->|Pemindaian QR| H[Verifikasi Identitas & Riwayat Unit Real-Time]
        F -->|QR Hilang / Rusak| I[Regenerasi Token di Detail Aset -> Token Lama Hangus]:::badNode
        F -->|Kerusakan| J[Tiket Pemeliharaan -> Perbaikan -> Tersedia / Rusak Berat]
        G --> E
        H --> E
        I --> D
        J --> E ${STYLE_FOOTER}`
};

const zoomLevels = { borrowing: 1, maintenance: 1, requests: 1, lifecycle: 1 };
const renderedTabs = {};
let activeTabKey = 'borrowing';

function getMermaidTheme() {
    return document.body.classList.contains('dark-mode') ? 'dark' : 'default';
}

async function renderTabDiagram(key, force = false) {
    const stage = document.getElementById('stage-' + key);
    if (!stage || (renderedTabs[key] && !force)) return;
    if (typeof mermaid === 'undefined') return;
    mermaid.initialize({
        startOnLoad: false,
        theme: getMermaidTheme(),
        securityLevel: 'loose',
        flowchart: {
            useMaxWidth: false,
            htmlLabels: true,
            curve: 'basis',
            nodeSpacing: 40,
            rankSpacing: 48
        }
    });
    const uid = 'mmd_' + key + '_' + Date.now();
    const { svg } = await mermaid.render(uid, FLOWCHART_DEFS[key]);
    stage.innerHTML = svg;
    renderedTabs[key] = true;
}

window.zoomFlowchart = function (key, delta) {
    zoomLevels[key] = Math.min(1.8, Math.max(0.55, +(zoomLevels[key] + delta).toFixed(2)));
    const stage = document.getElementById('stage-' + key);
    const lbl = document.getElementById('zoom-label-' + key);
    if (stage) stage.style.transform = `scale(${zoomLevels[key]})`;
    if (lbl) lbl.textContent = Math.round(zoomLevels[key] * 100) + '%';
};

window.resetFlowchart = function (key) {
    zoomLevels[key] = 1;
    const stage = document.getElementById('stage-' + key);
    const lbl = document.getElementById('zoom-label-' + key);
    if (stage) stage.style.transform = 'scale(1)';
    if (lbl) lbl.textContent = '100%';
};

window.toggleFullscreenBoard = function (boardId) {
    const el = document.getElementById(boardId);
    if (!el) return;
    if (!document.fullscreenElement) {
        el.requestFullscreen?.().catch(() => {});
    } else {
        document.exitFullscreen?.().catch(() => {});
    }
};

document.querySelectorAll('[data-fc-tab]').forEach(btn => {
    btn.addEventListener('click', () => {
        activeTabKey = btn.dataset.fcTab;
        document.querySelectorAll('[data-fc-tab]').forEach(b => b.classList.toggle('is-active', b === btn));
        document.querySelectorAll('[data-fc-panel]').forEach(panel => {
            panel.style.display = (panel.dataset.fcPanel === activeTabKey) ? 'block' : 'none';
        });
        renderTabDiagram(activeTabKey);
    });
});

document.addEventListener('DOMContentLoaded', () => {
    renderTabDiagram('borrowing');
    new MutationObserver(() => {
        Object.keys(renderedTabs).forEach(k => delete renderedTabs[k]);
        renderTabDiagram(activeTabKey, true);
    }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
});
</script>
@endpush