@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .dash-welcome-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
        border-radius: 14px;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }
    body.dark-mode .dash-welcome-banner {
        background: var(--card-bg, #1e293b);
        border-color: rgba(148, 163, 184, 0.2);
    }
    .dash-welcome-text h2 {
        margin: 0 0 0.25rem;
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-primary, #0f172a);
    }
    .dash-welcome-text p {
        margin: 0;
        font-size: 0.85rem;
        color: #64748b;
    }
    body.dark-mode .dash-welcome-text h2 { color: #f8fafc; }
    body.dark-mode .dash-welcome-text p { color: #94a3b8; }

    .dash-quick-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .dash-quick-actions .btn {
        min-height: 40px;
        font-size: 0.85rem;
        padding: 0.45rem 0.9rem;
    }

    /* Semantic Stat Card Enhancements */
    .stat-card-link {
        text-decoration: none;
        color: inherit;
        display: block;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .stat-card-link:hover {
        transform: translateY(-2px);
    }
    .stat-icon.blue { background: rgba(37, 99, 235, 0.12); color: #2563eb; }
    .stat-icon.amber { background: rgba(245, 158, 11, 0.15); color: #d97706; }
    .stat-icon.green { background: rgba(16, 185, 129, 0.14); color: #059669; }
    .stat-icon.red { background: rgba(239, 68, 68, 0.14); color: #dc2626; }
    .stat-subtext {
        margin-top: 0.35rem;
        font-size: 0.78rem;
        color: #64748b;
    }
    body.dark-mode .stat-subtext { color: #94a3b8; }

    /* Actionable Pending Queue */
    .dash-queue-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-bottom: 1.75rem;
    }
    .dash-queue-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.2rem;
        border-radius: 12px;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        text-decoration: none;
        color: inherit;
        transition: border-color 0.15s ease, transform 0.15s ease;
    }
    .dash-queue-card:hover {
        border-color: #3b82f6;
        transform: translateY(-2px);
    }
    body.dark-mode .dash-queue-card {
        background: var(--card-bg, #1e293b);
        border-color: rgba(148, 163, 184, 0.2);
    }
    .dash-queue-meta strong {
        display: block;
        font-size: 0.92rem;
        color: var(--text-primary, #0f172a);
    }
    .dash-queue-meta span {
        display: block;
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 2px;
    }
    body.dark-mode .dash-queue-meta strong { color: #f8fafc; }
    body.dark-mode .dash-queue-meta span { color: #94a3b8; }

    .dash-queue-badge {
        min-width: 42px;
        height: 42px;
        padding: 0 0.75rem;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .dash-queue-badge.amber { background: #fef3c7; color: #b45309; }
    .dash-queue-badge.blue { background: #dbeafe; color: #1d4ed8; }
    .dash-queue-badge.red { background: #fee2e2; color: #b91c1c; }
    .dash-queue-badge.neutral { background: #f1f5f9; color: #475569; }

    /* Two-Column Chart Grid */
    .dash-charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .dash-charts-grid .chart-container {
        margin-bottom: 0 !important;
        height: 330px;
    }
</style>
@endpush

@section('content')
<div class="dash-welcome-banner">
    <div class="dash-welcome-text">
        <h2>Selamat datang, {{ auth()->user()->name }}</h2>
        <p>Peran aktif: <strong>{{ auth()->user()->level }}</strong>{{ auth()->user()->unit?->name ? ' · ' . auth()->user()->unit->name : '' }} · {{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
    </div>
    @if (!empty($quickActions))
        <div class="dash-quick-actions">
            @foreach ($quickActions as $act)
                <a href="{{ $act['url'] }}" class="btn {{ !empty($act['primary']) ? 'btn-primary' : 'btn-secondary' }}">{{ $act['label'] }}</a>
            @endforeach
        </div>
    @endif
</div>

<div class="stats-grid">
    @foreach ($widgets as $widget)
        @php
            $tone = $widget['tone'] ?? 'blue';
            $icon = $widget['icon'] ?? '📊';
        @endphp
        @if (!empty($widget['url']))
            <a href="{{ $widget['url'] }}" class="stat-card stat-card-link">
                <div class="stat-header">
                    <span class="stat-title">{{ $widget['label'] }}</span>
                    <span class="stat-icon {{ $tone }}" aria-hidden="true">{{ $icon }}</span>
                </div>
                <div class="stat-value">{{ $widget['value'] }}</div>
                @if (!empty($widget['sub']))
                    <div class="stat-subtext">{{ $widget['sub'] }}</div>
                @endif
            </a>
        @else
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-title">{{ $widget['label'] }}</span>
                    <span class="stat-icon {{ $tone }}" aria-hidden="true">{{ $icon }}</span>
                </div>
                <div class="stat-value">{{ $widget['value'] }}</div>
                @if (!empty($widget['sub']))
                    <div class="stat-subtext">{{ $widget['sub'] }}</div>
                @endif
            </div>
        @endif
    @endforeach
</div>

@if (!empty($actionQueue))
    <div class="dash-queue-grid">
        @foreach ($actionQueue as $qItem)
            @php $qTone = $qItem['tone'] ?? 'neutral'; @endphp
            <a href="{{ $qItem['url'] }}" class="dash-queue-card">
                <div class="dash-queue-meta">
                    <strong>{{ $qItem['title'] }}</strong>
                    <span>{{ $qItem['desc'] }}</span>
                </div>
                <span class="dash-queue-badge {{ $qTone }}">{{ $qItem['count'] }}</span>
            </a>
        @endforeach
    </div>
@endif

{{-- WIDGET PENGINGAT MASA BERLAKU ASET NON-FISIK --}}
@if (isset($expiringIntangibleAssets) && $expiringIntangibleAssets->count() > 0)
    <div class="card mb-4" style="border-left: 4px solid #f59e0b; background: rgba(245, 158, 11, 0.05); margin-bottom: 1.75rem;">
        <div class="card-header d-flex justify-content-between align-items-center" style="background: transparent; border-bottom: 1px solid rgba(245, 158, 11, 0.2);">
            <h5 class="mb-0" style="color: #d97706; font-weight: 600;">
                <i class="fas fa-exclamation-triangle me-2"></i> Pengingat Masa Berlaku Aset Non-Fisik
            </h5>
            <span class="badge bg-warning text-dark">{{ $expiringIntangibleAssets->count() }} Aset Perlu Perhatian</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Tanggal Kedaluwarsa</th>
                            <th>Sisa Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($expiringIntangibleAssets as $asset)
                            <tr>
                                <td><strong>{{ $asset->asset_code }}</strong></td>
                                <td>{{ $asset->name }}</td>
                                <td><span class="badge bg-secondary">{{ \App\Models\IntangibleAsset::CATEGORIES[$asset->category] ?? $asset->category }}</span></td>
                                <td>{{ $asset->expiry_date->format('d M Y') }}</td>
                                <td>
                                    @php $days = $asset->days_until_expiry; @endphp
                                    @if ($days < 0)
                                        <span class="badge bg-danger">Kedaluwarsa ({{ abs($days) }} hari lalu)</span>
                                    @elseif($days <= 7)
                                        <span class="badge bg-danger">{{ $days }} hari lagi</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $days }} hari lagi</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('intangible-assets.show', $asset->id) }}" class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

@if ($chartData)
    <div class="dash-charts-grid">
        <div class="chart-container">
            <canvas id="assetChart"></canvas>
        </div>
        @if (!empty($topUnitChart))
            <div class="chart-container">
                <canvas id="unitChart"></canvas>
            </div>
        @endif
    </div>
@endif

@if ($recentAssets->isNotEmpty())
    <div class="recent-assets">
        <div class="recent-assets-header">
            <h2 class="recent-assets-title">Aset Terbaru</h2>
            <a href="{{ route('assets-inv.index') }}" class="btn btn-primary btn-sm">Lihat Semua Aset &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID Aset</th>
                        <th>Nama Aset</th>
                        <th>Jenis</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentAssets as $asset)
                        <tr>
                            <td><strong>{{ $asset->asset_id }}</strong></td>
                            <td>{{ $asset->batch->name ?? '-' }}</td>
                            <td>{{ $asset->batch->assetType->name ?? '-' }}</td>
                            <td>
                                @if ($asset->location_id && $asset->location_ref)
                                    {{ $asset->location_ref->name }}
                                    @if ($asset->location_detail)
                                        <br><small class="text-muted">{{ $asset->location_detail }}</small>
                                    @endif
                                @elseif ($asset->location)
                                    {{ $asset->location }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @php
                                    $badgeClass = match ($asset->status) {
                                        'Tersedia' => 'badge-success',
                                        'Dipinjam' => 'badge-warning',
                                        'Maintenance' => 'badge-danger',
                                        default => 'badge-info',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $asset->status }}</span>
                            </td>
                            <td>{{ $asset->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection

@if ($chartData)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.body.classList.contains('dark-mode');
    const textColor = isDark ? '#e2e8f0' : '#1e293b';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.15)' : 'rgba(15, 23, 42, 0.08)';

    const ctx = document.getElementById('assetChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: @json($chartData['labels']),
            datasets: [{
                label: 'Jumlah Aset',
                data: @json($chartData['data']),
                backgroundColor: @json($chartData['colors']),
                borderColor: ['#059669', '#d97706', '#dc2626'],
                borderWidth: 2,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: textColor, padding: 18, usePointStyle: true }
                },
                title: {
                    display: true,
                    text: 'Distribusi Status Aset',
                    color: textColor,
                    font: { size: 15, weight: 'bold' },
                    padding: { top: 6, bottom: 20 }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                            return `${context.label}: ${value} aset (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '56%'
        }
    });

    @if (!empty($topUnitChart))
    const unitCanvas = document.getElementById('unitChart');
    if (unitCanvas) {
        new Chart(unitCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($topUnitChart['labels']),
                datasets: [{
                    label: 'Jumlah Unit Aset',
                    data: @json($topUnitChart['data']),
                    backgroundColor: '#3b82f6',
                    borderRadius: 6,
                    maxBarThickness: 28
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: 'Sebaran Aset per Unit Kerja',
                        color: textColor,
                        font: { size: 15, weight: 'bold' },
                        padding: { top: 6, bottom: 20 }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: textColor },
                        grid: { color: gridColor }
                    },
                    y: {
                        ticks: { color: textColor },
                        grid: { display: false }
                    }
                }
            }
        });
    }
    @endif
});
</script>
@endpush
@endif