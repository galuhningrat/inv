@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@push('styles')
<style>
    .profile-page { max-width: 1120px; margin: 0 auto; padding: 1.25rem; color: var(--text-primary); }
    .profile-page-header { margin-bottom: 1.25rem; }
    .profile-page-header h1 { margin: 0 0 .35rem; font-size: clamp(1.4rem, 3vw, 1.9rem); }
    .profile-page-header p { margin: 0; color: var(--text-secondary); }
    .profile-hero, .profile-card { border: 1px solid var(--border-color); border-radius: 14px; background: var(--surface); box-shadow: 0 5px 18px rgba(15, 23, 42, .05); }
    .profile-hero { display: flex; align-items: center; gap: 1rem; padding: 1.25rem; margin-bottom: 1rem; }
    .profile-avatar { width: 76px; height: 76px; flex: 0 0 76px; border-radius: 50%; object-fit: cover; border: 3px solid var(--surface-muted); }
    .profile-hero-copy { min-width: 0; }
    .profile-hero-copy h2 { margin: 0 0 .25rem; font-size: 1.25rem; overflow-wrap: anywhere; }
    .profile-hero-copy p { margin: .15rem 0; color: var(--text-secondary); overflow-wrap: anywhere; }
    .profile-role-pill { display: inline-flex; align-items: center; min-height: 28px; padding: 0 .65rem; border-radius: 999px; background: rgba(37, 99, 235, .1); color: var(--primary-color); font-size: .8rem; font-weight: 700; }
    .profile-layout { display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 1rem; align-items: start; }
    .profile-section-nav { position: sticky; top: calc(var(--sinadas-navbar-h, 64px) + 12px); display: grid; gap: .35rem; padding: .6rem; }
    .profile-section-nav a { display: flex; align-items: center; min-height: 44px; padding: .55rem .7rem; border-radius: 8px; color: var(--text-primary); text-decoration: none; }
    .profile-section-nav a:hover, .profile-section-nav a:focus-visible { background: var(--surface-muted); }
    .profile-content { display: grid; gap: 1rem; min-width: 0; }
    .profile-card { padding: 1.25rem; scroll-margin-top: calc(var(--sinadas-navbar-h, 64px) + 16px); }
    .profile-card h2 { margin: 0 0 .35rem; font-size: 1.15rem; }
    .profile-card-intro { margin: 0 0 1rem; color: var(--text-secondary); font-size: .9rem; }
    .profile-readonly-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; margin-bottom: 1rem; }
    .profile-readonly-item { min-width: 0; padding: .75rem; border: 1px solid var(--border-color); border-radius: 9px; background: var(--surface-muted); }
    .profile-readonly-item span { display: block; margin-bottom: .2rem; color: var(--text-secondary); font-size: .78rem; }
    .profile-readonly-item strong { display: block; overflow-wrap: anywhere; font-size: .92rem; }
    .profile-admin-note { padding: .75rem .9rem; margin: 0 0 1rem; border-left: 3px solid #2563eb; border-radius: 6px; background: var(--surface-muted); color: var(--text-secondary); font-size: .86rem; }
    .profile-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .9rem; }
    .profile-field { display: grid; gap: .35rem; min-width: 0; }
    .profile-field label { font-size: .88rem; font-weight: 650; }
    .profile-field input { width: 100%; min-height: 44px; padding: .55rem .7rem; border: 1px solid var(--border-color); border-radius: 8px; background: var(--surface); color: var(--text-primary); font: inherit; }
    .profile-field input[type="file"] { padding: .45rem; }
    .profile-field small, .profile-muted { color: var(--text-secondary); font-size: .8rem; }
    .profile-field-error { color: #b91c1c; font-size: .8rem; }
    body.dark-mode .profile-field-error { color: #fca5a5; }
    .profile-form-actions { display: flex; justify-content: flex-end; gap: .5rem; margin-top: 1rem; }
    .profile-password-fields { display: grid; gap: .8rem; max-width: 560px; }
    .profile-password-control { display: flex; gap: .5rem; }
    .profile-password-control input { flex: 1; min-width: 0; }
    .profile-password-toggle { min-width: 76px; min-height: 44px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--surface-muted); color: var(--text-primary); cursor: pointer; }
    .profile-notification-row, .profile-theme-row { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
    .profile-notification-row p, .profile-theme-row p { margin: .2rem 0 0; color: var(--text-secondary); font-size: .88rem; }
    .profile-button-link { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: .55rem .9rem; border-radius: 8px; background: var(--primary-color); color: #fff; font-weight: 650; text-decoration: none; }
    .profile-button-link:hover { filter: brightness(.95); }
    .profile-page :focus-visible { outline: 3px solid var(--focus-ring, #60a5fa); outline-offset: 2px; }
    @media (max-width: 768px) {
        .profile-page { padding: .85rem; }
        .profile-layout { grid-template-columns: minmax(0, 1fr); }
        .profile-section-nav { position: static; display: flex; overflow-x: auto; gap: .3rem; white-space: nowrap; }
        .profile-section-nav a { flex: 0 0 auto; }
        .profile-readonly-grid, .profile-form-grid { grid-template-columns: minmax(0, 1fr); }
        .profile-card { padding: 1rem; }
        .profile-hero { align-items: flex-start; padding: 1rem; }
        .profile-avatar { width: 60px; height: 60px; flex-basis: 60px; }
        .profile-form-actions { justify-content: stretch; }
        .profile-form-actions .btn { flex: 1; min-height: 44px; }
    }
    .sig-pad-shell {
        border: 1.5px dashed #94a3b8;
        border-radius: 12px;
        background: #ffffff;
        padding: 0.75rem;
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
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
</style>
@endpush

@section('content')
<main class="profile-page">
    <header class="profile-page-header">
        <h1>Profil Saya</h1>
        <p>Kelola informasi pribadi dan keamanan akun SINADAS Anda.</p>
    </header>

    @if ($errors->any())
        <div class="alert alert-error" role="alert" aria-live="assertive">Periksa kembali isian yang ditandai di bawah.</div>
    @endif

    <section class="profile-hero" aria-label="Ringkasan akun">
        <img class="profile-avatar" src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}">
        <div class="profile-hero-copy">
            <h2>{{ $user->name }}</h2>
            <p>{{ '@' . $user->username }} - {{ $user->email }}</p>
            <span class="profile-role-pill">{{ $user->level }}</span>
            @if ($user->unit)
                <p>{{ $user->unit->type }} - {{ $user->unit->name }}</p>
            @endif
        </div>
    </section>

    <div class="profile-layout">
        <nav class="profile-section-nav profile-card" aria-label="Bagian profil">
            <a href="#identity">Ringkasan &amp; Identitas</a>
            <a href="#signature">Tanda Tangan Digital</a>
            <a href="#security">Keamanan Akun</a>
            <a href="#notifications">Pengaturan Email</a>
            <a href="#preferences">Preferensi Tampilan</a>
        </nav>

        <div class="profile-content">
            <section class="profile-card" id="identity" aria-labelledby="identity-heading">
                <h2 id="identity-heading">Ringkasan &amp; Identitas</h2>
                <p class="profile-card-intro">Identitas organisasi dikelola administrator. Anda hanya dapat mengubah nama dan foto profil.</p>
                <div class="profile-readonly-grid">
                    <div class="profile-readonly-item"><span>Username</span><strong>{{ $user->username }}</strong></div>
                    <div class="profile-readonly-item"><span>Email institusi</span><strong>{{ $user->email }}</strong></div>
                    <div class="profile-readonly-item"><span>Role</span><strong>{{ $user->level }}</strong></div>
                    <div class="profile-readonly-item"><span>Unit kerja</span><strong>{{ $user->unit ? trim(($user->unit->type ? $user->unit->type . ': ' : '') . $user->unit->name) : 'Belum ditetapkan' }}</strong></div>
                    <div class="profile-readonly-item"><span>Status akun</span><strong>{{ $user->status }}</strong></div>
                    <div class="profile-readonly-item"><span>Verifikasi email</span><strong>{{ $user->email_verified_at ? 'Terverifikasi' : 'Belum terverifikasi' }}</strong></div>
                </div>
                <p class="profile-admin-note">Role, unit kerja, username, email institusi, dan status akun hanya dapat diperbarui melalui pengelolaan administrator.</p>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="profile-form-grid">
                        <div class="profile-field">
                            <label for="profile-name">Nama lengkap</label>
                            <input id="profile-name" name="name" type="text" maxlength="255" required value="{{ old('name', $user->name) }}" autocomplete="name">
                            @error('name')<span class="profile-field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="profile-field">
                            <label for="profile-avatar">Foto profil</label>
                            <input id="profile-avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/gif">
                            <small>JPG, PNG, atau GIF; maksimum 2 MB. Foto lama akan diganti jika unggahan berhasil.</small>
                            @error('avatar')<span class="profile-field-error">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="profile-form-actions"><button class="btn btn-primary" type="submit">Simpan identitas</button></div>
                </form>
            </section>

                        <section class="profile-card" id="signature" aria-labelledby="signature-heading">
                <h2 id="signature-heading">Tanda Tangan Digital</h2>
                <p class="profile-card-intro">
                    Goreskan tanda tangan Anda menggunakan mouse (di desktop) atau jari (di ponsel). Tanda tangan ini akan otomatis terpasang pada dokumen pengajuan digital Anda dan tidak ikut tercetak pada versi kertas fisik.
                </p>

                @if ($user->signature_url)
                    <div id="savedSignaturePanel">
                        <div class="sig-saved-box">
                            <img src="{{ $user->signature_url }}" alt="Tanda tangan digital {{ $user->name }}">
                            <span style="margin-top: 0.45rem; font-size: 0.76rem; font-weight: 600; color: #047857;">
                                Tanda tangan digital aktif dan siap digunakan
                            </span>
                        </div>
                        <div class="profile-form-actions" style="margin-top: 0.5rem;">
                            <button type="button" class="btn btn-secondary" onclick="openSignatureEditor()">Edit / Ulangi Tanda Tangan</button>
                        </div>
                    </div>
                @endif

                <div id="signatureEditorPanel" style="{{ $user->signature_url ? 'display: none;' : '' }}">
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
                                <span style="font-size: 0.78rem; color: #64748b;">Goreskan tanda tangan di atas garis bantu</span>
                                <div style="display: flex; gap: 0.45rem; flex-wrap: wrap;">
                                    <button type="button" class="btn btn-secondary" onclick="clearSignaturePad()">Ulangi Goresan</button>
                                    @if ($user->signature_url)
                                        <button type="button" class="btn btn-secondary" onclick="cancelSignatureEditor()">Batal Edit</button>
                                    @endif
                                    <button type="submit" class="btn btn-primary">Simpan Tanda Tangan</button>
                                </div>
                            </div>
                        </div>

                        @error('signature_data')
                            <div style="color: #dc2626; font-size: 0.8rem; margin-top: 0.45rem;">{{ $message }}</div>
                        @enderror
                    </form>
                </div>
            </section>

            <section class="profile-card" id="security" aria-labelledby="security-heading">
                <h2 id="security-heading">Keamanan Akun</h2>
                <p class="profile-card-intro">Gunakan kata sandi saat ini untuk mengonfirmasi perubahan. Kata sandi minimal 6 karakter.</p>
                <form method="POST" action="{{ route('profile.password.update') }}" autocomplete="off">
                    @csrf
                    @method('PUT')
                    <div class="profile-password-fields">
                        @foreach ([['current_password', 'Kata sandi saat ini'], ['password', 'Kata sandi baru'], ['password_confirmation', 'Konfirmasi kata sandi baru']] as [$field, $label])
                            <div class="profile-field">
                                <label for="{{ $field }}">{{ $label }}</label>
                                <div class="profile-password-control">
                                    <input id="{{ $field }}" name="{{ $field }}" type="password" autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" required @if ($field === 'password') minlength="6" @endif>
                                    <button type="button" class="profile-password-toggle" data-password-toggle="{{ $field }}" aria-controls="{{ $field }}" aria-pressed="false">Lihat</button>
                                </div>
                                @error($field)<span class="profile-field-error">{{ $message }}</span>@enderror
                            </div>
                        @endforeach
                    </div>
                    <div class="profile-form-actions"><button class="btn btn-primary" type="submit">Perbarui kata sandi</button></div>
                </form>
            </section>

            <section class="profile-card" id="notifications" aria-labelledby="notifications-heading">
                <h2 id="notifications-heading">Pengaturan Notifikasi Email</h2>
                <div class="profile-notification-row">
                    <div>
                        <strong>{{ $user->email_notifications_enabled ? 'Notifikasi email aktif' : 'Notifikasi email nonaktif' }}</strong>
                        <p>{{ $user->email_verified_at ? 'Alamat email sudah terverifikasi.' : 'Verifikasi email diperlukan untuk pengiriman notifikasi.' }} Preferensi kategori dapat dikelola di halaman pengaturan email.</p>
                    </div>
                    <a class="profile-button-link" href="{{ route('profile.notifications.edit') }}">Buka pengaturan email</a>
                </div>
            </section>

            <section class="profile-card" id="preferences" aria-labelledby="preferences-heading">
                <h2 id="preferences-heading">Preferensi Tampilan</h2>
                <div class="profile-theme-row">
                    <div>
                        <strong>Tema aplikasi</strong>
                        <p id="profile-theme-state">Memuat preferensi tema...</p>
                    </div>
                    <button type="button" class="btn btn-secondary" id="profile-theme-toggle" onclick="toggleDarkMode()" aria-pressed="false">Ganti tema</button>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;
            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.textContent = visible ? 'Sembunyikan' : 'Lihat';
            button.setAttribute('aria-pressed', String(visible));
        });
    });

    const profileThemeState = document.getElementById('profile-theme-state');
    const profileThemeToggle = document.getElementById('profile-theme-toggle');
    const syncProfileTheme = () => {
        const isDark = document.body.classList.contains('dark-mode');
        if (profileThemeState) profileThemeState.textContent = `Tema ${isDark ? 'gelap' : 'terang'} sedang digunakan dan tersimpan di perangkat ini.`;
        if (profileThemeToggle) profileThemeToggle.setAttribute('aria-pressed', String(isDark));
    };
    profileThemeToggle?.addEventListener('click', () => window.setTimeout(syncProfileTheme, 0));
    syncProfileTheme();

    // ==================== KANVAS GORESAN TANDA TANGAN DIGITAL ====================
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
            return {
                x: src.clientX - rect.left,
                y: src.clientY - rect.top,
                t: performance.now()
            };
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
                alert('Silakan goreskan tanda tangan Anda terlebih dahulu di kotak yang tersedia.');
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
