@extends('layouts.app')

@section('title', 'Peta Alur Operasional 3D SINADAS')
@section('page-title', 'Peta Alur Operasional')

@push('styles')
<style>
    .s3d-wrapper,
    .s3d-wrapper * {
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif !important;
    }
    .s3d-scroll-track {
        position: relative;
        height: 520vh;
        width: 100%;
    }
    .s3d-sticky-viewport {
        position: sticky;
        top: var(--sinadas-navbar-h, 64px);
        height: calc(100vh - var(--sinadas-navbar-h, 64px));
        width: 100%;
        overflow: hidden;
        border-radius: 18px;
        background: #0b1120;
        box-shadow: 0 16px 40px rgba(2, 6, 23, 0.35);
    }
    #sinadas3dCanvas {
        display: block;
        width: 100%;
        height: 100%;
    }
    .s3d-fallback {
        display: none;
        position: absolute;
        inset: 0;
        z-index: 5;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        text-align: center;
        color: #e2e8f0;
        background: radial-gradient(circle at top, #1d4ed8 0%, #0b1120 72%);
    }
    .s3d-hud-top {
        position: absolute;
        top: 1rem;
        left: 1rem;
        right: 1rem;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.65rem;
        pointer-events: none;
    }
    .s3d-scene-pills {
        display: inline-flex;
        gap: 0.35rem;
        padding: 0.35rem;
        border-radius: 12px;
        background: rgba(15, 23, 42, 0.78);
        border: 1px solid rgba(148, 163, 184, 0.25);
        backdrop-filter: blur(12px);
        pointer-events: auto;
    }
    .s3d-pill-btn {
        border: none;
        border-radius: 8px;
        padding: 0.48rem 0.9rem;
        background: transparent;
        color: #cbd5e1;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .s3d-pill-btn.is-active {
        background: #2563eb;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
    }
    .s3d-role-hud {
        padding: 0.5rem 0.95rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.78);
        border: 1px solid rgba(148, 163, 184, 0.25);
        backdrop-filter: blur(12px);
        color: #f8fafc;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .s3d-stepper-rail {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        pointer-events: auto;
    }
    .s3d-rail-dot {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: 1.5px solid rgba(148, 163, 184, 0.35);
        background: rgba(15, 23, 42, 0.78);
        color: #cbd5e1;
        font-size: 0.76rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.16s ease;
        backdrop-filter: blur(8px);
    }
    .s3d-rail-dot.is-active {
        background: #2563eb;
        border-color: #60a5fa;
        color: #ffffff;
        transform: scale(1.1);
    }
    .s3d-rail-dot.is-mine {
        border-color: #22c55e;
    }
    .s3d-hud-bottom {
        position: absolute;
        bottom: 1.15rem;
        left: 4.2rem;
        right: 1.25rem;
        z-index: 10;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.85rem;
        pointer-events: none;
    }
    .s3d-stage-card {
        max-width: 560px;
        width: 100%;
        padding: 1.2rem 1.35rem;
        border-radius: 16px;
        background: rgba(15, 23, 42, 0.86);
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        backdrop-filter: blur(16px);
        color: #f8fafc;
        box-shadow: 0 14px 36px rgba(0, 0, 0, 0.45);
        pointer-events: auto;
        transition: border-color 0.25s ease;
    }
    .s3d-stage-card.is-my-role {
        border-color: #22c55e;
        box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.35), 0 14px 36px rgba(0, 0, 0, 0.5);
    }
    .s3d-stage-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.4rem;
    }
    .s3d-step-counter {
        font-size: 0.76rem;
        font-weight: 800;
        color: #60a5fa;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .s3d-my-badge {
        font-size: 0.68rem;
        font-weight: 800;
        padding: 0.2rem 0.62rem;
        border-radius: 999px;
        background: #16a34a;
        color: #ffffff;
    }
    .s3d-stage-card h3 {
        margin: 0 0 0.35rem;
        font-size: 1.08rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.3;
    }
    .s3d-stage-card p {
        margin: 0 0 0.75rem;
        font-size: 0.82rem;
        color: #cbd5e1;
        line-height: 1.52;
    }
    .s3d-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
        margin-bottom: 0.85rem;
    }
    .s3d-detail-pill {
        background: rgba(30, 41, 59, 0.85);
        border: 1px solid rgba(148, 163, 184, 0.2);
        border-radius: 9px;
        padding: 0.45rem 0.65rem;
        font-size: 0.74rem;
    }
    .s3d-detail-pill span {
        display: block;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 0.1rem;
    }
    .s3d-detail-pill strong {
        color: #f8fafc;
        font-weight: 700;
    }
    .s3d-stage-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        flex-wrap: wrap;
        padding-top: 0.65rem;
        border-top: 1px solid rgba(148, 163, 184, 0.18);
    }
    .s3d-actor-label {
        font-size: 0.76rem;
        font-weight: 700;
        color: #93c5fd;
    }
    .s3d-scroll-cue {
        padding: 0.5rem 0.95rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.78);
        border: 1px solid rgba(148, 163, 184, 0.25);
        color: #e2e8f0;
        font-size: 0.75rem;
        font-weight: 700;
        backdrop-filter: blur(8px);
    }
    @media (max-width: 768px) {
        .s3d-scroll-track { height: 460vh; }
        .s3d-sticky-viewport { border-radius: 12px; }
        .s3d-hud-top { top: 0.6rem; left: 0.6rem; right: 0.6rem; }
        .s3d-scene-pills { width: 100%; display: grid; grid-template-columns: repeat(3, 1fr); }
        .s3d-pill-btn { padding: 0.42rem 0.3rem; font-size: 0.71rem; text-align: center; }
        .s3d-stepper-rail { left: 0.6rem; top: 42%; gap: 0.35rem; }
        .s3d-rail-dot { width: 26px; height: 26px; font-size: 0.68rem; border-radius: 7px; }
        .s3d-hud-bottom { left: 0.6rem; right: 0.6rem; bottom: 0.65rem; }
        .s3d-stage-card { padding: 0.9rem 1rem; }
        .s3d-detail-grid { grid-template-columns: 1fr; gap: 0.35rem; }
        .s3d-scroll-cue { display: none; }
    }
