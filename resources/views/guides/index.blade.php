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
        height: 560vh;
        width: 100%;
    }
    .s3d-sticky-viewport {
        position: sticky;
        top: var(--sinadas-navbar-h, 64px);
        height: calc(100vh - var(--sinadas-navbar-h, 64px));
        width: 100%;
        overflow: hidden;
        border-radius: 18px;
        background: #090c10;
        box-shadow: 0 20px 50px rgba(2, 6, 23, 0.45);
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
        background: radial-gradient(circle at 50% 20%, #1c2536 0%, #090c10 75%);
    }
    .s3d-hud-top {
        position: absolute;
        top: 0.9rem;
        left: 0.9rem;
        right: 0.9rem;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        pointer-events: none;
    }
    .s3d-scene-pills {
        display: inline-flex;
        gap: 0.25rem;
        padding: 0.3rem;
        border-radius: 12px;
        background: rgba(9, 13, 22, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(14px);
        pointer-events: auto;
    }
    .s3d-pill-btn {
        border: none;
        border-radius: 8px;
        padding: 0.45rem 0.85rem;
        background: transparent;
        color: #94a3b8;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .s3d-pill-btn.is-active {
        background: #f8fafc;
        color: #090d16;
    }
    .s3d-role-hud {
        padding: 0.46rem 0.9rem;
        border-radius: 999px;
        background: rgba(9, 13, 22, 0.72);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(14px);
        color: #e2e8f0;
        font-size: 0.76rem;
        font-weight: 600;
    }
    .s3d-stepper-rail {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        pointer-events: auto;
    }
    .s3d-rail-dot {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(9, 13, 22, 0.74);
        color: #94a3b8;
        font-size: 0.73rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
        backdrop-filter: blur(10px);
    }
    .s3d-rail-dot.is-active {
        background: #eab308;
        border-color: #fde047;
        color: #090d16;
        transform: scale(1.08);
    }
    .s3d-rail-dot.is-mine {
        box-shadow: inset 0 0 0 1.5px #22c55e;
    }
    .s3d-hud-bottom {
        position: absolute;
        bottom: 1rem;
        left: 3.75rem;
        right: 1rem;
        z-index: 10;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.85rem;
        pointer-events: none;
    }
    .s3d-stage-card {
        max-width: 550px;
        width: 100%;
        padding: 1.05rem 1.25rem;
        border-radius: 14px;
        background: rgba(9, 13, 22, 0.84);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(18px);
        color: #f8fafc;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55);
        pointer-events: auto;
    }
    .s3d-stage-card.is-my-role {
        border-color: rgba(34, 197, 94, 0.72);
    }
    .s3d-stage-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.3rem;
        flex-wrap: wrap;
    }
    .s3d-step-counter {
        font-size: 0.72rem;
        font-weight: 800;
        color: #eab308;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }
    .s3d-zone-chip {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.14rem 0.55rem;
        border-radius: 999px;
        background: rgba(148, 163, 184, 0.16);
        border: 1px solid rgba(148, 163, 184, 0.28);
        color: #e2e8f0;
    }
    .s3d-my-badge {
        font-size: 0.66rem;
        font-weight: 700;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
        background: rgba(22, 163, 74, 0.22);
        border: 1px solid rgba(74, 222, 128, 0.5);
        color: #86efac;
    }
    .s3d-stage-card h3 {
        margin: 0 0 0.3rem;
        font-size: 1.02rem;
        font-weight: 700;
        color: #ffffff;
    }
    .s3d-stage-card p {
        margin: 0 0 0.65rem;
        font-size: 0.8rem;
        color: #cbd5e1;
        line-height: 1.48;
    }
    .s3d-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem;
        margin-bottom: 0.75rem;
    }
    .s3d-detail-pill {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        padding: 0.42rem 0.6rem;
        font-size: 0.73rem;
    }
    .s3d-detail-pill span {
        display: block;
        font-size: 0.63rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #94a3b8;
        margin-bottom: 0.08rem;
    }
    .s3d-stage-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        flex-wrap: wrap;
        padding-top: 0.55rem;
        border-top: 1px solid rgba(255, 255, 255, 0.09);
    }
    .s3d-actor-label {
        font-size: 0.73rem;
        font-weight: 600;
        color: #cbd5e1;
    }
    .s3d-scroll-cue {
        padding: 0.48rem 0.9rem;
        border-radius: 999px;
        background: rgba(9, 13, 22, 0.74);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #e2e8f0;
        font-size: 0.73rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
        white-space: nowrap;
    }
    .s3d-toggle-detail {
        display: none;
    }
    @media (max-width: 768px) {
        .s3d-scroll-track { height: 500vh; }
        .s3d-sticky-viewport { border-radius: 12px; }
        .s3d-hud-top { top: 0.55rem; left: 0.55rem; right: 0.55rem; }
        .s3d-scene-pills { width: 100%; display: grid; grid-template-columns: repeat(3, 1fr); }
        .s3d-pill-btn { padding: 0.4rem 0.25rem; font-size: 0.7rem; }
        .s3d-stepper-rail {
            left: 0.55rem;
            top: auto;
            bottom: 13.8rem;
            transform: none;
            flex-direction: row;
            gap: 0.25rem;
        }
        .s3d-rail-dot { width: 25px; height: 25px; font-size: 0.66rem; }
        .s3d-hud-bottom { left: 0.55rem; right: 0.55rem; bottom: 0.55rem; }
        .s3d-stage-card { padding: 0.78rem 0.9rem; border-radius: 12px; }
        .s3d-stage-card p { font-size: 0.75rem; margin-bottom: 0.45rem; }
        .s3d-detail-grid { display: none; }
        .s3d-stage-card.is-expanded .s3d-detail-grid { display: grid; grid-template-columns: 1fr; }
        .s3d-toggle-detail {
            display: inline-flex;
            border: 1px solid rgba(255,255,255,0.18);
            background: rgba(255,255,255,0.06);
            color: #e2e8f0;
            border-radius: 7px;
            padding: 0.22rem 0.55rem;
            font-size: 0.68rem;
            font-weight: 700;
            cursor: pointer;
        }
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
                    <h3 style="margin:0 0 0.4rem;">WebGL Tidak Aktif</h3>
                    <p style="margin:0;font-size:0.85rem;color:#94a3b8;">Gunakan tombol jalur dan nomor tahap untuk menelusuri alur SINADAS.</p>
                </div>
            </div>

            <div class="s3d-hud-top">
                <div class="s3d-scene-pills">
                    <button type="button" class="s3d-pill-btn is-active" data-s3d-mode="borrowing">1. Peminjaman</button>
                    <button type="button" class="s3d-pill-btn" data-s3d-mode="maintenance">2. Pemeliharaan</button>
                    <button type="button" class="s3d-pill-btn" data-s3d-mode="requests">3. Pengajuan</button>
                </div>
                <div class="s3d-role-hud">
                    Peran: <strong>{{ auth()->user()->level }}</strong>
                </div>
            </div>

            <div class="s3d-stepper-rail" id="s3dStepperRail"></div>

            <div class="s3d-hud-bottom">
                <div class="s3d-stage-card" id="s3dStageCard">
                    <div class="s3d-stage-meta">
                        <div style="display:flex;align-items:center;gap:0.4rem;flex-wrap:wrap;">
                            <span class="s3d-step-counter" id="s3dStepCounter">TAHAP 01 / 06</span>
                            <span class="s3d-zone-chip" id="s3dZoneChip">Lokasi: -</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:0.35rem;">
                            <button type="button" class="s3d-toggle-detail" id="s3dToggleDetail">Detail</button>
                            <span class="s3d-my-badge" id="s3dMyBadge" style="display:none;">Wewenang Anda</span>
                        </div>
                    </div>
                    <h3 id="s3dStageTitle">Memuat Lingkungan Kampus 3D...</h3>
                    <p id="s3dStageDesc"></p>
                    <div class="s3d-detail-grid">
                        <div class="s3d-detail-pill">
                            <span>Status &amp; Percabangan</span>
                            <strong id="s3dStageStatus">-</strong>
                        </div>
                        <div class="s3d-detail-pill">
                            <span>Dokumen &amp; Dampak Aset</span>
                            <strong id="s3dStageOutput">-</strong>
                        </div>
                    </div>
                    <div class="s3d-stage-footer">
                        <span class="s3d-actor-label" id="s3dStageActor">Aktor: -</span>
                        <a href="{{ route('borrowings.index') }}" id="s3dStageCta" class="btn btn-primary" style="padding: 0.42rem 0.9rem; font-size: 0.78rem; border-radius: 8px; font-weight: 700;">Buka Modul &rarr;</a>
                    </div>
                </div>

                <div class="s3d-scroll-cue">Gulir untuk berpindah ruang kampus 3D</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="importmap">
{
    "imports": {
        "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js",
        "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/"
    }
}
</script>
<script type="module">
import * as THREE from 'three';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';

const currentUserRole = @json(auth()->user()->level);

const ROOM_THEMES = {
    campus_desk: {
        label: 'Lounge & Meja Mahasiswa',
        bg: 0x161310,
        fog: 0x161310,
        floor: 0x2a231d,
        wall: 0x3a2f26,
        keyColor: 0xffe4b5,
        keyIntensity: 2.3,
        rimColor: 0x93c5fd,
        accent: 0xf59e0b
    },
    lab_bay: {
        label: 'Laboratorium Rumpun Unit',
        bg: 0x09131a,
        fog: 0x09131a,
        floor: 0x14222c,
        wall: 0x1d313f,
        keyColor: 0xe0f2fe,
        keyIntensity: 2.2,
        rimColor: 0x2dd4bf,
        accent: 0x0ea5e9
    },
    executive_office: {
        label: 'Ruang Ketua STTI (Rektorat)',
        bg: 0x120e0b,
        fog: 0x120e0b,
        floor: 0x261a12,
        wall: 0x332217,
        keyColor: 0xfde68a,
        keyIntensity: 2.45,
        rimColor: 0xf59e0b,
        accent: 0xeab308
    },
    workshop: {
        label: 'Bengkel Pemeliharaan Teknis',
        bg: 0x13110e,
        fog: 0x13110e,
        floor: 0x25221e,
        wall: 0x2f2b26,
        keyColor: 0xffedd5,
        keyIntensity: 2.4,
        rimColor: 0xfb923c,
        accent: 0xea580c
    },
    finance_vault: {
        label: 'Bagian Keuangan & Anggaran',
        bg: 0x0b1210,
        fog: 0x0b1210,
        floor: 0x172420,
        wall: 0x20322c,
        keyColor: 0xecfdf5,
        keyIntensity: 2.1,
        rimColor: 0x34d399,
        accent: 0x10b981
    },
    warehouse_qr: {
        label: 'Gudang Aset & Stasiun QR',
        bg: 0x0e1118,
        fog: 0x0e1118,
        floor: 0x1b212d,
        wall: 0x262e3d,
        keyColor: 0xf1f5f9,
        keyIntensity: 2.2,
        rimColor: 0x60a5fa,
        accent: 0x3b82f6
    }
};

// URL aset GLTF opsional (fallback otomatis ke rakitan prosedural bila gagal dimuat)
const OPTIONAL_GLTF_URLS = {
    // Contoh: 'workshop': 'https://.../crate.glb'
};

const SCENES_DATA = {
    borrowing: [
        {
            step: 'TAHAP 01 / 06',
            title: '1. Pengajuan Peminjaman Alat / Ruang',
            desc: 'Mahasiswa/Dosen/Staff memilih aset atau ruang yang berstatus Tersedia, mengisi jadwal pinjam-kembali, dan mengajukan dari meja kerja kampus.',
            status: 'Menunggu Unit (Lab) / Sarpras (Umum)',
            output: 'Nomor BRW-... & Draft Formulir',
            actor: 'Peminjam (Mahasiswa / Dosen / Staff)',
            roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.create')),
            cta: 'Ajukan Peminjaman',
            room: 'campus_desk',
            actorRole: 'student'
        },
        {
            step: 'TAHAP 02 / 06',
            title: '2. Verifikasi & Persetujuan Unit Pemilik',
            desc: 'Kalab atau Aslab lab pemilik memeriksa bentrok jadwal di ruang lab lalu menyetujui langsung tanpa melewati Sarpras/Ketua.',
            status: 'Disetujui / Ditolak dengan alasan',
            output: 'Formulir Tervalidasi & Slot Terkunci',
            actor: 'Kalab / Aslab Unit Pemilik',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'],
            url: @json(route('borrowings.index')),
            cta: 'Kelola Persetujuan',
            room: 'lab_bay',
            actorRole: 'lab'
        },
        {
            step: 'TAHAP 03 / 06',
            title: '3. Serah Terima Fisik & Penerbitan BAST',
            desc: 'Inspeksi kondisi awal tiap item (Baik / Rusak Ringan) di loket lab sebelum unit diserahkan kepada peminjam.',
            status: 'Dipinjam (stok terkunci)',
            output: 'Berita Acara Serah Terima (BAST) PDF',
            actor: 'Aslab / Kalab & Peminjam',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('borrowings.index')),
            cta: 'Proses Serah Terima',
            room: 'lab_bay',
            actorRole: 'lab'
        },
        {
            step: 'TAHAP 04 / 06',
            title: '4. Masa Penggunaan & Pemantauan Jatuh Tempo',
            desc: 'Penggunaan aset di ruang kelas/lab dipantau sistem untuk pengingat jatuh tempo dan deteksi keterlambatan.',
            status: 'Dipinjam / Terlambat',
            output: 'Log Aktivitas & Notifikasi',
            actor: 'Peminjam & Sistem SINADAS',
            roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.index')),
            cta: 'Pantau Peminjaman',
            room: 'campus_desk',
            actorRole: 'student'
        },
        {
            step: 'TAHAP 05 / 06',
            title: '5. Pengembalian & Inspeksi Akhir',
            desc: 'Kelengkapan dan kondisi fisik akhir dicek di loket unit untuk menerbitkan Berita Acara Pengembalian.',
            status: 'Selesai / Perlu Tindak Lanjut',
            output: 'BA Pengembalian & Pemulihan Stok',
            actor: 'Aslab / Kalab Unit Pemilik',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('borrowings.index')),
            cta: 'Terima Pengembalian',
            room: 'lab_bay',
            actorRole: 'lab'
        },
        {
            step: 'TAHAP 06 / 06',
            title: '6. Arsip Digital & Eskalasi Kerusakan',
            desc: 'Dokumen tersimpan permanen di gudang arsip/aset; bila rusak saat kembali, tiket dieskalasi ke Pemeliharaan.',
            status: 'Selesai & Terarsip',
            output: 'Paket 3 Dokumen PDF',
            actor: 'Sarpras & Arsip Unit',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'],
            url: @json(route('borrowings.index')),
            cta: 'Lihat Arsip',
            room: 'warehouse_qr',
            actorRole: 'tech'
        }
    ],
    maintenance: [
        {
            step: 'TAHAP 01 / 05',
            title: '1. Pelaporan Kerusakan / Insiden Emergensi',
            desc: 'Pelapor mencatat tiket Reguler atau Emergensi beserta kronologi dan foto bukti dari unit pemilik.',
            status: 'Menunggu Verifikasi / Konfirmasi',
            output: 'Tiket MNT-... & Lampiran',
            actor: 'Unit Pemilik / Pelapor',
            roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'],
            url: @json(route('maintenances.index')),
            cta: 'Buat Tiket',
            room: 'lab_bay',
            actorRole: 'lab'
        },
        {
            step: 'TAHAP 02 / 05',
            title: '2. Konfirmasi Lapangan & Aktivasi Sarpras',
            desc: 'Unit memastikan keamanan area dan Sarpras mengaktifkan respons; aset masuk status Maintenance.',
            status: 'Diterima / Respons Diaktifkan',
            output: 'Audit Trail Deteksi & Respons',
            actor: 'Kalab / Aslab & Sarpras',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Verifikasi Tiket',
            room: 'warehouse_qr',
            actorRole: 'lab'
        },
        {
            step: 'TAHAP 03 / 05',
            title: '3. Penanganan Teknis & Rincian Biaya',
            desc: 'Teknisi bekerja di bengkel/workshop melakukan diagnosa, penggantian komponen, dan pencatatan invoice.',
            status: 'Dalam Penanganan / Menunggu Komponen',
            output: 'Rekap Biaya & Invoice',
            actor: 'Tim Pemeliharaan / Teknisi',
            roles: ['Admin', 'Tim Pemeliharaan', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Update Penanganan',
            room: 'workshop',
            actorRole: 'tech'
        },
        {
            step: 'TAHAP 04 / 05',
            title: '4. Review & Keputusan Ketua STTI',
            desc: 'Untuk insiden darurat, laporan dan rekomendasi tindak lanjut ditinjau langsung di ruang Ketua STTI.',
            status: 'Menunggu Review -> Disetujui',
            output: 'Laporan Insiden Resmi',
            actor: 'Ketua STTI (Rektor)',
            roles: ['Admin', 'Rektor'],
            url: @json(route('maintenances.index')),
            cta: 'Tinjau Keputusan',
            room: 'executive_office',
            actorRole: 'lead'
        },
        {
            step: 'TAHAP 05 / 05',
            title: '5. Penutupan Tiket & Sinkronisasi Aset',
            desc: 'Berita Acara Pemeliharaan terbit dan kondisi aset di gudang/Master Data diperbarui.',
            status: 'Selesai',
            output: 'BA Pemeliharaan PDF',
            actor: 'Sarpras / Tim Pemeliharaan',
            roles: ['Admin', 'Sarpras', 'Tim Pemeliharaan'],
            url: @json(route('maintenances.index')),
            cta: 'Lihat Berita Acara',
            room: 'warehouse_qr',
            actorRole: 'tech'
        }
    ],
    requests: [
        {
            step: 'TAHAP 01 / 05',
            title: '1. Penyusunan Usulan Pengadaan',
            desc: 'Unit menyusun spesifikasi teknis, kuantitas, dan estimasi RAB dari ruang kerja masing-masing.',
            status: 'Pending',
            output: 'Nomor REQ-... & RAB',
            actor: 'Unit Pengaju',
            roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'],
            url: @json(route('requests.index')),
            cta: 'Ajukan Pengadaan',
            room: 'campus_desk',
            actorRole: 'student'
        },
        {
            step: 'TAHAP 02 / 05',
            title: '2. Verifikasi Teknis Sarpras',
            desc: 'Sarpras memeriksa kesesuaian spesifikasi dan ketersediaan stok di area inventaris.',
            status: 'Diverifikasi / Ditangguhkan',
            output: 'Catatan Verifikasi Teknis',
            actor: 'Bagian Sarpras',
            roles: ['Admin', 'Sarpras'],
            url: @json(route('requests.index')),
            cta: 'Verifikasi Usulan',
            room: 'lab_bay',
            actorRole: 'lab'
        },
        {
            step: 'TAHAP 03 / 05',
            title: '3. Pengesahan Ketua STTI',
            desc: 'Ketua STTI meninjau urgensi dan mengesahkan anggaran pengadaan di ruang pimpinan.',
            status: 'Disetujui',
            output: 'Lembar Persetujuan Pimpinan',
            actor: 'Ketua STTI (Rektor)',
            roles: ['Admin', 'Rektor'],
            url: @json(route('requests.index')),
            cta: 'Proses Persetujuan',
            room: 'executive_office',
            actorRole: 'lead'
        },
        {
            step: 'TAHAP 04 / 05',
            title: '4. Pencairan Dana Keuangan',
            desc: 'Bagian Keuangan memverifikasi pagu anggaran dan mencairkan dana pengadaan di loket keuangan.',
            status: 'Dana Cair',
            output: 'Bukti Pencairan Anggaran',
            actor: 'Bagian Keuangan',
            roles: ['Admin', 'Keuangan'],
            url: @json(route('requests.index')),
            cta: 'Proses Keuangan',
            room: 'finance_vault',
            actorRole: 'finance'
        },
        {
            step: 'TAHAP 05 / 05',
            title: '5. Penerimaan, Registrasi & QR Code',
            desc: 'Barang tiba di gudang, didaftarkan ke Master Data Aset, dan dicetak label QR Code.',
            status: 'Diterima -> Selesai',
            output: 'Unit Aset & Label QR',
            actor: 'Sarpras & Unit Pemilik',
            roles: ['Admin', 'Sarpras', 'Kalab', 'Aslab'],
            url: @json(route('assets-inv.index')),
            cta: 'Buka Master Data Aset',
            room: 'warehouse_qr',
            actorRole: 'tech'
        }
    ]
};

