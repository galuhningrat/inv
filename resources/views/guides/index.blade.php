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
        background: #e6ebf2;
        border: 1px solid rgba(15, 23, 42, 0.12);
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
        color: #0f172a;
        background: #e6ebf2;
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
        background: rgba(255, 255, 255, 0.86);
        border: 1px solid rgba(15, 23, 42, 0.12);
        backdrop-filter: blur(12px);
        pointer-events: auto;
    }
    .s3d-pill-btn {
        border: none;
        border-radius: 8px;
        padding: 0.45rem 0.85rem;
        background: transparent;
        color: #475569;
        font-size: 0.78rem;
        font-weight: 700;
        cursor: pointer;
    }
    .s3d-pill-btn.is-active {
        background: #0f172a;
        color: #ffffff;
    }
    .s3d-role-hud {
        padding: 0.46rem 0.9rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.86);
        border: 1px solid rgba(15, 23, 42, 0.12);
        backdrop-filter: blur(12px);
        color: #0f172a;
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
        border: 1px solid rgba(15, 23, 42, 0.18);
        background: rgba(255, 255, 255, 0.88);
        color: #334155;
        font-size: 0.73rem;
        font-weight: 700;
        cursor: pointer;
    }
    .s3d-rail-dot.is-active {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }
    .s3d-rail-dot.is-mine {
        box-shadow: inset 0 0 0 2px #16a34a;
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
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid rgba(15, 23, 42, 0.14);
        backdrop-filter: blur(14px);
        color: #0f172a;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16);
        pointer-events: auto;
    }
    .s3d-stage-card.is-my-role {
        border-color: #16a34a;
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
        color: #2563eb;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .s3d-zone-chip {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.14rem 0.55rem;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
    }
    .s3d-my-badge {
        font-size: 0.66rem;
        font-weight: 700;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
        background: #dcfce7;
        color: #166534;
    }
    .s3d-stage-card h3 { margin: 0 0 0.28rem; font-size: 1.02rem; font-weight: 700; color: #0f172a; }
    .s3d-stage-card p { margin: 0 0 0.65rem; font-size: 0.8rem; color: #475569; line-height: 1.48; }
    .s3d-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem;
        margin-bottom: 0.72rem;
    }
    .s3d-detail-pill {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.42rem 0.6rem;
        font-size: 0.73rem;
    }
    .s3d-detail-pill span {
        display: block;
        font-size: 0.63rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 0.08rem;
    }
    .s3d-stage-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        flex-wrap: wrap;
        padding-top: 0.55rem;
        border-top: 1px solid #e2e8f0;
    }
    .s3d-actor-label { font-size: 0.73rem; font-weight: 600; color: #334155; }
    .s3d-toggle-detail { display: none; }
    @media (max-width: 768px) {
        .s3d-scroll-track { height: 480vh; }
        .s3d-sticky-viewport { border-radius: 12px; }
        .s3d-scene-pills { width: 100%; display: grid; grid-template-columns: repeat(3, 1fr); }
        .s3d-stepper-rail { left: 0.55rem; top: auto; bottom: 13.5rem; transform: none; flex-direction: row; gap: 0.25rem; }
        .s3d-rail-dot { width: 25px; height: 25px; font-size: 0.66rem; }
        .s3d-hud-bottom { left: 0.55rem; right: 0.55rem; bottom: 0.55rem; }
        .s3d-stage-card { padding: 0.78rem 0.9rem; }
        .s3d-detail-grid { display: none; }
        .s3d-stage-card.is-expanded .s3d-detail-grid { display: grid; grid-template-columns: 1fr; }
        .s3d-toggle-detail {
            display: inline-flex;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            border-radius: 7px;
            padding: 0.2rem 0.5rem;
            font-size: 0.68rem;
            font-weight: 700;
            cursor: pointer;
        }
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
                    <p style="margin:0;font-size:0.85rem;color:#475569;">Gunakan tombol jalur dan nomor tahap untuk menelusuri alur SINADAS.</p>
                </div>
            </div>

            <div class="s3d-hud-top">
                <div class="s3d-scene-pills">
                    <button type="button" class="s3d-pill-btn is-active" data-s3d-mode="borrowing">1. Peminjaman</button>
                    <button type="button" class="s3d-pill-btn" data-s3d-mode="maintenance">2. Pemeliharaan</button>
                    <button type="button" class="s3d-pill-btn" data-s3d-mode="requests">3. Pengajuan</button>
                </div>
                <div class="s3d-role-hud">Peran: <strong>{{ auth()->user()->level }}</strong></div>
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
                    <h3 id="s3dStageTitle">Memuat Diorama 3D...</h3>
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

const ROOMS = {
    desk: { label: 'Meja Mahasiswa', bg: 0xe8ecf2, accent: 0x2563eb, prop: 'laptop' },
    lab: { label: 'Laboratorium Unit', bg: 0xdbeafe, accent: 0x0284c7, prop: 'scope' },
    office: { label: 'Ruang Ketua STTI', bg: 0xf1e8dc, accent: 0xb45309, prop: 'desk_lamp' },
    shop: { label: 'Bengkel Teknis', bg: 0xe5e7eb, accent: 0xd97706, prop: 'rack' },
    finance: { label: 'Bagian Keuangan', bg: 0xdcfce7, accent: 0x059669, prop: 'ledger' },
    qr: { label: 'Gudang & QR Aset', bg: 0xe2e8f0, accent: 0x475569, prop: 'qr_crates' }
};

const SCENES_DATA = {
    borrowing: [
        { step: 'TAHAP 01 / 06', title: '1. Pengajuan Peminjaman', desc: 'Pilih alat atau ruang yang tersedia, tentukan jadwal, dan kirim permohonan.', status: 'Menunggu Unit / Sarpras', output: 'BRW-... & Draft Form', actor: 'Peminjam', roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab'], url: @json(route('borrowings.create')), cta: 'Ajukan', room: 'desk' },
        { step: 'TAHAP 02 / 06', title: '2. Persetujuan Unit Pemilik', desc: 'Kalab/Aslab menyetujui langsung untuk aset lab; fasilitas umum lewat Sarpras & Ketua.', status: 'Disetujui / Ditolak', output: 'Jadwal Terkunci', actor: 'Kalab / Aslab', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'], url: @json(route('borrowings.index')), cta: 'Kelola', room: 'lab' },
        { step: 'TAHAP 03 / 06', title: '3. Serah Terima Fisik', desc: 'Cek kondisi awal tiap item sebelum BAST diterbitkan.', status: 'Dipinjam', output: 'BAST PDF', actor: 'Aslab & Peminjam', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: @json(route('borrowings.index')), cta: 'BAST', room: 'lab' },
        { step: 'TAHAP 04 / 06', title: '4. Masa Penggunaan', desc: 'Pemantauan tanggal kembali dan pengingat otomatis.', status: 'Dipinjam / Terlambat', output: 'Log Aktivitas', actor: 'Peminjam & Sistem', roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Kalab', 'Aslab'], url: @json(route('borrowings.index')), cta: 'Pantau', room: 'desk' },
        { step: 'TAHAP 05 / 06', title: '5. Pengembalian & Cek Akhir', desc: 'Verifikasi kelengkapan dan kondisi fisik saat kembali.', status: 'Selesai / Tindak Lanjut', output: 'BA Pengembalian PDF', actor: 'Aslab / Kalab', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: @json(route('borrowings.index')), cta: 'Terima', room: 'lab' },
        { step: 'TAHAP 06 / 06', title: '6. Arsip & Eskalasi', desc: 'Paket dokumen tersimpan; kerusakan dieskalasi ke Pemeliharaan.', status: 'Terarsip', output: '3 Dokumen PDF', actor: 'Sarpras & Unit', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'], url: @json(route('borrowings.index')), cta: 'Arsip', room: 'qr' }
    ],
    maintenance: [
        { step: 'TAHAP 01 / 05', title: '1. Pelaporan Kerusakan', desc: 'Tiket Reguler atau Emergensi beserta bukti lapangan.', status: 'Menunggu Verifikasi', output: 'Tiket MNT-...', actor: 'Unit Pemilik', roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'], url: @json(route('maintenances.index')), cta: 'Lapor', room: 'lab' },
        { step: 'TAHAP 02 / 05', title: '2. Aktivasi Respons', desc: 'Konfirmasi area dan penguncian status aset ke Maintenance.', status: 'Diaktifkan', output: 'Audit Trail', actor: 'Unit & Sarpras', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: @json(route('maintenances.index')), cta: 'Verifikasi', room: 'qr' },
        { step: 'TAHAP 03 / 05', title: '3. Penanganan & Biaya', desc: 'Diagnosa teknisi, suku cadang, dan pencatatan invoice.', status: 'Dalam Penanganan', output: 'Rekap Biaya', actor: 'Tim Pemeliharaan', roles: ['Admin', 'Tim Pemeliharaan', 'Sarpras'], url: @json(route('maintenances.index')), cta: 'Update', room: 'shop' },
        { step: 'TAHAP 04 / 05', title: '4. Keputusan Ketua STTI', desc: 'Peninjauan laporan insiden darurat oleh pimpinan.', status: 'Disetujui', output: 'Laporan Resmi', actor: 'Ketua STTI', roles: ['Admin', 'Rektor'], url: @json(route('maintenances.index')), cta: 'Tinjau', room: 'office' },
        { step: 'TAHAP 05 / 05', title: '5. Penutupan & Sinkronisasi', desc: 'BA Pemeliharaan terbit dan status aset diperbarui.', status: 'Selesai', output: 'BA PDF', actor: 'Sarpras', roles: ['Admin', 'Sarpras', 'Tim Pemeliharaan'], url: @json(route('maintenances.index')), cta: 'Berita Acara', room: 'qr' }
    ],
    requests: [
        { step: 'TAHAP 01 / 05', title: '1. Usulan Pengadaan', desc: 'Spesifikasi teknis, kuantitas, dan estimasi RAB.', status: 'Pending', output: 'REQ-... & RAB', actor: 'Unit Pengaju', roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'], url: @json(route('requests.index')), cta: 'Usulkan', room: 'desk' },
        { step: 'TAHAP 02 / 05', title: '2. Verifikasi Sarpras', desc: 'Cek kesesuaian spesifikasi dan stok gudang.', status: 'Diverifikasi', output: 'Catatan Teknis', actor: 'Sarpras', roles: ['Admin', 'Sarpras'], url: @json(route('requests.index')), cta: 'Verifikasi', room: 'lab' },
        { step: 'TAHAP 03 / 05', title: '3. Pengesahan Ketua STTI', desc: 'Persetujuan urgensi dan pagu pengadaan.', status: 'Disetujui', output: 'Lembar Persetujuan', actor: 'Ketua STTI', roles: ['Admin', 'Rektor'], url: @json(route('requests.index')), cta: 'Sahkah', room: 'office' },
        { step: 'TAHAP 04 / 05', title: '4. Pencairan Dana', desc: 'Verifikasi anggaran dan pencairan dana.', status: 'Dana Cair', output: 'Bukti Cair', actor: 'Keuangan', roles: ['Admin', 'Keuangan'], url: @json(route('requests.index')), cta: 'Proses', room: 'finance' },
        { step: 'TAHAP 05 / 05', title: '5. Registrasi & QR Code', desc: 'Masuk Master Data Aset dan cetak label QR.', status: 'Selesai', output: 'Aset & QR', actor: 'Sarpras & Unit', roles: ['Admin', 'Sarpras', 'Kalab', 'Aslab'], url: @json(route('assets-inv.index')), cta: 'Master Aset', room: 'qr' }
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
let activeRoom = ROOMS.desk;

function updateHudCard(idx) {
    if (idx === activeStationIdx) return;
    activeStationIdx = idx;
    const item = SCENES_DATA[currentMode][idx];
    if (!item) return;
    const room = ROOMS[item.room] || ROOMS.desk;
    activeRoom = room;
    const isMine = item.roles.includes(currentUserRole);
    cardEl.classList.toggle('is-my-role', isMine);
    document.getElementById('s3dMyBadge').style.display = isMine ? 'inline-block' : 'none';
    document.getElementById('s3dZoneChip').textContent = 'Lokasi: ' + room.label;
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

function buildDiorama(roomKey, accentHex) {
    const g = new THREE.Group();
    const slab = new THREE.Mesh(
        new THREE.CylinderGeometry(3.2, 3.35, 0.24, 48),
        new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.45, metalness: 0.05 })
    );
    slab.position.y = 0.12;
    slab.receiveShadow = true;
    g.add(slab);

    const ring = new THREE.Mesh(
        new THREE.TorusGeometry(3.28, 0.035, 12, 64),
        new THREE.MeshStandardMaterial({ color: accentHex, roughness: 0.3, metalness: 0.4 })
    );
    ring.rotation.x = Math.PI / 2;
    ring.position.y = 0.24;
    g.add(ring);

    const hero = new THREE.Group();
    hero.position.y = 0.24;

    const wood = new THREE.MeshStandardMaterial({ color: roomKey === 'office' ? 0x5c3a21 : 0x8b6f4e, roughness: 0.55 });
    const metal = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.35, metalness: 0.8 });

    const table = new THREE.Mesh(new THREE.BoxGeometry(2.2, 0.1, 1.05), wood);
    table.position.y = 0.82;
    table.castShadow = true;
    hero.add(table);

    [[-0.95, -0.4], [0.95, -0.4], [-0.95, 0.4], [0.95, 0.4]].forEach(([x, z]) => {
        const leg = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 0.82, 10), metal);
        leg.position.set(x, 0.41, z);
        hero.add(leg);
    });

    const accentMat = new THREE.MeshStandardMaterial({ color: accentHex, roughness: 0.35, metalness: 0.2 });
    if (roomKey === 'shop') {
        const rack = new THREE.Mesh(new THREE.BoxGeometry(1.4, 1.35, 0.45), metal);
        rack.position.set(0, 1.55, -0.95);
        rack.castShadow = true;
        hero.add(rack);
    } else if (roomKey === 'qr') {
        for (let i = -1; i <= 1; i++) {
            const box = new THREE.Mesh(new THREE.BoxGeometry(0.55, 0.45, 0.55), i === 0 ? accentMat : wood);
            box.position.set(i * 0.65, 1.1, 0);
            box.castShadow = true;
            hero.add(box);
        }
    } else {
        const monitor = new THREE.Mesh(new THREE.BoxGeometry(1.05, 0.58, 0.06), metal);
        monitor.position.set(0, 1.24, -0.2);
        monitor.castShadow = true;
        const screen = new THREE.Mesh(new THREE.PlaneGeometry(0.96, 0.48), new THREE.MeshBasicMaterial({ color: 0x0f172a }));
        screen.position.set(0, 1.24, -0.165);
        hero.add(monitor, screen);
    }

    const beacon = new THREE.Mesh(new THREE.SphereGeometry(0.14, 16, 16), accentMat);
    beacon.position.set(0.75, 1.05, 0.2);
    hero.add(beacon);

    g.add(hero);
    g.userData = { hero };
    return g;
}

try {
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.04;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(ROOMS.desk.bg);
    scene.fog = new THREE.FogExp2(ROOMS.desk.bg, 0.02);

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

    const camera = new THREE.PerspectiveCamera(38, Math.max(1, canvas.clientWidth) / Math.max(1, canvas.clientHeight), 0.1, 180);

    const keyLight = new THREE.DirectionalLight(0xffffff, 2.0);
    keyLight.position.set(10, 18, 12);
    keyLight.castShadow = true;
    keyLight.shadow.mapSize.set(1024, 1024);
    scene.add(keyLight);
    scene.add(new THREE.HemisphereLight(0xffffff, 0x94a3b8, 0.9));

    const stationGroup = new THREE.Group();
    scene.add(stationGroup);

    let curve = null;
    let itemsRef = [];

    function buildScene(mode) {
        while (stationGroup.children.length > 0) stationGroup.remove(stationGroup.children[0]);
        itemsRef = SCENES_DATA[mode];
        const coords = itemsRef.map((_, i) => new THREE.Vector3((i % 2 === 0 ? -4.2 : 4.2), 0, 8 - i * 11));
        curve = new THREE.CatmullRomCurve3(coords);

        const rail = document.getElementById('s3dStepperRail');
        rail.innerHTML = '';

        itemsRef.forEach((item, idx) => {
            const room = ROOMS[item.room] || ROOMS.desk;
            const isMine = item.roles.includes(currentUserRole);
            const pod = buildDiorama(item.room, room.accent);
            pod.position.copy(coords[idx]);
            pod.rotation.y = (idx % 2 === 0) ? 0.35 : -0.35;
            stationGroup.add(pod);

            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 's3d-rail-dot' + (isMine ? ' is-mine' : '');
            dot.textContent = String(idx + 1).padStart(2, '0');
            dot.title = item.title;
            dot.addEventListener('click', () => {
                const track = document.getElementById('s3dScrollTrack');
                if (!track) return;
                const maxScroll = track.offsetHeight - window.innerHeight;
                window.scrollTo({ top: track.offsetTop + (idx / Math.max(1, itemsRef.length - 1)) * maxScroll, behavior: 'smooth' });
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
    const tmpColor = new THREE.Color();

    function animate() {
        requestAnimationFrame(animate);
        const t = clock.getElapsedTime();
        smoothProgress += (targetProgress - smoothProgress) * 0.08;

        scene.background.lerp(tmpColor.setHex(activeRoom.bg), 0.06);
        scene.fog.color.copy(scene.background);

        if (curve) {
            const p = Math.min(0.999, Math.max(0.001, smoothProgress));
            const pt = curve.getPointAt(p);
            camera.position.set(pt.x + 2.8, 3.3, pt.z + 5.6);
            camera.lookAt(pt.x, 1.15, pt.z);
        }

        const total = SCENES_DATA[currentMode].length - 1;
        updateHudCard(Math.min(total, Math.max(0, Math.round(smoothProgress * total))));

        stationGroup.children.forEach((pod, idx) => {
            const hero = pod.userData?.hero;
            if (hero) hero.position.y = 0.24 + Math.sin(t * 1.4 + idx) * 0.025;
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