</style>
@endpush

@section('content')
<div class="s3d-wrapper">
    <div class="s3d-scroll-track" id="s3dScrollTrack">
        <div class="s3d-sticky-viewport">
            <canvas id="sinadas3dCanvas"></canvas>
            <div class="s3d-fallback" id="s3dFallback">
                <div>
                    <h3 style="margin:0 0 0.4rem;">WebGL / Three.js Tidak Tersedia</h3>
                    <p style="margin:0;font-size:0.85rem;color:#cbd5e1;">Gunakan tombol jalur dan nomor tahap untuk menelusuri alur SINADAS.</p>
                </div>
            </div>

            <div class="s3d-hud-top">
                <div class="s3d-scene-pills">
                    <button type="button" class="s3d-pill-btn is-active" data-s3d-mode="borrowing">1. Alur Peminjaman</button>
                    <button type="button" class="s3d-pill-btn" data-s3d-mode="maintenance">2. Pemeliharaan</button>
                    <button type="button" class="s3d-pill-btn" data-s3d-mode="requests">3. Pengajuan Baru</button>
                </div>
                <div class="s3d-role-hud">
                    Peran Aktif: <strong>{{ auth()->user()->level }}</strong>
                </div>
            </div>

            <div class="s3d-stepper-rail" id="s3dStepperRail"></div>

            <div class="s3d-hud-bottom">
                <div class="s3d-stage-card" id="s3dStageCard">
                    <div class="s3d-stage-meta">
                        <span class="s3d-step-counter" id="s3dStepCounter">TAHAP 01 / 06</span>
                        <span class="s3d-my-badge" id="s3dMyBadge" style="display:none;">TUGAS ROLE ANDA</span>
                    </div>
                    <h3 id="s3dStageTitle">Memuat Adegan 3D...</h3>
                    <p id="s3dStageDesc"></p>
                    <div class="s3d-detail-grid">
                        <div class="s3d-detail-pill">
                            <span>Status Sistem &amp; Percabangan</span>
                            <strong id="s3dStageStatus">-</strong>
                        </div>
                        <div class="s3d-detail-pill">
                            <span>Dokumen &amp; Dampak Aset</span>
                            <strong id="s3dStageOutput">-</strong>
                        </div>
                    </div>
                    <div class="s3d-stage-footer">
                        <span class="s3d-actor-label" id="s3dStageActor">Aktor: -</span>
                        <a href="{{ route('borrowings.index') }}" id="s3dStageCta" class="btn btn-primary" style="padding: 0.44rem 0.95rem; font-size: 0.78rem; border-radius: 8px; font-weight: 700;">Buka Modul &rarr;</a>
                    </div>
                </div>

                <div class="s3d-scroll-cue">&darr; Gulir halaman perlahan untuk mengikuti alur aktor 3D</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="importmap">
{
    "imports": {
        "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js"
    }
}
</script>
<script type="module">
import * as THREE from 'three';