const canvas = document.getElementById('sinadas3dCanvas');
const fallback = document.getElementById('s3dFallback');
const cardEl = document.getElementById('s3dStageCard');
const toggleBtn = document.getElementById('s3dToggleDetail');
if (toggleBtn && cardEl) {
    toggleBtn.addEventListener('click', () => {
        cardEl.classList.toggle('is-expanded');
        toggleBtn.textContent = cardEl.classList.contains('is-expanded') ? 'Tutup' : 'Detail';
    });
}

let currentMode = 'borrowing';
let activeStationIdx = -1;
let targetProgress = 0;
let smoothProgress = 0;
let activeRoomTheme = ROOM_THEMES.campus_desk;

function updateHudCard(idx) {
    if (idx === activeStationIdx) return;
    activeStationIdx = idx;
    const item = SCENES_DATA[currentMode][idx];
    if (!item) return;

    const theme = ROOM_THEMES[item.room] || ROOM_THEMES.campus_desk;
    activeRoomTheme = theme;

    const isMine = item.roles.includes(currentUserRole);
    cardEl.classList.toggle('is-my-role', isMine);
    document.getElementById('s3dMyBadge').style.display = isMine ? 'inline-block' : 'none';
    document.getElementById('s3dZoneChip').textContent = 'Lokasi: ' + theme.label;
    document.getElementById('s3dStepCounter').textContent = item.step;
    document.getElementById('s3dStageTitle').textContent = item.title;
    document.getElementById('s3dStageDesc').textContent = item.desc;
    document.getElementById('s3dStageStatus').textContent = item.status;
    document.getElementById('s3dStageOutput').textContent = item.output;
    document.getElementById('s3dStageActor').textContent = 'Aktor: ' + item.actor;

    const ctaEl = document.getElementById('s3dStageCta');
    ctaEl.href = item.url;
    ctaEl.textContent = `${item.cta} \u2192`;

    document.querySelectorAll('.s3d-rail-dot').forEach((d, i) => d.classList.toggle('is-active', i === idx));
}

