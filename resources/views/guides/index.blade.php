@extends('layouts.app')

@section('title', 'Peta Alur Operasional SINADAS')
@section('page-title', 'Peta Alur Operasional')

@push('styles')
<style>
    .tk-page {
        max-width: 1180px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }
    .tk-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.85rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 16px;
        padding: 1.15rem 1.4rem;
    }
    body.dark-mode .tk-header {
        background: #1e293b;
        border-color: #334155;
    }
    .tk-header h2 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .tk-header p {
        margin: 0.2rem 0 0;
        font-size: 0.83rem;
        color: var(--text-secondary);
    }
    .tk-role-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.9rem;
        border-radius: 999px;
        background: rgba(22, 163, 74, 0.12);
        border: 1px solid rgba(22, 163, 74, 0.3);
        color: #15803d;
        font-size: 0.8rem;
        font-weight: 700;
    }
    body.dark-mode .tk-role-pill {
        color: #86efac;
    }

    /* Scene Switcher */
    .tk-tabs {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.5rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 0.45rem;
    }
    body.dark-mode .tk-tabs {
        background: #1e293b;
        border-color: #334155;
    }
    .tk-tab {
        min-height: 44px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: var(--text-secondary);
        font-family: inherit;
        font-size: 0.86rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .tk-tab.is-active {
        background: #1e293b;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }
    body.dark-mode .tk-tab.is-active {
        background: #2563eb;
    }

    /* Illustrated Canvas Stage (Tuku-Inspired Warm Counter Scene) */
    .tk-stage {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        border: 2px solid #cbd5e1;
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 68%, #d97706 68.2%, #b45309 100%);
        padding: 1.85rem 1.25rem 1.35rem;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
    }
    body.dark-mode .tk-stage {
        border-color: #334155;
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 68%, #78350f 68.2%, #451a03 100%);
    }

    /* Hanging Signboards */
    .tk-stations {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 1.15rem;
        align-items: end;
        position: relative;
        z-index: 2;
    }
    .tk-station {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        transition: transform 0.18s ease;
        user-select: none;
    }
    .tk-station:hover {
        transform: translateY(-4px);
    }
    .tk-signboard {
        background: #1e293b;
        color: #f8fafc;
        border: 2px solid #0f172a;
        border-radius: 8px;
        padding: 0.42rem 0.85rem;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        text-align: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        position: relative;
        margin-bottom: 0.55rem;
    }
    .tk-station.is-mine .tk-signboard {
        background: #16a34a;
        border-color: #14532d;
        color: #ffffff;
    }
    .tk-signboard::before {
        content: "";
        position: absolute;
        top: -14px;
        left: 22%;
        right: 22%;
        height: 14px;
        border-left: 2px solid #64748b;
        border-right: 2px solid #64748b;
    }

    /* Illustrated Character + Desk Card */
    .tk-booth {
        width: 100%;
        background: rgba(255, 255, 255, 0.94);
        border: 2.5px solid #1e293b;
        border-radius: 16px;
        padding: 0.85rem 0.75rem 0.75rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        box-shadow: 0 8px 0 #1e293b;
        position: relative;
    }
    body.dark-mode .tk-booth {
        background: rgba(15, 23, 42, 0.94);
        border-color: #94a3b8;
        box-shadow: 0 8px 0 #020617;
    }
    .tk-station.is-mine .tk-booth {
        border-color: #16a34a;
        box-shadow: 0 8px 0 #15803d;
    }
    .tk-station.is-selected .tk-booth {
        outline: 3px solid #2563eb;
        outline-offset: 3px;
    }
    .tk-you-badge {
        position: absolute;
        top: -11px;
        right: 10px;
        background: #16a34a;
        color: #ffffff;
        font-size: 0.64rem;
        font-weight: 800;
        padding: 0.16rem 0.52rem;
        border-radius: 999px;
        letter-spacing: 0.03em;
    }
    .tk-illust {
        width: 128px;
        height: 112px;
        margin-bottom: 0.45rem;
    }
    .tk-role-label {
        font-size: 0.74rem;
        font-weight: 800;
        color: #2563eb;
        background: rgba(37, 99, 235, 0.1);
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
    }
    body.dark-mode .tk-role-label {
        color: #93c5fd;
    }
    .tk-status-tag {
        margin-top: 0.35rem;
        font-family: monospace;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--text-secondary);
    }

    /* Interactive Inspector Bar Below Counter */
    .tk-inspector {
        background: var(--card-bg, #ffffff);
        border: 1.5px solid var(--border-color, #cbd5e1);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.85rem;
    }
    body.dark-mode .tk-inspector {
        background: #1e293b;
        border-color: #334155;
    }
    .tk-inspector-info {
        min-width: 0;
        flex: 1;
    }
    .tk-inspector-info h4 {
        margin: 0 0 0.2rem;
        font-size: 0.98rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .tk-inspector-info p {
        margin: 0;
        font-size: 0.83rem;
        color: var(--text-secondary);
    }

    @media (max-width: 768px) {
        .tk-tabs {
            grid-template-columns: 1fr;
        }
        .tk-stage {
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 1.25rem 1rem 1rem;
        }
        body.dark-mode .tk-stage {
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
        }
        .tk-stations {
            grid-template-columns: 1fr;
            gap: 1.15rem;
        }
        .tk-inspector .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@section('content')
@php
    $role = auth()->user()->level;
    $isMine = fn (array $roles) => in_array($role, array_merge(['Admin'], $roles), true);
@endphp

<div class="tk-page">
    <div class="tk-header">
        <div>
            <h2>Peta Visual Alur SINADAS</h2>
            <p>Ketuk salah satu stasiun ilustrasi di bawah untuk melihat aksi cepat.</p>
        </div>
        <div class="tk-role-pill">
            <span>Role Anda: <strong>{{ $role }}</strong> (Stasiun Hijau)</span>
        </div>
    </div>

    <div class="tk-tabs" role="tablist">
        <button type="button" class="tk-tab is-active" data-tk-scene="borrowing">1. Alur Peminjaman Lab</button>
        <button type="button" class="tk-tab" data-tk-scene="maintenance">2. Alur Pemeliharaan</button>
        <button type="button" class="tk-tab" data-tk-scene="requests">3. Alur Pengajuan Baru</button>
    </div>

    {{-- ADEGAN 1: ALUR PEMINJAMAN --}}
    <div class="tk-stage" data-tk-panel="borrowing">
        <div class="tk-stations">
            {{-- Stasiun 1 --}}
            <div class="tk-station {{ $isMine(['Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab']) ? 'is-mine' : '' }} is-selected"
                 data-title="1. Ajukan Peminjaman Alat / Ruang"
                 data-desc="Pilih alat atau ruang lab yang tersedia, tentukan tanggal pinjam & kembali, lalu kirim permohonan."
                 data-url="{{ route('borrowings.create') }}"
                 data-cta="Buat Peminjaman Sekarang">
                <div class="tk-signboard">1. Ajukan Di Sini</div>
                <div class="tk-booth">
                    @if($isMine(['Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#fde68a" stroke="#1e293b" stroke-width="2.5"/>
                        <circle cx="70" cy="36" r="16" fill="#fed7aa" stroke="#1e293b" stroke-width="2.5"/>
                        <path d="M56 32 Q70 18 84 32" fill="#1e293b"/>
                        <circle cx="65" cy="36" r="1.8" fill="#1e293b"/><circle cx="75" cy="36" r="1.8" fill="#1e293b"/>
                        <path d="M66 42 Q70 46 74 42" stroke="#1e293b" stroke-width="2" stroke-linecap="round"/>
                        <path d="M44 76 C44 58, 96 58, 96 76" fill="#3b82f6" stroke="#1e293b" stroke-width="2.5"/>
                        <rect x="52" y="56" width="36" height="22" rx="3" fill="#ffffff" stroke="#1e293b" stroke-width="2"/>
                        <line x1="58" y1="63" x2="82" y2="63" stroke="#94a3b8" stroke-width="2" stroke-linecap="round"/>
                        <line x1="58" y1="69" x2="76" y2="69" stroke="#94a3b8" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span class="tk-role-label">Peminjam</span>
                    <div class="tk-status-tag">Menunggu Persetujuan Kalab/Aslab</div>
                </div>
            </div>

            {{-- Stasiun 2 --}}
            <div class="tk-station {{ $isMine(['Kalab', 'Aslab']) ? 'is-mine' : '' }}"
                 data-title="2. Persetujuan Kalab / Aslab"
                 data-desc="Kalab atau Aslab lab pemilik memeriksa ketersediaan jadwal & menekan Setujui."
                 data-url="{{ route('borrowings.index') }}"
                 data-cta="Buka Antrean Persetujuan">
                <div class="tk-signboard">2. Setujui Di Sini</div>
                <div class="tk-booth">
                    @if($isMine(['Kalab', 'Aslab']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#bbf7d0" stroke="#1e293b" stroke-width="2.5"/>
                        <circle cx="70" cy="36" r="16" fill="#fed7aa" stroke="#1e293b" stroke-width="2.5"/>
                        <path d="M55 34 Q70 16 85 34" fill="#334155"/>
                        <circle cx="65" cy="36" r="1.8" fill="#1e293b"/><circle cx="75" cy="36" r="1.8" fill="#1e293b"/>
                        <path d="M66 43 Q70 46 74 43" stroke="#1e293b" stroke-width="2" stroke-linecap="round"/>
                        <path d="M44 76 C44 58, 96 58, 96 76" fill="#16a34a" stroke="#1e293b" stroke-width="2.5"/>
                        <circle cx="102" cy="54" r="13" fill="#22c55e" stroke="#1e293b" stroke-width="2.2"/>
                        <path d="M96 54 L100 58 L108 50" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="tk-role-label">Kalab / Aslab Lab</span>
                    <div class="tk-status-tag">Status: Disetujui</div>
                </div>
            </div>

            {{-- Stasiun 3 --}}
            <div class="tk-station {{ $isMine(['Kalab', 'Aslab']) ? 'is-mine' : '' }}"
                 data-title="3. Serah Terima Fisik (BAST)"
                 data-desc="Catat kondisi awal alat, kunci status menjadi Dipinjam, dan cetak BA Serah Terima."
                 data-url="{{ route('borrowings.index') }}"
                 data-cta="Kelola Serah Terima">
                <div class="tk-signboard">3. Ambil Di Sini</div>
                <div class="tk-booth">
                    @if($isMine(['Kalab', 'Aslab']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#fed7aa" stroke="#1e293b" stroke-width="2.5"/>
                        <rect x="46" y="40" width="48" height="36" rx="5" fill="#93c5fd" stroke="#1e293b" stroke-width="2.5"/>
                        <line x1="46" y1="54" x2="94" y2="54" stroke="#1e293b" stroke-width="2"/>
                        <rect x="62" y="48" width="16" height="10" rx="2" fill="#ffffff" stroke="#1e293b" stroke-width="1.8"/>
                        <path d="M26 76 L46 62 M114 76 L94 62" stroke="#1e293b" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    <span class="tk-role-label">Aslab &amp; Peminjam</span>
                    <div class="tk-status-tag">Status: Dipinjam</div>
                </div>
            </div>

            {{-- Stasiun 4 --}}
            <div class="tk-station {{ $isMine(['Kalab', 'Aslab']) ? 'is-mine' : '' }}"
                 data-title="4. Pengembalian & Inspeksi"
                 data-desc="Periksa kelengkapan alat, cetak BA Pengembalian, dan stok otomatis kembali Tersedia."
                 data-url="{{ route('borrowings.index') }}"
                 data-cta="Cek Pengembalian">
                <div class="tk-signboard">4. Kembali Di Sini</div>
                <div class="tk-booth">
                    @if($isMine(['Kalab', 'Aslab']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#e2e8f0" stroke="#1e293b" stroke-width="2.5"/>
                        <circle cx="70" cy="48" r="22" fill="#dbeafe" stroke="#1e293b" stroke-width="2.5"/>
                        <path d="M60 48 A10 10 0 1 1 78 54" stroke="#2563eb" stroke-width="3" stroke-linecap="round"/>
                        <path d="M74 55 L79 54 L78 49" stroke="#2563eb" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="tk-role-label">Kalab / Aslab Lab</span>
                    <div class="tk-status-tag">Status: Selesai</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ADEGAN 2: ALUR PEMELIHARAAN --}}
    <div class="tk-stage" data-tk-panel="maintenance" style="display:none;">
        <div class="tk-stations">
            <div class="tk-station {{ $isMine(['Kalab', 'Aslab', 'Dosen', 'Staff', 'Karyawan']) ? 'is-mine' : '' }}"
                 data-title="1. Laporkan Kerusakan Aset"
                 data-desc="Pilih aset bermasalah, isi tipe Reguler atau Emergensi, kronologi, dan foto bukti."
                 data-url="{{ route('maintenances.index') }}"
                 data-cta="Buat Tiket Laporan">
                <div class="tk-signboard">1. Lapor Rusak</div>
                <div class="tk-booth">
                    @if($isMine(['Kalab', 'Aslab', 'Dosen', 'Staff', 'Karyawan']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#fecaca" stroke="#1e293b" stroke-width="2.5"/>
                        <path d="M70 22 L98 68 H42 Z" fill="#f59e0b" stroke="#1e293b" stroke-width="2.5" stroke-linejoin="round"/>
                        <line x1="70" y1="38" x2="70" y2="52" stroke="#1e293b" stroke-width="3.5" stroke-linecap="round"/>
                        <circle cx="70" cy="60" r="2.2" fill="#1e293b"/>
                    </svg>
                    <span class="tk-role-label">Unit / Pelapor</span>
                    <div class="tk-status-tag">Tiket Baru Dibuat</div>
                </div>
            </div>

            <div class="tk-station {{ $isMine(['Kalab', 'Aslab', 'Sarpras']) ? 'is-mine' : '' }}"
                 data-title="2. Verifikasi & Aktivasi Sarpras"
                 data-desc="Unit mengonfirmasi lapangan (Emergensi) dan Sarpras memverifikasi/mengaktifkan respons."
                 data-url="{{ route('maintenances.index') }}"
                 data-cta="Buka Verifikasi Tiket">
                <div class="tk-signboard">2. Verifikasi</div>
                <div class="tk-booth">
                    @if($isMine(['Kalab', 'Aslab', 'Sarpras']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#bfdbfe" stroke="#1e293b" stroke-width="2.5"/>
                        <rect x="48" y="24" width="44" height="52" rx="5" fill="#ffffff" stroke="#1e293b" stroke-width="2.5"/>
                        <path d="M58 46 L66 54 L82 38" stroke="#2563eb" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="tk-role-label">Unit &amp; Sarpras</span>
                    <div class="tk-status-tag">Respons Diaktifkan</div>
                </div>
            </div>

            <div class="tk-station {{ $isMine(['Tim Pemeliharaan', 'Sarpras']) ? 'is-mine' : '' }}"
                 data-title="3. Perbaikan & Input Rincian Biaya"
                 data-desc="Teknisi memperbaiki aset serta mencatat rincian biaya jasa/komponen dan bukti invoice."
                 data-url="{{ route('maintenances.index') }}"
                 data-cta="Catat Progres & Biaya">
                <div class="tk-signboard">3. Perbaikan &amp; Biaya</div>
                <div class="tk-booth">
                    @if($isMine(['Tim Pemeliharaan', 'Sarpras']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#fde68a" stroke="#1e293b" stroke-width="2.5"/>
                        <path d="M52 66 L82 36 A12 12 0 1 1 88 42 L58 72 Z" fill="#94a3b8" stroke="#1e293b" stroke-width="2.5" stroke-linejoin="round"/>
                        <rect x="34" y="32" width="28" height="34" rx="4" fill="#ffffff" stroke="#1e293b" stroke-width="2"/>
                        <line x1="40" y1="42" x2="56" y2="42" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    <span class="tk-role-label">Tim Pemeliharaan</span>
                    <div class="tk-status-tag">Dalam Penanganan</div>
                </div>
            </div>

            <div class="tk-station {{ $isMine(['Rektor', 'Sarpras']) ? 'is-mine' : '' }}"
                 data-title="4. Review & Berita Acara Selesai"
                 data-desc="Untuk Emergensi ditinjau Ketua STTI; tiket ditutup Selesai dan Berita Acara PDF siap cetak."
                 data-url="{{ route('maintenances.index') }}"
                 data-cta="Lihat Tiket Selesai">
                <div class="tk-signboard">4. Review &amp; Selesai</div>
                <div class="tk-booth">
                    @if($isMine(['Rektor', 'Sarpras']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#bbf7d0" stroke="#1e293b" stroke-width="2.5"/>
                        <circle cx="70" cy="48" r="22" fill="#22c55e" stroke="#1e293b" stroke-width="2.5"/>
                        <path d="M59 48 L67 56 L82 40" stroke="#ffffff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="tk-role-label">Ketua STTI / Sarpras</span>
                    <div class="tk-status-tag">Status: Selesai</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ADEGAN 3: ALUR PENGAJUAN BARU --}}
    <div class="tk-stage" data-tk-panel="requests" style="display:none;">
        <div class="tk-stations">
            <div class="tk-station {{ $isMine(['Kalab', 'Aslab', 'Dosen', 'Staff', 'Karyawan']) ? 'is-mine' : '' }}"
                 data-title="1. Usulkan Pengadaan Aset / Jasa"
                 data-desc="Unit membuat usulan pengadaan barang atau jasa lengkap dengan spesifikasi & estimasi biaya."
                 data-url="{{ route('requests.index') }}"
                 data-cta="Buka Pengajuan Baru">
                <div class="tk-signboard">1. Usulkan Di Sini</div>
                <div class="tk-booth">
                    @if($isMine(['Kalab', 'Aslab', 'Dosen', 'Staff', 'Karyawan']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#e0e7ff" stroke="#1e293b" stroke-width="2.5"/>
                        <rect x="48" y="24" width="44" height="52" rx="5" fill="#ffffff" stroke="#1e293b" stroke-width="2.5"/>
                        <line x1="56" y1="38" x2="84" y2="38" stroke="#64748b" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="56" y1="48" x2="84" y2="48" stroke="#64748b" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="56" y1="58" x2="74" y2="58" stroke="#2563eb" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    <span class="tk-role-label">Unit Pengaju</span>
                    <div class="tk-status-tag">Status: Pending</div>
                </div>
            </div>

            <div class="tk-station {{ $isMine(['Sarpras', 'Rektor']) ? 'is-mine' : '' }}"
                 data-title="2. Verifikasi & Persetujuan Pimpinan"
                 data-desc="Sarpras memverifikasi kelengkapan lalu Ketua STTI menyetujui anggaran pengadaan."
                 data-url="{{ route('requests.index') }}"
                 data-cta="Tinjau Usulan">
                <div class="tk-signboard">2. Setujui Usulan</div>
                <div class="tk-booth">
                    @if($isMine(['Sarpras', 'Rektor']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#dbeafe" stroke="#1e293b" stroke-width="2.5"/>
                        <circle cx="70" cy="44" r="20" fill="#fef08a" stroke="#1e293b" stroke-width="2.5"/>
                        <path d="M62 44 L68 50 L80 38" stroke="#1e293b" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="tk-role-label">Sarpras &amp; Ketua STTI</span>
                    <div class="tk-status-tag">Status: Disetujui</div>
                </div>
            </div>

            <div class="tk-station {{ $isMine(['Keuangan']) ? 'is-mine' : '' }}"
                 data-title="3. Verifikasi & Pencairan Dana"
                 data-desc="Bagian Keuangan memverifikasi dokumen anggaran dan mencairkan dana pembelian."
                 data-url="{{ route('requests.index') }}"
                 data-cta="Proses Pencairan">
                <div class="tk-signboard">3. Dana Cair</div>
                <div class="tk-booth">
                    @if($isMine(['Keuangan']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#bbf7d0" stroke="#1e293b" stroke-width="2.5"/>
                        <rect x="38" y="36" width="64" height="36" rx="6" fill="#22c55e" stroke="#1e293b" stroke-width="2.5"/>
                        <circle cx="70" cy="54" r="9" fill="#bbf7d0" stroke="#1e293b" stroke-width="2"/>
                    </svg>
                    <span class="tk-role-label">Keuangan</span>
                    <div class="tk-status-tag">Status: Dana Cair</div>
                </div>
            </div>

            <div class="tk-station {{ $isMine(['Sarpras', 'Kalab', 'Aslab']) ? 'is-mine' : '' }}"
                 data-title="4. Registrasi Aset & Stempel QR Code"
                 data-desc="Barang diterima, masuk ke Master Data Aset, dan otomatis mendapat label QR Code."
                 data-url="{{ route('assets-inv.index') }}"
                 data-cta="Buka Data Aset">
                <div class="tk-signboard">4. Stempel QR</div>
                <div class="tk-booth">
                    @if($isMine(['Sarpras', 'Kalab', 'Aslab']))<span class="tk-you-badge">POSISI ANDA</span>@endif
                    <svg class="tk-illust" viewBox="0 0 140 120" fill="none">
                        <rect x="18" y="76" width="104" height="34" rx="6" fill="#e2e8f0" stroke="#1e293b" stroke-width="2.5"/>
                        <rect x="44" y="26" width="52" height="50" rx="6" fill="#ffffff" stroke="#1e293b" stroke-width="2.5"/>
                        <rect x="52" y="34" width="14" height="14" fill="#1e293b"/>
                        <rect x="74" y="34" width="14" height="14" fill="#1e293b"/>
                        <rect x="52" y="54" width="14" height="14" fill="#1e293b"/>
                        <rect x="74" y="54" width="6" height="6" fill="#1e293b"/>
                        <rect x="82" y="62" width="6" height="6" fill="#1e293b"/>
                    </svg>
                    <span class="tk-role-label">Sarpras &amp; Unit</span>
                    <div class="tk-status-tag">Masuk Inventaris + QR</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Detail Singkat Saat Stasiun Diklik --}}
    <div class="tk-inspector">
        <div class="tk-inspector-info">
            <h4 id="tkInsTitle">1. Ajukan Peminjaman Alat / Ruang</h4>
            <p id="tkInsDesc">Pilih alat atau ruang lab yang tersedia, tentukan tanggal pinjam &amp; kembali, lalu kirim permohonan.</p>
        </div>
        <a id="tkInsBtn" href="{{ route('borrowings.create') }}" class="btn btn-primary">Buat Peminjaman Sekarang &rarr;</a>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const titleEl = document.getElementById('tkInsTitle');
    const descEl = document.getElementById('tkInsDesc');
    const btnEl = document.getElementById('tkInsBtn');

    function selectStation(station) {
        if (!station) return;
        document.querySelectorAll('.tk-station').forEach(s => s.classList.remove('is-selected'));
        station.classList.add('is-selected');
        if (titleEl) titleEl.textContent = station.dataset.title || '';
        if (descEl) descEl.textContent = station.dataset.desc || '';
        if (btnEl) {
            btnEl.href = station.dataset.url || '#';
            btnEl.textContent = (station.dataset.cta || 'Buka Modul') + ' \u2192';
        }
    }

    document.querySelectorAll('.tk-station').forEach(station => {
        station.addEventListener('click', () => selectStation(station));
    });

    document.querySelectorAll('[data-tk-scene]').forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tkScene;
            document.querySelectorAll('[data-tk-scene]').forEach(t => t.classList.toggle('is-active', t === tab));
            document.querySelectorAll('[data-tk-panel]').forEach(panel => {
                const active = panel.dataset.tkPanel === target;
                panel.style.display = active ? 'block' : 'none';
                if (active) {
                    const firstStation = panel.querySelector('.tk-station');
                    if (firstStation) selectStation(firstStation);
                }
            });
        });
    });
})();
</script>
@endpush