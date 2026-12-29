@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .dash-welcome-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem 1.25rem;
        flex-wrap: wrap;
        padding: 1.35rem 1.55rem;
        margin-bottom: 1.4rem;
        border-radius: 16px;
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    }
    body.dark-mode .dash-welcome-banner {
        background: #1e293b;
        border-color: #334155;
    }
    .dash-welcome-text {
        min-width: 0;
        flex: 1 1 280px;
    }
    .dash-welcome-text h2 {
        margin: 0 0 0.3rem;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-primary, #0f172a);
        line-height: 1.3;
    }
    .dash-welcome-text p {
        margin: 0;
        font-size: 0.84rem;
        color: var(--text-secondary, #64748b);
    }
    body.dark-mode .dash-welcome-text h2 { color: #f8fafc; }
    body.dark-mode .dash-welcome-text p { color: #94a3b8; }

    .dash-quick-actions {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        flex-wrap: wrap;
    }
    .dash-quick-actions .btn {
        min-height: 42px;
        font-size: 0.84rem;
        padding: 0.5rem 0.95rem;
        border-radius: 10px;
        font-weight: 600;
    }
    .dash-flow-cta {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
        color: #ffffff !important;
        border: none !important;
        font-weight: 700 !important;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.28);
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
        color: var(--text-secondary, #64748b);
    }

    /* Actionable Pending Queue */
    .dash-queue-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin-bottom: 1.65rem;
    }
    .dash-queue-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.05rem 1.2rem;
        border-radius: 14px;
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
        background: #1e293b;
        border-color: #334155;
    }
    .dash-queue-meta strong {
        display: block;
        font-size: 0.92rem;
        color: var(--text-primary, #0f172a);
    }
    .dash-queue-meta span {
        display: block;
        font-size: 0.78rem;
        color: var(--text-secondary, #64748b);
        margin-top: 2px;
    }
    body.dark-mode .dash-queue-meta strong { color: #f8fafc; }
    body.dark-mode .dash-queue-meta span { color: #94a3b8; }

    .dash-queue-badge {
        min-width: 44px;
        height: 44px;
        padding: 0 0.75rem;
        border-radius: 11px;
        font-size: 1.08rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-variant-numeric: tabular-nums;
    }
    .dash-queue-badge.amber { background: #fef3c7; color: #b45309; }
    .dash-queue-badge.blue { background: #dbeafe; color: #1d4ed8; }
    .dash-queue-badge.red { background: #fee2e2; color: #b91c1c; }
    .dash-queue-badge.neutral { background: #f1f5f9; color: #475569; }
    body.dark-mode .dash-queue-badge.amber { background: rgba(245, 158, 11, 0.2); color: #fcd34d; }
    body.dark-mode .dash-queue-badge.blue { background: rgba(59, 130, 246, 0.2); color: #93c5fd; }
    body.dark-mode .dash-queue-badge.red { background: rgba(239, 68, 68, 0.2); color: #fca5a5; }
    body.dark-mode .dash-queue-badge.neutral { background: #0f172a; color: #cbd5e1; }

    /* Two-Column Chart Grid */
    .dash-charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.35rem;
        margin-bottom: 1.75rem;
    }
    .dash-charts-grid .chart-container {
        margin-bottom: 0 !important;
        height: 330px;
        border-radius: 14px;
    }

    .dash-section-card {
        margin-bottom: 1.5rem;
    }
    .dash-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 0.85rem;
    }
    .dash-section-title {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin: 0;
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-primary, #0f172a);
    }
    body.dark-mode .dash-section-title { color: #f8fafc; }

    @media (max-width: 768px) {
        .dash-welcome-banner {
            padding: 1.05rem;
            border-radius: 12px;
        }
        .dash-quick-actions {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr;
        }
        .dash-quick-actions .btn {
            width: 100%;
            justify-content: center;
        }
        .dash-charts-grid {
            grid-template-columns: 1fr;
        }
        .dash-charts-grid .chart-container {
            height: 290px;
        }
        .data-table-container th,
        .data-table-container td {
            padding: 0.65rem 0.7rem;
            font-size: 0.8rem;
            white-space: nowrap;
        }
    }
</style>
@endpush

@section('content')
<div class="dash-welcome-banner">
    <div class="dash-welcome-text">
        <h2>Selamat datang, {{ auth()->user()->name }}</h2>
        <p>Peran aktif: <strong>{{ auth()->user()->level }}</strong>{{ auth()->user()->unit?->name ? ' · ' . auth()->user()->unit->name : '' }} · {{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</p>
    </div>

    <div class="dash-quick-actions">
        <a href="{{ route('guides.flowchart') }}" class="btn btn-primary dash-flow-cta">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="6" height="6" rx="1"></rect><rect x="15" y="3" width="6" height="6" rx="1"></rect><rect x="9" y="15" width="6" height="6" rx="1"></rect><path d="M6 9v3a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V9"></path><path d="M12 13v2"></path></svg>
            <span>Diagram &amp; Panduan Alur</span>
        </a>
        @if (!empty($quickActions))
            @foreach ($quickActions as $act)
                <a href="{{ $act['url'] }}" class="btn {{ !empty($act['primary']) ? 'btn-primary' : 'btn-secondary' }}">{{ $act['label'] }}</a>
            @endforeach
        @endif
    </div>
</div>

<div class="stats-grid">
    @foreach ($widgets as $widget)
        @php
            $tone = $widget['tone'] ?? 'blue';
            $icon = $widget['icon'] ?? '';
        @endphp
        @if (!empty($widget['url']))
            <a href="{{ $widget['url'] }}" class="stat-card stat-card-link">
                <div class="stat-header">
                    <span class="stat-title">{{ $widget['label'] }}</span>
                    <span class="stat-icon {{ $tone }}" aria-hidden="true">
                        @if ($icon !== '' && !str_contains($icon, 'ð'))
                            {{ $icon }}
                        @else
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        @endif
                    </span>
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
                    <span class="stat-icon {{ $tone }}" aria-hidden="true">
                        @if ($icon !== '' && !str_contains($icon, 'ð'))
                            {{ $icon }}
                        @else
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        @endif
                    </span>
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
    <div class="data-table-container dash-section-card">
        <div class="table-header dash-section-head">
            <h3 class="table-title dash-section-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <span>Pengingat Masa Berlaku Aset Non-Fisik</span>
            </h3>
            <span class="badge badge-warning">{{ $expiringIntangibleAssets->count() }} Aset Perlu Perhatian</span>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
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
                        @php $days = $asset->days_until_expiry; @endphp
                        <tr>
                            <td><code>{{ $asset->asset_code }}</code></td>
                            <td>{{ $asset->name }}</td>
                            <td>{{ \App\Models\IntangibleAsset::CATEGORIES[$asset->category] ?? $asset->category }}</td>
                            <td>{{ optional($asset->expiry_date)->format('d M Y') ?? '-' }}</td>
                            <td>
                                @if ($days < 0)
                                    <span class="badge badge-danger">Kedaluwarsa ({{ abs($days) }} hr)</span>
                                @elseif ($days <= 7)
                                    <span class="badge badge-danger">{{ $days }} hari lagi</span>
                                @else
                                    <span class="badge badge-warning">{{ $days }} hari lagi</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('intangible-assets.show', $asset) }}" class="btn btn-sm btn-secondary">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
    <div class="data-table-container dash-section-card">
        <div class="table-header dash-section-head">
            <h3 class="table-title dash-section-title">Aset Terbaru</h3>
            <a href="{{ route('assets-inv.index') }}" class="btn btn-sm btn-secondary">Lihat Semua Aset &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="data-table">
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
                            <td><code>{{ $asset->asset_id }}</code></td>
                            <td>{{ $asset->batch->name ?? '-' }}</td>
                            <td>{{ $asset->batch->assetType->name ?? '-' }}</td>
                            <td>
                                @if ($asset->location_id && $asset->location_ref)
                                    {{ $asset->location_ref->name }}{{ $asset->location_detail ? ' - ' . $asset->location_detail : '' }}
                                @elseif ($asset->location)
                                    {{ $asset->location }}
                                @else
                                    -
                                @endif
                            </td>
                            <td><span class="badge badge-info">{{ $asset->status ?? '-' }}</span></td>
                            <td>{{ optional($asset->created_at)->format('d M Y') ?? '-' }}</td>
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
<script src="{{ asset('js/chart.umd.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const charts = [];
    const getColors = () => {
        const dark = document.body.classList.contains('dark-mode');
        return {
            text: dark ? '#e2e8f0' : '#1e293b',
            grid: dark ? 'rgba(148, 163, 184, 0.15)' : 'rgba(15, 23, 42, 0.08)'
        };
    };
    const initial = getColors();

    const assetCanvas = document.getElementById('assetChart');
    if (assetCanvas && typeof Chart !== 'undefined') {
        const assetChart = new Chart(assetCanvas.getContext('2d'), {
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
                        labels: { color: initial.text, padding: 18, usePointStyle: true }
                    },
                    title: {
                        display: true,
                        text: 'Distribusi Status Aset',
                        color: initial.text,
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
        charts.push(assetChart);
    }

    @if (!empty($topUnitChart))
    const unitCanvas = document.getElementById('unitChart');
    if (unitCanvas && typeof Chart !== 'undefined') {
        const unitChart = new Chart(unitCanvas.getContext('2d'), {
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
                        color: initial.text,
                        font: { size: 15, weight: 'bold' },
                        padding: { top: 6, bottom: 20 }
                    }
                },
                scales: {
                    x: { ticks: { color: initial.text }, grid: { color: initial.grid } },
                    y: { ticks: { color: initial.text }, grid: { display: false } }
                }
            }
        });
        charts.push(unitChart);
    }
    @endif

    new MutationObserver(() => {
        const c = getColors();
        charts.forEach(ch => {
            if (ch.options.plugins?.legend?.labels) ch.options.plugins.legend.labels.color = c.text;
            if (ch.options.plugins?.title) ch.options.plugins.title.color = c.text;
            if (ch.options.scales?.x) {
                ch.options.scales.x.ticks.color = c.text;
                ch.options.scales.x.grid.color = c.grid;
            }
            if (ch.options.scales?.y) {
                ch.options.scales.y.ticks.color = c.text;
            }
            ch.update('none');
        });
    }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
});
</script>
@endpush
@endif