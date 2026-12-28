@extends('layouts.app')

@section('title', 'Peta Alur Operasional SINADAS')
@section('page-title', 'Peta Alur Operasional')

@push('styles')
<style>
    .sg-page {
        max-width: 1180px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .sg-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.85rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 16px;
        padding: 1.2rem 1.45rem;
    }
    body.dark-mode .sg-header {
        background: #1e293b;
        border-color: #334155;
    }
    .sg-header h2 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .sg-header p {
        margin: 0.22rem 0 0;
        font-size: 0.84rem;
        color: var(--text-secondary);
    }
    .sg-role-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.48rem 0.9rem;
        border-radius: 999px;
        background: rgba(22, 163, 74, 0.12);
        border: 1px solid rgba(22, 163, 74, 0.3);
        color: #15803d;
        font-size: 0.8rem;
        font-weight: 700;
    }
    body.dark-mode .sg-role-pill {
        color: #86efac;
    }

    .sg-tabs {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.5rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 0.45rem;
    }
    body.dark-mode .sg-tabs {
        background: #1e293b;
        border-color: #334155;
    }
    .sg-tab {
        min-height: 44px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: var(--text-secondary);
        font-family: inherit;
        font-size: 0.85rem;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .sg-tab.is-active {
        background: var(--primary-color, #2563eb);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .sg-story-list {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    .sg-scene-card {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        background: var(--card-bg, #ffffff);
        border: 1.5px solid var(--border-color, #e2e8f0);
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 26px rgba(15, 23, 42, 0.05);
        opacity: 0.55;
        transform: translateY(22px) scale(0.985);
        transition: opacity 0.45s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease, box-shadow 0.25s ease;
    }
    .sg-scene-card.is-in-view {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    body.dark-mode .sg-scene-card {
        background: #1e293b;
        border-color: #334155;
    }
    .sg-scene-card.is-mine {
        border-color: #16a34a;
        box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.16), 0 10px 28px rgba(15, 23, 42, 0.08);
    }
    .sg-scene-card:nth-child(even) .sg-media-pane {
        order: 2;
    }

    .sg-media-pane {
        position: relative;
        overflow: hidden;
        min-height: 270px;
        background: #f8fafc;
    }
    body.dark-mode .sg-media-pane {
        background: #0f172a;
    }
    .sg-media-pane img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transform: scale(1.04);
        transition: transform 0.7s ease;
    }
    .sg-scene-card.is-in-view .sg-media-pane img {
        transform: scale(1);
    }
    .sg-step-floating {
        position: absolute;
        top: 0.85rem;
        left: 0.85rem;
        background: rgba(15, 23, 42, 0.82);
        color: #ffffff;
        backdrop-filter: blur(8px);
        padding: 0.32rem 0.75rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.03em;
    }
    .sg-mine-floating {
        position: absolute;
        top: 0.85rem;
        right: 0.85rem;
        background: #16a34a;
        color: #ffffff;
        padding: 0.32rem 0.75rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.35);
    }

    .sg-copy-pane {
        padding: 1.5rem 1.65rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1rem;
    }
    .sg-actor-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.75rem;
        font-weight: 800;
        color: var(--primary-color, #2563eb);
        background: rgba(37, 99, 235, 0.1);
        padding: 0.26rem 0.7rem;
        border-radius: 999px;
        width: fit-content;
        margin-bottom: 0.55rem;
    }
    body.dark-mode .sg-actor-tag {
        color: #93c5fd;
    }
    .sg-copy-pane h3 {
        margin: 0 0 0.45rem;
        font-size: 1.16rem;
        font-weight: 800;
        color: var(--text-primary);
        line-height: 1.3;
    }
    .sg-copy-pane p {
        margin: 0;
        font-size: 0.86rem;
        color: var(--text-secondary);
        line-height: 1.58;
    }
    .sg-meta-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.65rem;
        padding-top: 0.9rem;
        border-top: 1px dashed var(--border-color, #cbd5e1);
    }
    body.dark-mode .sg-meta-strip {
        border-top-color: #334155;
    }
    .sg-status-pill {
        font-family: monospace;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--text-primary);
        background: var(--light-bg, #f1f5f9);
        padding: 0.28rem 0.65rem;
        border-radius: 7px;
    }
    body.dark-mode .sg-status-pill {
        background: #0f172a;
        color: #cbd5e1;
    }

    @media (max-width: 768px) {
        .sg-tabs {
            grid-template-columns: 1fr;
        }
        .sg-scene-card {
            grid-template-columns: 1fr;
        }
        .sg-scene-card:nth-child(even) .sg-media-pane {
            order: 0;
        }
        .sg-media-pane {
            min-height: 205px;
        }
        .sg-copy-pane {
            padding: 1.15rem;
        }
        .sg-meta-strip .btn {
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

    $tracks = [
        'borrowing' => [
            [
                'step' => 'TAHAP 01 / 04',
                'img' => asset('guide-assets/assets/scenes/borrowing-01-mid.webp'),
                'actor' => 'Peminjam (Mahasiswa / Dosen / Staff)',
                'title' => 'Pengajuan Peminjaman Alat & Ruangan',
                'desc' => 'Peminjam memilih aset atau ruangan laboratorium yang tersedia, mengisi tanggal pinjam, tanggal kembali, serta keperluan penggunaan.',
                'status' => 'Menunggu Persetujuan Kalab/Aslab',
                'roles' => ['Mahasiswa', 'Dosen', 'Staff', 'Karyawan', 'Kalab', 'Aslab'],
                'url' => route('borrowings.create'),
                'cta' => 'Buat Peminjaman',
            ],
            [
                'step' => 'TAHAP 02 / 04',
                'img' => asset('guide-assets/assets/scenes/borrowing-02-mid.webp'),
                'actor' => 'Kalab / Aslab Unit Pemilik',
                'title' => 'Verifikasi & Persetujuan Langsung Unit Lab',
                'desc' => 'Kalab atau Aslab unit pemilik memeriksa ketersediaan jadwal dan langsung menyetujui permohonan lab tanpa perlu melewati Sarpras maupun Ketua STTI.',
                'status' => 'Status: Disetujui',
                'roles' => ['Kalab', 'Aslab'],
                'url' => route('borrowings.index'),
                'cta' => 'Kelola Peminjaman',
            ],
            [
                'step' => 'TAHAP 03 / 04',
                'img' => asset('guide-assets/assets/scenes/borrowing-03-mid.webp'),
                'actor' => 'Aslab / Kalab & Peminjam',
                'title' => 'Serah Terima Fisik & Berita Acara (BAST)',
                'desc' => 'Petugas memeriksa kondisi awal perangkat saat diserahkan, mengunci status aset menjadi Dipinjam, dan menerbitkan BAST bertanda tangan digital.',
                'status' => 'Status: Dipinjam',
                'roles' => ['Kalab', 'Aslab'],
                'url' => route('borrowings.index'),
                'cta' => 'Proses Serah Terima',
            ],
            [
                'step' => 'TAHAP 04 / 04',
                'img' => asset('guide-assets/assets/scenes/warehouse-qr-mid.webp'),
                'actor' => 'Kalab / Aslab Unit Pemilik',
                'title' => 'Pengembalian, Inspeksi Kondisi & Pembaruan Stok',
                'desc' => 'Saat perangkat dikembalikan, petugas mengecek kelengkapan fisik, menerbitkan BA Pengembalian, dan status aset otomatis kembali Tersedia.',
                'status' => 'Status: Selesai',
                'roles' => ['Kalab', 'Aslab'],
                'url' => route('borrowings.index'),
                'cta' => 'Cek Pengembalian',
            ],
        ],
        'maintenance' => [
            [
                'step' => 'TAHAP 01 / 03',
                'img' => asset('guide-assets/assets/scenes/borrowing-02-mid.webp'),
                'actor' => 'Unit Pemilik / Pelapor',
                'title' => 'Pelaporan Kerusakan Reguler atau Insiden Emergensi',
                'desc' => 'Pelapor mencatat gejala kerusakan atau kronologi insiden darurat beserta bukti foto lapangan agar tiket segera ditindaklanjuti.',
                'status' => 'Menunggu Verifikasi / Konfirmasi',
                'roles' => ['Kalab', 'Aslab', 'Dosen', 'Staff'],
                'url' => route('maintenances.index'),
                'cta' => 'Buka Pemeliharaan',
            ],
            [
                'step' => 'TAHAP 02 / 03',
                'img' => asset('guide-assets/assets/scenes/maintenance-03-mid.webp'),
                'actor' => 'Tim Pemeliharaan / Sarpras',
                'title' => 'Penanganan Teknis & Input Rincian Biaya',
                'desc' => 'Teknisi internal maupun vendor eksternal memperbaiki perangkat, menginput rincian biaya jasa/komponen, serta mengunggah bukti invoice.',
                'status' => 'Dalam Penanganan / Proses',
                'roles' => ['Tim Pemeliharaan', 'Sarpras'],
                'url' => route('maintenances.index'),
                'cta' => 'Input Progres & Biaya',
            ],
            [
                'step' => 'TAHAP 03 / 03',
                'img' => asset('guide-assets/assets/scenes/office-lead-mid.webp'),
                'actor' => 'Ketua STTI / Sarpras',
                'title' => 'Review Keputusan & Penerbitan Berita Acara',
                'desc' => 'Laporan insiden emergensi ditinjau Ketua STTI untuk keputusan akhir, tiket ditutup Selesai, dan kondisi aset otomatis diperbarui.',
                'status' => 'Status: Selesai',
                'roles' => ['Rektor', 'Sarpras'],
                'url' => route('maintenances.index'),
                'cta' => 'Tinjau Laporan',
            ],
        ],
        'requests' => [
            [
                'step' => 'TAHAP 01 / 05',
                'img' => asset('guide-assets/assets/scenes/borrowing-01-mid.webp'),
                'actor' => 'Unit / Pengaju',
                'title' => 'Penyusunan Usulan Pengadaan Aset atau Jasa',
                'desc' => 'Unit mengajukan daftar kebutuhan aset fisik atau jasa lengkap dengan spesifikasi teknis, kuantitas, dan estimasi harga.',
                'status' => 'Status: Pending',
                'roles' => ['Kalab', 'Aslab', 'Dosen', 'Staff'],
                'url' => route('requests.index'),
                'cta' => 'Buka Pengajuan',
            ],
            [
                'step' => 'TAHAP 02 / 05',
                'img' => asset('guide-assets/assets/scenes/borrowing-02-mid.webp'),
                'actor' => 'Sarpras',
                'title' => 'Verifikasi Spesifikasi & Ketersediaan',
                'desc' => 'Sarpras memeriksa kelengkapan dokumen usulan serta memastikan barang belum tersedia di gudang sebelum diteruskan ke pimpinan.',
                'status' => 'Status: Diverifikasi',
                'roles' => ['Sarpras'],
                'url' => route('requests.index'),
                'cta' => 'Verifikasi Usulan',
            ],
            [
                'step' => 'TAHAP 03 / 05',
                'img' => asset('guide-assets/assets/scenes/office-lead-mid.webp'),
                'actor' => 'Ketua STTI (Rektor)',
                'title' => 'Persetujuan Anggaran oleh Ketua STTI',
                'desc' => 'Ketua STTI meninjau urgensi kebutuhan unit dan memberikan persetujuan resmi atas pengajuan pengadaan.',
                'status' => 'Status: Disetujui',
                'roles' => ['Rektor'],
                'url' => route('requests.index'),
                'cta' => 'Tinjau Pengajuan',
            ],
            [
                'step' => 'TAHAP 04 / 05',
                'img' => asset('guide-assets/assets/scenes/finance-04-mid.webp'),
                'actor' => 'Bagian Keuangan',
                'title' => 'Verifikasi & Pencairan Dana Pengadaan',
                'desc' => 'Bagian Keuangan memproses dokumen persetujuan dan mencairkan dana pembelian agar pengadaan dapat dieksekusi.',
                'status' => 'Status: Dana Cair',
                'roles' => ['Keuangan'],
                'url' => route('requests.index'),
                'cta' => 'Proses Keuangan',
            ],
            [
                'step' => 'TAHAP 05 / 05',
                'img' => asset('guide-assets/assets/scenes/warehouse-qr-mid.webp'),
                'actor' => 'Sarpras & Unit Pemilik',
                'title' => 'Penerimaan Barang, Registrasi Aset & Label QR Code',
                'desc' => 'Barang yang tiba dikonfirmasi masuk ke Master Data Aset dan otomatis diterbitkan label QR Code unik untuk pelacakan.',
                'status' => 'Diterima &rarr; Selesai',
                'roles' => ['Sarpras', 'Kalab', 'Aslab'],
                'url' => route('assets-inv.index'),
                'cta' => 'Buka Master Data Aset',
            ],
        ],
    ];
@endphp

<div class="sg-page">
    <div class="sg-header">
        <div>
            <h2>Peta Alur Operasional Kampus</h2>
            <p>Gulir halaman ke bawah untuk menelusuri alur kerja tiap tahapan beserta aktor yang bertugas.</p>
        </div>
        <div class="sg-role-pill">
            Role Anda: {{ $role }} (Tahapan Wewenang Disorot Hijau)
        </div>
    </div>

    <div class="sg-tabs" role="tablist">
        <button type="button" class="sg-tab is-active" data-sg-tab="borrowing">1. Alur Peminjaman</button>
        <button type="button" class="sg-tab" data-sg-tab="maintenance">2. Alur Pemeliharaan</button>
        <button type="button" class="sg-tab" data-sg-tab="requests">3. Alur Pengajuan Baru</button>
    </div>

    @foreach ($tracks as $trackKey => $steps)
        <div class="sg-story-list" data-sg-panel="{{ $trackKey }}" style="{{ $loop->first ? 'display: flex;' : 'display: none;' }}">
            @foreach ($steps as $step)
                @php $mine = $isMine($step['roles']); @endphp
                <article class="sg-scene-card {{ $mine ? 'is-mine' : '' }}">
                    <div class="sg-media-pane">
                        <img src="{{ $step['img'] }}" alt="{{ $step['title'] }}" loading="lazy">
                        <span class="sg-step-floating">{{ $step['step'] }}</span>
                        @if ($mine)
                            <span class="sg-mine-floating">WEWENANG ANDA</span>
                        @endif
                    </div>
                    <div class="sg-copy-pane">
                        <div>
                            <span class="sg-actor-tag">{{ $step['actor'] }}</span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['desc'] }}</p>
                        </div>
                        <div class="sg-meta-strip">
                            <span class="sg-status-pill">{!! $step['status'] !!}</span>
                            <a href="{{ $step['url'] }}" class="btn btn-sm btn-primary">{{ $step['cta'] }} &rarr;</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
(function () {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-in-view');
            }
        });
    }, { threshold: 0.14 });

    function observeVisibleCards() {
        document.querySelectorAll('.sg-scene-card').forEach(card => {
            if (card.offsetParent !== null) {
                observer.observe(card);
            }
        });
    }

    document.querySelectorAll('[data-sg-tab]').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.sgTab;
            document.querySelectorAll('[data-sg-tab]').forEach(b => b.classList.toggle('is-active', b === btn));
            document.querySelectorAll('[data-sg-panel]').forEach(panel => {
                const show = panel.dataset.sgPanel === target;
                panel.style.display = show ? 'flex' : 'none';
            });
            observeVisibleCards();
        });
    });

    observeVisibleCards();
})();
</script>
@endpush