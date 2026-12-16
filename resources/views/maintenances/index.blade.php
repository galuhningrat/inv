@extends('layouts.app')

@section('title', 'Pemeliharaan')
@section('page-title', 'Pemeliharaan Aset')

@push('styles')
<style>
    .mnt-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
        padding: 0.95rem 1.25rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    .mnt-stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        padding: 0.95rem 1.15rem;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-top-width: 3px;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
    }
    .mnt-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
    }
    .mnt-stat-meta {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    .mnt-stat-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-secondary, #64748b);
    }
    .mnt-stat-value {
        font-size: 1.55rem;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }
    .mnt-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mnt-stat-amber { border-top-color: #f59e0b; }
    .mnt-stat-amber .mnt-stat-value { color: #b45309; }
    .mnt-stat-amber .mnt-stat-icon { background: #fef3c7; color: #d97706; }

    .mnt-stat-blue { border-top-color: #2563eb; }
    .mnt-stat-blue .mnt-stat-value { color: #1d4ed8; }
    .mnt-stat-blue .mnt-stat-icon { background: #dbeafe; color: #2563eb; }

    .mnt-stat-green { border-top-color: #10b981; }
    .mnt-stat-green .mnt-stat-value { color: #047857; }
    .mnt-stat-green .mnt-stat-icon { background: #d1fae5; color: #059669; }

    body.dark-mode .mnt-stat-card {
        background: #1e293b;
        border-color: #334155;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
    body.dark-mode .mnt-stat-amber .mnt-stat-value { color: #fbbf24; }
    body.dark-mode .mnt-stat-amber .mnt-stat-icon { background: rgba(245, 158, 11, 0.18); color: #fbbf24; }
    body.dark-mode .mnt-stat-blue .mnt-stat-value { color: #60a5fa; }
    body.dark-mode .mnt-stat-blue .mnt-stat-icon { background: rgba(59, 130, 246, 0.18); color: #60a5fa; }
    body.dark-mode .mnt-stat-green .mnt-stat-value { color: #34d399; }
    body.dark-mode .mnt-stat-green .mnt-stat-icon { background: rgba(16, 185, 129, 0.18); color: #34d399; }

    @media (max-width: 768px) {
        .mnt-stats-grid {
            grid-template-columns: 1fr;
            gap: 0.65rem;
            padding: 0.85rem 1rem;
        }
        .mnt-stat-card {
            padding: 0.75rem 1rem;
        }
        .mnt-stat-value {
            font-size: 1.35rem;
        }
    }
</style>
@endpush

@section('content')
<div class="data-table-container">
    <div class="table-header">
        <h3 class="table-title">Pemeliharaan Aset</h3>
        @can('create', App\Models\Maintenance::class)
        <a href="{{ route('maintenances.create') }}" class="btn btn-primary">+ Catat Pemeliharaan</a>
        @endcan
    </div>

        {{-- Kartu Statistik Ringkas --}}
    <div class="mnt-stats-grid">
        <div class="mnt-stat-card mnt-stat-amber">
            <div class="mnt-stat-meta">
                <span class="mnt-stat-label">Menunggu Verifikasi</span>
                <span class="mnt-stat-value">{{ $stats['menunggu_verifikasi'] }}</span>
            </div>
            <div class="mnt-stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
        </div>
        <div class="mnt-stat-card mnt-stat-blue">
            <div class="mnt-stat-meta">
                <span class="mnt-stat-label">Dalam Proses</span>
                <span class="mnt-stat-value">{{ $stats['dalam_proses'] }}</span>
            </div>
            <div class="mnt-stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
            </div>
        </div>
        <div class="mnt-stat-card mnt-stat-green">
            <div class="mnt-stat-meta">
                <span class="mnt-stat-label">Selesai</span>
                <span class="mnt-stat-value">{{ $stats['selesai'] }}</span>
            </div>
            <div class="mnt-stat-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function viewAssetDetail(assetId) {
        document.getElementById('assetDetailModal').classList.add('active');
        document.getElementById('assetDetailContent').innerHTML = '<p>Memuat data...</p>';
        fetch(`/maintenances/asset/${assetId}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById('assetDetailContent').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('assetDetailContent').innerHTML =
                    '<p style="color: red;">Gagal memuat data aset.</p>';
            });
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }
</script>
@endpush
