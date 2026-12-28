@extends('layouts.app')

@section('title', 'Diagram & Panduan Alur Operasional')
@section('page-title', 'Diagram & Panduan Alur')

@push('styles')
<style>
    .dg-page {
        max-width: 1180px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .dg-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
        color: #ffffff;
        border-radius: 18px;
        padding: 1.65rem 1.85rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.15rem;
        box-shadow: 0 12px 30px rgba(30, 58, 138, 0.22);
    }
    .dg-banner-copy {
        max-width: 680px;
    }
    .dg-banner-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        margin-bottom: 0.55rem;
    }
    .dg-banner h2 {
        margin: 0 0 0.4rem;
        font-size: 1.42rem;
        font-weight: 800;
        line-height: 1.25;
    }
    .dg-banner p {
        margin: 0;
        font-size: 0.88rem;
        opacity: 0.9;
        line-height: 1.55;
    }
    .dg-legend-box {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        backdrop-filter: blur(8px);
        border-radius: 14px;
        padding: 0.85rem 1.05rem;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        font-size: 0.78rem;
        min-width: 230px;
    }
    .dg-legend-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .dg-dot-me {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.3);
        flex-shrink: 0;
    }
    .dg-dot-other {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #93c5fd;
        flex-shrink: 0;
    }

    /* Segmented Tabs */
    .dg-tabs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.5rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 0.45rem;
    }
    body.dark-mode .dg-tabs {
        background: #1e293b;
        border-color: #334155;
    }
    .dg-tab {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        min-height: 44px;
        padding: 0.55rem 0.75rem;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: var(--text-secondary);
        font-family: inherit;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .dg-tab:hover {
        background: var(--light-bg, #f1f5f9);
        color: var(--text-primary);
    }
    body.dark-mode .dg-tab:hover {
        background: #0f172a;
    }
    .dg-tab.is-active {
        background: var(--primary-color, #2563eb);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    /* Flowchart Board */
    .dg-board {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 16px;
        padding: 1.45rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        background-image: radial-gradient(rgba(148, 163, 184, 0.22) 1px, transparent 1px);
        background-size: 18px 18px;
    }
    body.dark-mode .dg-board {
        background-color: #1e293b;
        border-color: #334155;
        background-image: radial-gradient(rgba(148, 163, 184, 0.12) 1px, transparent 1px);
    }
    .dg-lane {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.15rem;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
    body.dark-mode .dg-lane {
        background: #0f172a;
        border-color: #334155;
    }
    .dg-lane-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-bottom: 1.05rem;
        padding-bottom: 0.7rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .dg-lane-header {
        border-bottom-color: #1e293b;
    }
    .dg-lane-title {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }
    .dg-lane-title h3 {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .dg-pill {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.24rem 0.68rem;
        border-radius: 999px;
        background: rgba(37, 99, 235, 0.1);
        color: var(--primary-color, #2563eb);
    }
    .dg-pill-green {
        background: rgba(22, 163, 74, 0.12);
        color: #15803d;
    }
    body.dark-mode .dg-pill-green {
        color: #86efac;
    }

    /* Visual Pipeline Nodes + SVG Connectors */
    .dg-pipeline {
        display: flex;
        align-items: stretch;
        gap: 0.35rem;
        overflow-x: auto;
        padding: 0.25rem 0 0.5rem;
    }
    .dg-step {
        flex: 1 1 200px;
        min-width: 195px;
        background: var(--light-bg, #f8fafc);
        border: 1.5px solid var(--border-color, #cbd5e1);
        border-radius: 13px;
        padding: 0.95rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.65rem;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .dg-step:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
    }
    body.dark-mode .dg-step {
        background: #1e293b;
        border-color: #334155;
    }
    .dg-step.is-mine {
        border-color: #16a34a;
        background: rgba(22, 163, 74, 0.06);
        box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.16);
    }
    .dg-step-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
    }
    .dg-step-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: var(--primary-color, #2563eb);
        color: #ffffff;
        font-size: 0.76rem;
        font-weight: 800;
    }
    .dg-step.is-mine .dg-step-badge {
        background: #16a34a;
    }
    .dg-mine-tag {
        font-size: 0.66rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 0.18rem 0.5rem;
        border-radius: 999px;
        background: #16a34a;
        color: #ffffff;
    }
    .dg-step h4 {
        margin: 0.45rem 0 0.25rem;
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .dg-step p {
        margin: 0;
        font-size: 0.78rem;
        color: var(--text-secondary);
        line-height: 1.48;
    }
    .dg-step-foot {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        padding-top: 0.55rem;
        border-top: 1px dashed var(--border-color, #cbd5e1);
    }
    body.dark-mode .dg-step-foot {
        border-top-color: #334155;
    }
    .dg-status-chip {
        font-family: monospace;
        font-size: 0.71rem;
        font-weight: 700;
        color: var(--primary-color, #2563eb);
    }
    .dg-actor-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--text-primary);
    }
    .dg-connector {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: var(--primary-color, #2563eb);
        padding: 0 0.1rem;
    }

    .dg-branch-note {
        margin-top: 0.85rem;
        padding: 0.7rem 0.95rem;
        border-radius: 10px;
        background: rgba(245, 158, 11, 0.08);
        border: 1px solid rgba(245, 158, 11, 0.26);
        font-size: 0.79rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    /* RBAC Matrix Cards */
    .dg-rbac-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
    }
    .dg-rbac-item {
        background: var(--light-bg, #f8fafc);
        border: 1.5px solid var(--border-color, #e2e8f0);
        border-radius: 13px;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }
    body.dark-mode .dg-rbac-item {
        background: #1e293b;
        border-color: #334155;
    }
    .dg-rbac-item.is-mine {
        border-color: #16a34a;
        background: rgba(22, 163, 74, 0.06);
    }
    .dg-rbac-list {
        margin: 0;
        padding-left: 1.1rem;
        font-size: 0.79rem;
        color: var(--text-secondary);
        line-height: 1.5;
    }

    @media (max-width: 768px) {
        .dg-banner {
            padding: 1.2rem;
        }
        .dg-tabs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .dg-board {
            padding: 0.95rem;
        }
        .dg-pipeline {
            flex-direction: column;
            overflow-x: visible;
        }
        .dg-step {
            min-width: 0;
            flex: 1 1 auto;
        }
        .dg-connector {
            transform: rotate(90deg);
            padding: 0.2rem 0;
        }
        .dg-rbac-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $role = auth()->user()->level;
    $isMine = fn (array $roles) => in_array($role, array_merge(['Admin'], $roles), true);
    $arrowSvg = '<div class="dg-connector" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></div>';
@endphp

<div class="dg-page">
    {{-- Hero Banner --}}
    <div class="dg-banner">
        <div class="dg-banner-copy">
            <span class="dg-banner-eyebrow">Peta Proses Bisnis &amp; RBAC</span>
            <h2>Diagram &amp; Panduan Alur Operasional SINADAS</h2>
            <p>Pelajari urutan persetujuan, dokumen berita acara yang terbit di tiap tahap, serta peran setiap unit kerja secara visual dan ringkas.</p>
        </div>
        <div class="dg-legend-box">
            <div><strong>Role Aktif:</strong> {{ $role }}</div>
            <div class="dg-legend-row"><span class="dg-dot-me"></span><span>Kotak hijau = Wewenang peran Anda</span></div>
            <div class="dg-legend-row"><span class="dg-dot-other"></span><span>Kotak biru = Diproses unit/pimpinan lain</span></div>
        </div>
    </div>

    {{-- Tab Navigasi Modul --}}
    <div class="dg-tabs" role="tablist">
        <button type="button" class="dg-tab is-active" data-dg-tab="borrowing">1. Peminjaman</button>
        <button type="button" class="dg-tab" data-dg-tab="maintenance">2. Pemeliharaan</button>
        <button type="button" class="dg-tab" data-dg-tab="requests">3. Pengajuan Baru</button>
        <button type="button" class="dg-tab" data-dg-tab="rbac">4. Matriks Role</button>
    </div>

    {{-- PANEL 1: PEMINJAMAN --}}
    <div class="dg-board" data-dg-panel="borrowing">
        <div class="dg-lane">
            <div class="dg-lane-header">
                <div class="dg-lane-title">
                    <h3>Jalur A: Peminjaman Alat &amp; Ruangan Laboratorium</h3>
                    <span class="dg-pill dg-pill-green">Alur Cepat Lab (Tanpa Sarpras &amp; Ketua)</span>
                </div>
                <a href="{{ route('borrowings.index') }}" class="btn btn-primary btn-sm">Buka Peminjaman &rarr;</a>
            </div>
            <div class="dg-pipeline">
                <div class="dg-step {{ $isMine(['Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">1</span>
                            @if($isMine(['Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Pengajuan Peminjaman</h4>
                        <p>Peminjam memilih alat atau ruangan lab, mengisi tanggal pinjam, tanggal kembali, dan keperluan kegiatan.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Menunggu Persetujuan Kalab/Aslab</span>
                        <span class="dg-actor-pill">Aktor: Peminjam</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Kalab', 'Aslab']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">2</span>
                            @if($isMine(['Kalab', 'Aslab']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Persetujuan Kalab / Aslab</h4>
                        <p>Kalab atau Aslab lab pemilik memeriksa ketersediaan jadwal &amp; menekan Setujui (otomatis terhubung Prodi &harr; Lab).</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Disetujui</span>
                        <span class="dg-actor-pill">Aktor: Kalab / Aslab Lab</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Kalab', 'Aslab']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">3</span>
                            @if($isMine(['Kalab', 'Aslab']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Serah Terima Fisik (BAST)</h4>
                        <p>Petugas mencatat kondisi awal item (Baik/RR), mengunci status alat menjadi Dipinjam, dan mencetak BA Serah Terima.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Dipinjam</span>
                        <span class="dg-actor-pill">Aktor: Aslab / Kalab &amp; Peminjam</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Kalab', 'Aslab']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">4</span>
                            @if($isMine(['Kalab', 'Aslab']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Pengembalian &amp; Inspeksi</h4>
                        <p>Peminjam mengembalikan aset, petugas memeriksa kelengkapan, mencetak BA Pengembalian, dan stok kembali Tersedia.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Selesai</span>
                        <span class="dg-actor-pill">Aktor: Aslab / Kalab Lab</span>
                    </div>
                </div>
            </div>
            <div class="dg-branch-note">
                <span><strong>Catatan Percabangan:</strong> Jika ditolak oleh Kalab/Aslab, status berakhir di <code>Ditolak</code>. Jika saat pengembalian ditemukan kerusakan/kehilangan, status menjadi <code>Perlu Tindak Lanjut</code>.</span>
            </div>
        </div>

        <div class="dg-lane">
            <div class="dg-lane-header">
                <div class="dg-lane-title">
                    <h3>Jalur B: Peminjaman Fasilitas Umum / Non-Laboratorium</h3>
                    <span class="dg-pill">Melalui Pemeriksaan Sarpras &amp; Ketua STTI</span>
                </div>
            </div>
            <div class="dg-pipeline">
                <div class="dg-step {{ $isMine(['Mahasiswa', 'Dosen', 'Staff', 'Karyawan']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">1</span>
                            @if($isMine(['Mahasiswa', 'Dosen', 'Staff', 'Karyawan']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Pengajuan Fasilitas Umum</h4>
                        <p>Permohonan peminjaman aset umum masuk ke antrean pemeriksaan administrasi Sarpras.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Menunggu Pemeriksaan Sarpras</span>
                        <span class="dg-actor-pill">Aktor: Peminjam</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Sarpras']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">2</span>
                            @if($isMine(['Sarpras']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Pemeriksaan Sarpras</h4>
                        <p>Sarpras memeriksa kelengkapan permohonan dan meneruskan ke pimpinan untuk pengesahan.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Menunggu Persetujuan Rektor</span>
                        <span class="dg-actor-pill">Aktor: Sarpras</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Rektor']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">3</span>
                            @if($isMine(['Rektor']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Pengesahan Ketua STTI</h4>
                        <p>Ketua STTI mengesahkan peminjaman fasilitas lintas unit kampus.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Disetujui</span>
                        <span class="dg-actor-pill">Aktor: Ketua STTI (Rektor)</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Sarpras']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">4</span>
                            @if($isMine(['Sarpras']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Serah Terima &amp; Pengembalian</h4>
                        <p>Sarpras mengeksekusi serah terima fisik dan mencatat pengembalian hingga selesai.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Dipinjam &rarr; Selesai</span>
                        <span class="dg-actor-pill">Aktor: Sarpras</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PANEL 2: PEMELIHARAAN & EMERGENSI --}}
    <div class="dg-board" data-dg-panel="maintenance" style="display:none;">
        <div class="dg-lane">
            <div class="dg-lane-header">
                <div class="dg-lane-title">
                    <h3>Alur Pemeliharaan Reguler &amp; Insiden Emergensi</h3>
                    <span class="dg-pill">Termasuk Input Rincian Biaya &amp; Berita Acara</span>
                </div>
                <a href="{{ route('maintenances.index') }}" class="btn btn-primary btn-sm">Buka Pemeliharaan &rarr;</a>
            </div>
            <div class="dg-pipeline">
                <div class="dg-step {{ $isMine(['Kalab', 'Aslab', 'Dosen', 'Staff', 'Karyawan']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">1</span>
                            @if($isMine(['Kalab', 'Aslab', 'Dosen', 'Staff', 'Karyawan']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Pelaporan Kerusakan</h4>
                        <p>Pelapor memilih aset bermasalah, menentukan tipe Reguler atau Emergensi, serta melampirkan kronologi &amp; foto.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Menunggu Verifikasi / Konfirmasi</span>
                        <span class="dg-actor-pill">Aktor: Unit / Pelapor</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Kalab', 'Aslab', 'Sarpras']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">2</span>
                            @if($isMine(['Kalab', 'Aslab', 'Sarpras']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Konfirmasi &amp; Aktivasi</h4>
                        <p>Unit mengonfirmasi keamanan lapangan (jika Emergensi) dan Sarpras memverifikasi/mengaktifkan respons darurat.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Diterima / Respons Diaktifkan</span>
                        <span class="dg-actor-pill">Aktor: Unit &amp; Sarpras</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Tim Pemeliharaan', 'Sarpras']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">3</span>
                            @if($isMine(['Tim Pemeliharaan', 'Sarpras']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Perbaikan &amp; Rincian Biaya</h4>
                        <p>Teknisi melakukan perbaikan, mencatat tindakan teknis, dan menginput Rincian Biaya Jasa/Komponen beserta invoice.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Dalam Penanganan / Proses</span>
                        <span class="dg-actor-pill">Aktor: Tim Pemeliharaan / Sarpras</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Rektor', 'Sarpras']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">4</span>
                            @if($isMine(['Rektor', 'Sarpras']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Review &amp; Penutupan Tiket</h4>
                        <p>Untuk Emergensi diputuskan oleh Ketua STTI; tiket ditutup Selesai, aset kembali Tersedia, dan Berita Acara PDF siap cetak.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Selesai</span>
                        <span class="dg-actor-pill">Aktor: Ketua STTI / Sarpras</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PANEL 3: PENGAJUAN ASET & JASA --}}
    <div class="dg-board" data-dg-panel="requests" style="display:none;">
        <div class="dg-lane">
            <div class="dg-lane-header">
                <div class="dg-lane-title">
                    <h3>Alur Pengajuan Pengadaan Aset &amp; Jasa Baru</h3>
                    <span class="dg-pill">End-to-End sampai Registrasi Inventaris &amp; QR Code</span>
                </div>
                <a href="{{ route('requests.index') }}" class="btn btn-primary btn-sm">Buka Pengajuan &rarr;</a>
            </div>
            <div class="dg-pipeline">
                <div class="dg-step {{ $isMine(['Kalab', 'Aslab', 'Dosen', 'Staff', 'Karyawan']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">1</span>
                            @if($isMine(['Kalab', 'Aslab', 'Dosen', 'Staff', 'Karyawan']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Usulan Pengadaan</h4>
                        <p>Unit membuat daftar usulan pengadaan barang atau jasa beserta spesifikasi, kuantitas, dan estimasi harga.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Pending</span>
                        <span class="dg-actor-pill">Aktor: Unit / Pengaju</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Sarpras']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">2</span>
                            @if($isMine(['Sarpras']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Verifikasi Kelengkapan</h4>
                        <p>Sarpras memeriksa kesesuaian spesifikasi teknis &amp; stok gudang sebelum meneruskan ke Ketua STTI.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Diverifikasi</span>
                        <span class="dg-actor-pill">Aktor: Sarpras</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Rektor']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">3</span>
                            @if($isMine(['Rektor']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Persetujuan Ketua STTI</h4>
                        <p>Ketua STTI meninjau urgensi dan menyetujui anggaran pengadaan yang diajukan.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Disetujui</span>
                        <span class="dg-actor-pill">Aktor: Ketua STTI (Rektor)</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Keuangan']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">4</span>
                            @if($isMine(['Keuangan']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Pencairan Dana</h4>
                        <p>Bagian Keuangan memverifikasi dokumen anggaran dan mencairkan dana pembelian.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Status &rarr; Dana Cair</span>
                        <span class="dg-actor-pill">Aktor: Keuangan</span>
                    </div>
                </div>
                {!! $arrowSvg !!}
                <div class="dg-step {{ $isMine(['Sarpras', 'Kalab', 'Aslab']) ? 'is-mine' : '' }}">
                    <div>
                        <div class="dg-step-top">
                            <span class="dg-step-badge">5</span>
                            @if($isMine(['Sarpras', 'Kalab', 'Aslab']))<span class="dg-mine-tag">Tugas Anda</span>@endif
                        </div>
                        <h4>Registrasi Aset &amp; QR</h4>
                        <p>Barang diterima, dikonfirmasi masuk ke Master Data Aset, dan otomatis mendapat QR Code.</p>
                    </div>
                    <div class="dg-step-foot">
                        <span class="dg-status-chip">Diterima &rarr; Selesai</span>
                        <span class="dg-actor-pill">Aktor: Sarpras / Unit</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PANEL 4: MATRIKS PERAN TIAP ROLE --}}
    <div class="dg-board" data-dg-panel="rbac" style="display:none;">
        <div class="dg-lane">
            <div class="dg-lane-header">
                <div class="dg-lane-title">
                    <h3>Ringkasan Wewenang &amp; Tanggung Jawab Tiap Role</h3>
                    <span class="dg-pill">Role-Based Access Control (RBAC)</span>
                </div>
            </div>
            <div class="dg-rbac-grid">
                @foreach([
                    ['Kalab', 'Kepala Laboratorium', [
                        'Menyetujui atau menolak peminjaman alat & ruang lab unitnya secara langsung.',
                        'Memantau inventaris aset dan mencetak label QR Code unitnya.',
                        'Mengonfirmasi laporan kerusakan & insiden emergensi di laboratorium.',
                    ]],
                    ['Aslab', 'Asisten Laboratorium', [
                        'Menyetujui peminjaman alat/ruang lab bersama Kalab unit.',
                        'Mengeksekusi serah terima fisik (BAST) dan pemeriksaan pengembalian aset.',
                        'Membuat laporan kerusakan/emergensi dan mengajukan kebutuhan alat lab.',
                    ]],
                    ['Sarpras', 'Sarana & Prasarana', [
                        'Memverifikasi usulan pengadaan aset/jasa sebelum disetujui Ketua STTI.',
                        'Mengelola peminjaman fasilitas umum kampus dan distribusi aset baru.',
                        'Memverifikasi pemeliharaan reguler & mengaktifkan respons darurat.',
                    ]],
                    ['Rektor', 'Ketua STTI', [
                        'Memberikan persetujuan akhir usulan pengadaan aset & jasa.',
                        'Mengesahkan peminjaman fasilitas lintas unit kampus.',
                        'Meninjau & memutuskan tindak lanjut laporan insiden emergensi.',
                    ]],
                    ['Keuangan', 'Bagian Keuangan', [
                        'Memverifikasi kelayakan anggaran usulan yang telah disetujui Ketua STTI.',
                        'Memproses pencairan dana pengadaan aset maupun jasa.',
                        'Memantau rekapitulasi nilai aset dan biaya pemeliharaan.',
                    ]],
                    ['Tim Pemeliharaan', 'Teknisi / Pemeliharaan', [
                        'Menangani perbaikan perangkat reguler maupun respons darurat.',
                        'Mencatat tindakan teknis serta kondisi akhir perangkat.',
                        'Menginput rincian biaya suku cadang, jasa vendor, dan bukti invoice.',
                    ]],
                ] as [$rCode, $rTitle, $rTasks])
                    <div class="dg-rbac-item {{ $role === $rCode ? 'is-mine' : '' }}">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:0.4rem;">
                            <strong>{{ $rTitle }}</strong>
                            @if($role === $rCode)
                                <span class="status-badge available">Role Anda</span>
                            @endif
                        </div>
                        <ul class="dg-rbac-list">
                            @foreach($rTasks as $task)
                                <li>{{ $task }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-dg-tab]').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = btn.dataset.dgTab;
        document.querySelectorAll('[data-dg-tab]').forEach(b => b.classList.toggle('is-active', b === btn));
        document.querySelectorAll('[data-dg-panel]').forEach(p => {
            p.style.display = (p.dataset.dgPanel === target) ? 'flex' : 'none';
        });
    });
});
</script>
@endpush