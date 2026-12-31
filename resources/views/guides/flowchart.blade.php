@extends('layouts.app')

@section('title', 'Flowchart Komprehensif SINADAS')
@section('page-title', 'Flowchart Alur Sistem')

@push('styles')
<style>
    .fc-page {
        max-width: 1240px;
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
        grid-template-columns: repeat(5, minmax(0, 1fr));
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
        min-height: 44px;
        padding: 0.45rem 0.55rem;
        border: none;
        border-radius: 9px;
        background: transparent;
        color: var(--text-secondary);
        font-family: inherit;
        font-size: 0.8rem;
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
        min-height: 460px;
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
        max-width: 100% !important;
        height: auto !important;
    }
    .fc-diagram-stage.is-zoomed svg {
        max-width: none !important;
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

    @media (max-width: 960px) {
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
    @php
    $fcUser = auth()->user();
    $allowedFlowchartTabs = [];
    if (\Illuminate\Support\Facades\Gate::forUser($fcUser)->allows('access-module', 'borrowing')) {
        $allowedFlowchartTabs[] = 'borrowing';
    }
    if (\Illuminate\Support\Facades\Gate::forUser($fcUser)->allows('access-module', 'maintenance')) {
        $allowedFlowchartTabs[] = 'maintenance';
    }
    if (\Illuminate\Support\Facades\Gate::forUser($fcUser)->allows('access-module', 'requests')) {
        $allowedFlowchartTabs[] = 'requests';
    }
    if (\Illuminate\Support\Facades\Gate::forUser($fcUser)->allows('access-module', 'assets-inv')) {
        $allowedFlowchartTabs[] = 'lifecycle';
    }
    if (\Illuminate\Support\Facades\Gate::forUser($fcUser)->allows('viewAny', \App\Models\IntangibleAsset::class)) {
        $allowedFlowchartTabs[] = 'intangible';
    }
@endphp
<div class="fc-header">
        <div>
            <h2>Diagram Flowchart &amp; Standar Operasional SINADAS</h2>
            <p>Peta alur menyeluruh meliputi Peminjaman, Pemeliharaan/Emergensi, Pengajuan Pengadaan, Aset Fisik &amp; QR, serta Aset Non-Fisik &amp; Lisensi.</p>
        </div>
        <div class="fc-role-badge">
            Role Aktif: {{ auth()->user()->roleDisplayLabel() }}
        </div>
    </div>

    @php
        $tabLabels = [
            'borrowing' => '1. Peminjaman',
            'maintenance' => '2. Pemeliharaan',
            'requests' => '3. Pengajuan Baru',
            'lifecycle' => '4. Aset Fisik & QR',
            'intangible' => '5. Aset Non-Fisik',
        ];
    @endphp
    <div class="fc-tabs" role="tablist" style="grid-template-columns: repeat({{ max(1, count($allowedFlowchartTabs)) }}, minmax(0, 1fr));">
        @foreach ($allowedFlowchartTabs as $idx => $tabKey)
            <button type="button" class="fc-tab {{ $idx === 0 ? 'is-active' : '' }}" data-fc-tab="{{ $tabKey }}">
                {{ $tabLabels[$tabKey] ?? ucfirst($tabKey) }}
            </button>
        @endforeach
    </div>

    @php
        $panels = [
            'borrowing' => [
                'title' => 'Flowchart End-to-End Peminjaman Alat & Ruangan',
                'url' => route('borrowings.index'),
                'cta' => 'Buka Peminjaman',
                'legend' => [
                    ['#3b82f6', 'Mulai / Input'],
                    ['#f59e0b', 'Titik Keputusan'],
                    ['#10b981', 'Disetujui / Selesai'],
                    ['#ef4444', 'Ditolak / Tindak Lanjut'],
                ],
                'notes' => [
                    ['Jalur Cepat Laboratorium', 'Peminjaman alat maupun ruangan laboratorium langsung diproses oleh <strong>Kalab atau Aslab</strong> unit pemilik tanpa melewati Sarpras maupun Ketua STTI.'],
                    ['Validasi Bentrok & BAST Digital', 'Sistem otomatis menolak jadwal yang bentrok, lalu menerbitkan <strong>BA Serah Terima</strong> saat serah terima fisik dan <strong>BA Pengembalian</strong> saat aset kembali.'],
                    ['Ganti Rugi & Tindak Lanjut', 'Jika saat inspeksi pengembalian ditemukan kerusakan atau kehilangan, status berubah menjadi <strong>Perlu Tindak Lanjut</strong> hingga proses perbaikan/ganti rugi selesai.'],
                ],
            ],
            'maintenance' => [
                'title' => 'Flowchart Pemeliharaan Reguler & Insiden Emergensi',
                'url' => route('maintenances.index'),
                'cta' => 'Buka Pemeliharaan',
                'legend' => [
                    ['#3b82f6', 'Mulai / Input'],
                    ['#f59e0b', 'Titik Keputusan'],
                    ['#10b981', 'Selesai'],
                    ['#ef4444', 'Emergensi / Ditolak'],
                ],
                'notes' => [
                    ['Pemeliharaan Reguler', 'Diajukan unit/pelapor, diverifikasi <strong>Sarpras / Kalab</strong>, lalu ditangani Tim Pemeliharaan beserta input rincian biaya hingga aset kembali <strong>Tersedia</strong>.'],
                    ['Protokol Insiden Emergensi', 'Wajib melalui <strong>Konfirmasi Lapangan Unit</strong>, <strong>Aktivasi Respons Darurat Sarpras</strong>, penanganan teknis + invoice, dan <strong>Keputusan Akhir Ketua STTI</strong>.'],
                    ['Kalkulasi Rincian Biaya', 'Setiap baris item biaya (Jasa, Komponen, Lainnya) dihitung otomatis oleh sistem dan diakumulasi ke total biaya pemeliharaan serta laporan keuangan.'],
                ],
            ],
            'requests' => [
                'title' => 'Flowchart Pengajuan Pengadaan (Aset Fisik, Aset Non-Fisik, & Jasa)',
                'url' => route('requests.index'),
                'cta' => 'Buka Pengajuan',
                'legend' => [
                    ['#3b82f6', 'Tahap Administrasi'],
                    ['#f59e0b', 'Verifikasi / Persetujuan'],
                    ['#10b981', 'Dana Cair & Masuk Inventaris'],
                    ['#ef4444', 'Ditolak / Ditangguhkan'],
                ],
                'notes' => [
                    ['Verifikasi & Persetujuan Berjenjang', 'Usulan diperiksa kelengkapannya oleh <strong>Sarpras</strong>, disahkan oleh <strong>Ketua STTI</strong>, dan dicairkan anggarannya oleh Bagian Keuangan.'],
                    ['Registrasi Aset Fisik vs Non-Fisik', 'Penerimaan Aset Fisik otomatis masuk ke Master Data Aset + QR Code, sedangkan Aset Non-Fisik (Software/HAKI/Domain) masuk ke Inventaris Non-Fisik.'],
                    ['Pelacakan Kode REQ-...', 'Seluruh proses pengadaan dapat dilacak lintas item dan pengaju melalui kode <code>REQ-...</code> pada bilah pencarian cepat di Riwayat Pengajuan.'],
                ],
            ],
            'lifecycle' => [
                'title' => 'Flowchart Siklus Hidup Aset Fisik & Keamanan QR Code',
                'url' => route('assets-inv.index'),
                'cta' => 'Buka Aset Fisik',
                'legend' => [
                    ['#3b82f6', 'Registrasi & QR'],
                    ['#10b981', 'Tersedia / Terverifikasi'],
                    ['#f59e0b', 'Aktivitas Lapangan'],
                    ['#ef4444', 'Token Hangus / Diblokir'],
                ],
                'notes' => [
                    ['Kontrol QR Terpadu di Detail Aset', 'Seluruh aksi QR Code (Cetak, Export PDF, Nonaktifkan, <strong>Regenerasi Token</strong>, dan Hapus) dikelola langsung dari halaman Detail Unit Aset.'],
                    ['Keamanan Token Terenkripsi', 'Setiap label QR memuat token terenkripsi. Jika label fisik hilang atau rusak, lakukan <strong>Regenerasi Token</strong> agar QR lama otomatis hangus.'],
                    ['Jejak Audit Otomatis', 'Setiap perubahan lokasi, kondisi, peminjaman, pemeliharaan, dan token QR tercatat otomatis di <strong>Log Aktivitas Sistem</strong>.'],
                ],
            ],
            'intangible' => [
                'title' => 'Flowchart Siklus Hidup Aset Non-Fisik, Lisensi, HAKI & Domain',
                'url' => route('intangible-assets.index'),
                'cta' => 'Buka Aset Non-Fisik',
                'legend' => [
                    ['#3b82f6', 'Registrasi & Dokumen'],
                    ['#10b981', 'Aktif / Diperpanjang'],
                    ['#f59e0b', 'Pemantauan / Pengingat'],
                    ['#ef4444', 'Kedaluwarsa / Diarsipkan'],
                ],
                'notes' => [
                    ['Kategori Aset Non-Fisik', 'Mencakup Software / Lisensi, HAKI / Paten, Jurnal Ilmiah, Domain / Hosting, dan Dokumen Kurikulum.'],
                    ['Pemantauan Masa Berlaku Otomatis', 'Sistem menghitung mundur sisa masa aktif dan menampilkan peringatan otomatis di Dashboard ketika aset mendekati tanggal kedaluwarsa.'],
                    ['Perpanjangan & Arsip Sertifikat', 'Pengelola dapat mengunggah sertifikat/bukti lisensi resmi dan memperbarui tanggal kedaluwarsa saat perpanjangan dilakukan.'],
                ],
            ],
        ];
    @endphp

    @foreach ($panels as $key => $panel)
        <div class="fc-board" id="board-{{ $key }}" data-fc-panel="{{ $key }}" style="{{ $loop->first ? '' : 'display: none;' }}">
            <div class="fc-toolbar">
                <span class="fc-toolbar-title">{{ $panel['title'] }}</span>
                <div class="fc-zoom-controls">
                    <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('{{ $key }}', -0.15)" title="Perkecil">-</button>
                    <button type="button" class="fc-zoom-btn" id="zoom-label-{{ $key }}" onclick="resetFlowchart('{{ $key }}')" title="Reset Zoom">100%</button>
                    <button type="button" class="fc-zoom-btn" onclick="zoomFlowchart('{{ $key }}', 0.15)" title="Perbesar">+</button>
                    <button type="button" class="fc-zoom-btn" onclick="toggleFullscreenBoard('board-{{ $key }}')">Layar Penuh</button>
                    <a href="{{ $panel['url'] }}" class="btn btn-primary" style="min-height: 34px; padding: 0.3rem 0.8rem; font-size: 0.78rem;">{{ $panel['cta'] }} &rarr;</a>
                </div>
            </div>
            <div class="fc-legend">
                @foreach ($panel['legend'] as [$swatch, $label])
                    <span class="fc-legend-item"><span class="fc-swatch" style="background:{{ $swatch }};"></span> {{ $label }}</span>
                @endforeach
            </div>
            <div class="fc-viewport">
                <div class="fc-diagram-stage" id="stage-{{ $key }}"></div>
            </div>
            <div class="fc-notes-grid">
                @foreach ($panel['notes'] as [$noteTitle, $noteBody])
                    <div class="fc-note-card">
                        <span class="fc-note-title">{{ $noteTitle }}</span>
                        <p>{!! $noteBody !!}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/mermaid.min.js') }}"></script>
<script>
const STYLE_FOOTER = `
    classDef startNode fill:#dbeafe,stroke:#2563eb,stroke-width:2px,color:#1e3a8a
    classDef decNode fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#92400e
    classDef okNode fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d
    classDef badNode fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d
`;

const FLOWCHART_DEFS = {
    borrowing: `flowchart TD
        A([Peminjam: Mahasiswa / Dosen / Staff / Unit]):::startNode --> B[Isi Form Peminjaman & Pilih Jadwal]
        B --> C{Jadwal & Aset Tersedia?}:::decNode
        C -->|Bentrok| B1([Validasi Gagal: Ubah Jadwal]):::badNode
        C -->|Tersedia| D{Kategori Aset?}:::decNode
        D -->|Lab| E[Persetujuan Kalab / Aslab Unit]
        D -->|Umum| F[Pemeriksaan Sarpras] --> G[Persetujuan Ketua STTI]
        E -->|Ditolak| X1([Status: Ditolak]):::badNode
        G -->|Ditolak| X1
        E -->|Disetujui| H[Status: Disetujui]:::okNode
        G -->|Disetujui| H
        H --> I[Serah Terima Fisik + TTD Digital]
        I --> J[Terbit BA Serah Terima & Status: Dipinjam]
        J --> K[Pengembalian & Inspeksi Kondisi]
        K --> L{Kondisi Lengkap & Baik?}:::decNode
        L -->|Ya, Baik| M[Terbit BA Pengembalian & Stok Tersedia] --> Z1([Status: Selesai]):::okNode
        L -->|Rusak / Hilang| N[Status: Perlu Tindak Lanjut]:::badNode --> O[Perbaikan / Ganti Rugi] --> Z1
        ${STYLE_FOOTER}`,

    maintenance: `flowchart TD
        A([Pelapor / Unit Pemilik]):::startNode --> B[Buat Tiket Pemeliharaan + Kronologi & Foto]
        B --> C{Jenis Tiket?}:::decNode
        subgraph REG [Jalur Pemeliharaan Reguler]
            direction TB
            D1[Menunggu Verifikasi Sarpras / Kalab] --> D2{Keputusan?}:::decNode
            D2 -->|Ditolak| X1([Status: Ditolak]):::badNode
            D2 -->|Diterima| D3[Diterima / Dalam Proses]
        end
        subgraph EMG [Jalur Insiden Emergensi]
            direction TB
            E1[Menunggu Konfirmasi Unit]:::badNode --> E2[Unit Amankan Area & Konfirmasi]
            E2 --> E3[Sarpras Aktivasi Respons Darurat]
            E3 --> E4[Status: Dalam Penanganan]
        end
        C -->|Reguler| D1
        C -->|Emergensi| E1
        D3 --> F[Perbaikan + Input Rincian Biaya & Invoice]
        E4 --> F
        F --> G{Tipe Tiket?}:::decNode
        G -->|Reguler| H1[Update Kondisi Aset → Tersedia] --> Z1([Status: Selesai + BA PDF]):::okNode
        G -->|Emergensi| H2[Menunggu Review Ketua STTI] --> H3{Keputusan Ketua}:::decNode
        H3 -->|Tindak Lanjut| H4[Revisi / Penanganan Lanjutan] --> Z1
        H3 -->|Disetujui| H5[Tetapkan Rekomendasi Aset] --> Z1
        ${STYLE_FOOTER}`,

    requests: `flowchart TD
        A([Unit Kerja / Pengaju]):::startNode --> B[Susun Usulan Pengadaan + RAB]
        B --> C[Pemeriksaan Kelengkapan oleh Sarpras]
        C --> D{Verifikasi Sarpras?}:::decNode
        D -->|Ditolak| X1([Status: Ditolak]):::badNode
        D -->|Ditangguhkan| H1([Status: Ditangguhkan / Revisi]):::badNode
        D -->|Terverifikasi| E[Tinjauan & Persetujuan Ketua STTI]
        E --> F{Keputusan Ketua?}:::decNode
        F -->|Ditolak| X1
        F -->|Disetujui| G[Verifikasi & Pencairan Dana Keuangan]:::okNode
        G --> H[Status: Dana Cair & Pelaksanaan Pengadaan]:::okNode
        H --> I[Konfirmasi Penerimaan & Kesesuaian]
        I --> J{Kategori Pengadaan?}:::decNode
        J -->|Aset Fisik| K1[Registrasi Master Data Aset + Generate QR]
        J -->|Aset Non-Fisik| K2[Registrasi Inventaris Non-Fisik + Lisensi]
        J -->|Jasa| K3[Arsip Berita Acara Penyelesaian Jasa]
        K1 --> Z1([Status: Selesai]):::okNode
        K2 --> Z1
        K3 --> Z1
        ${STYLE_FOOTER}`,

    lifecycle: `flowchart TD
        A([Pengadaan / Input Manual Batch & Unit]):::startNode --> B[Penomoran Inventaris Kampus Otomatis]
        B --> C[Generate Token Terenkripsi & QR Code Unit]
        C --> D[Cetak / Export PDF Label QR & Tempel Fisik]
        D --> E[Status Aset: Tersedia]:::okNode
        E --> F{Operasional & Kontrol QR}:::decNode
        F -->|Dipinjam| G1[Dipinjam → Kembali → Tersedia]:::okNode
        F -->|Scan QR Kamera| G2[Verifikasi Token & Tampilkan Riwayat Unit]:::okNode
        F -->|Pemeliharaan| G3[Tiket Perbaikan → Kembali Tersedia]
        F -->|Nonaktif QR| G4[Nonaktifkan QR → Pemindaian Ditolak]:::badNode
        F -->|QR Hilang / Rusak| G5[Regenerasi Token → Token Lama Hangus]:::badNode
        ${STYLE_FOOTER}`,

    intangible: `flowchart TD
        A([Pengadaan / Registrasi Aset Non-Fisik]):::startNode --> B[Pilih Kategori: Software / HAKI / Jurnal / Domain / Kurikulum]
        B --> C[Input Nomor Lisensi, Pemegang Hak, Nilai & Sertifikat PDF]
        C --> D{Batas Masa Berlaku?}:::decNode
        D -->|Permanen| E1([Status: Aktif Permanen]):::okNode
        D -->|Berjangka| E2[Set Tanggal Kedaluwarsa & Status: Aktif]:::okNode
        E2 --> F{Pantau Sisa Masa Berlaku}:::decNode
        F -->|> 30 Hari| G1([Tetap Aktif & Terjadwal]):::okNode
        F -->|<= 30 Hari| G2[Peringatan Dashboard: Akan Kedaluwarsa]:::decNode
        F -->|Lewat Tanggal| G3[Status: Kedaluwarsa]:::badNode
        G2 --> H{Tindak Lanjut?}:::decNode
        G3 --> H
        H -->|Diperpanjang| I1([Update Tanggal Baru & Bukti Perpanjangan]):::okNode
        H -->|Dihentikan| I2([Status: Diarsipkan / Nonaktif]):::badNode
        ${STYLE_FOOTER}`
};

const zoomLevels = { borrowing: 1, maintenance: 1, requests: 1, lifecycle: 1, intangible: 1 };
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
        securityLevel: 'strict',
        suppressErrorRendering: true,
        flowchart: {
            useMaxWidth: false,
            htmlLabels: true,
            curve: 'linear',
            nodeSpacing: 52,
            rankSpacing: 56,
            padding: 16
        }
    });
    const uid = 'mmd_' + key + '_' + Date.now();
    try { const { svg } = await mermaid.render(uid, FLOWCHART_DEFS[key]); stage.innerHTML = svg; } catch (err) { stage.innerHTML = "<pre style=\"color:#dc2626;padding:1rem;\">" + err.message + "</pre>"; }
    renderedTabs[key] = true;
}

