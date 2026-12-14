@extends('layouts.app')
@section('title', 'Pengaturan Email')
@section('page-title', 'Pengaturan Email')

@push('styles')
<style>
    .notif-settings-wrap {
        max-width: 820px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .notif-card {
        background: var(--card-bg, #ffffff);
        border: 1px solid var(--border-color, #e2e8f0);
        border-radius: 14px;
        padding: 1.5rem;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
    body.dark-mode .notif-card {
        background: var(--card-bg, #1e293b);
        border-color: rgba(148, 163, 184, 0.2);
    }
    .notif-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding-bottom: 1.1rem;
        margin-bottom: 1.1rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .notif-card-header {
        border-bottom-color: rgba(148, 163, 184, 0.16);
    }
    .notif-title-group h2 {
        margin: 0 0 0.25rem;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary, #0f172a);
    }
    .notif-title-group p {
        margin: 0;
        font-size: 0.875rem;
        color: #64748b;
    }
    body.dark-mode .notif-title-group h2 { color: #f8fafc; }
    body.dark-mode .notif-title-group p { color: #94a3b8; }

    .notif-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .notif-status-pill.is-verified {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #86efac;
    }
    .notif-status-pill.is-unverified {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
    }
    body.dark-mode .notif-status-pill.is-verified {
        background: rgba(22, 101, 52, 0.35);
        color: #86efac;
        border-color: rgba(134, 239, 172, 0.3);
    }
    body.dark-mode .notif-status-pill.is-unverified {
        background: rgba(146, 64, 14, 0.35);
        color: #fcd34d;
        border-color: rgba(252, 211, 77, 0.3);
    }

    .notif-account-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding: 1rem 1.15rem;
        border-radius: 10px;
        background: var(--surface-muted, #f8fafc);
        border: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .notif-account-box {
        background: rgba(15, 23, 42, 0.55);
        border-color: rgba(148, 163, 184, 0.18);
    }
    .notif-account-meta span {
        display: block;
        font-size: 0.78rem;
        color: #64748b;
        margin-bottom: 2px;
    }
    .notif-account-meta strong {
        font-size: 0.98rem;
        color: var(--text-primary, #0f172a);
        word-break: break-all;
    }
    body.dark-mode .notif-account-meta strong { color: #f8fafc; }

    /* Master Toggle Row */
    .notif-master-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.15rem;
        border-radius: 12px;
        border: 1px solid var(--border-color, #cbd5e1);
        background: var(--card-bg, #ffffff);
        cursor: pointer;
        min-height: 56px;
        margin-bottom: 1.25rem;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .notif-master-toggle:hover {
        border-color: #3b82f6;
    }
    body.dark-mode .notif-master-toggle {
        background: rgba(15, 23, 42, 0.45);
        border-color: rgba(148, 163, 184, 0.25);
    }
    .notif-master-info strong {
        display: block;
        font-size: 0.96rem;
        color: var(--text-primary, #0f172a);
    }
    .notif-master-info span {
        display: block;
        font-size: 0.82rem;
        color: #64748b;
        margin-top: 2px;
    }
    body.dark-mode .notif-master-info strong { color: #f8fafc; }
    body.dark-mode .notif-master-info span { color: #94a3b8; }

    /* Custom Accessible Switch */
    .sinadas-switch {
        position: relative;
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
        width: 48px;
        height: 26px;
    }
    .sinadas-switch input {
        opacity: 0;
        width: 48px;
        height: 26px;
        margin: 0;
        position: absolute;
        inset: 0;
        cursor: pointer;
        z-index: 2;
    }
    .sinadas-switch-track {
        width: 48px;
        height: 26px;
        border-radius: 999px;
        background: #cbd5e1;
        transition: background-color 0.2s ease;
        position: relative;
    }
    .sinadas-switch-track::after {
        content: "";
        position: absolute;
        top: 3px;
        left: 3px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 2px 4px rgba(15, 23, 42, 0.2);
        transition: transform 0.2s ease;
    }
    .sinadas-switch input:checked + .sinadas-switch-track {
        background: #2563eb;
    }
    .sinadas-switch input:checked + .sinadas-switch-track::after {
        transform: translateX(22px);
    }
    .sinadas-switch input:focus-visible + .sinadas-switch-track {
        outline: 2px solid #2563eb;
        outline-offset: 2px;
    }

    /* Category Grid */
    .notif-cat-heading {
        font-size: 0.88rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        margin: 0 0 0.75rem;
    }
    body.dark-mode .notif-cat-heading { color: #cbd5e1; }

    .notif-cat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
        gap: 0.85rem;
    }
    .notif-cat-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.85rem;
        padding: 0.95rem 1rem;
        border-radius: 12px;
        border: 1px solid var(--border-color, #e2e8f0);
        background: var(--surface-muted, #f8fafc);
        cursor: pointer;
        min-height: 64px;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .notif-cat-item:hover {
        border-color: #93c5fd;
        background: rgba(37, 99, 235, 0.04);
    }
    body.dark-mode .notif-cat-item {
        background: rgba(15, 23, 42, 0.45);
        border-color: rgba(148, 163, 184, 0.18);
    }
    body.dark-mode .notif-cat-item:hover {
        border-color: #60a5fa;
    }
    .notif-cat-left {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }
    .notif-cat-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: rgba(37, 99, 235, 0.1);
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }
    body.dark-mode .notif-cat-icon {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
    }
    .notif-cat-text strong {
        display: block;
        font-size: 0.92rem;
        color: var(--text-primary, #0f172a);
    }
    .notif-cat-text small {
        display: block;
        font-size: 0.79rem;
        color: #64748b;
        line-height: 1.4;
        margin-top: 2px;
    }
    body.dark-mode .notif-cat-text strong { color: #f8fafc; }
    body.dark-mode .notif-cat-text small { color: #94a3b8; }

    .notif-actions-bar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.35rem;
        padding-top: 1.1rem;
        border-top: 1px solid var(--border-color, #e2e8f0);
    }
    body.dark-mode .notif-actions-bar {
        border-top-color: rgba(148, 163, 184, 0.16);
    }
    .notif-actions-bar .btn {
        min-height: 44px;
        padding: 0 1.35rem;
    }

    @media (max-width: 640px) {
        .notif-card { padding: 1.1rem; }
        .notif-cat-grid { grid-template-columns: 1fr; }
        .notif-actions-bar .btn { width: 100%; }
    }
</style>
@endpush

@section('content')
@php
    $categoryDescriptions = [
        'requests' => ['icon' => '📋', 'desc' => 'Verifikasi pengajuan baru, keputusan persetujuan pimpinan, dan pencairan dana.'],
        'borrowings' => ['icon' => '🔄', 'desc' => 'Permohonan peminjaman aset, persetujuan unit, dan pengingat jatuh tempo.'],
        'maintenances' => ['icon' => '🛠️', 'desc' => 'Tiket pemeliharaan rutin, laporan darurat (emergensi), dan hasil penanganan.'],
        'intangible' => ['icon' => '🔐', 'desc' => 'Pengingat masa berlaku lisensi software, domain, hosting, dan sertifikat digital.'],
    ];
@endphp

<div class="notif-settings-wrap">
    <div class="notif-card">
        <div class="notif-card-header">
            <div class="notif-title-group">
                <h2>Notifikasi Email</h2>
                <p>Kelola alamat email penerima dan pilih jenis pemberitahuan operasional SINADAS yang masuk ke kotak masuk Anda.</p>
            </div>
            <span class="notif-status-pill {{ $user->email_verified_at ? 'is-verified' : 'is-unverified' }}">
                <span>{{ $user->email_verified_at ? '✓' : '!' }}</span>
                <span>Status: {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum terverifikasi' }}</span>
            </span>
        </div>

        <div class="notif-account-box">
            <div class="notif-account-meta">
                <span>Email akun terdaftar ({{ $user->level }})</span>
                <strong>{{ $user->email }}</strong>
            </div>
            @if(!$user->email_verified_at)
                <form method="POST" action="{{ route('profile.notifications.verification.send') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="min-height:44px;">
                        {{ $verificationSent ? 'Kirim ulang email verifikasi' : 'Kirim email verifikasi' }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('profile.notifications.update') }}" class="notif-card">
        @csrf
        @method('PUT')

        <label class="notif-master-toggle" for="email_notifications_enabled">
            <div class="notif-master-info">
                <strong>Aktifkan Notifikasi Email</strong>
                <span>Saklar utama untuk menerima pemberitahuan tugas &amp; pembaruan status SINADAS melalui email.</span>
            </div>
            <span class="sinadas-switch">
                <input type="hidden" name="email_notifications_enabled" value="0">
                <input type="checkbox" id="email_notifications_enabled" name="email_notifications_enabled" value="1"
                    @checked(old('email_notifications_enabled', $user->email_notifications_enabled))>
                <span class="sinadas-switch-track"></span>
            </span>
        </label>

        <h3 class="notif-cat-heading">Preferensi kategori</h3>

        <div class="notif-cat-grid">
            @foreach($categories as $category => $label)
                @php
                    $meta = $categoryDescriptions[$category] ?? ['icon' => '🔔', 'desc' => 'Pemberitahuan aktivitas modul ' . $label . '.'];
                    $checked = (bool) old("preferences.{$category}", $preferences[$category] ?? true);
                @endphp
                <label class="notif-cat-item" for="pref_{{ $category }}">
                    <div class="notif-cat-left">
                        <span class="notif-cat-icon" aria-hidden="true">{{ $meta['icon'] }}</span>
                        <div class="notif-cat-text">
                            <strong>{{ $label }}</strong>
                            <small>{{ $meta['desc'] }}</small>
                        </div>
                    </div>
                    <span class="sinadas-switch">
                        <input type="hidden" name="preferences[{{ $category }}]" value="0">
                        <input type="checkbox" id="pref_{{ $category }}" name="preferences[{{ $category }}]" value="1"
                            @checked($checked)>
                        <span class="sinadas-switch-track"></span>
                    </span>
                </label>
            @endforeach
        </div>

        <div class="notif-actions-bar">
            <button type="submit" class="btn btn-primary">Simpan preferensi</button>
        </div>
    </form>
</div>
@endsection