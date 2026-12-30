@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@push('styles')
<style>
    .profile-page {
        max-width: 1080px;
        margin: 0 auto;
        padding: 1.25rem;
        color: var(--text-primary);
    }
    .profile-hero,
    .profile-card {
        border: 1px solid var(--border-color);
        border-radius: 16px;
        background: var(--card-bg, #ffffff);
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }
    body.dark-mode .profile-hero,
    body.dark-mode .profile-card {
        background: #1e293b;
        border-color: #334155;
    }
    .profile-hero {
        display: flex;
        align-items: center;
        gap: 1.15rem;
        padding: 1.35rem;
        margin-bottom: 1.1rem;
    }
    .profile-avatar {
        width: 78px;
        height: 78px;
        flex: 0 0 78px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid rgba(37, 99, 235, 0.25);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
    }
    .profile-hero-copy {
        min-width: 0;
        flex: 1;
    }
    .profile-hero-copy h2 {
        margin: 0 0 0.2rem;
        font-size: 1.25rem;
        font-weight: 800;
        overflow-wrap: anywhere;
    }
    .profile-hero-email {
        margin: 0 0 0.55rem;
        font-size: 0.85rem;
        color: var(--text-secondary);
        overflow-wrap: anywhere;
    }
    .profile-badges {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.4rem;
    }
    .profile-role-pill {
        display: inline-flex;
        align-items: center;
        min-height: 26px;
        padding: 0 0.7rem;
        border-radius: 999px;
        background: rgba(37, 99, 235, 0.12);
        color: var(--primary-color, #2563eb);
        font-size: 0.76rem;
        font-weight: 700;
    }
    .profile-unit-pill {
        display: inline-flex;
        align-items: center;
        min-height: 26px;
        padding: 0 0.7rem;
        border-radius: 999px;
        background: var(--light-bg, #f1f5f9);
        border: 1px solid var(--border-color, #e2e8f0);
        color: var(--text-secondary);
        font-size: 0.76rem;
        font-weight: 600;
    }
    body.dark-mode .profile-unit-pill {
        background: #0f172a;
        border-color: #334155;
        color: #cbd5e1;
    }

    .profile-layout {
        display: grid;
        grid-template-columns: 230px minmax(0, 1fr);
        gap: 1.1rem;
        align-items: start;
    }
    .profile-section-nav {
        position: sticky;
        top: calc(var(--sinadas-navbar-h, 64px) + 14px);
        display: grid;
        gap: 0.35rem;
        padding: 0.65rem;
    }
    .profile-nav-btn {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        width: 100%;
        min-height: 44px;
        padding: 0.55rem 0.8rem;
        border: 1px solid transparent;
        border-radius: 10px;
        background: transparent;
        color: var(--text-primary);
        font-family: inherit;
        font-size: 0.85rem;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .profile-nav-btn:hover {
        background: var(--light-bg, #f1f5f9);
    }
    body.dark-mode .profile-nav-btn:hover {
        background: #0f172a;
    }
    .profile-nav-btn.is-active {
        background: var(--primary-color, #2563eb);
        color: #ffffff;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
    }

    .profile-content {
        display: grid;
        gap: 1.1rem;
        min-width: 0;
    }
    .profile-card {
        padding: 1.35rem;
    }
    .profile-card h2 {
        margin: 0 0 0.3rem;
        font-size: 1.12rem;
        font-weight: 800;
    }
    .profile-card-intro {
        margin: 0 0 1.1rem;
        color: var(--text-secondary);
        font-size: 0.86rem;
        line-height: 1.5;
    }
    .profile-readonly-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .profile-readonly-item {
        min-width: 0;
        padding: 0.78rem 0.9rem;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        background: var(--light-bg, #f8fafc);
    }
    body.dark-mode .profile-readonly-item {
        background: #0f172a;
        border-color: #334155;
    }
    .profile-readonly-item span {
        display: block;
        margin-bottom: 0.2rem;
        color: var(--text-secondary);
        font-size: 0.74rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .profile-readonly-item strong {
        display: block;
        overflow-wrap: anywhere;
        font-size: 0.9rem;
    }
    .profile-admin-note {
        padding: 0.75rem 0.95rem;
        margin: 0 0 1.15rem;
        border-left: 3px solid var(--primary-color, #2563eb);
        border-radius: 8px;
        background: rgba(37, 99, 235, 0.06);
        color: var(--text-secondary);
        font-size: 0.82rem;
        line-height: 1.45;
    }

    .profile-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }
    .profile-field {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        min-width: 0;
    }
    .profile-field label {
        font-size: 0.84rem;
        font-weight: 700;
    }
    .profile-field input[type="text"],
    .profile-field input[type="email"],
    .profile-field input[type="tel"],
    .profile-field input[type="email"], .profile-field input[type="tel"], .profile-field input[type="password"] {
        width: 100%;
        min-height: 44px;
        padding: 0.58rem 0.85rem;
        border: 1.5px solid var(--border-color, #cbd5e1);
        border-radius: 10px;
        background: var(--card-bg, #ffffff);
        color: var(--text-primary, #0f172a);
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif !important;
        font-size: 0.9rem !important;
        font-weight: 500;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .profile-field input[type="text"]:focus,
    .profile-field input[type="password"]:focus {
        outline: none;
        border-color: var(--primary-color, #2563eb);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }
    body.dark-mode .profile-field input[type="text"],
    .profile-field input[type="email"],
    .profile-field input[type="tel"],
    body.dark-mode .profile-field input[type="email"], .profile-field input[type="tel"], .profile-field input[type="password"] {
        background: #0f172a;
        border-color: #334155;
    }
    .profile-file-picker {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        min-height: 44px;
        padding: 0.45rem 0.75rem;
        border: 1.5px dashed var(--border-color, #cbd5e1);
        border-radius: 9px;
        background: var(--light-bg, #f8fafc);
        cursor: pointer;
    }
    body.dark-mode .profile-file-picker {
        background: #0f172a;
        border-color: #334155;
    }
    .profile-file-btn {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.7rem;
        border-radius: 7px;
        background: rgba(37, 99, 235, 0.12);
        color: var(--primary-color, #2563eb);
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .profile-file-name {
        font-size: 0.8rem;
        color: var(--text-secondary);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .profile-field small {
        color: var(--text-secondary);
        font-size: 0.76rem;
        line-height: 1.4;
    }
    .profile-field-error {
        color: #dc2626;
        font-size: 0.78rem;
    }
    body.dark-mode .profile-field-error {
        color: #fca5a5;
    }
    .profile-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.55rem;
        margin-top: 1.15rem;
    }
    .profile-form-actions .btn {
        min-height: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 9px;
        font-weight: 600;
    }

    .profile-password-fields {
        display: grid;
        gap: 0.9rem;
        max-width: 540px;
    }
    .profile-password-control {
        position: relative;
        display: flex;
        align-items: center;
    }
    .profile-password-control input {
        width: 100%;
        padding-right: 2.85rem !important;
    }
    .profile-password-toggle {
        position: absolute;
        right: 0.35rem;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: var(--text-secondary, #64748b);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .profile-password-toggle:hover {
        background: rgba(148, 163, 184, 0.15);
        color: var(--text-primary);
    }

    .profile-notification-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .profile-notification-row p {
        margin: 0.25rem 0 0;
        color: var(--text-secondary);
        font-size: 0.85rem;
        line-height: 1.45;
    }

    .sig-pad-shell {
        border: 1.5px dashed #94a3b8;
        border-radius: 12px;
        background: #ffffff;
        padding: 0.85rem;
        margin-top: 0.5rem;
    }
    .sig-pad-canvas-wrap {
        position: relative;
        width: 100%;
        height: 190px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        overflow: hidden;
        touch-action: none;
    }
    .sig-pad-canvas {
        display: block;
        width: 100%;
        height: 100%;
        cursor: crosshair;
        touch-action: none;
    }
    .sig-pad-baseline {
        position: absolute;
        left: 10%;
        right: 10%;
        bottom: 34px;
        border-bottom: 1px dashed #cbd5e1;
        pointer-events: none;
    }
    .sig-saved-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background: #ffffff;
        margin-bottom: 0.75rem;
    }
    .sig-saved-box img {
        max-height: 115px;
        max-width: 100%;
        object-fit: contain;
    }
    .sig-pad-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.65rem;
        margin-top: 0.8rem;
    }
    .sig-pad-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
        width: 100%;
    }
    .sig-pad-actions > *:last-child:nth-child(odd) {
        grid-column: 1 / -1;
    }

    @media (max-width: 768px) {
        .profile-page {
            padding: 0.85rem;
        }
        .profile-layout {
            grid-template-columns: minmax(0, 1fr);
        }
        .profile-section-nav {
            position: static;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.45rem;
            padding: 0.6rem;
        }
        .profile-nav-btn {
            justify-content: center;
            text-align: center;
            padding: 0.5rem 0.6rem;
            font-size: 0.82rem;
            min-height: 42px;
        }
        .profile-readonly-grid,
        .profile-form-grid {
            grid-template-columns: minmax(0, 1fr);
        }
        .profile-card {
            padding: 1.05rem;
        }
        .profile-hero {
            padding: 1rem;
            gap: 0.85rem;
        }
        .profile-avatar {
            width: 64px;
            height: 64px;
            flex-basis: 64px;
        }
        .profile-form-actions {
            justify-content: stretch;
        }
        .profile-form-actions .btn,
        .profile-notification-row .btn {
            width: 100%;
            min-height: 44px;
            justify-content: center;
        }
        .sig-pad-actions .btn {
            width: 100%;
            min-height: 44px;
            justify-content: center;
        }
    }
    #profile-name,
    .profile-field input[type="text"],
    .profile-field input[type="email"],
    .profile-field input[type="tel"],
    .profile-field input[type="email"], .profile-field input[type="tel"], .profile-field input[type="password"] {
        width: 100% !important;
        min-height: 44px !important;
        padding: 0.62rem 0.95rem !important;
        border: 1.5px solid var(--border-color, #cbd5e1) !important;
        border-radius: 10px !important;
        background: var(--card-bg, #ffffff) !important;
        color: var(--text-primary, #0f172a) !important;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif !important;
        font-size: 0.9rem !important;
        font-weight: 500 !important;
        box-shadow: none !important;
        appearance: none !important;
    }
    #profile-name:focus,
    .profile-field input[type="text"]:focus,
    .profile-field input[type="email"]:focus,
    .profile-field input[type="tel"]:focus,
    .profile-field input[type="password"]:focus {
        outline: none !important;
        border-color: var(--primary-color, #2563eb) !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15) !important;
    }
    body.dark-mode #profile-name,
    body.dark-mode .profile-field input[type="text"],
    .profile-field input[type="email"],
    .profile-field input[type="tel"],
    body.dark-mode .profile-field input[type="email"], .profile-field input[type="tel"], .profile-field input[type="password"] {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    #profile-phone,
    #profile-email {
        width: 100% !important;
        min-height: 44px !important;
        padding: 0.62rem 0.95rem !important;
        border: 1.5px solid var(--border-color, #cbd5e1) !important;
        border-radius: 10px !important;
        background-color: var(--card-bg, #ffffff) !important;
        color: var(--text-primary, #0f172a) !important;
        -webkit-text-fill-color: var(--text-primary, #0f172a) !important;
        -webkit-box-shadow: 0 0 0 1000px var(--card-bg, #ffffff) inset !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif !important;
        font-size: 0.9rem !important;
        font-weight: 500 !important;
        appearance: none !important;
    }
    #profile-phone:focus,
    #profile-email:focus {
        outline: none !important;
        border-color: var(--primary-color, #2563eb) !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15) !important;
    }
    html.dark-mode #profile-phone,
    html.dark-mode #profile-email,
    body.dark-mode #profile-phone,
    body.dark-mode #profile-email {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
        -webkit-text-fill-color: #f8fafc !important;
        -webkit-box-shadow: 0 0 0 1000px #0f172a inset !important;
    }
</style>
@endpush

@section('content')
<div class="profile-page">
    @if ($errors->any())
        <div class="alert alert-danger" style="margin-bottom: 1rem;">
            Periksa kembali isian yang ditandai di bawah.
        </div>
    @endif

    <div class="profile-hero">
        <img id="heroAvatarPreview" src="{{ $user->avatar_url }}" alt="Foto Profil {{ $user->name }}" class="profile-avatar">
        <div class="profile-hero-copy">
            <h2>{{ $user->name }}</h2>
            <p class="profile-hero-email">{{ '@' . $user->username }} &bull; {{ $user->email }}</p>
            <div class="profile-badges">
                <span class="profile-role-pill">{{ $user->level }}</span>
                @if ($user->unit)
                    <span class="profile-unit-pill">{{ $user->unit->type ? $user->unit->type . ' - ' : '' }}{{ $user->unit->name }}</span>
                @endif
            </div>
        </div>
    </div>

    <div class="profile-layout">
        <div class="profile-card profile-section-nav" role="tablist" aria-label="Bagian Profil">
            <button type="button" class="profile-nav-btn is-active" data-profile-tab="identity">Identitas</button>
            <button type="button" class="profile-nav-btn" data-profile-tab="signature">Tanda Tangan</button>
            <button type="button" class="profile-nav-btn" data-profile-tab="security">Keamanan</button>
            <button type="button" class="profile-nav-btn" data-profile-tab="notifications">Notifikasi</button>
        </div>

        <div class="profile-content">
            <section class="profile-card" data-profile-panel="identity">
                <h2>Identitas Akun</h2>
                <p class="profile-card-intro">Data organisasi dikelola oleh administrator. Kamu bisa memperbarui nama lengkap maupun foto profil di sini.</p>

                <div class="profile-readonly-grid">
                    <div class="profile-readonly-item"><span>Username</span><strong>{{ $user->username }}</strong></div>
                    <div class="profile-readonly-item"><span>Email Institusi</span><strong>{{ $user->email }}</strong></div>
                    <div class="profile-readonly-item"><span>Role Sistem</span><strong>{{ $user->level }}</strong></div>
                    <div class="profile-readonly-item"><span>Unit Kerja</span><strong>{{ $user->unit ? trim(($user->unit->type ? $user->unit->type . ': ' : '') . $user->unit->name) : 'Belum ditetapkan' }}</strong></div>
                    <div class="profile-readonly-item"><span>Status Akun</span><strong>{{ $user->status }}</strong></div>
                    <div class="profile-readonly-item"><span>Verifikasi Email</span><strong>{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum terverifikasi' }}</strong></div>
                </div>

                <p class="profile-admin-note">Perubahan role, unit kerja/prodi, dan username dikelola melalui Manajemen Pengguna oleh Administrator. Data Nama, NIM/NIP/NIDN, No. HP/WhatsApp, dan Email di bawah ini menjadi data bawaan otomatis saat mengajukan peminjaman.</p>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="profile-form-grid">
                        <div class="profile-field">
                            <label for="profile-name">Nama Lengkap <span style="color:#dc2626;">*</span></label>
                            <input id="profile-name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                            <small>Otomatis menjadi Nama Peminjam bawaan di Permohonan Peminjaman.</small>
                            @error('name')<div class="profile-field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="profile-field">
                            <label for="profile-identity">{{ $user->level === 'Mahasiswa' ? 'NIM' : (in_array($user->level, ['Dosen', 'Kaprodi', 'Kalab', 'Rektor'], true) ? 'NIP / NIDN' : 'NIP / NIK') }}</label>
                            <input id="profile-identity" name="identity_number" type="text" value="{{ old('identity_number', $user->identity_number) }}" placeholder="{{ $user->level === 'Mahasiswa' ? 'Contoh: 23110042' : 'Contoh: 0415088902' }}">
                            <small>Nomor induk resmi yang tampil pada formulir &amp; surat permohonan.</small>
                            @error('identity_number')<div class="profile-field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="profile-field">
                            <label for="profile-phone">No. HP / WhatsApp</label>
                            <input id="profile-phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567801">
                            <small>Kontak aktif untuk koordinasi peminjaman &amp; serah terima.</small>
                            @error('phone')<div class="profile-field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="profile-field">
                            <label for="profile-email">Email <span style="color:#dc2626;">*</span></label>
                            <input id="profile-email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                            <small>Alamat email aktif pada profil dan surat permohonan.</small>
                            @error('email')<div class="profile-field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="profile-field">
                            <label for="profile-avatar">Foto Profil</label>
                            <label for="profile-avatar" class="profile-file-picker">
                                <span class="profile-file-btn">Pilih File</span>
                                <span id="profileAvatarFileName" class="profile-file-name">Belum ada file dipilih</span>
                            </label>
                            <input id="profile-avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/gif" style="display:none;">
                            <small>Format JPG, PNG, atau GIF (maks. 2 MB).</small>
                            @error('avatar')<div class="profile-field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="profile-form-actions">
                        <button type="submit" class="btn btn-primary">Simpan Identitas</button>
                    </div>
                </form>
            </section>

            <section class="profile-card" data-profile-panel="signature" style="display:none;">
                <h2>Tanda Tangan Digital</h2>
                <p class="profile-card-intro">Goreskan tanda tanganmu menggunakan mouse (di desktop) atau jari (di ponsel). Tanda tangan ini akan otomatis terpasang pada dokumen digital pengajuan dan berita acara peminjaman.</p>

                @if ($user->signature_url)
                    <div id="savedSignaturePanel">
                        <div class="sig-saved-box">
                            <img src="{{ $user->signature_url }}" alt="Tanda Tangan Digital">
                            <small style="margin-top:0.5rem;color:var(--text-secondary);">Tanda tangan digital aktif dan siap digunakan</small>
                        </div>
                        <div class="profile-form-actions" style="justify-content:flex-start;margin-top:0;">
                            <button type="button" class="btn btn-secondary" onclick="openSignatureEditor()">Edit / Ulangi Tanda Tangan</button>
                        </div>
                    </div>
                @endif

                <div id="signatureEditorPanel" @if($user->signature_url) style="display:none;" @endif>
                    <form id="signatureForm" method="POST" action="{{ route('profile.signature.update') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="signature_data" id="signatureDataInput">
                        <div class="sig-pad-shell">
                            <div class="sig-pad-canvas-wrap">
                                <canvas id="signatureCanvas" class="sig-pad-canvas"></canvas>
                                <div class="sig-pad-baseline"></div>
                            </div>
                            <div class="sig-pad-toolbar">
                                <small style="color:#475569;">Goreskan tanda tangan di atas garis bantu</small>
                                <div class="sig-pad-actions">
                                    <button type="button" class="btn btn-secondary" style="display:inline-flex;align-items:center;justify-content:center;gap:0.4rem;" onclick="clearSignaturePad()" title="Ulangi Goresan">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
                                        
                                    </button>
                                    @if ($user->signature_url)
                                        <button type="button" class="btn btn-secondary" style="display:inline-flex;align-items:center;justify-content:center;gap:0.35rem;" onclick="cancelSignatureEditor()" title="Batal Edit">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                            
                                        </button>
                                    @endif
                                    <button type="submit" class="btn btn-primary" style="display:inline-flex;align-items:center;justify-content:center;gap:0.4rem;" title="Simpan Tanda Tangan">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                                        
                                    </button>
                                </div>
                            </div>
                        </div>
                        @error('signature_data')<div class="profile-field-error" style="margin-top:0.5rem;">{{ $message }}</div>@enderror
                    </form>
                </div>
            </section>

            <section class="profile-card" data-profile-panel="security" style="display:none;">
                <h2>Keamanan Akun</h2>
                <p class="profile-card-intro">Masukkan kata sandi saat ini untuk mengonfirmasi perubahan kata sandi baru (minimal 6 karakter).</p>

                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="profile-password-fields">
                        @foreach ([['current_password', 'Kata Sandi Saat Ini'], ['password', 'Kata Sandi Baru'], ['password_confirmation', 'Konfirmasi Kata Sandi Baru']] as [$field, $label])
                            <div class="profile-field">
                                <label for="{{ $field }}">{{ $label }}</label>
                                <div class="profile-password-control">
                                    <input id="{{ $field }}" name="{{ $field }}" type="password" autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" required @if ($field === 'password') minlength="6" @endif>
                                    <button type="button" class="profile-password-toggle" data-password-toggle="{{ $field }}" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false"><svg class="icon-eye-open" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg><svg class="icon-eye-closed" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg></button>
                                </div>
                                @error($field)<div class="profile-field-error">{{ $message }}</div>@enderror
                            </div>
                        @endforeach
                    </div>
                    <div class="profile-form-actions" style="justify-content:flex-start;">
                        <button type="submit" class="btn btn-primary">Perbarui Kata Sandi</button>
                    </div>
                </form>
            </section>

            <section class="profile-card" data-profile-panel="notifications" style="display:none;">
                <h2>Notifikasi Email</h2>
                <div class="profile-notification-row">
                    <div>
                        <strong>{{ $user->email_notifications_enabled ? 'Notifikasi email aktif' : 'Notifikasi email nonaktif' }}</strong>
                        <p>{{ $user->email_verified_at ? 'Alamat email sudah terverifikasi.' : 'Verifikasi email diperlukan sebelum mengaktifkan notifikasi.' }} Atur kategori notifikasi yang ingin diterima melalui halaman pengaturan email.</p>
                    </div>
                    <a href="{{ route('profile.notifications.edit') }}" class="btn btn-secondary">Buka Pengaturan Email</a>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const navBtns = document.querySelectorAll('[data-profile-tab]');
    const panels = document.querySelectorAll('[data-profile-panel]');
    if (!navBtns.length || !panels.length) return;

    function activateTab(tabName) {
        navBtns.forEach(btn => btn.classList.toggle('is-active', btn.dataset.profileTab === tabName));
        panels.forEach(panel => {
            panel.style.display = (panel.dataset.profilePanel === tabName) ? 'block' : 'none';
        });
        if (tabName === 'signature') {
            window.dispatchEvent(new Event('resize'));
        }
    }

    navBtns.forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.dataset.profileTab));
    });

    const hasPasswordErr = {{ ($errors->has('current_password') || $errors->has('password')) ? 'true' : 'false' }};
    const hasSigErr = {{ $errors->has('signature_data') ? 'true' : 'false' }};
    const hashTab = window.location.hash.replace('#', '');
    if (hasPasswordErr) activateTab('security');
    else if (hasSigErr) activateTab('signature');
    else if (['identity', 'signature', 'security', 'notifications'].includes(hashTab)) activateTab(hashTab);
    else activateTab('identity');
})();

const avatarInput = document.getElementById('profile-avatar');
const avatarFileName = document.getElementById('profileAvatarFileName');
const heroAvatarPreview = document.getElementById('heroAvatarPreview');
avatarInput?.addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (!file) return;
    if (avatarFileName) avatarFileName.textContent = file.name;
    if (heroAvatarPreview && file.type.startsWith('image/')) {
        heroAvatarPreview.src = URL.createObjectURL(file);
    }
});

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        const openIcon = button.querySelector('.icon-eye-open');
            const closedIcon = button.querySelector('.icon-eye-closed');
            if (openIcon) openIcon.style.display = visible ? 'none' : 'block';
            if (closedIcon) closedIcon.style.display = visible ? 'block' : 'none';
        button.setAttribute('aria-pressed', String(visible));
    });
});

(function () {
    const canvas = document.getElementById('signatureCanvas');
    const sigForm = document.getElementById('signatureForm');
    const sigInput = document.getElementById('signatureDataInput');
    if (!canvas || !sigForm || !sigInput) return;

    const ctx = canvas.getContext('2d');
    let isDrawing = false;
    let hasStrokes = false;
    let points = [];
    let lastWidth = 2.6;

    function setupCanvasResolution() {
        const rect = canvas.getBoundingClientRect();
        if (rect.width === 0 || rect.height === 0) return;
        const dpr = Math.max(window.devicePixelRatio || 1, 3);
        const prevData = hasStrokes ? canvas.toDataURL('image/png') : null;
        canvas.width = Math.round(rect.width * dpr);
        canvas.height = Math.round(rect.height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#0f172a';
        ctx.fillStyle = '#0f172a';
        if (prevData) {
            const img = new Image();
            img.onload = () => ctx.drawImage(img, 0, 0, rect.width, rect.height);
            img.src = prevData;
        }
    }

    function getPoint(e) {
        const rect = canvas.getBoundingClientRect();
        const src = (e.touches && e.touches.length > 0) ? e.touches[0] : e;
        return { x: src.clientX - rect.left, y: src.clientY - rect.top, t: performance.now() };
    }

    function startDraw(e) {
        if (e.cancelable) e.preventDefault();
        isDrawing = true;
        hasStrokes = true;
        points = [getPoint(e)];
        lastWidth = 2.6;
        ctx.beginPath();
        ctx.arc(points[0].x, points[0].y, lastWidth / 2, 0, Math.PI * 2);
        ctx.fill();
    }

    function moveDraw(e) {
        if (!isDrawing) return;
        if (e.cancelable) e.preventDefault();
        const pt = getPoint(e);
        const prev = points[points.length - 1];
        const dist = Math.hypot(pt.x - prev.x, pt.y - prev.y);
        if (dist < 1.2) return;
        points.push(pt);
        if (points.length < 3) return;
        const p1 = points[points.length - 2];
        const p2 = points[points.length - 1];
        const p0 = points[points.length - 3];
        const mid1 = { x: (p0.x + p1.x) / 2, y: (p0.y + p1.y) / 2 };
        const mid2 = { x: (p1.x + p2.x) / 2, y: (p1.y + p2.y) / 2 };
        const dt = Math.max(1, p2.t - p1.t);
        const velocity = dist / dt;
        const targetWidth = Math.max(1.85, Math.min(3.15, 3.1 - velocity * 0.45));
        lastWidth = lastWidth * 0.65 + targetWidth * 0.35;
        ctx.lineWidth = lastWidth;
        ctx.beginPath();
        ctx.moveTo(mid1.x, mid1.y);
        ctx.quadraticCurveTo(p1.x, p1.y, mid2.x, mid2.y);
        ctx.stroke();
    }

    function stopDraw() {
        if (!isDrawing) return;
        if (points.length === 2) {
            ctx.lineWidth = lastWidth;
            ctx.beginPath();
            ctx.moveTo(points[0].x, points[0].y);
            ctx.lineTo(points[1].x, points[1].y);
            ctx.stroke();
        }
        isDrawing = false;
        points = [];
    }

    canvas.addEventListener('pointerdown', startDraw);
    canvas.addEventListener('pointermove', moveDraw);
    window.addEventListener('pointerup', stopDraw);
    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', moveDraw, { passive: false });
    canvas.addEventListener('touchend', stopDraw);

    window.clearSignaturePad = function () {
        const rect = canvas.getBoundingClientRect();
        ctx.clearRect(0, 0, rect.width || canvas.width, rect.height || canvas.height);
        hasStrokes = false;
        points = [];
        sigInput.value = '';
    };

    window.openSignatureEditor = function () {
        const savedPanel = document.getElementById('savedSignaturePanel');
        const editorPanel = document.getElementById('signatureEditorPanel');
        if (savedPanel) savedPanel.style.display = 'none';
        if (editorPanel) editorPanel.style.display = 'block';
        requestAnimationFrame(() => {
            setupCanvasResolution();
            window.clearSignaturePad();
        });
    };

    window.cancelSignatureEditor = function () {
        const savedPanel = document.getElementById('savedSignaturePanel');
        const editorPanel = document.getElementById('signatureEditorPanel');
        if (editorPanel) editorPanel.style.display = 'none';
        if (savedPanel) savedPanel.style.display = 'block';
    };

    function exportTrimmedSignature(sourceCanvas, pad = 18) {
        const w = sourceCanvas.width;
        const h = sourceCanvas.height;
        const sCtx = sourceCanvas.getContext('2d');
        const imgData = sCtx.getImageData(0, 0, w, h).data;
        let minX = w, minY = h, maxX = 0, maxY = 0;
        let found = false;
        for (let y = 0; y < h; y++) {
            for (let x = 0; x < w; x++) {
                const alpha = imgData[(y * w + x) * 4 + 3];
                if (alpha > 8) {
                    if (x < minX) minX = x;
                    if (x > maxX) maxX = x;
                    if (y < minY) minY = y;
                    if (y > maxY) maxY = y;
                    found = true;
                }
            }
        }
        if (!found) return sourceCanvas.toDataURL('image/png');
        const cropX = Math.max(0, minX - pad);
        const cropY = Math.max(0, minY - pad);
        const cropW = Math.min(w - cropX, (maxX - minX + 1) + pad * 2);
        const cropH = Math.min(h - cropY, (maxY - minY + 1) + pad * 2);
        const trimmed = document.createElement('canvas');
        trimmed.width = cropW;
        trimmed.height = cropH;
        const tCtx = trimmed.getContext('2d');
        tCtx.drawImage(sourceCanvas, cropX, cropY, cropW, cropH, 0, 0, cropW, cropH);
        return trimmed.toDataURL('image/png');
    }

    sigForm.addEventListener('submit', function (e) {
        if (!hasStrokes) {
            e.preventDefault();
            alert('Silakan goreskan tanda tanganmu terlebih dahulu di kotak yang tersedia.');
            return;
        }
        sigInput.value = exportTrimmedSignature(canvas, 18);
    });

    window.addEventListener('load', setupCanvasResolution);
    window.addEventListener('resize', setupCanvasResolution);
    setTimeout(setupCanvasResolution, 80);
})();
</script>
@endpush