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
        height: 540vh;
        width: 100%;
    }
    .s3d-sticky-viewport {
        position: sticky;
        top: var(--sinadas-navbar-h, 64px);
        height: calc(100vh - var(--sinadas-navbar-h, 64px));
        width: 100%;
        overflow: hidden;
        border-radius: 18px;
        background: #07090e;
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
        background: radial-gradient(circle at 50% 20%, #1c2536 0%, #07090e 75%);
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
        max-width: 540px;
        width: 100%;
        padding: 1.05rem 1.25rem;
        border-radius: 14px;
        background: rgba(9, 13, 22, 0.82);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(18px);
        color: #f8fafc;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55);
        pointer-events: auto;
    }
    .s3d-stage-card.is-my-role {
        border-color: rgba(34, 197, 94, 0.7);
    }
    .s3d-stage-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.3rem;
    }
    .s3d-step-counter {
        font-size: 0.72rem;
        font-weight: 800;
        color: #eab308;
        letter-spacing: 0.08em;
        text-transform: uppercase;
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
        .s3d-scroll-track { height: 480vh; }
        .s3d-sticky-viewport { border-radius: 12px; }
        .s3d-hud-top { top: 0.55rem; left: 0.55rem; right: 0.55rem; }
        .s3d-scene-pills { width: 100%; display: grid; grid-template-columns: repeat(3, 1fr); }
        .s3d-pill-btn { padding: 0.4rem 0.25rem; font-size: 0.7rem; }
        .s3d-stepper-rail {
            left: 0.55rem;
            top: auto;
            bottom: 13.5rem;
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
                        <span class="s3d-step-counter" id="s3dStepCounter">TAHAP 01 / 06</span>
                        <div style="display:flex;align-items:center;gap:0.35rem;">
                            <button type="button" class="s3d-toggle-detail" id="s3dToggleDetail">Detail</button>
                            <span class="s3d-my-badge" id="s3dMyBadge" style="display:none;">Wewenang Anda</span>
                        </div>
                    </div>
                    <h3 id="s3dStageTitle">Memuat Galeri 3D...</h3>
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

                <div class="s3d-scroll-cue">Gulir untuk menelusuri galeri 3D</div>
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

const currentUserRole = @json(auth()->user()->level);

const SCENES_DATA = {
    borrowing: [
        {
            step: 'TAHAP 01 / 06',
            title: '1. Pengajuan Peminjaman Alat / Ruang',
            desc: 'Peminjam memilih aset laboratorium atau ruang yang berstatus Tersedia, menentukan jadwal pinjam-kembali, dan mencatat keperluan kegiatan.',
            status: 'Menunggu Persetujuan Unit (Lab) / Sarpras (Umum)',
            output: 'Nomor BRW-... & Draft Formulir Peminjaman',
            actor: 'Peminjam (Mahasiswa / Dosen / Staff)',
            roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.create')),
            cta: 'Ajukan Peminjaman',
            roleStyle: 'student',
            propStyle: 'workstation'
        },
        {
            step: 'TAHAP 02 / 06',
            title: '2. Verifikasi & Persetujuan Unit Pemilik',
            desc: 'Kalab atau Aslab lab pemilik memeriksa bentrok jadwal dan menyetujui langsung tanpa melewati Sarpras/Ketua. Fasilitas umum diverifikasi Sarpras & disahkan Ketua STTI.',
            status: 'Disetujui / Ditolak dengan catatan alasan',
            output: 'Formulir Tervalidasi & Slot Jadwal Terkunci',
            actor: 'Kalab / Aslab Unit (atau Sarpras & Rektor)',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'],
            url: @json(route('borrowings.index')),
            cta: 'Kelola Persetujuan',
            roleStyle: 'lead',
            propStyle: 'console'
        },
        {
            step: 'TAHAP 03 / 06',
            title: '3. Serah Terima Fisik & Penerbitan BAST',
            desc: 'Inspeksi kondisi awal tiap item (Baik / Rusak Ringan) di loket lab sebelum unit diserahkan kepada peminjam.',
            status: 'Dipinjam (stok terkunci dari peminjaman ganda)',
            output: 'Berita Acara Serah Terima (BAST) PDF',
            actor: 'Aslab / Kalab & Peminjam',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('borrowings.index')),
            cta: 'Proses Serah Terima',
            roleStyle: 'lab',
            propStyle: 'instrument'
        },
        {
            step: 'TAHAP 04 / 06',
            title: '4. Masa Penggunaan & Pemantauan Jatuh Tempo',
            desc: 'Sistem memantau tanggal jatuh tempo dan mengirim peringatan otomatis bila mendekati atau melewati batas pengembalian.',
            status: 'Dipinjam / Terlambat',
            output: 'Log Aktivitas & Notifikasi Jatuh Tempo',
            actor: 'Peminjam & Sistem SINADAS',
            roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.index')),
            cta: 'Pantau Peminjaman',
            roleStyle: 'student',
            propStyle: 'rack'
        },
        {
            step: 'TAHAP 05 / 06',
            title: '5. Pengembalian & Inspeksi Akhir',
            desc: 'Kelengkapan dan kondisi fisik akhir diverifikasi oleh petugas unit untuk menerbitkan Berita Acara Pengembalian.',
            status: 'Selesai / Perlu Tindak Lanjut',
            output: 'BA Pengembalian & Pemulihan Status Stok',
            actor: 'Aslab / Kalab Unit Pemilik',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('borrowings.index')),
            cta: 'Terima Pengembalian',
            roleStyle: 'lab',
            propStyle: 'instrument'
        },
        {
            step: 'TAHAP 06 / 06',
            title: '6. Arsip Digital & Eskalasi Kerusakan',
            desc: 'Formulir, BAST, dan BA Pengembalian tersimpan permanen. Kerusakan saat kembali dapat langsung dieskalasi ke tiket Pemeliharaan.',
            status: 'Selesai & Terarsip',
            output: 'Paket 3 Dokumen PDF Siap Unduh',
            actor: 'Semua Role Terkait & Arsip',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'],
            url: @json(route('borrowings.index')),
            cta: 'Lihat Arsip',
            roleStyle: 'lead',
            propStyle: 'archive'
        }
    ],
    maintenance: [
        {
            step: 'TAHAP 01 / 05',
            title: '1. Pelaporan Kerusakan / Insiden Emergensi',
            desc: 'Pencatatan tiket Reguler atau Emergensi beserta kronologi, dampak operasional, dan foto bukti lapangan.',
            status: 'Menunggu Verifikasi / Konfirmasi Unit',
            output: 'Tiket MNT-... & Lampiran Bukti',
            actor: 'Unit Pemilik / Pelapor',
            roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'],
            url: @json(route('maintenances.index')),
            cta: 'Buat Tiket',
            roleStyle: 'lab',
            propStyle: 'workstation'
        },
        {
            step: 'TAHAP 02 / 05',
            title: '2. Konfirmasi Lapangan & Aktivasi Sarpras',
            desc: 'Unit memastikan keamanan area dan Sarpras mengaktifkan prioritas penanganan; status aset masuk mode Maintenance.',
            status: 'Diterima / Respons Diaktifkan',
            output: 'Audit Trail Deteksi & Aktivasi',
            actor: 'Kalab / Aslab & Sarpras',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Verifikasi Tiket',
            roleStyle: 'lead',
            propStyle: 'console'
        },
        {
            step: 'TAHAP 03 / 05',
            title: '3. Penanganan Teknis & Rincian Biaya',
            desc: 'Teknisi atau vendor melakukan diagnosa, penggantian suku cadang, dan pencatatan rincian biaya + invoice.',
            status: 'Dalam Penanganan / Menunggu Komponen',
            output: 'Rekap Biaya Otomatis & Invoice',
            actor: 'Tim Pemeliharaan / Teknisi',
            roles: ['Admin', 'Tim Pemeliharaan', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Update Penanganan',
            roleStyle: 'tech',
            propStyle: 'rack'
        },
        {
            step: 'TAHAP 04 / 05',
            title: '4. Review & Keputusan Ketua STTI',
            desc: 'Laporan hasil penanganan insiden darurat ditinjau dan diputuskan langsung oleh pimpinan institusi.',
            status: 'Menunggu Review -> Disetujui',
            output: 'Laporan Insiden Resmi',
            actor: 'Ketua STTI (Rektor)',
            roles: ['Admin', 'Rektor'],
            url: @json(route('maintenances.index')),
            cta: 'Tinjau Keputusan',
            roleStyle: 'lead',
            propStyle: 'console'
        },
        {
            step: 'TAHAP 05 / 05',
            title: '5. Penutupan Tiket & Sinkronisasi Aset',
            desc: 'Berita Acara Pemeliharaan terbit dan status aset di Master Data disinkronkan kembali.',
            status: 'Selesai',
            output: 'BA Pemeliharaan PDF',
            actor: 'Sarpras / Tim Pemeliharaan',
            roles: ['Admin', 'Sarpras', 'Tim Pemeliharaan'],
            url: @json(route('maintenances.index')),
            cta: 'Lihat Berita Acara',
            roleStyle: 'tech',
            propStyle: 'archive'
        }
    ],
    requests: [
        {
            step: 'TAHAP 01 / 05',
            title: '1. Penyusunan Usulan Pengadaan',
            desc: 'Pengajuan barang atau jasa baru lengkap dengan spesifikasi teknis, kuantitas, dan estimasi RAB.',
            status: 'Pending',
            output: 'Nomor REQ-... & RAB Multi-Item',
            actor: 'Unit Pengaju',
            roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'],
            url: @json(route('requests.index')),
            cta: 'Ajukan Pengadaan',
            roleStyle: 'student',
            propStyle: 'workstation'
        },
        {
            step: 'TAHAP 02 / 05',
            title: '2. Verifikasi Teknis Sarpras',
            desc: 'Pemeriksaan kesesuaian spesifikasi dan ketersediaan stok gudang sebelum eskalasi pimpinan.',
            status: 'Diverifikasi / Ditangguhkan',
            output: 'Catatan Verifikasi Teknis',
            actor: 'Bagian Sarpras',
            roles: ['Admin', 'Sarpras'],
            url: @json(route('requests.index')),
            cta: 'Verifikasi Usulan',
            roleStyle: 'lab',
            propStyle: 'console'
        },
        {
            step: 'TAHAP 03 / 05',
            title: '3. Pengesahan Ketua STTI',
            desc: 'Peninjauan urgensi akademik/operasional dan pengesahan anggaran pengadaan.',
            status: 'Disetujui',
            output: 'Lembar Persetujuan Pimpinan',
            actor: 'Ketua STTI (Rektor)',
            roles: ['Admin', 'Rektor'],
            url: @json(route('requests.index')),
            cta: 'Proses Persetujuan',
            roleStyle: 'lead',
            propStyle: 'console'
        },
        {
            step: 'TAHAP 04 / 05',
            title: '4. Pencairan Dana Keuangan',
            desc: 'Verifikasi kesesuaian RAB terhadap pagu anggaran dan pencairan dana pengadaan.',
            status: 'Dana Cair',
            output: 'Bukti Pencairan Anggaran',
            actor: 'Bagian Keuangan',
            roles: ['Admin', 'Keuangan'],
            url: @json(route('requests.index')),
            cta: 'Proses Keuangan',
            roleStyle: 'lead',
            propStyle: 'rack'
        },
        {
            step: 'TAHAP 05 / 05',
            title: '5. Penerimaan, Registrasi & QR Code',
            desc: 'Barang masuk ke Master Data Aset sesuai unit pemilik dan otomatis mendapat label QR Code.',
            status: 'Diterima -> Selesai',
            output: 'Unit Aset & Label QR Siap Cetak',
            actor: 'Sarpras & Unit Pemilik',
            roles: ['Admin', 'Sarpras', 'Kalab', 'Aslab'],
            url: @json(route('assets-inv.index')),
            cta: 'Buka Master Data Aset',
            roleStyle: 'lab',
            propStyle: 'archive'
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

function updateHudCard(idx) {
    if (idx === activeStationIdx) return;
    activeStationIdx = idx;
    const item = SCENES_DATA[currentMode][idx];
    if (!item) return;

    const isMine = item.roles.includes(currentUserRole);
    cardEl.classList.toggle('is-my-role', isMine);
    document.getElementById('s3dMyBadge').style.display = isMine ? 'inline-block' : 'none';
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

// Tekstur beton/teraso procedural agar tidak polos
function createConcreteTextures() {
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 512;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#181d26';
    ctx.fillRect(0, 0, 512, 512);
    for (let i = 0; i < 6500; i++) {
        const x = Math.random() * 512;
        const y = Math.random() * 512;
        const v = 18 + Math.floor(Math.random() * 34);
        ctx.fillStyle = `rgba(${v},${v + 4},${v + 10},0.35)`;
        ctx.fillRect(x, y, 2, 2);
    }
    ctx.strokeStyle = 'rgba(255,255,255,0.05)';
    ctx.lineWidth = 2;
    for (let g = 0; g <= 512; g += 128) {
        ctx.beginPath(); ctx.moveTo(g, 0); ctx.lineTo(g, 512); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(0, g); ctx.lineTo(512, g); ctx.stroke();
    }
    const map = new THREE.CanvasTexture(c);
    map.wrapS = map.wrapT = THREE.RepeatWrapping;
    map.repeat.set(22, 22);
    map.colorSpace = THREE.SRGBColorSpace;
    return map;
}

// Manekin / aktor arsitektural berproporsi realistis (bukan tabung/bola kartun)
function createArchitecturalMannequin(roleStyle, isMine) {
    const group = new THREE.Group();
    const palette = {
        student: 0x334155,
        lab: 0xdbeafe,
        lead: 0x1e293b,
        tech: 0x78350f
    };
    const suitMat = new THREE.MeshStandardMaterial({
        color: palette[roleStyle] ?? 0x334155,
        roughness: 0.72,
        metalness: 0.12
    });
    const frameMat = new THREE.MeshStandardMaterial({
        color: 0x0f172a,
        roughness: 0.4,
        metalness: 0.75
    });
    const accentMat = new THREE.MeshStandardMaterial({
        color: isMine ? 0x22c55e : 0xeab308,
        emissive: isMine ? 0x16a34a : 0xca8a04,
        emissiveIntensity: 0.45,
        roughness: 0.35
    });

    // Alas kaki
    [-0.16, 0.16].forEach(x => {
        const foot = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.08, 0.28), frameMat);
        foot.position.set(x, 0.04, 0.05);
        foot.castShadow = true;
        group.add(foot);

        const leg = new THREE.Mesh(new THREE.CapsuleGeometry(0.065, 0.76, 6, 12), suitMat);
        leg.position.set(x, 0.49, 0);
        leg.castShadow = true;
        group.add(leg);
    });

    // Torso berlekuk halus
    const torso = new THREE.Mesh(new THREE.CapsuleGeometry(0.19, 0.56, 8, 16), suitMat);
    torso.position.set(0, 1.27, 0);
    torso.scale.set(1.18, 1, 0.76);
    torso.castShadow = true;
    group.add(torso);

    // Strip ID / lanyard
    const badge = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.13, 0.025), accentMat);
    badge.position.set(0.08, 1.44, 0.165);
    group.add(badge);

    // Leher & kepala proporsional
    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.07, 0.12, 12), frameMat);
    neck.position.set(0, 1.68, 0);
    group.add(neck);

    const head = new THREE.Mesh(new THREE.CapsuleGeometry(0.115, 0.1, 8, 16), new THREE.MeshStandardMaterial({
        color: 0xcbd5e1,
        roughness: 0.45,
        metalness: 0.25
    }));
    head.position.set(0, 1.89, 0.02);
    head.castShadow = true;
    group.add(head);

    // Lengan
    const leftArm = new THREE.Mesh(new THREE.CapsuleGeometry(0.052, 0.52, 6, 10), suitMat);
    leftArm.position.set(-0.29, 1.32, 0.09);
    leftArm.rotation.x = -0.45;
    leftArm.castShadow = true;

    const rightArm = new THREE.Mesh(new THREE.CapsuleGeometry(0.052, 0.52, 6, 10), suitMat);
    rightArm.position.set(0.29, 1.33, 0.16);
    rightArm.rotation.x = -0.78;
    rightArm.castShadow = true;

    group.add(leftArm, rightArm);
    group.userData = { leftArm, rightArm };
    return group;
}