const currentUserRole = @json(auth()->user()->level);

const SCENES_DATA = {
    borrowing: [
        {
            step: 'TAHAP 01 / 06',
            title: '1. Pengajuan Peminjaman Alat / Ruang',
            desc: 'Peminjam (Mahasiswa, Dosen, atau Staff) membuka form peminjaman, memilih alat/ruang laboratorium, menentukan tanggal pinjam-kembali, serta mengisi keperluan kegiatan.',
            status: 'Menunggu Persetujuan Kalab/Aslab (Lab) atau Pemeriksaan Sarpras (Umum)',
            output: 'Nomor Permohonan BRW-... & Draft Formulir Peminjaman',
            actor: 'Aktor: Peminjam (Mahasiswa / Dosen / Staff)',
            roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.create')),
            cta: 'Ajukan Peminjaman',
            actorType: 'student',
            propType: 'laptop'
        },
        {
            step: 'TAHAP 02 / 06',
            title: '2. Verifikasi & Persetujuan Unit Pemilik',
            desc: 'Untuk aset/ruang Laboratorium, Kalab atau Aslab lab pemilik langsung menyetujui tanpa melewati Sarpras/Ketua. Jika fasilitas umum kampus, diperiksa Sarpras & disahkan Ketua STTI.',
            status: 'Disetujui (atau Ditolak dengan catatan alasan)',
            output: 'Formulir Peminjaman Tervalidasi & Jadwal Terkunci',
            actor: 'Aktor: Kalab / Aslab Unit Pemilik (atau Sarpras & Rektor)',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'],
            url: @json(route('borrowings.index')),
            cta: 'Kelola Persetujuan',
            actorType: 'kalab',
            propType: 'approval_doc'
        },
        {
            step: 'TAHAP 03 / 06',
            title: '3. Serah Terima Fisik di Meja Lab',
            desc: 'Peminjam mengambil barang/kunci ruangan. Aslab atau Kalab memeriksa kondisi fisik awal tiap item (Baik / Rusak Ringan) dan mengonfirmasi serah terima.',
            status: 'Dipinjam (Aset otomatis terkunci dari peminjaman ganda)',
            output: 'Berita Acara Serah Terima (BAST) Resmi Bertanda Tangan',
            actor: 'Aktor: Aslab / Kalab & Peminjam',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('borrowings.index')),
            cta: 'Proses Serah Terima',
            actorType: 'aslab',
            propType: 'equipment'
        },
        {
            step: 'TAHAP 04 / 06',
            title: '4. Masa Penggunaan & Pemantauan Jatuh Tempo',
            desc: 'Selama masa peminjaman aktif, sistem memantau tanggal kembali dan mengirim pengingat otomatis bila mendekati jatuh tempo atau melewati batas waktu.',
            status: 'Dipinjam / Terlambat (jika melewati tanggal kembali)',
            output: 'Notifikasi Pengingat & Log Aktivitas Peminjaman',
            actor: 'Aktor: Peminjam & Pemantauan Sistem',
            roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.index')),
            cta: 'Pantau Peminjaman Aktif',
            actorType: 'student',
            propType: 'equipment'
        },
        {
            step: 'TAHAP 05 / 06',
            title: '5. Pengembalian & Inspeksi Kondisi Akhir',
            desc: 'Peminjam mengembalikan alat/ruangan ke unit pemilik. Aslab atau Kalab mengecek kelengkapan dan kondisi akhir fisik setiap item yang dikembalikan.',
            status: 'Selesai (jika baik) atau Perlu Tindak Lanjut (jika rusak/hilang)',
            output: 'Berita Acara Pengembalian Resmi & Status Stok Tersedia',
            actor: 'Aktor: Aslab / Kalab Unit Pemilik',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('borrowings.index')),
            cta: 'Terima Pengembalian',
            actorType: 'aslab',
            propType: 'approval_doc'
        },
        {
            step: 'TAHAP 06 / 06',
            title: '6. Arsip Digital & Tindak Lanjut Kerusakan',
            desc: 'Seluruh dokumen (Formulir, BAST, BA Pengembalian) tersimpan permanen di arsip tiket. Jika ada kerusakan saat kembali, tiket diteruskan ke modul Pemeliharaan.',
            status: 'Selesai & Terarsip (atau Eskalasi ke Pemeliharaan)',
            output: 'Arsip 3 Dokumen PDF Siap Unduh Kapan Saja',
            actor: 'Aktor: Semua Role Terkait & Arsip Sistem',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'],
            url: @json(route('borrowings.index')),
            cta: 'Lihat Arsip Peminjaman',
            actorType: 'kalab',
            propType: 'qr_box'
        }
    ],
    maintenance: [
        {
            step: 'TAHAP 01 / 05',
            title: '1. Pelaporan Kerusakan / Insiden Emergensi',
            desc: 'Pelapor memilih aset yang bermasalah, menentukan kategori Reguler atau Emergensi, menguraikan kronologi kerusakan, dan mengunggah foto bukti awal.',
            status: 'Menunggu Verifikasi (Reguler) / Menunggu Konfirmasi Unit (Emergensi)',
            output: 'Tiket Pemeliharaan MNT-... & Lampiran Foto Insiden',
            actor: 'Aktor: Unit Pemilik / Pelapor',
            roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'],
            url: @json(route('maintenances.index')),
            cta: 'Buat Tiket Pemeliharaan',
            actorType: 'aslab',
            propType: 'laptop'
        },
        {
            step: 'TAHAP 02 / 05',
            title: '2. Konfirmasi Lapangan & Aktivasi Sarpras',
            desc: 'Kalab/Aslab mengonfirmasi keamanan area kejadian, lalu Sarpras memverifikasi usulan atau mengaktifkan respons darurat beserta prioritas penanganan.',
            status: 'Diterima / Respons Diaktifkan',
            output: 'Catatan Audit Waktu Deteksi & Aktivasi Respons',
            actor: 'Aktor: Kalab/Aslab & Bagian Sarpras',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Verifikasi Tiket',
            actorType: 'kalab',
            propType: 'approval_doc'
        },
        {
            step: 'TAHAP 03 / 05',
            title: '3. Perbaikan Teknis & Input Rincian Biaya',
            desc: 'Tim Pemeliharaan atau vendor eksternal memperbaiki perangkat, mencatat tindakan teknis, dan menginput rincian biaya jasa/komponen beserta bukti invoice.',
            status: 'Dalam Penanganan / Menunggu Komponen',
            output: 'Rincian Biaya Terhitung Otomatis & Lampiran Invoice',
            actor: 'Aktor: Tim Pemeliharaan / Teknisi & Sarpras',
            roles: ['Admin', 'Tim Pemeliharaan', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Input Progres & Biaya',
            actorType: 'technician',
            propType: 'wrench_gear'
        },
        {
            step: 'TAHAP 04 / 05',
            title: '4. Review Laporan & Keputusan Ketua STTI',
            desc: 'Khusus insiden Emergensi, laporan hasil perbaikan beserta rekomendasi tindak lanjut ditinjau dan diputuskan langsung oleh Ketua STTI.',
            status: 'Laporan Menunggu Review Ketua STTI -> Disetujui',
            output: 'Laporan Insiden Darurat Resmi Bertanda Tangan',
            actor: 'Aktor: Ketua STTI (Rektor)',
            roles: ['Admin', 'Rektor'],
            url: @json(route('maintenances.index')),
            cta: 'Tinjau Keputusan Ketua',
            actorType: 'kalab',
            propType: 'approval_doc'
        },
        {
            step: 'TAHAP 05 / 05',
            title: '5. Penutupan Tiket & Sinkronisasi Kondisi Aset',
            desc: 'Tiket ditutup dengan status Selesai. Kondisi dan status aset di Master Data Aset otomatis diperbarui menjadi Tersedia (jika Baik) atau Rusak Berat.',
            status: 'Selesai',
            output: 'Berita Acara Pemeliharaan PDF & Pembaruan Status Aset',
            actor: 'Aktor: Sarpras / Tim Pemeliharaan',
            roles: ['Admin', 'Sarpras', 'Tim Pemeliharaan'],
            url: @json(route('maintenances.index')),
            cta: 'Lihat Berita Acara',
            actorType: 'technician',
            propType: 'equipment'
        }
    ],
    requests: [
        {
            step: 'TAHAP 01 / 05',
            title: '1. Penyusunan Usulan Pengadaan Aset / Jasa',
            desc: 'Unit mengajukan kebutuhan barang atau jasa baru lengkap dengan spesifikasi teknis, kuantitas, satuan, serta estimasi harga satuan (RAB).',
            status: 'Pending',
            output: 'Nomor Pengajuan REQ-... & Rincian Item RAB',
            actor: 'Aktor: Unit Kerja / Prodi / Lab',
            roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'],
            url: @json(route('requests.index')),
            cta: 'Ajukan Pengadaan',
            actorType: 'student',
            propType: 'laptop'
        },
        {
            step: 'TAHAP 02 / 05',
            title: '2. Verifikasi Kelengkapan oleh Sarpras',
            desc: 'Bagian Sarpras memeriksa kesesuaian spesifikasi teknis dengan standar kampus dan ketersediaan stok sebelum diteruskan ke pimpinan.',
            status: 'Diverifikasi (atau Ditangguhkan / Ditolak)',
            output: 'Catatan Verifikasi Teknis Sarpras',
            actor: 'Aktor: Bagian Sarpras',
            roles: ['Admin', 'Sarpras'],
            url: @json(route('requests.index')),
            cta: 'Verifikasi Usulan',
            actorType: 'aslab',
            propType: 'approval_doc'
        },
        {
            step: 'TAHAP 03 / 05',
            title: '3. Persetujuan Anggaran Ketua STTI',
            desc: 'Ketua STTI meninjau urgensi pengajuan dan memberikan pengesahan anggaran untuk diproses pencairannya.',
            status: 'Disetujui',
            output: 'Lembar Persetujuan Pengadaan Pimpinan',
            actor: 'Aktor: Ketua STTI (Rektor)',
            roles: ['Admin', 'Rektor'],
            url: @json(route('requests.index')),
            cta: 'Proses Persetujuan',
            actorType: 'kalab',
            propType: 'approval_doc'
        },
        {
            step: 'TAHAP 04 / 05',
            title: '4. Pencairan Dana oleh Bagian Keuangan',
            desc: 'Bagian Keuangan memverifikasi dokumen pengajuan yang telah disetujui dan mencairkan dana pembelian kepada pelaksana.',
            status: 'Dana Cair',
            output: 'Bukti Pencairan Anggaran Pengadaan',
            actor: 'Aktor: Bagian Keuangan',
            roles: ['Admin', 'Keuangan'],
            url: @json(route('requests.index')),
            cta: 'Proses Keuangan',
            actorType: 'kalab',
            propType: 'wrench_gear'
        },
        {
            step: 'TAHAP 05 / 05',
            title: '5. Penerimaan Barang, Inventarisasi & QR Code',
            desc: 'Barang yang dibeli dikonfirmasi diterima, otomatis didaftarkan ke Master Data Aset dengan kode inventaris resmi dan label QR Code.',
            status: 'Diterima -> Selesai',
            output: 'Unit Aset Terdaftar & Label QR Code Siap Cetak',
            actor: 'Aktor: Sarpras & Unit Pemilik',
            roles: ['Admin', 'Sarpras', 'Kalab', 'Aslab'],
            url: @json(route('assets-inv.index')),
            cta: 'Lihat Master Data Aset',
            actorType: 'aslab',
            propType: 'qr_box'
        }
    ]
};

