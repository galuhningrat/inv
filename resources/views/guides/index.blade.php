@extends('layouts.app')

@section('title', 'Peta Alur 3D Interaktif SINADAS')
@section('page-title', 'Peta Alur 3D')

@push('styles')
<style>
    .s3d-scroll-track {
        position: relative;
        height: 360vh;
        width: 100%;
    }
    .s3d-sticky-viewport {
        position: sticky;
        top: var(--sinadas-navbar-h, 64px);
        height: calc(100vh - var(--sinadas-navbar-h, 64px));
        width: 100%;
        overflow: hidden;
        border-radius: 18px;
        background: #090d16;
        box-shadow: 0 14px 36px rgba(2, 6, 23, 0.35);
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
        background: radial-gradient(circle at top, #1e3a8a 0%, #090d16 70%);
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
        background: rgba(15, 23, 42, 0.72);
        border: 1px solid rgba(148, 163, 184, 0.25);
        backdrop-filter: blur(10px);
        pointer-events: auto;
    }
    .s3d-pill-btn {
        border: none;
        border-radius: 8px;
        padding: 0.45rem 0.85rem;
        background: transparent;
        color: #cbd5e1;
        font-family: inherit;
        font-size: 0.78rem;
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
        padding: 0.48rem 0.9rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.72);
        border: 1px solid rgba(148, 163, 184, 0.25);
        backdrop-filter: blur(10px);
        color: #f8fafc;
        font-size: 0.76rem;
        font-weight: 700;
    }

    .s3d-hud-bottom {
        position: absolute;
        bottom: 1.25rem;
        left: 1.25rem;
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
        max-width: 460px;
        width: 100%;
        padding: 1.15rem 1.3rem;
        border-radius: 16px;
        background: rgba(15, 23, 42, 0.82);
        border: 1px solid rgba(148, 163, 184, 0.28);
        backdrop-filter: blur(14px);
        color: #f8fafc;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4);
        pointer-events: auto;
        transition: border-color 0.25s ease;
    }
    .s3d-stage-card.is-my-role {
        border-color: #22c55e;
        box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.35), 0 12px 32px rgba(0, 0, 0, 0.45);
    }
    .s3d-stage-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.45rem;
    }
    .s3d-step-counter {
        font-family: monospace;
        font-size: 0.76rem;
        font-weight: 800;
        color: #60a5fa;
        letter-spacing: 0.06em;
    }
    .s3d-my-badge {
        font-size: 0.68rem;
        font-weight: 800;
        padding: 0.18rem 0.58rem;
        border-radius: 999px;
        background: #16a34a;
        color: #ffffff;
    }
    .s3d-stage-card h3 {
        margin: 0 0 0.3rem;
        font-size: 1.08rem;
        font-weight: 800;
        color: #ffffff;
    }
    .s3d-stage-card p {
        margin: 0 0 0.85rem;
        font-size: 0.82rem;
        color: #cbd5e1;
        line-height: 1.5;
    }
    .s3d-stage-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        flex-wrap: wrap;
    }
    .s3d-actor-label {
        font-size: 0.74rem;
        font-weight: 700;
        color: #93c5fd;
    }
    .s3d-scroll-cue {
        padding: 0.5rem 0.9rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.72);
        border: 1px solid rgba(148, 163, 184, 0.25);
        color: #e2e8f0;
        font-size: 0.74rem;
        font-weight: 700;
        backdrop-filter: blur(8px);
        animation: s3dPulse 2s infinite;
    }
    @keyframes s3dPulse {
        0%, 100% { transform: translateY(0); opacity: 0.9; }
        50% { transform: translateY(4px); opacity: 1; }
    }

    @media (max-width: 768px) {
        .s3d-scroll-track {
            height: 320vh;
        }
        .s3d-sticky-viewport {
            border-radius: 12px;
        }
        .s3d-hud-top {
            top: 0.65rem;
            left: 0.65rem;
            right: 0.65rem;
        }
        .s3d-scene-pills {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
        }
        .s3d-pill-btn {
            padding: 0.42rem 0.35rem;
            font-size: 0.72rem;
            text-align: center;
        }
        .s3d-hud-bottom {
            bottom: 0.75rem;
            left: 0.65rem;
            right: 0.65rem;
        }
        .s3d-stage-card {
            padding: 0.95rem 1rem;
        }
        .s3d-scroll-cue {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="s3d-scroll-track" id="s3dScrollTrack">
    <div class="s3d-sticky-viewport">
        <canvas id="sinadas3dCanvas"></canvas>
        <div class="s3d-fallback" id="s3dFallback">
            <div>
                <h3 style="margin:0 0 0.4rem;">WebGL / Three.js Tidak Tersedia</h3>
                <p style="margin:0;font-size:0.86rem;color:#cbd5e1;">Gunakan tombol jalur di atas dan kartu di bawah untuk menavigasi tahapan alur SINADAS.</p>
            </div>
        </div>

        <div class="s3d-hud-top">
            <div class="s3d-scene-pills">
                <button type="button" class="s3d-pill-btn is-active" data-s3d-mode="borrowing">1. Peminjaman</button>
                <button type="button" class="s3d-pill-btn" data-s3d-mode="maintenance">2. Pemeliharaan</button>
                <button type="button" class="s3d-pill-btn" data-s3d-mode="requests">3. Pengajuan</button>
            </div>
            <div class="s3d-role-hud">
                Role: <strong>{{ auth()->user()->level }}</strong>
            </div>
        </div>

        <div class="s3d-hud-bottom">
            <div class="s3d-stage-card" id="s3dStageCard">
                <div class="s3d-stage-meta">
                    <span class="s3d-step-counter" id="s3dStepCounter">TAHAP 01 / 04</span>
                    <span class="s3d-my-badge" id="s3dMyBadge" style="display:none;">WEWENANG ANDA</span>
                </div>
                <h3 id="s3dStageTitle">1. Ajukan Peminjaman</h3>
                <p id="s3dStageDesc">Peminjam memilih alat atau ruang lab yang tersedia dan menentukan jadwal pinjam.</p>
                <div class="s3d-stage-footer">
                    <span class="s3d-actor-label" id="s3dStageActor">Aktor: Peminjam</span>
                    <a href="{{ route('borrowings.create') }}" id="s3dStageCta" class="btn btn-primary" style="padding: 0.42rem 0.9rem; font-size: 0.78rem; border-radius: 8px;">Buka Modul &rarr;</a>
                </div>
            </div>

            <div class="s3d-scroll-cue">&darr; Gulir halaman untuk menjalankan kamera 3D</div>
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
            step: 'TAHAP 01 / 04',
            title: '1. Pengajuan Peminjaman Lab',
            desc: 'Peminjam memilih alat atau ruang laboratorium dan menentukan jadwal pinjam.',
            actor: 'Aktor: Peminjam (Mahasiswa / Dosen / Staff)',
            roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.create')),
            cta: 'Ajukan Sekarang',
            color: 0x3b82f6
        },
        {
            step: 'TAHAP 02 / 04',
            title: '2. Persetujuan Kalab / Aslab',
            desc: 'Kalab atau Aslab lab pemilik menyetujui langsung tanpa perlu melewati Sarpras atau Ketua.',
            actor: 'Aktor: Kalab / Aslab Unit Pemilik',
            roles: ['Admin', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.index')),
            cta: 'Kelola Persetujuan',
            color: 0x10b981
        },
        {
            step: 'TAHAP 03 / 04',
            title: '3. Serah Terima Fisik (BAST)',
            desc: 'Petugas mencatat kondisi awal item, mengunci status aset menjadi Dipinjam, dan mencetak BAST.',
            actor: 'Aktor: Aslab / Kalab & Peminjam',
            roles: ['Admin', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.index')),
            cta: 'Proses Serah Terima',
            color: 0xf59e0b
        },
        {
            step: 'TAHAP 04 / 04',
            title: '4. Pengembalian & Cek Kondisi',
            desc: 'Aset dikembalikan, kelengkapan diperiksa, BA Pengembalian terbit, dan stok kembali Tersedia.',
            actor: 'Aktor: Aslab / Kalab Unit Pemilik',
            roles: ['Admin', 'Kalab', 'Aslab'],
            url: @json(route('borrowings.index')),
            cta: 'Selesaikan Peminjaman',
            color: 0x8b5cf6
        }
    ],
    maintenance: [
        {
            step: 'TAHAP 01 / 04',
            title: '1. Pelaporan Kerusakan / Emergensi',
            desc: 'Unit atau pelapor membuat tiket Reguler maupun Insiden Emergensi beserta bukti lapangan.',
            actor: 'Aktor: Unit Pemilik / Pelapor',
            roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'],
            url: @json(route('maintenances.index')),
            cta: 'Lapor Kerusakan',
            color: 0xef4444
        },
        {
            step: 'TAHAP 02 / 04',
            title: '2. Verifikasi & Aktivasi Darurat',
            desc: 'Unit mengonfirmasi keamanan area dan Sarpras mengaktifkan penanganan teknis.',
            actor: 'Aktor: Unit Pemilik & Sarpras',
            roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Lihat Tiket Aktif',
            color: 0xf59e0b
        },
        {
            step: 'TAHAP 03 / 04',
            title: '3. Perbaikan & Rincian Biaya',
            desc: 'Teknisi memperbaiki perangkat dan menginput rincian biaya suku cadang maupun jasa vendor.',
            actor: 'Aktor: Tim Pemeliharaan / Sarpras',
            roles: ['Admin', 'Tim Pemeliharaan', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Input Progres & Biaya',
            color: 0x3b82f6
        },
        {
            step: 'TAHAP 04 / 04',
            title: '4. Review & Berita Acara Selesai',
            desc: 'Ketua STTI meninjau laporan darurat, tiket ditutup Selesai, dan status aset kembali normal.',
            actor: 'Aktor: Ketua STTI / Sarpras',
            roles: ['Admin', 'Rektor', 'Sarpras'],
            url: @json(route('maintenances.index')),
            cta: 'Tinjau Laporan',
            color: 0x10b981
        }
    ],
    requests: [
        {
            step: 'TAHAP 01 / 04',
            title: '1. Usulan Pengadaan Aset / Jasa',
            desc: 'Unit menyusun daftar kebutuhan pengadaan baru beserta spesifikasi dan estimasi anggaran.',
            actor: 'Aktor: Unit / Pengaju',
            roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'],
            url: @json(route('requests.index')),
            cta: 'Buat Usulan',
            color: 0x3b82f6
        },
        {
            step: 'TAHAP 02 / 04',
            title: '2. Verifikasi Sarpras & Ketua STTI',
            desc: 'Sarpras memverifikasi kelengkapan teknis lalu diteruskan untuk pengesahan Ketua STTI.',
            actor: 'Aktor: Sarpras & Ketua STTI',
            roles: ['Admin', 'Sarpras', 'Rektor'],
            url: @json(route('requests.index')),
            cta: 'Verifikasi Usulan',
            color: 0x8b5cf6
        },
        {
            step: 'TAHAP 03 / 04',
            title: '3. Pencairan Dana Keuangan',
            desc: 'Bagian Keuangan memverifikasi anggaran dan mencairkan dana pengadaan.',
            actor: 'Aktor: Bagian Keuangan',
            roles: ['Admin', 'Keuangan'],
            url: @json(route('requests.index')),
            cta: 'Proses Keuangan',
            color: 0xf59e0b
        },
        {
            step: 'TAHAP 04 / 04',
            title: '4. Registrasi Aset & Generate QR',
            desc: 'Barang diterima, masuk ke Master Data Aset, dan otomatis mendapat label QR Code 3D unik.',
            actor: 'Aktor: Sarpras & Unit Pemilik',
            roles: ['Admin', 'Sarpras', 'Kalab', 'Aslab'],
            url: @json(route('assets-inv.index')),
            cta: 'Buka Master Data Aset',
            color: 0x10b981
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
    const item = SCENES_DATA[currentMode][idx];
    if (!item) return;
    const isMine = item.roles.includes(currentUserRole);
    const card = document.getElementById('s3dStageCard');
    const badge = document.getElementById('s3dMyBadge');
    card.classList.toggle('is-my-role', isMine);
    badge.style.display = isMine ? 'inline-block' : 'none';
    document.getElementById('s3dStepCounter').textContent = item.step;
    document.getElementById('s3dStageTitle').textContent = item.title;
    document.getElementById('s3dStageDesc').textContent = item.desc;
    document.getElementById('s3dStageActor').textContent = item.actor;
    const ctaEl = document.getElementById('s3dStageCta');
    ctaEl.href = item.url;
    ctaEl.textContent = `${item.cta} \u2192`;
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
updateHudCard(0);

let renderer = null;
let scene = null;
let camera = null;
let curve = null;
let stationGroup = null;
let animatedMeshes = [];

try {
    renderer = new THREE.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;

    scene = new THREE.Scene();
    scene.background = new THREE.Color(0x090d16);
    scene.fog = new THREE.FogExp2(0x090d16, 0.028);

    camera = new THREE.PerspectiveCamera(48, Math.max(1, canvas.clientWidth) / Math.max(1, canvas.clientHeight), 0.1, 120);

    const hemiLight = new THREE.HemisphereLight(0x93c5fd, 0x1e293b, 1.15);
    scene.add(hemiLight);

    const dirLight = new THREE.DirectionalLight(0xffffff, 1.6);
    dirLight.position.set(12, 22, 14);
    dirLight.castShadow = true;
    dirLight.shadow.mapSize.set(1024, 1024);
    scene.add(dirLight);

    const floor = new THREE.Mesh(
        new THREE.PlaneGeometry(140, 140),
        new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.85, metalness: 0.1 })
    );
    floor.rotation.x = -Math.PI / 2;
    floor.receiveShadow = true;
    scene.add(floor);

    const gridHelper = new THREE.GridHelper(120, 60, 0x1e3a8a, 0x1e293b);
    gridHelper.position.y = 0.02;
    scene.add(gridHelper);

    const stationCoords = [
        new THREE.Vector3(-8, 0, 8),
        new THREE.Vector3(6, 0, -2),
        new THREE.Vector3(-5, 0, -14),
        new THREE.Vector3(8, 0, -26)
    ];

    curve = new THREE.CatmullRomCurve3(stationCoords);
    const ribbonMesh = new THREE.Mesh(
        new THREE.TubeGeometry(curve, 120, 0.32, 12, false),
        new THREE.MeshStandardMaterial({ color: 0xfacc15, emissive: 0xca8a04, emissiveIntensity: 0.35, roughness: 0.35, metalness: 0.2 })
    );
    ribbonMesh.position.y = 0.25;
    ribbonMesh.receiveShadow = true;
    scene.add(ribbonMesh);

    stationGroup = new THREE.Group();
    scene.add(stationGroup);

    function build3DStations(mode) {
        while (stationGroup.children.length > 0) {
            stationGroup.remove(stationGroup.children[0]);
        }
        animatedMeshes = [];
        const items = SCENES_DATA[mode];
        items.forEach((item, idx) => {
            const pos = stationCoords[idx];
            const isMine = item.roles.includes(currentUserRole);
            const accentColor = isMine ? 0x22c55e : item.color;
            const pod = new THREE.Group();
            pod.position.copy(pos);

            const baseMesh = new THREE.Mesh(
                new THREE.CylinderGeometry(2.3, 2.6, 0.45, 32),
                new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.4, metalness: 0.5 })
            );
            baseMesh.position.y = 0.225;
            baseMesh.castShadow = true;
            baseMesh.receiveShadow = true;
            pod.add(baseMesh);

            const ringMesh = new THREE.Mesh(
                new THREE.TorusGeometry(2.45, 0.08, 16, 48),
                new THREE.MeshStandardMaterial({ color: accentColor, emissive: accentColor, emissiveIntensity: 0.8 })
            );
            ringMesh.rotation.x = Math.PI / 2;
            ringMesh.position.y = 0.46;
            pod.add(ringMesh);

            let heroGeo;
            if (idx === 0) heroGeo = new THREE.BoxGeometry(1.45, 1.45, 1.45);
            else if (idx === 1) heroGeo = new THREE.OctahedronGeometry(1.15, 0);
            else if (idx === 2) heroGeo = new THREE.TorusKnotGeometry(0.82, 0.26, 64, 16);
            else heroGeo = new THREE.DodecahedronGeometry(1.15, 0);

            const heroMesh = new THREE.Mesh(
                heroGeo,
                new THREE.MeshStandardMaterial({ color: accentColor, emissive: accentColor, emissiveIntensity: 0.25, roughness: 0.22, metalness: 0.65 })
            );
            heroMesh.position.y = 2.1;
            heroMesh.castShadow = true;
            pod.add(heroMesh);
            animatedMeshes.push({ mesh: heroMesh, baseY: 2.1, offset: idx * 1.4 });

            const archMesh = new THREE.Mesh(
                new THREE.TorusGeometry(2.1, 0.12, 12, 36, Math.PI),
                new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.7, roughness: 0.2 })
            );
            archMesh.position.set(0, 0.45, -1.6);
            pod.add(archMesh);

            stationGroup.add(pod);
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
    build3DStations('borrowing');
    resize3D();

    document.querySelectorAll('[data-s3d-mode]').forEach(btn => {
        btn.addEventListener('click', () => {
            currentMode = btn.dataset.s3dMode;
            document.querySelectorAll('[data-s3d-mode]').forEach(b => b.classList.toggle('is-active', b === btn));
            build3DStations(currentMode);
            activeStationIdx = -1;
            updateHudCard(Math.min(3, Math.round(smoothProgress * 3)));
        });
    });

    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        const elapsed = clock.getElapsedTime();
        smoothProgress += (targetProgress - smoothProgress) * 0.08;

        const camPt = curve.getPointAt(Math.min(0.999, Math.max(0.001, smoothProgress)));
        const lookAheadPt = curve.getPointAt(Math.min(0.999, smoothProgress + 0.06));
        camera.position.set(camPt.x + 2.8, 5.2, camPt.z + 7.2);
        camera.lookAt(lookAheadPt.x, 1.5, lookAheadPt.z - 1.5);

        updateHudCard(Math.min(3, Math.round(smoothProgress * 3)));

        animatedMeshes.forEach(obj => {
            obj.mesh.rotation.y = elapsed * 0.85 + obj.offset;
            obj.mesh.rotation.x = Math.sin(elapsed * 0.6 + obj.offset) * 0.25;
            obj.mesh.position.y = obj.baseY + Math.sin(elapsed * 1.8 + obj.offset) * 0.18;
        });

        renderer.render(scene, camera);
    }
    animate();
} catch (err) {
    if (fallback) fallback.style.display = 'flex';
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