// Properti arsitektural realistis (meja baja/kayu gelap, monitor, rak server, instrumen lab)
function createArchitecturalBay(propStyle, isMine) {
    const bay = new THREE.Group();

    const steelMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.35, metalness: 0.85 });
    const walnutMat = new THREE.MeshStandardMaterial({ color: 0x3b2a1e, roughness: 0.62, metalness: 0.08 });
    const glassMat = new THREE.MeshPhysicalMaterial({
        color: 0x93c5fd,
        transparent: true,
        opacity: 0.16,
        roughness: 0.08,
        metalness: 0.1,
        transmission: 0.35
    });
    const ledMat = new THREE.MeshStandardMaterial({
        color: isMine ? 0x4ade80 : 0xfacc15,
        emissive: isMine ? 0x16a34a : 0xca8a04,
        emissiveIntensity: 1.4
    });

    // Bingkai portal / partisi kaca di belakang stasiun
    [-1.85, 1.85].forEach(x => {
        const pillar = new THREE.Mesh(new THREE.BoxGeometry(0.14, 3.6, 0.22), steelMat);
        pillar.position.set(x, 1.8, -1.35);
        pillar.castShadow = true;
        bay.add(pillar);
    });
    const header = new THREE.Mesh(new THREE.BoxGeometry(3.84, 0.18, 0.24), steelMat);
    header.position.set(0, 3.62, -1.35);
    bay.add(header);

    const glassPane = new THREE.Mesh(new THREE.PlaneGeometry(3.54, 3.35), glassMat);
    glassPane.position.set(0, 1.88, -1.35);
    bay.add(glassPane);

    const ledStrip = new THREE.Mesh(new THREE.BoxGeometry(3.4, 0.04, 0.06), ledMat);
    ledStrip.position.set(0, 3.48, -1.22);
    bay.add(ledStrip);

    // Meja kerja utama
    const top = new THREE.Mesh(new THREE.BoxGeometry(2.35, 0.09, 1.05), walnutMat);
    top.position.set(0, 0.92, 0.55);
    top.castShadow = true;
    top.receiveShadow = true;
    bay.add(top);

    [-1.02, 1.02].forEach(x => {
        const leg = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.9, 0.85), steelMat);
        leg.position.set(x, 0.45, 0.55);
        bay.add(leg);
    });

    const propHolder = new THREE.Group();
    propHolder.position.set(0, 0.965, 0.55);

    if (propStyle === 'workstation' || propStyle === 'console') {
        const stand = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.34, 0.16), steelMat);
        stand.position.set(0, 0.17, -0.2);
        const screen = new THREE.Mesh(new THREE.BoxGeometry(1.18, 0.56, 0.04), steelMat);
        screen.position.set(0, 0.46, -0.16);
        const ui = new THREE.Mesh(new THREE.PlaneGeometry(1.1, 0.48), new THREE.MeshBasicMaterial({
            color: propStyle === 'console' ? 0x1e3a5f : 0x172554
        }));
        ui.position.set(0, 0.46, -0.135);
        propHolder.add(stand, screen, ui);
    } else if (propStyle === 'instrument') {
        const base = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.12, 0.54), steelMat);
        base.position.y = 0.06;
        const body = new THREE.Mesh(new THREE.CylinderGeometry(0.11, 0.14, 0.48, 16), new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.7, roughness: 0.25 }));
        body.position.set(0, 0.32, -0.05);
        body.rotation.x = 0.28;
        propHolder.add(base, body);
    } else if (propStyle === 'rack') {
        for (let r = 0; r < 4; r++) {
            const unit = new THREE.Mesh(new THREE.BoxGeometry(0.82, 0.14, 0.56), steelMat);
            unit.position.set(0, 0.12 + r * 0.19, -0.12);
            const dot = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.03, 0.02), ledMat);
            dot.position.set(-0.32, 0.12 + r * 0.19, 0.165);
            propHolder.add(unit, dot);
        }
    } else {
        for (let k = 0; k < 3; k++) {
            const crate = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.36, 0.46), new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.55, metalness: 0.3 }));
            crate.position.set((k - 1) * 0.56, 0.18, 0);
            crate.castShadow = true;
            propHolder.add(crate);
        }
    }

    bay.add(propHolder);
    bay.userData = { propHolder };
    return bay;
}

