@extends('layouts.app')

@section('title', 'Peta Alur Operasional SINADAS')
@section('page-title', 'Peta Alur Operasional')

@push('styles')
<style>
    .sg-wrap,
    .sg-wrap * {
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif !important;
        box-sizing: border-box;
    }

    .sg-track {
        position: relative;
        height: 540vh;
        width: 100%;
    }

    .sg-stage {
        position: sticky;
        top: var(--sinadas-navbar-h, 64px);
        height: calc(100vh - var(--sinadas-navbar-h, 64px));
        width: 100%;
        overflow: hidden;
        border-radius: 18px;
        background: #0b0f17;
        border: 1px solid rgba(148, 163, 184, 0.22);
        box-shadow: 0 24px 60px rgba(2, 6, 23, 0.45);
    }

    .sg-scenes {
        position: absolute;
        inset: 0;
        overflow: hidden;
    }

    .sg-scene {
        position: absolute;
        inset: 0;
        opacity: 0;
        pointer-events: none;
        will-change: transform, opacity;
        background: var(--sg-bg);
    }

    .sg-layer {
        position: absolute;
        inset: -8%;
        width: 116%;
        height: 116%;
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
        will-change: transform, filter;
    }

    .sg-layer-back {
        transform: translate3d(calc(var(--px, 0) * -14px), calc(var(--py, 0) * -10px), 0) scale(calc(1.02 + var(--zoom, 0) * 0.14));
    }

    .sg-layer-mid {
        display: flex;
        align-items: center;
        justify-content: center;
        transform: translate3d(calc(var(--px, 0) * -28px), calc(var(--py, 0) * -18px), 0) scale(calc(0.96 + var(--zoom, 0) * 0.48));
    }

    .sg-layer-front {
        transform: translate3d(calc(var(--px, 0) * -46px), calc(var(--py, 0) * -28px), 0) scale(calc(1.05 + var(--zoom, 0) * 0.85));
        opacity: calc(0.55 - var(--zoom, 0) * 0.35);
    }

    .sg-portal-frame {
        position: relative;
        width: min(560px, 82vw);
        aspect-ratio: 16 / 10;
        border-radius: 26px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow:
            0 30px 80px rgba(0, 0, 0, 0.55),
            0 0 0 1px rgba(255, 255, 255, 0.06) inset;
        background: var(--sg-panel);
    }

    .sg-vignette {
        position: absolute;
        inset: 0;
        pointer-events: none;
        background:
            radial-gradient(circle at 50% 45%, transparent 42%, rgba(4, 7, 13, 0.72) 100%),
            linear-gradient(to top, rgba(4, 7, 13, 0.85) 0%, transparent 42%, rgba(4, 7, 13, 0.45) 100%);
        z-index: 2;
    }

    .sg-grain {
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0.06;
        z-index: 3;
        background-image: radial-gradient(rgba(255, 255, 255, 0.65) 0.6px, transparent 0.6px);
        background-size: 3px 3px;
    }

    .sg-top {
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

    .sg-modes {
        display: inline-flex;
        gap: 0.25rem;
        padding: 0.3rem;
        border-radius: 12px;
        background: rgba(9, 13, 22, 0.76);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(14px);
        pointer-events: auto;
    }

    .sg-mode-btn {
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

    .sg-mode-btn.is-active {
        background: #f8fafc;
        color: #090d16;
    }

    .sg-role {
        padding: 0.46rem 0.9rem;
        border-radius: 999px;
        background: rgba(9, 13, 22, 0.76);
        border: 1px solid rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(14px);
        color: #e2e8f0;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .sg-rail {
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

    .sg-dot {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: rgba(9, 13, 22, 0.78);
        color: #94a3b8;
        font-size: 0.73rem;
        font-weight: 700;
        cursor: pointer;
        backdrop-filter: blur(10px);
        transition: all 0.18s ease;
    }

    .sg-dot.is-active {
        background: var(--sg-accent, #eab308);
        border-color: #ffffff;
        color: #090d16;
        transform: scale(1.08);
    }

    .sg-dot.is-mine {
        box-shadow: inset 0 0 0 2px #22c55e;
    }

    .sg-bottom {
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

    .sg-card {
        max-width: 560px;
        width: 100%;
        padding: 1.05rem 1.25rem;
        border-radius: 15px;
        background: rgba(9, 13, 22, 0.86);
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(18px);
        color: #f8fafc;
        box-shadow: 0 20px 44px rgba(0, 0, 0, 0.55);
        pointer-events: auto;
    }

    .sg-card.is-mine {
        border-color: rgba(74, 222, 128, 0.75);
    }

    .sg-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.32rem;
    }

    .sg-step {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--sg-accent, #eab308);
    }

    .sg-loc {
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.15rem 0.6rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        color: #e2e8f0;
    }

    .sg-badge {
        font-size: 0.66rem;
        font-weight: 700;
        padding: 0.15rem 0.55rem;
        border-radius: 999px;
        background: rgba(22, 163, 74, 0.24);
        border: 1px solid rgba(74, 222, 128, 0.5);
        color: #86efac;
    }

    .sg-card h3 {
        margin: 0 0 0.28rem;
        font-size: 1.04rem;
        font-weight: 700;
        color: #ffffff;
    }

    .sg-card p {
        margin: 0 0 0.68rem;
        font-size: 0.8rem;
        line-height: 1.5;
        color: #cbd5e1;
    }

    .sg-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.45rem;
        margin-bottom: 0.72rem;
    }

    .sg-pill {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 9px;
        padding: 0.42rem 0.6rem;
        font-size: 0.73rem;
    }

    .sg-pill span {
        display: block;
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 0.08rem;
    }

    .sg-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        flex-wrap: wrap;
        padding-top: 0.55rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sg-actor {
        font-size: 0.73rem;
        font-weight: 600;
        color: #e2e8f0;
    }

    .sg-cue {
        padding: 0.48rem 0.9rem;
        border-radius: 999px;
        background: rgba(9, 13, 22, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #e2e8f0;
        font-size: 0.73rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
        white-space: nowrap;
    }

    .sg-toggle { display: none; }

    @media (max-width: 768px) {
        .sg-track { height: 480vh; }
        .sg-stage { border-radius: 12px; }
        .sg-modes { width: 100%; display: grid; grid-template-columns: repeat(3, 1fr); }
        .sg-mode-btn { padding: 0.4rem 0.25rem; font-size: 0.7rem; }
        .sg-rail { left: 0.55rem; top: auto; bottom: 13.8rem; transform: none; flex-direction: row; gap: 0.25rem; }
        .sg-dot { width: 25px; height: 25px; font-size: 0.66rem; }
        .sg-bottom { left: 0.55rem; right: 0.55rem; bottom: 0.55rem; }
        .sg-card { padding: 0.78rem 0.9rem; }
        .sg-grid { display: none; }
        .sg-card.is-expanded .sg-grid { display: grid; grid-template-columns: 1fr; }
        .sg-toggle {
            display: inline-flex;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.08);
            color: #f8fafc;
            border-radius: 7px;
            padding: 0.2rem 0.55rem;
            font-size: 0.68rem;
            font-weight: 700;
            cursor: pointer;
        }
        .sg-cue { display: none; }
    }
</style>
@endpush

@section('content')
<div class="sg-wrap">
    <div class="sg-track" id="sgTrack">
        <div class="sg-stage" id="sgStage">
            <div class="sg-scenes" id="sgScenes"></div>
            <div class="sg-vignette"></div>
            <div class="sg-grain"></div>

            <div class="sg-top">
                <div class="sg-modes">
                    <button type="button" class="sg-mode-btn is-active" data-sg-mode="borrowing">1. Peminjaman</button>
                    <button type="button" class="sg-mode-btn" data-sg-mode="maintenance">2. Pemeliharaan</button>
                    <button type="button" class="sg-mode-btn" data-sg-mode="requests">3. Pengajuan</button>
                </div>
                <div class="sg-role">Peran: <strong>{{ auth()->user()->level }}</strong></div>
            </div>

            <div class="sg-rail" id="sgRail"></div>

            <div class="sg-bottom">
                <div class="sg-card" id="sgCard">
                    <div class="sg-meta">
                        <div style="display:flex;align-items:center;gap:0.4rem;flex-wrap:wrap;">
                            <span class="sg-step" id="sgStep">TAHAP 01 / 06</span>
                            <span class="sg-loc" id="sgLoc">Lokasi: -</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:0.35rem;">
                            <button type="button" class="sg-toggle" id="sgToggle">Detail</button>
                            <span class="sg-badge" id="sgBadge" style="display:none;">Wewenang Anda</span>
                        </div>
                    </div>
                    <h3 id="sgTitle">Memuat Alur...</h3>
                    <p id="sgDesc"></p>
                    <div class="sg-grid">
                        <div class="sg-pill">
                            <span>Status &amp; Percabangan</span>
                            <strong id="sgStatus">-</strong>
                        </div>
                        <div class="sg-pill">
                            <span>Dokumen &amp; Dampak Aset</span>
                            <strong id="sgOutput">-</strong>
                        </div>
                    </div>
                    <div class="sg-footer">
                        <span class="sg-actor" id="sgActor">Aktor: -</span>
                        <a href="{{ route('borrowings.index') }}" id="sgCta" class="btn btn-primary" style="padding: 0.42rem 0.9rem; font-size: 0.78rem; border-radius: 8px; font-weight: 700;">Buka Modul &rarr;</a>
                    </div>
                </div>
                <div class="sg-cue">Gulir untuk masuk ke ruang aktor berikutnya</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const CURRENT_ROLE = @json(auth()->user()->level);

const ROOM_ART = {
    desk: {
        label: 'Lounge & Meja Mahasiswa',
        accent: '#f59e0b',
        bg: 'radial-gradient(circle at 30% 20%, #3b2a1d 0%, #161210 68%, #090a0d 100%)',
        panel: 'linear-gradient(155deg, #2a1f17 0%, #141110 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <rect width="800" height="500" fill="#181310"/>
            <circle cx="640" cy="110" r="140" fill="#f59e0b" opacity="0.14"/>
            <rect x="60" y="340" width="680" height="160" rx="14" fill="#4a3222"/>
            <rect x="190" y="230" width="240" height="125" rx="10" fill="#0f172a" stroke="#94a3b8" stroke-width="3"/>
            <rect x="206" y="246" width="208" height="90" rx="4" fill="#1e293b"/>
            <line x1="230" y1="274" x2="360" y2="274" stroke="#f59e0b" stroke-width="6" stroke-linecap="round"/>
            <line x1="230" y1="300" x2="320" y2="300" stroke="#cbd5e1" stroke-width="5" stroke-linecap="round"/>
            <path d="M510 340 L565 250 L640 250 L675 340 Z" fill="#f8fafc" opacity="0.92"/>
            <circle cx="120" cy="295" r="36" fill="#292524" stroke="#f59e0b" stroke-width="2"/>
        </svg>`
    },
    lab: {
        label: 'Loket Lab Rumpun Unit',
        accent: '#38bdf8',
        bg: 'radial-gradient(circle at 70% 25%, #0c3547 0%, #091822 70%, #050a0f 100%)',
        panel: 'linear-gradient(155deg, #0f293a 0%, #07121a 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <rect width="800" height="500" fill="#09151e"/>
            <path d="M0 130 H800 M0 260 H800 M200 0 V500 M600 0 V500" stroke="#38bdf8" stroke-opacity="0.12"/>
            <rect x="120" y="130" width="560" height="220" rx="14" fill="#0f2332" stroke="#38bdf8" stroke-opacity="0.45" stroke-width="2"/>
            <rect x="170" y="185" width="170" height="105" rx="8" fill="#041017" stroke="#2dd4bf" stroke-width="2"/>
            <polyline points="185,245 220,210 255,260 290,200 325,235" fill="none" stroke="#2dd4bf" stroke-width="4"/>
            <rect x="400" y="175" width="230" height="125" rx="8" fill="#132c3d"/>
            <circle cx="515" cy="237" r="34" fill="none" stroke="#38bdf8" stroke-width="4"/>
        </svg>`
    },
    office: {
        label: 'Ruang Ketua STTI (Rektorat)',
        accent: '#eab308',
        bg: 'radial-gradient(circle at 50% 18%, #422b13 0%, #1c120b 70%, #090605 100%)',
        panel: 'linear-gradient(155deg, #2d1d10 0%, #140d08 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <rect width="800" height="500" fill="#170f0a"/>
            <circle cx="400" cy="95" r="210" fill="#eab308" opacity="0.12"/>
            <rect x="90" y="325" width="620" height="175" rx="16" fill="#3a2314" stroke="#eab308" stroke-opacity="0.35"/>
            <rect x="275" y="110" width="250" height="165" rx="10" fill="#26170e" stroke="#eab308" stroke-width="2.5"/>
            <polygon points="400,138 422,182 470,188 434,220 444,266 400,242 356,266 366,220 330,188 378,182" fill="#eab308" opacity="0.85"/>
        </svg>`
    },
    shop: {
        label: 'Bengkel Pemeliharaan Teknis',
        accent: '#fb923c',
        bg: 'radial-gradient(circle at 25% 75%, #431e0d 0%, #1a1512 72%, #0a0908 100%)',
        panel: 'linear-gradient(155deg, #2b1d16 0%, #12100f 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <rect width="800" height="500" fill="#161311"/>
            <rect x="85" y="90" width="630" height="225" rx="12" fill="#231f1c" stroke="#fb923c" stroke-opacity="0.4"/>
            <rect x="130" y="135" width="140" height="135" rx="6" fill="#332d28"/>
            <rect x="310" y="135" width="140" height="135" rx="6" fill="#332d28"/>
            <circle cx="575" cy="202" r="56" fill="none" stroke="#fb923c" stroke-width="10" stroke-dasharray="22 14"/>
            <rect x="70" y="350" width="660" height="42" rx="6" fill="#3f3a36"/>
        </svg>`
    },
    finance: {
        label: 'Loket Bagian Keuangan',
        accent: '#34d399',
        bg: 'radial-gradient(circle at 75% 20%, #0d3b2e 0%, #091d17 70%, #050d0b 100%)',
        panel: 'linear-gradient(155deg, #102e25 0%, #071410 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <rect width="800" height="500" fill="#091a15"/>
            <rect x="120" y="90" width="560" height="250" rx="16" fill="#112b23" stroke="#34d399" stroke-opacity="0.4"/>
            <rect x="190" y="155" width="420" height="110" rx="10" fill="#081713"/>
            <rect x="230" y="185" width="130" height="18" rx="4" fill="#34d399" opacity="0.8"/>
            <rect x="230" y="216" width="260" height="14" rx="4" fill="#a7f3d0" opacity="0.45"/>
        </svg>`
    },
    qr: {
        label: 'Gudang Aset & Stasiun QR',
        accent: '#60a5fa',
        bg: 'radial-gradient(circle at 50% 30%, #172554 0%, #0d1424 72%, #060911 100%)',
        panel: 'linear-gradient(155deg, #162238 0%, #0a101b 100%)',
        svg: `<svg viewBox="0 0 800 500" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <rect width="800" height="500" fill="#0d1320"/>
            <rect x="150" y="110" width="220" height="220" rx="18" fill="#162238" stroke="#60a5fa" stroke-width="2.5"/>
            <rect x="185" y="145" width="60" height="60" rx="8" fill="#f8fafc"/>
            <rect x="275" y="145" width="60" height="60" rx="8" fill="#f8fafc"/>
            <rect x="185" y="235" width="60" height="60" rx="8" fill="#f8fafc"/>
            <rect x="275" y="235" width="60" height="60" rx="8" fill="#60a5fa"/>
            <rect x="440" y="150" width="210" height="160" rx="12" fill="#1e293b"/>
        </svg>`
    }
};

const SCENES = {
    borrowing: [
        { step: 'TAHAP 01 / 06', title: '1. Pengajuan Peminjaman Alat / Ruang', desc: 'Mahasiswa/Dosen/Staff memilih aset atau ruang yang tersedia dan mengisi jadwal pinjam-kembali.', status: 'Menunggu Unit / Sarpras', output: 'Nomor BRW-... & Draft Form', actor: 'Peminjam (Mahasiswa / Dosen / Staff)', roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab'], url: @json(route('borrowings.create')), cta: 'Ajukan Peminjaman', room: 'desk' },
        { step: 'TAHAP 02 / 06', title: '2. Verifikasi & Persetujuan Unit Pemilik', desc: 'Kalab atau Aslab memeriksa bentrok jadwal di lab lalu menyetujui langsung.', status: 'Disetujui / Ditolak', output: 'Formulir Tervalidasi', actor: 'Kalab / Aslab Unit Pemilik', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'], url: @json(route('borrowings.index')), cta: 'Kelola Persetujuan', room: 'lab' },
        { step: 'TAHAP 03 / 06', title: '3. Serah Terima Fisik & Penerbitan BAST', desc: 'Inspeksi kondisi awal tiap item sebelum unit diserahkan kepada peminjam.', status: 'Dipinjam (stok terkunci)', output: 'BAST PDF', actor: 'Aslab / Kalab & Peminjam', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: @json(route('borrowings.index')), cta: 'Proses Serah Terima', room: 'lab' },
        { step: 'TAHAP 04 / 06', title: '4. Masa Penggunaan & Pemantauan', desc: 'Pemantauan jatuh tempo dan notifikasi keterlambatan aset.', status: 'Dipinjam / Terlambat', output: 'Log Aktivitas', actor: 'Peminjam & Sistem', roles: ['Admin', 'Mahasiswa', 'Dosen', 'Staff', 'Kalab', 'Aslab'], url: @json(route('borrowings.index')), cta: 'Pantau Peminjaman', room: 'desk' },
        { step: 'TAHAP 05 / 06', title: '5. Pengembalian & Inspeksi Akhir', desc: 'Kelengkapan dan kondisi fisik akhir dicek untuk menerbitkan BA Pengembalian.', status: 'Selesai / Tindak Lanjut', output: 'BA Pengembalian PDF', actor: 'Aslab / Kalab Unit Pemilik', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: @json(route('borrowings.index')), cta: 'Terima Pengembalian', room: 'lab' },
        { step: 'TAHAP 06 / 06', title: '6. Arsip Digital & Eskalasi Kerusakan', desc: 'Paket dokumen tersimpan; kerusakan saat kembali dieskalasi ke Pemeliharaan.', status: 'Selesai & Terarsip', output: 'Paket 3 Dokumen PDF', actor: 'Sarpras & Arsip Unit', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras', 'Rektor'], url: @json(route('borrowings.index')), cta: 'Lihat Arsip', room: 'qr' }
    ],
    maintenance: [
        { step: 'TAHAP 01 / 05', title: '1. Pelaporan Kerusakan / Emergensi', desc: 'Pencatatan tiket Reguler atau Emergensi beserta kronologi dan bukti.', status: 'Menunggu Verifikasi', output: 'Tiket MNT-... & Lampiran', actor: 'Unit Pemilik / Pelapor', roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'], url: @json(route('maintenances.index')), cta: 'Buat Tiket', room: 'lab' },
        { step: 'TAHAP 02 / 05', title: '2. Konfirmasi Lapangan & Sarpras', desc: 'Pengamanan area dan penguncian status aset ke Maintenance.', status: 'Respons Diaktifkan', output: 'Audit Trail', actor: 'Kalab / Aslab & Sarpras', roles: ['Admin', 'Kalab', 'Aslab', 'Sarpras'], url: @json(route('maintenances.index')), cta: 'Verifikasi Tiket', room: 'qr' },
        { step: 'TAHAP 03 / 05', title: '3. Penanganan Teknis & Biaya', desc: 'Diagnosa, penggantian komponen, dan pencatatan invoice di bengkel.', status: 'Dalam Penanganan', output: 'Rekap Biaya & Invoice', actor: 'Tim Pemeliharaan / Teknisi', roles: ['Admin', 'Tim Pemeliharaan', 'Sarpras'], url: @json(route('maintenances.index')), cta: 'Update Penanganan', room: 'shop' },
        { step: 'TAHAP 04 / 05', title: '4. Review & Keputusan Ketua STTI', desc: 'Laporan insiden darurat ditinjau langsung oleh pimpinan institusi.', status: 'Disetujui', output: 'Laporan Insiden Resmi', actor: 'Ketua STTI (Rektor)', roles: ['Admin', 'Rektor'], url: @json(route('maintenances.index')), cta: 'Tinjau Keputusan', room: 'office' },
        { step: 'TAHAP 05 / 05', title: '5. Penutupan & Sinkronisasi Aset', desc: 'BA Pemeliharaan terbit dan kondisi aset di Master Data diperbarui.', status: 'Selesai', output: 'BA Pemeliharaan PDF', actor: 'Sarpras / Teknisi', roles: ['Admin', 'Sarpras', 'Tim Pemeliharaan'], url: @json(route('maintenances.index')), cta: 'Lihat Berita Acara', room: 'qr' }
    ],
    requests: [
        { step: 'TAHAP 01 / 05', title: '1. Penyusunan Usulan Pengadaan', desc: 'Spesifikasi teknis, kuantitas, dan estimasi RAB.', status: 'Pending', output: 'Nomor REQ-... & RAB', actor: 'Unit Pengaju', roles: ['Admin', 'Kalab', 'Aslab', 'Dosen', 'Staff'], url: @json(route('requests.index')), cta: 'Ajukan Pengadaan', room: 'desk' },
        { step: 'TAHAP 02 / 05', title: '2. Verifikasi Teknis Sarpras', desc: 'Pemeriksaan kesesuaian spesifikasi dan ketersediaan stok.', status: 'Diverifikasi', output: 'Catatan Verifikasi Teknis', actor: 'Bagian Sarpras', roles: ['Admin', 'Sarpras'], url: @json(route('requests.index')), cta: 'Verifikasi Usulan', room: 'lab' },
        { step: 'TAHAP 03 / 05', title: '3. Pengesahan Ketua STTI', desc: 'Peninjauan urgensi dan pengesahan anggaran pengadaan.', status: 'Disetujui', output: 'Lembar Persetujuan', actor: 'Ketua STTI (Rektor)', roles: ['Admin', 'Rektor'], url: @json(route('requests.index')), cta: 'Proses Persetujuan', room: 'office' },
        { step: 'TAHAP 04 / 05', title: '4. Pencairan Dana Keuangan', desc: 'Verifikasi pagu anggaran dan pencairan dana pengadaan.', status: 'Dana Cair', output: 'Bukti Pencairan', actor: 'Bagian Keuangan', roles: ['Admin', 'Keuangan'], url: @json(route('requests.index')), cta: 'Proses Keuangan', room: 'finance' },
        { step: 'TAHAP 05 / 05', title: '5. Penerimaan, Registrasi & QR', desc: 'Barang masuk ke Master Data Aset dan dicetak label QR Code.', status: 'Selesai', output: 'Unit Aset & Label QR', actor: 'Sarpras & Unit Pemilik', roles: ['Admin', 'Sarpras', 'Kalab', 'Aslab'], url: @json(route('assets-inv.index')), cta: 'Buka Master Data Aset', room: 'qr' }
    ]
};

const scenesEl = document.getElementById('sgScenes');
const railEl = document.getElementById('sgRail');
const cardEl = document.getElementById('sgCard');
const toggleBtn = document.getElementById('sgToggle');
if (toggleBtn && cardEl) {
    toggleBtn.addEventListener('click', () => {
        cardEl.classList.toggle('is-expanded');
        toggleBtn.textContent = cardEl.classList.contains('is-expanded') ? 'Tutup' : 'Detail';
    });
}

let mode = 'borrowing';
let targetP = 0;
let smoothP = 0;
let px = 0, py = 0;
let activeIdx = -1;

function svgUri(svg) {
    return `url("data:image/svg+xml,${encodeURIComponent(svg)}")`;
}

function renderScenes() {
    const items = SCENES[mode];
    scenesEl.innerHTML = '';
    railEl.innerHTML = '';

    items.forEach((item, i) => {
        const art = ROOM_ART[item.room] || ROOM_ART.desk;
        const isMine = item.roles.includes(CURRENT_ROLE);

        const el = document.createElement('div');
        el.className = 'sg-scene';
        el.style.setProperty('--sg-bg', art.bg);
        el.style.setProperty('--sg-panel', art.panel);
        el.style.setProperty('--sg-accent', art.accent);
        el.innerHTML = `
            <div class="sg-layer sg-layer-back" style="background-image:${svgUri(art.svg)};filter:blur(3px) brightness(0.65);"></div>
            <div class="sg-layer sg-layer-mid">
                <div class="sg-portal-frame">${art.svg}</div>
            </div>
            <div class="sg-layer sg-layer-front" style="background:radial-gradient(circle at 50% 50%, transparent 55%, ${art.accent}22 100%);"></div>
        `;
        scenesEl.appendChild(el);

        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'sg-dot' + (isMine ? ' is-mine' : '');
        dot.style.setProperty('--sg-accent', art.accent);
        dot.textContent = String(i + 1).padStart(2, '0');
        dot.title = item.title;
        dot.addEventListener('click', () => {
            const track = document.getElementById('sgTrack');
            const maxScroll = Math.max(1, track.offsetHeight - window.innerHeight);
            window.scrollTo({ top: track.offsetTop + (i / Math.max(1, items.length - 1)) * maxScroll, behavior: 'smooth' });
        });
        railEl.appendChild(dot);
    });
}

function syncCard(idx) {
    if (idx === activeIdx) return;
    activeIdx = idx;
    const item = SCENES[mode][idx];
    const art = ROOM_ART[item.room] || ROOM_ART.desk;
    const isMine = item.roles.includes(CURRENT_ROLE);

    cardEl.classList.toggle('is-mine', isMine);
    cardEl.style.setProperty('--sg-accent', art.accent);
    document.getElementById('sgBadge').style.display = isMine ? 'inline-block' : 'none';
    document.getElementById('sgStep').textContent = item.step;
    document.getElementById('sgLoc').textContent = 'Lokasi: ' + art.label;
    document.getElementById('sgTitle').textContent = item.title;
    document.getElementById('sgDesc').textContent = item.desc;
    document.getElementById('sgStatus').textContent = item.status;
    document.getElementById('sgOutput').textContent = item.output;
    document.getElementById('sgActor').textContent = 'Aktor: ' + item.actor;

    const cta = document.getElementById('sgCta');
    cta.href = item.url;
    cta.textContent = `${item.cta} \u2192`;

    document.querySelectorAll('.sg-dot').forEach((d, i) => d.classList.toggle('is-active', i === idx));
}

function readScroll() {
    const track = document.getElementById('sgTrack');
    const rect = track.getBoundingClientRect();
    const maxScroll = Math.max(1, rect.height - window.innerHeight);
    targetP = Math.min(1, Math.max(0, -rect.top / maxScroll));
}

window.addEventListener('scroll', readScroll, { passive: true });
document.getElementById('sgStage').addEventListener('pointermove', e => {
    const r = e.currentTarget.getBoundingClientRect();
    px = ((e.clientX - r.left) / Math.max(1, r.width) - 0.5) * 2;
    py = ((e.clientY - r.top) / Math.max(1, r.height) - 0.5) * 2;
});

document.querySelectorAll('[data-sg-mode]').forEach(btn => {
    btn.addEventListener('click', () => {
        mode = btn.dataset.sgMode;
        document.querySelectorAll('[data-sg-mode]').forEach(b => b.classList.toggle('is-active', b === btn));
        activeIdx = -1;
        renderScenes();
        readScroll();
        smoothP = targetP;
    });
});

function tick() {
    smoothP += (targetP - smoothP) * 0.1;
    const items = SCENES[mode];
    const n = items.length;
    const scaled = smoothP * Math.max(1, n - 1);
    const base = Math.min(n - 1, Math.floor(scaled));
    const frac = scaled - base;

    const sceneEls = scenesEl.children;
    for (let i = 0; i < sceneEls.length; i++) {
        const el = sceneEls[i];
        if (i === base) {
            el.style.opacity = String(1 - frac * 0.55);
            el.style.zIndex = '2';
            el.style.setProperty('--zoom', String(frac));
        } else if (i === base + 1) {
            el.style.opacity = String(Math.min(1, frac * 1.35));
            el.style.zIndex = '3';
            el.style.setProperty('--zoom', String((frac - 1) * 0.5));
        } else {
            el.style.opacity = '0';
            el.style.zIndex = '1';
            el.style.setProperty('--zoom', '0');
        }
        el.style.setProperty('--px', px.toFixed(3));
        el.style.setProperty('--py', py.toFixed(3));
    }

    syncCard(Math.min(n - 1, Math.round(scaled)));
    requestAnimationFrame(tick);
}

renderScenes();
readScroll();
tick();
</script>
@endpush