const canvas = document.getElementById('sinadas3dCanvas');
const fallback = document.getElementById('s3dFallback');
let currentMode = 'borrowing';
let activeStationIdx = -1;
let targetProgress = 0;
let smoothProgress = 0;

function updateHudCard(idx) {
    if (idx === activeStationIdx) return;
    activeStationIdx = idx;
    const items = SCENES_DATA[currentMode];
    const item = items[idx];
    if (!item) return;

    const isMine = item.roles.includes(currentUserRole);
    const card = document.getElementById('s3dStageCard');
    const badge = document.getElementById('s3dMyBadge');
    card.classList.toggle('is-my-role', isMine);
    badge.style.display = isMine ? 'inline-block' : 'none';

    document.getElementById('s3dStepCounter').textContent = item.step;
    document.getElementById('s3dStageTitle').textContent = item.title;
    document.getElementById('s3dStageDesc').textContent = item.desc;
    document.getElementById('s3dStageStatus').textContent = item.status;
    document.getElementById('s3dStageOutput').textContent = item.output;
    document.getElementById('s3dStageActor').textContent = item.actor;

    const ctaEl = document.getElementById('s3dStageCta');
    ctaEl.href = item.url;
    ctaEl.textContent = `${item.cta} \u2192`;

    document.querySelectorAll('.s3d-rail-dot').forEach((d, i) => {
        d.classList.toggle('is-active', i === idx);
    });
}

