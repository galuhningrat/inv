@extends('layouts.app')

@section('title', 'Diagram & Panduan Alur Sistem')
@section('page-title', 'Diagram & Panduan Alur')

@push('styles')
<style>
    .gf-wrap {
        max-width: 1140px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .gf-hero {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 1.5rem 1.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.2);
    }
    .gf-hero h2 {
        margin: 0 0 0.35rem;
        font-size: 1.35rem;
        font-weight: 800;
    }
    .gf-hero p {
        margin: 0;
        font-size: 0.88rem;
        opacity: 0.92;
        max-width: 680px;
        line-height: 1.5;
    }
    .gf-role-badge {
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.32);
        backdrop-filter: blur(6px);
        padding: 0.65rem 1rem;
        border-radius: 12px;
        font-size: 0.82rem;
        line-height: 1.35;
    }

    .gf-tabs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.55rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 0.5rem;
    }
    body.dark-mode .gf-tabs {
        background: #1e293b;
        border-color: #334155;
    }
    .gf-tab-btn {
        min-height: 44px;
        padding: 0.55rem 0.85rem;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: var(--text-secondary);
        font-family: inherit;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .gf-tab-btn:hover {
        background: var(--light-bg, #f1f5f9);
        color: var(--text-primary);
    }
    body.dark-mode .gf-tab-btn:hover {
        background: #0f172a;
    }
    .gf-tab-btn.is-active {
        background: var(--primary-color, #2563eb);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .gf-panel {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 16px;
        padding: 1.4rem;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    body.dark-mode .gf-panel {
        background: #1e293b;
        border-color: #334155;
    }
    .gf-track-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin: 0 0 0.95rem;
        padding-bottom: 0.55rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .gf-track-title {
        border-bottom-color: #334155;
    }
    .gf-track-title h3 {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .gf-track-tag {
        font-size: 0.73rem;
        font-weight: 700;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        background: rgba(37, 99, 235, 0.1);
        color: var(--primary-color, #2563eb);
    }

    .gf-flow-row {
        display: flex;
        align-items: stretch;
        gap: 0.5rem;
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }
    .gf-node {
        flex: 1 1 190px;
        min-width: 185px;
        background: var(--light-bg, #f8fafc);
        border: 1.5px solid var(--border-color, #cbd5e1);
        border-radius: 12px;
        padding: 0.9rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 0.5rem;
        position: relative;
    }
    body.dark-mode .gf-node {
        background: #0f172a;
        border-color: #334155;
    }
    .gf-node.is-my-role {
        border-color: #16a34a;
        background: rgba(22, 163, 74, 0.06);
        box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.15);
    }
    .gf-step-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--primary-color, #2563eb);
        color: #ffffff;
        font-size: 0.74rem;
        font-weight: 800;
    }
    .gf-node.is-my-role .gf-step-num {
        background: #16a34a;
    }
    .gf-node-title {
        font-size: 0.88rem;
        font-weight: 800;
        color: var(--text-primary);
        margin: 0.35rem 0 0.2rem;
    }
    .gf-node-desc {
        font-size: 0.78rem;
        color: var(--text-secondary);
        line-height: 1.45;
        margin: 0;
    }
    .gf-actor-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.24rem 0.55rem;
        border-radius: 6px;
        font-size: 0.71rem;
        font-weight: 700;
        background: rgba(100, 116, 139, 0.12);
        color: var(--text-primary);
        width: fit-content;
    }
    .gf-node.is-my-role .gf-actor-chip {
        background: rgba(22, 163, 74, 0.16);
        color: #15803d;
    }
    body.dark-mode .gf-node.is-my-role .gf-actor-chip {
        color: #86efac;
    }
    .gf-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color, #2563eb);
        font-weight: 800;
        font-size: 1.15rem;
        flex-shrink: 0;
        padding: 0 0.1rem;
    }
    .gf-rbac-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
    }
    .gf-rbac-card {
        background: var(--light-bg, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 12px;
        padding: 1rem;
    }
    body.dark-mode .gf-rbac-card {
        background: #0f172a;
        border-color: #334155;
    }
    .gf-rbac-card.is-current {
        border: 2px solid #16a34a;
    }
    @media (max-width: 768px) {
        .gf-tabs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .gf-flow-row {
            flex-direction: column;
            overflow-x: visible;
        }
        .gf-node {
            min-width: 0;
            flex: 1 1 auto;
        }
        .gf-arrow {
            transform: rotate(90deg);
            padding: 0.15rem 0;
        }
        .gf-rbac-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $role = auth()->user()->level;
    $hasRole = fn (array $roles) => in_array($role, array_merge(['Admin'], $roles), true);
@endphp

<div class="gf-wrap">
    <div class="gf-hero">
        <div>
            <h2>Diagram &amp; Panduan Alur Operasional SINADAS</h2>
            <p>Visualisasi tahapan proses bisnis dari awal hingga selesai. Kotak dengan bingkai hijau menandakan tahapan yang menjadi kewenangan langsung peran Anda saat ini.</p>
        </div>
        <div class="gf-role-badge">
            <div>Peran Anda: <strong>{{ $role }}</strong></div>
            <small>Tahapan wewenang Anda disorot hijau</small>
        </div>
    </div>

    <div class="gf-tabs" role="tablist">
        <button type="button" class="gf-tab-btn is-active" data-gf-tab="borrowing">1. Peminjaman</button>
        <button type="button" class="gf-tab-btn" data-gf-tab="maintenance">2. Pemeliharaan</button>
        <button type="button" class="gf-tab-btn" data-gf-tab="requests">3. Pengajuan Baru</button>
        <button type="button" class="gf-tab-btn" data-gf-tab="rbac">4. Peran Tiap Role</button>
    </div>

    {{-- TAB 1: ALUR PEMINJAMAN --}}
    <div class="gf-panel" data-gf-panel="borrowing">
        <div>
            <div class="gf-track-title">
                <h3>Jalur A: Peminjaman Aset &amp; Ruangan Laboratorium</h3>
                <span class="gf-track-tag">Langsung Peminjam &harr; Kalab / Aslab Lab</span>
            </div>
            <div class="gf-flow-row">
                <div class="gf-node {{ $hasRole(['Mahasiswa', 'Dosen', 'Staff', 'Kalab', 'Aslab']) ? 'is-my-role' : '' }}">
                    <div><span class="gf-step-num">1</span><div class="gf-node-title">Ajukan Peminjaman</div><p class="gf-node-desc">Peminjam memilih alat atau ruang lab, mengisi jadwal &amp; keperluan. Status: Menunggu Persetujuan Kalab/Aslab.</p></div>
                    <span class="gf-actor-chip">Peminjam (Mhs / Dosen / Staff)</span>
                </div>
                <div class="gf-arrow">&rarr;</div>
                <div class="gf-node {{ $hasRole(['Kalab', 'Aslab']) ? 'is-my-role' : '' }}">
                    <div><span class="gf-step-num">2</span><div class="gf-node-title">Persetujuan Unit Lab</div><p class="gf-node-desc">Kalab atau Aslab lab pemilik menyetujui langsung tanpa perlu ke Sarpras/Ketua. Status menjadi Disetujui.</p></div>
                    <span class="gf-actor-chip">Kalab / Aslab Unit Pemilik</span>
                </div>
                <div class="gf-arrow">&rarr;</div>
                <div class="gf-node {{ $hasRole(['Kalab', 'Aslab']) ? 'is-my-role' : '' }}">
                    <div><span class="gf-step-num">3</span><div class="gf-node-title">Serah Terima Fisik</div><p class="gf-node-desc">Aslab/Kalab mencatat kondisi awal tiap item &amp; mencetak BA Serah Terima (BAST). Status: Dipinjam.</p></div>
                    <span class="gf-actor-chip">Aslab / Kalab &amp; Peminjam</span>
                </div>
                <div class="gf-arrow">&rarr;</div>
                <div class="gf-node {{ $hasRole(['Kalab', 'Aslab']) ? 'is-my-role' : '' }}">
                    <div><span class="gf-step-num">4</span><div class="gf-node-title">Pengembalian &amp; Cek</div><p class="gf-node-desc">Petugas memeriksa kondisi akhir, menerbitkan BA Pengembalian, dan aset otomatis kembali Tersedia.</p></div>
                    <span class="gf-actor-chip">Aslab / Kalab Unit Pemilik</span>
                </div>
            </div>
        </div>

        <div>
            <div class="gf-track-title">
                <h3>Jalur B: Peminjaman Fasilitas Umum / Non-Laboratorium</h3>
                <span class="gf-track-tag">Melalui Verifikasi Sarpras</span>
            </div>
            <div class="gf-flow-row">
                <div class="gf-node {{ $hasRole(['Mahasiswa', 'Dosen', 'Staff']) ? 'is-my-role' : '' }}">
                    <div><span class="gf-step-num">1</span><div class="gf-node-title">Pengajuan Fasilitas</div><p class="gf-node-desc">Permohonan masuk ke antrean Menunggu Pemeriksaan Sarpras.</p></div>
                    <span class="gf-actor-chip">Peminjam</span>
                </div>
                <div class="gf-arrow">&rarr;</div>
                <div class="gf-node {{ $hasRole(['Sarpras']) ? 'is-my-role' : '' }}">
                    <div><span class="gf-step-num">2</span><div class="gf-node-title">Pemeriksaan Sarpras</div><p class="gf-node-desc">Sarpras memeriksa kelayakan &amp; ketersediaan jadwal sebelum meneruskan persetujuan.</p></div>
                    <span class="gf-actor-chip">Sarpras</span>
                </div>
                <div class="gf-arrow">&rarr;</div>
                <div class="gf-node {{ $hasRole(['Rektor']) ? 'is-my-role' : '' }}">
                    <div><span class="gf-step-num">3</span><div class="gf-node-title">Pengesahan Pimpinan</div><p class="gf-node-desc">Ketua STTI mengesahkan peminjaman lintas fasilitas kampus hingga berstatus Disetujui.</p></div>
                    <span class="gf-actor-chip">Ketua STTI (Rektor)</span>
                </div>
                <div class="gf-arrow">&rarr;</div>
                <div class="gf-node {{ $hasRole(['Sarpras']) ? 'is-my-role' : '' }}">
                    <div><span class="gf-step-num">4</span><div class="gf-node-title">Serah Terima &amp; Kembali</div><p class="gf-node-desc">Sarpras mengeksekusi serah terima fisik dan mencatat pengembalian hingga Selesai.</p></div>
                    <span class="gf-actor-chip">Sarpras</span>
                </div>
            </div>
        </div>
    </div>

    {{-- TAB 2: ALUR PEMELIHARAAN & EMERGENSI --}}
    <div class="gf-panel" data-gf-panel="maintenance" style="display:none;">
        <div class="gf-track-title">
            <h3>Alur Pemeliharaan Reguler &amp; Insiden Emergensi</h3>
            <span class="gf-track-tag">Termasuk Pencatatan Rincian Biaya &amp; Audit</span>
        </div>
        <div class="gf-flow-row">
            <div class="gf-node {{ $hasRole(['Kalab', 'Aslab', 'Dosen', 'Staff']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">1</span><div class="gf-node-title">Laporan Kerusakan</div><p class="gf-node-desc">Pelapor membuat tiket Reguler atau Emergensi beserta kronologi &amp; foto bukti.</p></div>
                <span class="gf-actor-chip">Unit / Pelapor</span>
            </div>
            <div class="gf-arrow">&rarr;</div>
            <div class="gf-node {{ $hasRole(['Kalab', 'Aslab', 'Sarpras']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">2</span><div class="gf-node-title">Verifikasi &amp; Aktivasi</div><p class="gf-node-desc">Unit mengonfirmasi lapangan &amp; Sarpras memverifikasi/mengaktifkan respons darurat.</p></div>
                <span class="gf-actor-chip">Unit Pemilik &amp; Sarpras</span>
            </div>
            <div class="gf-arrow">&rarr;</div>
            <div class="gf-node {{ $hasRole(['Tim Pemeliharaan', 'Sarpras']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">3</span><div class="gf-node-title">Perbaikan &amp; Rincian Biaya</div><p class="gf-node-desc">Teknisi/vendor melakukan perbaikan dan menginput Rincian Biaya Jasa/Komponen serta invoice.</p></div>
                <span class="gf-actor-chip">Tim Pemeliharaan / Sarpras</span>
            </div>
            <div class="gf-arrow">&rarr;</div>
            <div class="gf-node {{ $hasRole(['Rektor', 'Sarpras']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">4</span><div class="gf-node-title">Review &amp; Berita Acara</div><p class="gf-node-desc">Untuk Emergensi ditinjau Ketua STTI; tiket ditutup Selesai &amp; status aset otomatis diperbarui.</p></div>
                <span class="gf-actor-chip">Ketua STTI / Sarpras</span>
            </div>
        </div>
    </div>

    {{-- TAB 3: ALUR PENGAJUAN ASET & JASA --}}
    <div class="gf-panel" data-gf-panel="requests" style="display:none;">
        <div class="gf-track-title">
            <h3>Alur Pengajuan Pengadaan Aset &amp; Jasa Baru</h3>
            <span class="gf-track-tag">End-to-End sampai Registrasi QR Code</span>
        </div>
        <div class="gf-flow-row">
            <div class="gf-node {{ $hasRole(['Kalab', 'Aslab', 'Dosen', 'Staff']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">1</span><div class="gf-node-title">Usulan Pengadaan</div><p class="gf-node-desc">Unit mengajukan daftar kebutuhan aset atau jasa beserta RAB estimasi &amp; spesifikasi.</p></div>
                <span class="gf-actor-chip">Unit / Pengaju</span>
            </div>
            <div class="gf-arrow">&rarr;</div>
            <div class="gf-node {{ $hasRole(['Sarpras']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">2</span><div class="gf-node-title">Verifikasi Kelengkapan</div><p class="gf-node-desc">Sarpras memverifikasi kesesuaian spesifikasi &amp; kebutuhan sebelum diajukan ke pimpinan.</p></div>
                <span class="gf-actor-chip">Sarpras</span>
            </div>
            <div class="gf-arrow">&rarr;</div>
            <div class="gf-node {{ $hasRole(['Rektor']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">3</span><div class="gf-node-title">Persetujuan Ketua STTI</div><p class="gf-node-desc">Ketua STTI meninjau urgensi dan menyetujui anggaran pengadaan.</p></div>
                <span class="gf-actor-chip">Ketua STTI (Rektor)</span>
            </div>
            <div class="gf-arrow">&rarr;</div>
            <div class="gf-node {{ $hasRole(['Keuangan']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">4</span><div class="gf-node-title">Pencairan Dana</div><p class="gf-node-desc">Bagian Keuangan memproses pencairan dana hingga berstatus Dana Cair.</p></div>
                <span class="gf-actor-chip">Keuangan</span>
            </div>
            <div class="gf-arrow">&rarr;</div>
            <div class="gf-node {{ $hasRole(['Sarpras', 'Kalab', 'Aslab']) ? 'is-my-role' : '' }}">
                <div><span class="gf-step-num">5</span><div class="gf-node-title">Inventarisasi &amp; QR</div><p class="gf-node-desc">Barang diterima, didaftarkan ke Master Data Aset, dan otomatis mendapat QR Code.</p></div>
                <span class="gf-actor-chip">Sarpras / Unit</span>
            </div>
        </div>
    </div>

    {{-- TAB 4: MATRIKS PERAN TIAP ROLE --}}
    <div class="gf-panel" data-gf-panel="rbac" style="display:none;">
        <div class="gf-track-title">
            <h3>Ringkasan Wewenang &amp; Tanggung Jawab Tiap Role</h3>
            <span class="gf-track-tag">Role-Based Access Control (RBAC)</span>
        </div>
        <div class="gf-rbac-grid">
            @foreach([
                ['Kalab', 'Kepala Laboratorium', 'Menyetujui peminjaman alat/ruang lab unitnya, memverifikasi laporan kerusakan lab, dan memantau inventaris unit.'],
                ['Aslab', 'Asisten Laboratorium', 'Menyetujui peminjaman lab, mengeksekusi serah terima fisik (BAST) & pengembalian, serta melapor kerusakan unit.'],
                ['Sarpras', 'Sarana & Prasarana', 'Memverifikasi pengajuan pengadaan, mengelola peminjaman fasilitas umum, dan mengaktifkan respons pemeliharaan.'],
                ['Rektor', 'Ketua STTI', 'Memberikan persetujuan akhir pengajuan pengadaan, peminjaman lintas fasilitas kampus, & review insiden emergensi.'],
                ['Keuangan', 'Bagian Keuangan', 'Memverifikasi anggaran dan memproses pencairan dana untuk usulan pengadaan yang telah disetujui Ketua STTI.'],
                ['Tim Pemeliharaan', 'Teknisi / Pemeliharaan', 'Menangani perbaikan aset, mencatat tindakan teknis, dan menginput rincian biaya suku cadang maupun jasa.'],
            ] as [$rCode, $rTitle, $rDesc])
                <div class="gf-rbac-card {{ $role === $rCode ? 'is-current' : '' }}">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:0.4rem;margin-bottom:0.35rem;">
                        <strong>{{ $rTitle }}</strong>
                        @if($role === $rCode)
                            <span class="status-badge available">Role Anda</span>
                        @endif
                    </div>
                    <p style="margin:0;font-size:0.82rem;color:var(--text-secondary);line-height:1.5;">{{ $rDesc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-gf-tab]').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = btn.dataset.gfTab;
        document.querySelectorAll('[data-gf-tab]').forEach(b => b.classList.toggle('is-active', b === btn));
        document.querySelectorAll('[data-gf-panel]').forEach(p => {
            p.style.display = (p.dataset.gfPanel === target) ? 'flex' : 'none';
        });
    });
});
</script>
@endpush