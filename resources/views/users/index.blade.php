@extends('layouts.app')

@section('title', 'Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
    <div class="data-table-container usr-compact-card">
        {{-- ===== HEADER + TOMBOL TAMBAH + PENCARIAN & FILTER PADAT ===== --}}
        <div class="table-header usr-header">
            <div class="usr-header-top">
                <h3 class="table-title" style="margin: 0;">Manajemen Pengguna</h3>
                @can('create', App\Models\User::class)
                    <a href="{{ route('users.create') }}" class="btn btn-primary usr-add-btn">+ Tambah Pengguna</a>
                @endcan
            </div>

            <form method="GET" action="{{ route('users.index') }}" id="userFilterForm" class="usr-filter-grid">
                <div class="search-box usr-search-box">
                    <span class="search-icon" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </span>
                    <input type="text"
                        name="search"
                        id="userSearchInput"
                        class="search-input"
                        value="{{ request('search') }}"
                        placeholder="Cari nama, username, email..."
                        onkeydown="if(event.key==='Enter'){event.preventDefault();this.form.submit();}">
                </div>

                <div class="usr-filter-cell">
                    <select name="level" onchange="this.form.submit()" class="form-control">
                        <option value="">Semua Level / Role</option>
                        @foreach ($levels ?? [] as $lvl)
                            <option value="{{ $lvl }}" {{ request('level') === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="usr-filter-cell">
                    <select name="unit_id" onchange="this.form.submit()" class="form-control">
                        <option value="">Semua Unit</option>
                        @foreach ($units as $unit)
                            <option value="{{ $unit->id }}" {{ request('unit_id') == $unit->id ? 'selected' : '' }}>
                                {{ $unit->category }}: {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="usr-filter-cell">
                    <select name="status" onchange="this.form.submit()" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ request('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="usr-filter-cell">
                    <select name="per_page" onchange="this.form.submit()" class="form-control">
                        @foreach ([10, 15, 25, 50, 100] as $n)
                            <option value="{{ $n }}" {{ request('per_page', 10) == $n ? 'selected' : '' }}>
                                {{ $n }} / hal
                            </option>
                        @endforeach
                    </select>
                </div>

                @if (request()->anyFilled(['search', 'level', 'unit_id', 'status']))
                    <a href="{{ route('users.index') }}" class="btn btn-secondary usr-reset-btn">Reset</a>
                @endif
            </form>
        </div>

        {{-- ===== TABEL PADAT ===== --}}
        <div class="table-wrapper">
            <table class="data-table usr-table">
                <thead>
                    <tr>
                        <th style="width: 48px;">ID</th>
                        <th style="width: 54px;">Foto</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th>Unit</th>
                        <th>Status</th>
                        <th style="width: 1%; white-space: nowrap;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><strong>{{ $user->id }}</strong></td>
                            <td>
                                <img src="{{ $user->avatar ? Storage::url($user->avatar) : asset('assets/admin.png') }}"
                                    alt="{{ $user->name }}"
                                    class="usr-avatar">
                            </td>
                            <td style="font-weight: 600;">{{ $user->name }}</td>
                            <td style="color: var(--text-secondary);">{{ $user->username }}</td>
                            <td><span class="status-badge available">{{ $user->roleDisplayLabel() }}</span></td>
                            <td>{{ $user->unit->name ?? '-' }}@if($user->level === 'Mahasiswa' && $user->rombel)<div style="font-size:0.74rem;color:var(--primary-color);font-weight:700;">Rombel: {{ $user->rombel }}</div>@endif</td>
                            <td>
                                <span class="status-badge {{ $user->status === 'Aktif' ? 'available' : 'maintenance' }}">
                                    {{ $user->status }}
                                </span>
                            </td>
                            <td style="white-space: nowrap;">
                                <div class="action-buttons usr-actions">
                                    @can('update', $user)
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-secondary">Edit</a>
                                    @endcan
                                    @can('delete', $user)
                                    @if ($user->id !== 1)
                                        <form action="{{ route('users.destroy', $user) }}" method="POST"
                                            style="display: inline;"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 1.75rem; color: var(--text-secondary);">
                                Tidak ada data pengguna yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ===== PAGINATION RINGKAS ===== --}}
        @if ($users->total() > 0)
            <div class="usr-pagination-bar">
                <div style="color: var(--text-secondary); font-size: 0.82rem;">
                    Menampilkan <strong>{{ $users->firstItem() }}</strong>&ndash;<strong>{{ $users->lastItem() }}</strong>
                    dari <strong>{{ $users->total() }}</strong> pengguna
                </div>

                @if ($users->hasPages())
                    <div class="usr-page-links">
                        @if ($users->onFirstPage())
                            <span class="usr-page-btn disabled">&laquo; Prev</span>
                        @else
                            <a href="{{ $users->previousPageUrl() }}" class="usr-page-btn">&laquo; Prev</a>
                        @endif

                        @foreach ($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                            @if ($page == $users->currentPage())
                                <span class="usr-page-btn active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="usr-page-btn">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($users->hasMorePages())
                            <a href="{{ $users->nextPageUrl() }}" class="usr-page-btn">Next &raquo;</a>
                        @else
                            <span class="usr-page-btn disabled">Next &raquo;</span>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .usr-header {
        flex-direction: column !important;
        align-items: stretch !important;
        padding: 0.9rem 1.25rem !important;
        gap: 0.7rem !important;
    }
    .usr-header-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
    }
    .usr-add-btn {
        min-height: 36px !important;
        padding: 0.38rem 0.85rem !important;
        font-size: 0.82rem !important;
    }
    .usr-filter-grid {
        display: grid;
        grid-template-columns: minmax(180px, 1.8fr) minmax(140px, 1.1fr) minmax(160px, 1.35fr) minmax(120px, 0.9fr) minmax(95px, 0.8fr) auto;
        gap: 0.55rem;
        align-items: center;
    }
    .usr-search-box {
        width: 100% !important;
        min-width: 0 !important;
    }
    .usr-search-box .search-input {
        height: 36px !important;
        min-height: 36px !important;
        font-size: 0.82rem !important;
    }
    .usr-filter-cell {
        min-width: 0;
    }
    .usr-filter-cell .form-control,
    .usr-filter-cell .ss-wrapper,
    .usr-filter-cell .ss-trigger {
        width: 100% !important;
        min-width: 0 !important;
        height: 36px !important;
        min-height: 36px !important;
        font-size: 0.82rem !important;
        padding-top: 0.3rem !important;
        padding-bottom: 0.3rem !important;
    }
    .usr-reset-btn {
        height: 36px !important;
        min-height: 36px !important;
        padding: 0.3rem 0.75rem !important;
        font-size: 0.8rem !important;
    }
    .usr-table th {
        padding: 0.55rem 0.75rem !important;
        font-size: 0.76rem !important;
    }
    .usr-table td {
        padding: 0.42rem 0.75rem !important;
        font-size: 0.84rem !important;
        vertical-align: middle !important;
    }
    .usr-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
        display: block;
    }
    .usr-actions {
        gap: 0.35rem !important;
    }
    .usr-actions .btn {
        min-height: 30px !important;
        padding: 0.25rem 0.65rem !important;
        font-size: 0.78rem !important;
    }
    .usr-pagination-bar {
        padding: 0.7rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        border-top: 1px solid var(--border-color);
    }
    .usr-page-links {
        display: flex;
        gap: 0.25rem;
        align-items: center;
    }
    .usr-page-btn {
        padding: 0.32rem 0.68rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        background: var(--card-background);
        color: var(--text-primary);
        text-decoration: none;
        font-size: 0.8rem;
    }
    .usr-page-btn.active {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: #ffffff;
        font-weight: 700;
    }
    .usr-page-btn.disabled {
        background: var(--light-bg);
        color: var(--text-secondary);
        opacity: 0.6;
        cursor: not-allowed;
    }
    body.dark-mode .usr-page-btn {
        background: #1e293b;
        border-color: #334155;
        color: #f1f5f9;
    }
    body.dark-mode .usr-page-btn.active {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: #ffffff;
    }
    @media screen and (max-width: 1100px) {
        .usr-filter-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .usr-search-box {
            grid-column: 1 / -1;
        }
    }
    @media screen and (max-width: 640px) {
        .usr-header {
            padding: 0.75rem 0.9rem !important;
        }
        .usr-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.45rem;
        }
        .usr-search-box {
            grid-column: 1 / -1;
        }
        .usr-table th,
        .usr-table td {
            padding: 0.38rem 0.55rem !important;
            font-size: 0.8rem !important;
        }
    }

    .data-table td .action-buttons.usr-actions {
        display: inline-flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 0.35rem !important;
        width: auto !important;
    }
    .data-table td .action-buttons.usr-actions form {
        display: inline-flex !important;
        width: auto !important;
        margin: 0 !important;
    }
    .data-table td .action-buttons.usr-actions .btn {
        display: inline-flex !important;
        width: auto !important;
        height: 28px !important;
        min-height: 28px !important;
        padding: 0.2rem 0.62rem !important;
        font-size: 0.76rem !important;
        white-space: nowrap !important;
    }
</style>
@endpush