function readScrollProgress() {
    const track = document.getElementById('s3dScrollTrack');
    if (!track) return;
    const rect = track.getBoundingClientRect();
    const maxScroll = Math.max(1, rect.height - window.innerHeight);
    const scrolled = Math.min(maxScroll, Math.max(0, -rect.top));
    targetProgress = scrolled / maxScroll;
}

window.addEventListener('scroll', readScrollProgress, { passive: true });

function createActorMesh(type, isMine) {
    const group = new THREE.Group();
    const skinMat = new THREE.MeshStandardMaterial({ color: 0xfdba74, roughness: 0.6 });
    let coatColor = 0x2563eb;
    if (type === 'kalab') coatColor = 0xf8fafc;
    else if (type === 'aslab') coatColor = 0x0ea5e9;
    else if (type === 'technician') coatColor = 0xf59e0b;

    const coatMat = new THREE.MeshStandardMaterial({ color: coatColor, roughness: 0.5 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.7 });
    const hairMat = new THREE.MeshStandardMaterial({ color: 0x1c1917, roughness: 0.8 });

    const legL = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.12, 0.95, 12), pantsMat);
    legL.position.set(-0.2, 0.48, 0);
    legL.castShadow = true;
    const legR = legL.clone();
    legR.position.x = 0.2;
    group.add(legL, legR);

    const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.32, 0.36, 1.05, 16), coatMat);
    torso.position.y = 1.45;
    torso.castShadow = true;
    group.add(torso);

    if (isMine) {
        const badge = new THREE.Mesh(
            new THREE.BoxGeometry(0.18, 0.12, 0.05),
            new THREE.MeshStandardMaterial({ color: 0x22c55e, emissive: 0x16a34a, emissiveIntensity: 0.6 })
        );
        badge.position.set(0.16, 1.65, 0.33);
        group.add(badge);
    }

    const head = new THREE.Mesh(new THREE.SphereGeometry(0.28, 20, 20), skinMat);
    head.position.y = 2.28;
    head.castShadow = true;
    group.add(head);

    if (type === 'technician') {
        const helmet = new THREE.Mesh(
            new THREE.SphereGeometry(0.3, 20, 12, 0, Math.PI * 2, 0, Math.PI / 2),
            new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.3 })
        );
        helmet.position.y = 2.34;
        group.add(helmet);
    } else {
        const hair = new THREE.Mesh(
            new THREE.SphereGeometry(0.29, 20, 12, 0, Math.PI * 2, 0, Math.PI / 1.8),
            hairMat
        );
        hair.position.set(0, 2.32, -0.03);
        group.add(hair);
    }

    const armGeo = new THREE.CylinderGeometry(0.1, 0.09, 0.78, 12);
    const leftArm = new THREE.Mesh(armGeo, coatMat);
    leftArm.position.set(-0.44, 1.52, 0.12);
    leftArm.rotation.x = -0.45;
    leftArm.castShadow = true;
    const rightArm = new THREE.Mesh(armGeo, coatMat);
    rightArm.position.set(0.44, 1.55, 0.18);
    rightArm.rotation.x = -0.65;
    rightArm.castShadow = true;
    group.add(leftArm, rightArm);
    group.userData = { leftArm, rightArm };
    return group;
}