function readScrollProgress() {
    const track = document.getElementById('s3dScrollTrack');
    if (!track) return;
    const rect = track.getBoundingClientRect();
    const maxScroll = Math.max(1, rect.height - window.innerHeight);
    targetProgress = Math.min(1, Math.max(0, -rect.top / maxScroll));
}
window.addEventListener('scroll', readScrollProgress, { passive: true });

function createSurfaceTexture(baseHex, gridHex, repeat = 4) {
    const c = document.createElement('canvas');
    c.width = 256;
    c.height = 256;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#' + baseHex.toString(16).padStart(6, '0');
    ctx.fillRect(0, 0, 256, 256);
    for (let i = 0; i < 2400; i++) {
        const x = Math.random() * 256;
        const y = Math.random() * 256;
        ctx.fillStyle = i % 2 === 0 ? 'rgba(255,255,255,0.03)' : 'rgba(0,0,0,0.06)';
        ctx.fillRect(x, y, 2, 2);
    }
    ctx.strokeStyle = '#' + gridHex.toString(16).padStart(6, '0');
    ctx.globalAlpha = 0.25;
    ctx.lineWidth = 2;
    ctx.strokeRect(1, 1, 254, 254);
    const tex = new THREE.CanvasTexture(c);
    tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
    tex.repeat.set(repeat, repeat);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

function createSignboardSprite(text, accentHex) {
    const c = document.createElement('canvas');
    c.width = 640;
    c.height = 110;
    const ctx = c.getContext('2d');
    ctx.fillStyle = 'rgba(10, 15, 25, 0.88)';
    ctx.beginPath();
    ctx.roundRect(10, 12, 620, 86, 18);
    ctx.fill();
    ctx.lineWidth = 4;
    ctx.strokeStyle = '#' + accentHex.toString(16).padStart(6, '0');
    ctx.stroke();
    ctx.fillStyle = '#f8fafc';
    ctx.font = '700 28px "Plus Jakarta Sans", Inter, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(text, 320, 56);
    const tex = new THREE.CanvasTexture(c);
    tex.colorSpace = THREE.SRGBColorSpace;
    const sp = new THREE.Sprite(new THREE.SpriteMaterial({ map: tex, transparent: true }));
    sp.scale.set(4.5, 0.78, 1);
    return sp;
}

function createMannequin(actorRole, isMine) {
    const g = new THREE.Group();
    const colors = { student: 0x334155, lab: 0xcbd5e1, lead: 0x292524, tech: 0x9a3412, finance: 0x1e3a5f };
    const suit = new THREE.MeshStandardMaterial({ color: colors[actorRole] ?? 0x334155, roughness: 0.65, metalness: 0.15 });
    const dark = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.4, metalness: 0.75 });
    const badgeMat = new THREE.MeshStandardMaterial({
        color: isMine ? 0x22c55e : 0xeab308,
        emissive: isMine ? 0x16a34a : 0xa16207,
        emissiveIntensity: 0.45
    });

    [-0.16, 0.16].forEach(x => {
        const leg = new THREE.Mesh(new THREE.CapsuleGeometry(0.065, 0.76, 6, 12), suit);
        leg.position.set(x, 0.49, 0);
        leg.castShadow = true;
        g.add(leg);
    });
    const torso = new THREE.Mesh(new THREE.CapsuleGeometry(0.19, 0.56, 8, 16), suit);
    torso.position.set(0, 1.27, 0);
    torso.scale.set(1.18, 1, 0.76);
    torso.castShadow = true;
    g.add(torso);

    const badge = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.13, 0.025), badgeMat);
    badge.position.set(0.08, 1.44, 0.165);
    g.add(badge);

    const head = new THREE.Mesh(new THREE.CapsuleGeometry(0.115, 0.1, 8, 16), new THREE.MeshStandardMaterial({ color: 0xd6d3d1, roughness: 0.45, metalness: 0.25 }));
    head.position.set(0, 1.88, 0.02);
    head.castShadow = true;
    g.add(head);

    if (actorRole === 'tech') {
        const helmet = new THREE.Mesh(new THREE.SphereGeometry(0.145, 16, 10, 0, Math.PI * 2, 0, Math.PI * 0.52), new THREE.MeshStandardMaterial({ color: 0xeab308, roughness: 0.35 }));
        helmet.position.set(0, 1.94, 0);
        g.add(helmet);
    }

    const leftArm = new THREE.Mesh(new THREE.CapsuleGeometry(0.052, 0.5, 6, 10), suit);
    leftArm.position.set(-0.29, 1.32, 0.09);
    leftArm.rotation.x = -0.45;
    const rightArm = new THREE.Mesh(new THREE.CapsuleGeometry(0.052, 0.5, 6, 10), suit);
    rightArm.position.set(0.29, 1.33, 0.16);
    rightArm.rotation.x = -0.78;
    g.add(leftArm, rightArm);
    g.userData = { leftArm, rightArm };
    return g;
}

