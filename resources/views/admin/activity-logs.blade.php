@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas Sistem')

@section('content')
    <div class="data-table-container">
        <div class="table-header" style="flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 class="table-title">Riwayat Aktivitas per Modul</h3>
                <p style="margin: 0.25rem 0 0; font-size: 0.85rem; color: var(--text-secondary);">
                    Pilih kontainer modul di bawah untuk memantau jejak aktivitas setiap alur secara terpisah.
                </p>
            </div>

            <form action="{{ route('activity-logs.index') }}" method="GET" style="display: flex; gap: 0.5rem; align-items: center;">
                @if ($activeModule !== 'all')
                    <input type="hidden" name="module" value="{{ $activeModule }}">
                @endif
                <input type="text" name="search" class="form-control" placeholder="Cari pengguna, aksi, atau deskripsi..." value="{{ request('search') }}" style="min-width: 250px;">
                <button type="submit" class="btn btn-primary">&#128269; Cari</button>
                @if (request()->filled('search'))
                    <a href="{{ route('activity-logs.index', $activeModule !== 'all' ? ['module' => $activeModule] : []) }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>
        </div>

        {{-- KONTAINER TAB MODUL --}}
        <div style="display: flex; gap: 0.5rem; padding: 1rem 1.5rem; background: #f8fafc; border-bottom: 1px solid var(--border-color); overflow-x: auto;">
            <a href="{{ route('activity-logs.index', request()->filled('search') ? ['search' => request('search')] : []) }}"
               style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.55rem 0.95rem; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: 600; white-space: nowrap; border: 1px solid {{ $activeModule === 'all' ? '#2563eb' : '#e2e8f0' }}; background: {{ $activeModule === 'all' ? '#2563eb' : '#ffffff' }}; color: {{ $activeModule === 'all' ? '#ffffff' : '#334155' }};">
                <span>&#128202; Semua Modul</span>
                <span style="padding: 0.1rem 0.5rem; border-radius: 999px; font-size: 0.75rem; background: {{ $activeModule === 'all' ? 'rgba(255,255,255,0.22)' : '#e2e8f0' }}; color: {{ $activeModule === 'all' ? '#ffffff' : '#475569' }};">
                    {{ $totalAll }}
                </span>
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
                   style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.55rem 0.95rem; border-radius: 8px; text-decoration: none; font-size: 0.85rem; font-weight: 600; white-space: nowrap; border: 1px solid {{ $isActive ? '#2563eb' : '#e2e8f0' }}; background: {{ $isActive ? '#2563eb' : '#ffffff' }}; color: {{ $isActive ? '#ffffff' : '#334155' }};">
                    <span>{!! $meta['icon'] !!} {{ $meta['label'] }}</span>
                    <span style="padding: 0.1rem 0.5rem; border-radius: 999px; font-size: 0.75rem; background: {{ $isActive ? 'rgba(255,255,255,0.22)' : '#e2e8f0' }}; color: {{ $isActive ? '#ffffff' : '#475569' }};">
                        {{ $count }}
                    </span>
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
                                $modMeta = $modules[$log->module] ?? ['label' => ucfirst($log->module ?? 'Sistem'), 'icon' => '&#128196;'];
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
                                        <span style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.78rem; font-weight: 600; padding: 0.2rem 0.6rem; border-radius: 6px; background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; white-space: nowrap;">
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