function createStationProp(propType) {
    const propGroup = new THREE.Group();
    const deskTop = new THREE.Mesh(
        new THREE.BoxGeometry(2.2, 0.12, 1.1),
        new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.45 })
    );
    deskTop.position.set(0, 0.95, 0.95);
    deskTop.castShadow = true;
    deskTop.receiveShadow = true;
    propGroup.add(deskTop);

    const legGeo = new THREE.BoxGeometry(0.1, 0.95, 0.1);
    const legMat = new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.6 });
    [[-0.95, 0.48], [0.95, 0.48], [-0.95, 1.4], [0.95, 1.4]].forEach(([lx, lz]) => {
        const l = new THREE.Mesh(legGeo, legMat);
        l.position.set(lx, 0.475, lz);
        propGroup.add(l);
    });

    const itemHolder = new THREE.Group();
    itemHolder.position.set(0, 1.02, 0.95);

    if (propType === 'laptop') {
        const base = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.04, 0.52), new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.7 }));
        const screen = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.48, 0.04), new THREE.MeshStandardMaterial({ color: 0x1e293b }));
        screen.position.set(0, 0.24, -0.24);
        screen.rotation.x = -0.22;
        const glow = new THREE.Mesh(new THREE.PlaneGeometry(0.66, 0.4), new THREE.MeshBasicMaterial({ color: 0x38bdf8 }));
        glow.position.set(0, 0.24, -0.215);
        glow.rotation.x = -0.22;
        itemHolder.add(base, screen, glow);
    } else if (propType === 'approval_doc') {
        const paper = new THREE.Mesh(new THREE.BoxGeometry(0.65, 0.03, 0.82), new THREE.MeshStandardMaterial({ color: 0xffffff }));
        const stamp = new THREE.Mesh(new THREE.CylinderGeometry(0.14, 0.14, 0.04, 20), new THREE.MeshStandardMaterial({ color: 0x22c55e, emissive: 0x16a34a, emissiveIntensity: 0.5 }));
        stamp.position.set(0.12, 0.03, 0.15);
        itemHolder.add(paper, stamp);
    } else if (propType === 'equipment') {
        const stand = new THREE.Mesh(new THREE.BoxGeometry(0.45, 0.08, 0.55), new THREE.MeshStandardMaterial({ color: 0x334155 }));
        const pillar = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.08, 0.65, 12), new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.6 }));
        pillar.position.set(0, 0.35, -0.1);
        const lens = new THREE.Mesh(new THREE.CylinderGeometry(0.09, 0.07, 0.42, 16), new THREE.MeshStandardMaterial({ color: 0x0ea5e9 }));
        lens.position.set(0, 0.52, 0.06);
        lens.rotation.x = 0.45;
        itemHolder.add(stand, pillar, lens);
    } else if (propType === 'wrench_gear') {
        const gear = new THREE.Mesh(new THREE.TorusGeometry(0.28, 0.09, 12, 24), new THREE.MeshStandardMaterial({ color: 0xf59e0b, metalness: 0.7, roughness: 0.25 }));
        gear.position.y = 0.34;
        itemHolder.add(gear);
    } else {
        const box = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.58, 0.68), new THREE.MeshStandardMaterial({ color: 0xd97706 }));
        box.position.y = 0.29;
        const qrTag = new THREE.Mesh(new THREE.PlaneGeometry(0.32, 0.32), new THREE.MeshBasicMaterial({ color: 0xffffff }));
        qrTag.position.set(0, 0.32, 0.345);
        itemHolder.add(box, qrTag);
    }

    propGroup.add(itemHolder);
    propGroup.userData = { itemHolder };
    return propGroup;
}

