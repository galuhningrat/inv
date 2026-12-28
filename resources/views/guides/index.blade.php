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
    <div class="fc-header">
        <div>
            <h2>Diagram Flowchart &amp; Standar Operasional SINADAS</h2>
            <p>Peta alur menyeluruh meliputi Peminjaman, Pemeliharaan/Emergensi, Pengajuan Pengadaan, Aset Fisik &amp; QR, serta Aset Non-Fisik &amp; Lisensi.</p>
        </div>
        <div class="fc-role-badge">
            Role Aktif: {{ auth()->user()->level }}
        </div>
    </div>

    <div class="fc-tabs" role="tablist">
        <button type="button" class="fc-tab is-active" data-fc-tab="borrowing">1. Peminjaman</button>
        <button type="button" class="fc-tab" data-fc-tab="maintenance">2. Pemeliharaan</button>
        <button type="button" class="fc-tab" data-fc-tab="requests">3. Pengajuan Baru</button>
        <button type="button" class="fc-tab" data-fc-tab="lifecycle">4. Aset Fisik &amp; QR</button>
        <button type="button" class="fc-tab" data-fc-tab="intangible">5. Aset Non-Fisik</button>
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
    classDef startNode fill:#dbeafe,stroke:#2563eb,stroke-width:2px,color:#1e3a8a;
    classDef decNode fill:#fef3c7,stroke:#d97706,stroke-width:2px,color:#92400e;
    classDef okNode fill:#dcfce7,stroke:#16a34a,stroke-width:2px,color:#14532d;
    classDef badNode fill:#fee2e2,stroke:#dc2626,stroke-width:2px,color:#7f1d1d;