function buildRoomEnvironment(roomKey, theme) {
    const room = new THREE.Group();
    const floorMat = new THREE.MeshStandardMaterial({ map: createSurfaceTexture(theme.floor, theme.accent, 3), roughness: 0.72, metalness: 0.18 });
    const wallMat = new THREE.MeshStandardMaterial({ map: createSurfaceTexture(theme.wall, 0x0f172a, 2), roughness: 0.82, metalness: 0.1 });
    const woodMat = new THREE.MeshStandardMaterial({ color: roomKey === 'executive_office' ? 0x3b2112 : 0x5c4028, roughness: 0.52, metalness: 0.12 });
    const steelMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.35, metalness: 0.85 });

    // Lantai & dinding belakang + sisi khas ruangan
    const floor = new THREE.Mesh(new THREE.BoxGeometry(8.6, 0.16, 6.2), floorMat);
    floor.position.set(0, 0.08, 0);
    floor.receiveShadow = true;
    room.add(floor);

    const backWall = new THREE.Mesh(new THREE.BoxGeometry(8.6, 3.8, 0.2), wallMat);
    backWall.position.set(0, 1.9, -2.8);
    backWall.receiveShadow = true;
    room.add(backWall);

    const sideWall = new THREE.Mesh(new THREE.BoxGeometry(0.2, 3.8, 5.6), wallMat);
    sideWall.position.set(-4.2, 1.9, 0);
    room.add(sideWall);

    // Furnitur spesifik tiap ruangan kampus
    if (roomKey === 'executive_office') {
        const desk = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.12, 1.25), woodMat);
        desk.position.set(0, 0.85, 0.35);
        desk.castShadow = true;
        const credenza = new THREE.Mesh(new THREE.BoxGeometry(4.6, 0.9, 0.55), woodMat);
        credenza.position.set(0, 0.45, -2.35);
        const lamp = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.14, 0.42, 12), new THREE.MeshStandardMaterial({ color: 0xeab308, metalness: 0.8 }));
        lamp.position.set(1.1, 1.12, 0.35);
        room.add(desk, credenza, lamp);
    } else if (roomKey === 'workshop') {
        const bench = new THREE.Mesh(new THREE.BoxGeometry(3.4, 0.1, 1.2), steelMat);
        bench.position.set(0, 0.92, 0.4);
        for (let i = 0; i < 3; i++) {
            const rack = new THREE.Mesh(new THREE.BoxGeometry(1.1, 2.2, 0.55), steelMat);
            rack.position.set(-2.5 + i * 1.4, 1.1, -2.35);
            room.add(rack);
        }
        room.add(bench);
    } else if (roomKey === 'finance_vault') {
        const counter = new THREE.Mesh(new THREE.BoxGeometry(4.4, 1.05, 0.85), new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.35, metalness: 0.7 }));
        counter.position.set(0, 0.525, 0.65);
        const glass = new THREE.Mesh(new THREE.PlaneGeometry(4.2, 1.1), new THREE.MeshPhysicalMaterial({ color: 0xa7f3d0, transparent: true, opacity: 0.18, roughness: 0.08 }));
        glass.position.set(0, 1.6, 0.65);
        room.add(counter, glass);
    } else if (roomKey === 'warehouse_qr') {
        for (let r = 0; r < 4; r++) {
            const shelf = new THREE.Mesh(new THREE.BoxGeometry(1.5, 2.8, 0.9), steelMat);
            shelf.position.set(-3.1 + r * 2.05, 1.4, -2.25);
            const box = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.55, 0.65), new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.65 }));
            box.position.set(-3.1 + r * 2.05, 1.1, -2.15);
            room.add(shelf, box);
        }
    } else if (roomKey === 'lab_bay') {
        const desk = new THREE.Mesh(new THREE.BoxGeometry(2.8, 0.1, 1.1), steelMat);
        desk.position.set(0, 0.92, 0.45);
        const scope = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.52, 0.5), new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.3, metalness: 0.6 }));
        scope.position.set(0.4, 1.23, 0.35);
        room.add(desk, scope);
    } else {
        const desk = new THREE.Mesh(new THREE.BoxGeometry(2.4, 0.1, 1.05), woodMat);
        desk.position.set(0, 0.85, 0.45);
        const laptop = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.04, 0.46), steelMat);
        laptop.position.set(0, 0.92, 0.5);
        room.add(desk, laptop);
    }

    const sign = createSignboardSprite(theme.label, theme.accent);
    sign.position.set(0, 3.25, -2.55);
    room.add(sign);
    return room;
}