try {
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x07090e);
    scene.fog = new THREE.FogExp2(0x07090e, 0.021);

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

    const camera = new THREE.PerspectiveCamera(42, Math.max(1, canvas.clientWidth) / Math.max(1, canvas.clientHeight), 0.1, 180);

    const keyLight = new THREE.DirectionalLight(0xfff1dc, 2.2);
    keyLight.position.set(16, 26, 18);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(1024, 1024);
    keyLight.shadow.bias = -0.0005;
    scene.add(keyLight);

    const rimLight = new THREE.DirectionalLight(0x93c5fd, 0.9);
    rimLight.position.set(-18, 12, -16);
    scene.add(rimLight);

    const floorTex = createConcreteTextures();
    const floor = new THREE.Mesh(
        new THREE.PlaneGeometry(220, 220),
        new THREE.MeshStandardMaterial({ map: floorTex, roughness: 0.78, metalness: 0.18 })
    );
    floor.rotation.x = -Math.PI / 2;
    floor.receiveShadow = true;
    scene.add(floor);

    const stationGroup = new THREE.Group();
    scene.add(stationGroup);

    let guideRail = null;
    let currentCurve = null;
    let animatedSet = [];

    function buildScene(mode) {
        while (stationGroup.children.length > 0) stationGroup.remove(stationGroup.children[0]);
        if (guideRail) { scene.remove(guideRail); guideRail = null; }

        const items = SCENES_DATA[mode];
        const coords = items.map((_, i) => new THREE.Vector3((i % 2 === 0 ? -5.8 : 5.8), 0, 12 - i * 14.5));
        currentCurve = new THREE.CatmullRomCurve3(coords);

        // Rel lantai tersembunyi tipis (bukan pita kartun tebal)
        guideRail = new THREE.Mesh(
            new THREE.TubeGeometry(currentCurve, 180, 0.06, 8, false),
            new THREE.MeshStandardMaterial({ color: 0xeab308, emissive: 0xa16207, emissiveIntensity: 0.55, roughness: 0.3, metalness: 0.8 })
        );
        guideRail.position.y = 0.03;
        scene.add(guideRail);

        animatedSet = [];
        const rail = document.getElementById('s3dStepperRail');
        rail.innerHTML = '';

        items.forEach((item, idx) => {
            const isMine = item.roles.includes(currentUserRole);
            const pod = new THREE.Group();
            pod.position.copy(coords[idx]);

            const plinth = new THREE.Mesh(
                new THREE.BoxGeometry(4.4, 0.1, 3.2),
                new THREE.MeshStandardMaterial({ color: 0x111827, roughness: 0.55, metalness: 0.65 })
            );
            plinth.position.y = 0.05;
            plinth.receiveShadow = true;
            pod.add(plinth);

            const bay = createArchitecturalBay(item.propStyle, isMine);
            bay.position.y = 0.1;
            pod.add(bay);

            const actor = createArchitecturalMannequin(item.roleStyle, isMine);
            actor.position.set(-0.55, 0.1, -0.35);
            actor.rotation.y = 0.25;
            pod.add(actor);

            pod.rotation.y = (idx % 2 === 0) ? 0.35 : -0.35;
            stationGroup.add(pod);
            animatedSet.push({ actor, bay, offset: idx * 1.15 });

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
        const t = clock.getElapsedTime();
        smoothProgress += (targetProgress - smoothProgress) * 0.075;

        if (currentCurve) {
            const p = Math.min(0.999, Math.max(0.001, smoothProgress));
            const lookP = Math.min(0.999, p + 0.065);
            const pt = currentCurve.getPointAt(p);
            const look = currentCurve.getPointAt(lookP);
            camera.position.set(pt.x + 3.9, 4.1, pt.z + 7.6);
            camera.lookAt(look.x, 1.55, look.z - 0.8);
        }

        const totalStations = SCENES_DATA[currentMode].length - 1;
        updateHudCard(Math.min(totalStations, Math.max(0, Math.round(smoothProgress * totalStations))));

        animatedSet.forEach(({ actor, bay, offset }) => {
            const breath = Math.sin(t * 1.4 + offset);
            actor.position.y = 0.1 + breath * 0.015;
            if (actor.userData?.leftArm) actor.userData.leftArm.rotation.x = -0.45 + breath * 0.08;
            if (actor.userData?.rightArm) actor.userData.rightArm.rotation.x = -0.78 - breath * 0.1;

            const holder = bay.userData?.propHolder;
            if (holder) holder.position.y = 0.965 + Math.sin(t * 1.1 + offset) * 0.012;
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