`;

const FLOWCHART_DEFS = {
    borrowing: `flowchart TD
        A([Peminjam: Mahasiswa / Dosen / Staff / Unit]):::startNode --> B[Isi Form Peminjaman Alat atau Ruangan + Jadwal]
        B --> C{Cek Bentrok Jadwal & Status Aset}:::decNode
        C -->|Bentrok / Tidak Tersedia| B1([Validasi Gagal: Pilih Jadwal / Unit Lain]):::badNode
        C -->|Tersedia| D{Kategori Aset?}:::decNode
        D -->|Aset / Ruang Laboratorium| E[Menunggu Persetujuan Kalab / Aslab Unit Pemilik]
        D -->|Fasilitas Umum Kampus| F[Menunggu Pemeriksaan Sarpras]
        F --> G{Lolos Cek Sarpras?}:::decNode
        G -->|Ditolak| X1([Status: Ditolak]):::badNode
        G -->|Diteruskan| H[Persetujuan Ketua STTI]
        H -->|Ditolak| X1
        H -->|Disetujui| I[Status: Disetujui]:::okNode
        E -->|Ditolak Kalab/Aslab| X1
        E -->|Disetujui Kalab/Aslab| I
        I --> J[Serah Terima Fisik + Cek Kondisi Awal + TTD Digital]
        J --> K[Terbit BA Serah Terima PDF & Status: Dipinjam]
        K --> L[Masa Peminjaman Berjalan]
        L --> M{Pengembalian atau Perpanjangan?}:::decNode
        M -->|Perpanjangan Disetujui| L
        M -->|Dikembalikan| N[Inspeksi Kelengkapan & Kondisi Akhir Fisik]
        N --> O{Kondisi Lengkap & Baik?}:::decNode
        O -->|Ya, Baik| P[Terbit BA Pengembalian & Stok Kembali Tersedia]
        P --> Z1([Status: Selesai]):::okNode
        O -->|Rusak / Hilang| Q[Status: Perlu Tindak Lanjut]:::badNode
        Q --> R[Proses Perbaikan / Penyelesaian Ganti Rugi]
        R --> Z1 ${STYLE_FOOTER}`,
    maintenance: `flowchart TD
        A([Pelapor / Unit Pemilik Aset]):::startNode --> B[Buat Tiket Pemeliharaan + Kronologi & Lampiran Foto]
        B --> C{Jenis Tiket?}:::decNode
        C -->|Pemeliharaan Reguler| D[Status: Menunggu Verifikasi]
        D --> E{Keputusan Sarpras / Kalab?}:::decNode
        E -->|Ditolak| X1([Status: Ditolak]):::badNode
        E -->|Diterima| F[Status: Diterima / Dalam Proses]
        C -->|Insiden Emergensi| G[Status: Menunggu Konfirmasi Unit]:::badNode
        G --> H[Unit Pemilik Amankan Area & Konfirmasi Lapangan]
        H --> I[Sarpras Aktivasi Respons Darurat & Tunjuk Teknisi/Vendor]
        I --> J[Status: Dalam Penanganan]
        F --> K[Pelaksanaan Perbaikan + Input Rincian Biaya Jasa/Komponen + Invoice]
        J --> K
        K --> L{Butuh Suku Cadang Tambahan?}:::decNode
        L -->|Ya| M[Status: Menunggu Komponen]
        M --> K
        L -->|Tidak, Selesai Dikerjakan| N{Tipe Tiket?}:::decNode
        N -->|Reguler| O[Update Kondisi Akhir Aset -> Tersedia / Rusak Berat]
        O --> Z1([Status: Selesai + Berita Acara PDF]):::okNode
        N -->|Emergensi| P[Status: Laporan Menunggu Review Ketua STTI]
        P --> Q{Keputusan Ketua STTI}:::decNode
        Q -->|Perlu Tindak Lanjut| J
        Q -->|Disetujui| R[Terapkan Rekomendasi: Beroperasi / Penggantian / Penghapusan]
        R --> Z1 ${STYLE_FOOTER}`,
    requests: `flowchart TD
        A([Unit Kerja / Pengaju]):::startNode --> B[Susun Usulan Pengadaan: Aset Fisik / Aset Non-Fisik / Jasa + RAB]
        B --> C[Status: Pending]
        C --> D[Pemeriksaan Kelengkapan & Cek Inventaris oleh Sarpras]
        D --> E{Hasil Verifikasi Sarpras?}:::decNode
        E -->|Ditolak| X1([Status: Ditolak]):::badNode
        E -->|Ditangguhkan| H1[Status: Ditangguhkan / Revisi Usulan]:::badNode
        H1 --> B
        E -->|Terverifikasi| F[Status: Diverifikasi]
        F --> G[Tinjauan Urgensi & Anggaran oleh Ketua STTI]
        G --> I{Keputusan Ketua STTI?}:::decNode
        I -->|Ditolak| X1
        I -->|Disetujui| J[Status: Disetujui]:::okNode
        J --> K[Verifikasi Dokumen & Pencairan Dana oleh Keuangan]
        K --> L[Status: Dana Cair]:::okNode
        L --> M[Pelaksanaan Pembelian Barang / Lisensi / Pekerjaan Jasa]
        M --> N[Konfirmasi Penerimaan & Pemeriksaan Kesesuaian]
        N --> O{Kategori Pengadaan?}:::decNode
        O -->|Aset Fisik| P[Registrasi Otomatis ke Master Data Aset Fisik + Generate QR Code]
        O -->|Aset Non-Fisik| Q[Registrasi ke Inventaris Non-Fisik + Set Masa Berlaku / Lisensi]
        O -->|Jasa| R[Arsip Berita Acara Penyelesaian Pekerjaan Jasa]
        P --> Z1([Status: Selesai]):::okNode
        Q --> Z1
        R --> Z1 ${STYLE_FOOTER}`,
    lifecycle: `flowchart TD
        A([Pengadaan / Input Manual Batch & Unit]):::startNode --> B[Penomoran Inventaris Kampus Otomatis]
        B --> C[Generate Token Terenkripsi & QR Code per Unit]
        C --> D[Cetak / Export PDF Label QR & Tempel pada Fisik Aset]
        D --> E[Status Aset: Tersedia]:::okNode
        E --> F{Aktivitas Operasional Lapangan}:::decNode
        F -->|Dipinjam| G[Status: Dipinjam -> Kembali -> Tersedia]
        F -->|Pemindaian QR Kamera| H[Verifikasi Token & Tampilkan Riwayat Unit Real-Time]
        F -->|QR Hilang / Rusak / Bocor| I[Regenerasi Token di Detail Aset -> Token Lama Hangus]:::badNode
        F -->|Dinonaktifkan Sementara| J[Nonaktifkan QR di Detail Aset -> Pemindaian Ditolak]:::badNode
        F -->|Kerusakan Perangkat| K[Tiket Pemeliharaan -> Perbaikan -> Tersedia / Rusak Berat]
        G --> E
        H --> E
        I --> D
        J --> E
        K --> E ${STYLE_FOOTER}`,
    intangible: `flowchart TD
        A([Pengadaan / Registrasi Aset Non-Fisik]):::startNode --> B[Pilih Kategori: Software / HAKI / Jurnal / Domain / Kurikulum]
        B --> C[Input Nomor Lisensi, Pemegang Hak, Nilai & Unggah Sertifikat PDF]
        C --> D{Memiliki Batas Masa Berlaku?}:::decNode
        D -->|Selamanya / Perpetual| E[Status: Aktif Permanen]:::okNode
        D -->|Berjangka Waktu| F[Set Tanggal Kedaluwarsa & Status: Aktif]:::okNode
        F --> G[Pemantauan Otomatis Sisa Hari oleh Sistem]
        G --> H{Sisa Masa Berlaku?}:::decNode
        H -->|> 30 Hari| F1[Tetap Aktif & Terjadwal]:::okNode
        H -->|<= 30 Hari| I[Muncul di Widget Pengingat Dashboard: Akan Kedaluwarsa]:::decNode
        H -->|Melewati Tanggal| J[Status: Kedaluwarsa]:::badNode
        I --> K{Tindak Lanjut Perpanjangan?}:::decNode
        J --> K
        K -->|Diperpanjang| L[Update Tanggal Kedaluwarsa Baru & Unggah Bukti Perpanjangan]
        L --> F
        K -->|Dihentikan / Tidak Dipakai| M([Status: Diarsipkan / Nonaktif]):::badNode ${STYLE_FOOTER}`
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
        securityLevel: 'loose',
        flowchart: {
            useMaxWidth: false,
            htmlLabels: true,
            curve: 'stepAfter',
            nodeSpacing: 52,
            rankSpacing: 56,
            padding: 16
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