window.zoomFlowchart = function (key, delta) {
    zoomLevels[key] = Math.min(1.8, Math.max(0.55, +(zoomLevels[key] + delta).toFixed(2)));
    const stage = document.getElementById('stage-' + key);
    const lbl = document.getElementById('zoom-label-' + key);
    if (stage) { stage.classList.toggle('is-zoomed', zoomLevels[key] !== 1); stage.style.transform = `scale(${zoomLevels[key]})`; }
    if (lbl) lbl.textContent = Math.round(zoomLevels[key] * 100) + '%';
};

window.resetFlowchart = function (key) {
    zoomLevels[key] = 1;
    const stage = document.getElementById('stage-' + key);
    const lbl = document.getElementById('zoom-label-' + key);
    if (stage) { stage.classList.remove('is-zoomed'); stage.style.transform = 'scale(1)'; }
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
    const requestedTab = new URLSearchParams(window.location.search).get('tab');
    const allowedTabKeys = @json($allowedFlowchartTabs);
    const fallbackTab = allowedTabKeys[0] || 'borrowing';
    const initialTab = (requestedTab && allowedTabKeys.includes(requestedTab) && FLOWCHART_DEFS[requestedTab]) ? requestedTab : fallbackTab;
    if (initialTab !== fallbackTab) {
        activeTabKey = initialTab;
        document.querySelectorAll('[data-fc-tab]').forEach(b => b.classList.toggle('is-active', b.dataset.fcTab === initialTab));
        document.querySelectorAll('[data-fc-panel]').forEach(panel => {
            panel.style.display = (panel.dataset.fcPanel === initialTab) ? 'block' : 'none';
        });
    }
    renderTabDiagram(initialTab);
    new MutationObserver(() => {
        Object.keys(renderedTabs).forEach(k => delete renderedTabs[k]);
        renderTabDiagram(activeTabKey, true);
    }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
});
</script>
@endpush