const gltfLoader = new GLTFLoader();
function tryLoadExternalProp(roomKey, targetGroup) {
    const url = OPTIONAL_GLTF_URLS[roomKey];
    if (!url) return;
    gltfLoader.load(url, gltf => {
        gltf.scene.scale.setScalar(0.8);
        gltf.scene.position.set(1.2, 0.9, 0.4);
        targetGroup.add(gltf.scene);
    }, undefined, () => {});
}

try {
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(ROOM_THEMES.campus_desk.bg);
    scene.fog = new THREE.FogExp2(ROOM_THEMES.campus_desk.fog, 0.024);

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

    const camera = new THREE.PerspectiveCamera(42, Math.max(1, canvas.clientWidth) / Math.max(1, canvas.clientHeight), 0.1, 200);

    const keyLight = new THREE.DirectionalLight(0xffe4b5, 2.3);
    keyLight.position.set(14, 24, 16);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(1024, 1024);
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0x93c5fd, 0.95);
    rimLight.position.set(-16, 12, -14);
    scene.add(rimLight);

    const stationGroup = new THREE.Group();
    scene.add(stationGroup);

    let guideRail = null;
    let currentCurve = null;
    let animatedActors = [];

    function buildScene(mode) {
        while (stationGroup.children.length > 0) stationGroup.remove(stationGroup.children[0]);
        if (guideRail) { scene.remove(guideRail); guideRail = null; }

        const items = SCENES_DATA[mode];
        const coords = items.map((_, i) => new THREE.Vector3((i % 2 === 0 ? -7.5 : 7.5), 0, 14 - i * 17.5));
        currentCurve = new THREE.CatmullRomCurve3(coords);

        guideRail = new THREE.Mesh(
            new THREE.TubeGeometry(currentCurve, 180, 0.055, 8, false),
            new THREE.MeshStandardMaterial({ color: 0xeab308, emissive: 0xa16207, emissiveIntensity: 0.5, metalness: 0.8, roughness: 0.3 })
        );
        guideRail.position.y = 0.04;
        scene.add(guideRail);

        animatedActors = [];
        const rail = document.getElementById('s3dStepperRail');
        rail.innerHTML = '';

        items.forEach((item, idx) => {
            const theme = ROOM_THEMES[item.room] || ROOM_THEMES.campus_desk;
            const isMine = item.roles.includes(currentUserRole);
            const pod = new THREE.Group();
            pod.position.copy(coords[idx]);

            const roomEnv = buildRoomEnvironment(item.room, theme);
            pod.add(roomEnv);
            tryLoadExternalProp(item.room, pod);

            const actor = createMannequin(item.actorRole, isMine);
            actor.position.set(-0.6, 0.16, -0.45);
            actor.rotation.y = 0.2;
            pod.add(actor);

            pod.rotation.y = (idx % 2 === 0) ? 0.32 : -0.32;
            stationGroup.add(pod);
            animatedActors.push({ actor, offset: idx * 1.15 });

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
    const tmpBg = new THREE.Color();
    const tmpKey = new THREE.Color();
    const tmpRim = new THREE.Color();

    function animate() {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();
        smoothProgress += (targetProgress - smoothProgress) * 0.075;

        // Transisi suasana pencahayaan & ruangan antar-aktor
        scene.background.lerp(tmpBg.setHex(activeRoomTheme.bg), 0.05);
        scene.fog.color.copy(scene.background);
        keyLight.color.lerp(tmpKey.setHex(activeRoomTheme.keyColor), 0.05);
        keyLight.intensity += (activeRoomTheme.keyIntensity - keyLight.intensity) * 0.05;
        rimLight.color.lerp(tmpRim.setHex(activeRoomTheme.rimColor), 0.05);

        if (currentCurve) {
            const p = Math.min(0.999, Math.max(0.001, smoothProgress));
            const lookP = Math.min(0.999, p + 0.055);
            const pt = currentCurve.getPointAt(p);
            const look = currentCurve.getPointAt(lookP);
            camera.position.set(pt.x + 3.6, 3.6, pt.z + 7.2);
            camera.lookAt(look.x, 1.55, look.z - 0.9);
        }

        const totalStations = SCENES_DATA[currentMode].length - 1;
        updateHudCard(Math.min(totalStations, Math.max(0, Math.round(smoothProgress * totalStations))));

        animatedActors.forEach(({ actor, offset }) => {
            const breath = Math.sin(t * 1.35 + offset);
            actor.position.y = 0.16 + breath * 0.012;
            if (actor.userData?.leftArm) actor.userData.leftArm.rotation.x = -0.45 + breath * 0.07;
            if (actor.userData?.rightArm) actor.userData.rightArm.rotation.x = -0.78 - breath * 0.09;
        });

        renderer.render(scene, camera);
    }
    animate();
} catch (err) {
    if (fallback) fallback.style.display = 'flex';
    updateHudCard(0);
}
</script>
@endpush