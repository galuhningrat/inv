@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas Sistem')

@push('styles')
<style>
    .act-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .act-header {
        border-bottom-color: #334155;
    }
    .act-search-form {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        flex-wrap: wrap;
    }
    .act-search-form .form-control {
        min-width: 250px;
        min-height: 40px;
        border-radius: 9px;
    }
    .act-tabs-bar {
        display: flex;
        gap: 0.45rem;
        padding: 0.85rem 1.5rem;
        background: var(--light-bg, #f8fafc);
        border-bottom: 1px solid var(--border-color, #e2e8f0);
        overflow-x: auto;
    }
    body.dark-mode .act-tabs-bar {
        background: #0f172a;
        border-bottom-color: #334155;
    }
    .act-tab-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.48rem 0.9rem;
        border-radius: 9px;
        text-decoration: none;
        font-size: 0.83rem;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid var(--border-color, #cbd5e1);
        background: var(--card-bg, #ffffff);
        color: var(--text-primary);
        transition: all 0.15s ease;
    }
    body.dark-mode .act-tab-pill {
        background: #1e293b;
        border-color: #334155;
        color: #e2e8f0;
    }
    .act-tab-pill.is-active {
        background: var(--primary-color, #2563eb) !important;
        border-color: var(--primary-color, #2563eb) !important;
        color: #ffffff !important;
    }
    .act-tab-count {
        padding: 0.1rem 0.5rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        background: rgba(148, 163, 184, 0.18);
    }
    .act-tab-pill.is-active .act-tab-count {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }
    .act-mod-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.22rem 0.62rem;
        border-radius: 7px;
        background: var(--light-bg, #f1f5f9);
        color: var(--text-primary);
        border: 1px solid var(--border-color, #cbd5e1);
        white-space: nowrap;
    }
    body.dark-mode .act-mod-badge {
        background: #0f172a;
        border-color: #334155;
        color: #cbd5e1;
    }

    @media (max-width: 768px) {
        .act-header {
            padding: 1rem;
        }
        .act-search-form {
            width: 100%;
        }
        .act-search-form .form-control {
            min-width: 0;
            flex: 1;
        }
        .act-tabs-bar {
            padding: 0.75rem 1rem;
        }
    }
</style>
@endpush

@section('content')
    <div class="data-table-container">
        <div class="act-header">
            <div>
                <h3 class="table-title" style="margin: 0;">Riwayat Aktivitas per Modul</h3>
                <p style="margin: 0.25rem 0 0; font-size: 0.84rem; color: var(--text-secondary);">
                    Pantau jejak audit setiap modul operasional secara terpisah dan real-time.
                </p>
            </div>

            <form action="{{ route('activity-logs.index') }}" method="GET" class="act-search-form" data-no-mobile-drawer="1">
                @if ($activeModule !== 'all')
                    <input type="hidden" name="module" value="{{ $activeModule }}">
                @endif
                <input type="text" name="search" class="form-control" placeholder="Cari pengguna, aksi, atau deskripsi..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary" style="min-height: 40px;">Cari</button>
                @if (request()->filled('search'))
                    <a href="{{ route('activity-logs.index', $activeModule !== 'all' ? ['module' => $activeModule] : []) }}" class="btn btn-secondary" style="min-height: 40px;">Reset</a>
                @endif
            </form>
        </div>

        <div class="act-tabs-bar">
            <a href="{{ route('activity-logs.index', request()->filled('search') ? ['search' => request('search')] : []) }}"
               class="act-tab-pill {{ $activeModule === 'all' ? 'is-active' : '' }}">
                <span>Semua Modul</span>
                <span class="act-tab-count">{{ $totalAll }}</span>
            </a>

            @foreach ($modules as $key => $meta)
                @php
                    $isActive = $activeModule === $key;
                    $count = $counts[$key] ?? 0;
                    $params = ['module' => $key];
                    if (request()->filled('search')) {
                        $params['search'] = request('search');
                    }
                @endphp
                <a href="{{ route('activity-logs.index', $params) }}"
                   class="act-tab-pill {{ $isActive ? 'is-active' : '' }}">
                    <span>{!! $meta['icon'] !!} {{ $meta['label'] }}</span>
                    <span class="act-tab-count">{{ $count }}</span>
                </a>
            @endforeach
        </div>

        <div style="padding: 1.25rem 1.5rem;">
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width: 165px;">Waktu</th>
                            @if ($activeModule === 'all')
                                <th style="width: 195px;">Kontainer Modul</th>
                            @endif
                            <th>Pengguna</th>
                            <th>Aksi</th>
                            <th>Deskripsi</th>
                            <th style="width: 120px;">IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @php
                                $modMeta = $modules[$log->module] ?? ['label' => ucfirst($log->module ?? 'Sistem'), 'icon' => ''];
                                $badgeClass = match (true) {
                                    in_array($log->action, ['CREATE', 'IMPORT', 'REQUEST_CREATED', 'REQUEST_APPROVED', 'REQUEST_RECEIVED', 'INTANGIBLE_CREATED', 'BORROWING_APPROVED', 'MAINTENANCE_COMPLETED']) => 'available',
                                    in_array($log->action, ['UPDATE', 'REQUEST_VERIFIED', 'REQUEST_DISBURSED', 'REQUEST_CONFIRMED', 'ITEM_DECIDED']) => 'borrowed',
                                    in_array($log->action, ['DELETE', 'BULK_DELETE', 'REQUEST_REJECTED', 'BORROWING_REJECTED']) => 'maintenance',
                                    default => 'pending',
                                };
                            @endphp
                            <tr>
                                <td style="font-size: 0.8rem; color: var(--text-secondary);">
                                    {{ $log->created_at->format('d M Y, H:i') }} WIB
                                </td>
                                @if ($activeModule === 'all')
                                    <td>
                                        <span class="act-mod-badge">
                                            {!! $modMeta['icon'] !!} {{ $modMeta['label'] }}
                                        </span>
                                    </td>
                                @endif
                                <td>
                                    <strong>{{ $log->user->name ?? 'Sistem' }}</strong><br>
                                    <small style="color: var(--text-secondary);">{{ $log->user->level ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="status-badge {{ $badgeClass }}">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td style="font-size: 0.85rem;" title="{{ $log->description }}">
                                    {{ \Illuminate\Support\Str::limit($log->description, 65, '...') }}
                                </td>
                                <td style="font-family: monospace; font-size: 0.8rem; color: var(--text-secondary);">
                                    {{ $log->ip_address }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $activeModule === 'all' ? 6 : 5 }}" style="text-align: center; padding: 2.5rem; color: var(--text-secondary);">
                                    Belum ada aktivitas tercatat pada kontainer modul ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1rem;">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
@endsection