try {
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x0b1120);
    scene.fog = new THREE.FogExp2(0x0b1120, 0.022);

    const camera = new THREE.PerspectiveCamera(45, Math.max(1, canvas.clientWidth) / Math.max(1, canvas.clientHeight), 0.1, 160);
    scene.add(new THREE.HemisphereLight(0xe0f2fe, 0x1e293b, 1.25));

    const dirLight = new THREE.DirectionalLight(0xfff7ed, 1.75);
    dirLight.position.set(14, 26, 16);
    dirLight.castShadow = true;
    dirLight.shadow.mapSize.set(1024, 1024);
    scene.add(dirLight);

    const floor = new THREE.Mesh(
        new THREE.PlaneGeometry(180, 180),
        new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.85, metalness: 0.1 })
    );
    floor.rotation.x = -Math.PI / 2;
    floor.receiveShadow = true;
    scene.add(floor);

    const grid = new THREE.GridHelper(160, 80, 0x1d4ed8, 0x1e293b);
    grid.position.y = 0.01;
    scene.add(grid);

    const stationGroup = new THREE.Group();
    scene.add(stationGroup);

    let ribbonMesh = null;
    let currentCurve = null;
    let animatedActors = [];

    function buildScene(mode) {
        while (stationGroup.children.length > 0) stationGroup.remove(stationGroup.children[0]);
        if (ribbonMesh) { scene.remove(ribbonMesh); ribbonMesh = null; }

        const items = SCENES_DATA[mode];
        const coords = items.map((_, i) => new THREE.Vector3((i % 2 === 0 ? -5.5 : 5.5), 0, 10 - i * 13));
        currentCurve = new THREE.CatmullRomCurve3(coords);

        ribbonMesh = new THREE.Mesh(
            new THREE.TubeGeometry(currentCurve, 160, 0.28, 12, false),
            new THREE.MeshStandardMaterial({ color: 0xfacc15, emissive: 0xca8a04, emissiveIntensity: 0.3, roughness: 0.4 })
        );
        ribbonMesh.position.y = 0.14;
        scene.add(ribbonMesh);

        animatedActors = [];
        const rail = document.getElementById('s3dStepperRail');
        rail.innerHTML = '';

        items.forEach((item, idx) => {
            const isMine = item.roles.includes(currentUserRole);
            const pod = new THREE.Group();
            pod.position.copy(coords[idx]);

            const pad = new THREE.Mesh(
                new THREE.CylinderGeometry(2.6, 2.85, 0.25, 36),
                new THREE.MeshStandardMaterial({ color: isMine ? 0x16a34a : 0x1e293b, roughness: 0.5 })
            );
            pad.position.y = 0.125;
            pad.receiveShadow = true;
            pod.add(pad);

            const actor = createActorMesh(item.actorType, isMine);
            actor.position.set(0, 0.25, -0.35);
            pod.add(actor);

            const prop = createStationProp(item.propType);
            prop.position.set(0, 0.25, -0.15);
            pod.add(prop);

            pod.rotation.y = (idx % 2 === 0) ? 0.32 : -0.32;
            stationGroup.add(pod);
            animatedActors.push({ actor, prop, offset: idx * 1.3 });

            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 's3d-rail-dot' + (isMine ? ' is-mine' : '');
            dot.textContent = String(idx + 1).padStart(2, '0');
            dot.title = item.title;
            dot.addEventListener('click', () => {
                const track = document.getElementById('s3dScrollTrack');
                if (!track) return;
                const maxScroll = track.offsetHeight - window.innerHeight;
                window.scrollTo({ top: track.offsetTop + (idx / Math.max(1, items.length - 1)) * maxScroll, behavior: 'smooth' });
            });
            rail.appendChild(dot);
        });
    }

    function resize3D() {
        const parent = canvas.parentElement;
        if (!parent) return;
        const w = Math.max(1, parent.clientWidth);
        const h = Math.max(1, parent.clientHeight);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    }

    window.addEventListener('resize', resize3D);

    document.querySelectorAll('[data-s3d-mode]').forEach(btn => {
        btn.addEventListener('click', () => {
            currentMode = btn.dataset.s3dMode;
            document.querySelectorAll('[data-s3d-mode]').forEach(b => b.classList.toggle('is-active', b === btn));
            buildScene(currentMode);
            activeStationIdx = -1;
            readScrollProgress();
            const total = SCENES_DATA[currentMode].length - 1;
            updateHudCard(Math.min(total, Math.max(0, Math.round(targetProgress * total))));
        });
    });

    buildScene(currentMode);
    updateHudCard(0);
    resize3D();
    readScrollProgress();

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const elapsed = clock.getElapsedTime();
        smoothProgress += (targetProgress - smoothProgress) * 0.08;

        if (currentCurve) {
            const clamped = Math.min(0.999, Math.max(0.001, smoothProgress));
            const camPt = currentCurve.getPointAt(clamped);
            const targetPt = currentCurve.getPointAt(Math.min(0.999, clamped + 0.07));
            camera.position.set(camPt.x + 3.6, 5.4, camPt.z + 8.2);
            camera.lookAt(targetPt.x, 1.65, targetPt.z - 1.2);
        }

        const totalStations = SCENES_DATA[currentMode].length - 1;
        updateHudCard(Math.min(totalStations, Math.max(0, Math.round(smoothProgress * totalStations))));

        animatedActors.forEach(({ actor, prop, offset }) => {
            const wave = Math.sin(elapsed * 2.2 + offset);
            actor.position.y = 0.25 + Math.abs(wave) * 0.04;
            if (actor.userData?.leftArm) actor.userData.leftArm.rotation.x = -0.45 + wave * 0.22;
            if (actor.userData?.rightArm) actor.userData.rightArm.rotation.x = -0.65 - wave * 0.22;

            const holder = prop.userData?.itemHolder;
            if (holder) {
                holder.position.y = 1.02 + Math.sin(elapsed * 1.6 + offset) * 0.04;
                holder.rotation.y = Math.sin(elapsed * 0.9 + offset) * 0.18;
            }
        });

        renderer.render(scene, camera);
    }
    animate();
} catch (e) {
    if (fallback) fallback.style.display = 'flex';
    updateHudCard(0);
    document.querySelectorAll('[data-s3d-mode]').forEach(btn => {
        btn.addEventListener('click', () => {
            currentMode = btn.dataset.s3dMode;
            document.querySelectorAll('[data-s3d-mode]').forEach(b => b.classList.toggle('is-active', b === btn));
            activeStationIdx = -1;
            updateHudCard(0);
        });
    });
}
</script>
@endpush